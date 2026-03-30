<?php
class ProfileController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function index() {
        // Get current user data
        $stmt = $this->pdo->prepare("
            SELECT user_id, username, fullname, email, profile_picture, role 
            FROM users 
            WHERE user_id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            header('Location: /modern-gent/index.php?route=logout');
            exit;
        }
        
        $error = '';
        $success = '';
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = 'Invalid request. Please try again.';
            } else {
                error_log("Profile update attempt - User ID: " . $_SESSION['user_id']);
                error_log("POST data: " . print_r($_POST, true));
                error_log("FILES data: " . print_r($_FILES, true));
                
                $result = $this->updateProfile($_POST, $_FILES);
                
                error_log("Update result: " . print_r($result, true));
                
                if ($result['success']) {
                    $success = $result['message'];
                    // Refresh user data
                    $stmt->execute([$_SESSION['user_id']]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    // Update session
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['profile_picture'] = $user['profile_picture'];
                } else {
                    $error = $result['message'];
                }
            }
        }
        
        // Load view
        include __DIR__ . '/../views/auth/profile_settings.php';
    }
    
    private function updateProfile($postData, $files) {
        $userId = $_SESSION['user_id'];
        $fullname = trim($postData['fullname'] ?? '');
        $email = trim($postData['email'] ?? '');
        
        // Validation
        if (empty($fullname) || strlen($fullname) < 3 || strlen($fullname) > 100) {
            return ['success' => false, 'message' => 'Fullname must be between 3 and 100 characters.'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format.'];
        }
        
        // Check if email is already taken by another user
        $stmt = $this->pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email is already in use by another account.'];
        }
        
        // Handle avatar upload if provided
        $profilePicture = null;
        if (isset($files['avatar']) && $files['avatar']['error'] === UPLOAD_ERR_OK) {
            // Get current avatar before uploading new one
            $stmt = $this->pdo->prepare("SELECT profile_picture FROM users WHERE user_id = ?");
            $stmt->execute([$userId]);
            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
            $oldAvatar = $currentUser['profile_picture'] ?? null;
            
            $uploadResult = $this->uploadAvatar($files['avatar']);
            if (!$uploadResult['success']) {
                return $uploadResult;
            }
            $profilePicture = $uploadResult['filename'];
            
            // Delete old avatar file if it exists and is not the default
            if ($oldAvatar && $oldAvatar !== 'default-avatar.png') {
                $oldAvatarPath = __DIR__ . '/../uploads/avatars/' . $oldAvatar;
                if (file_exists($oldAvatarPath)) {
                    @unlink($oldAvatarPath);
                    error_log("Deleted old avatar: " . $oldAvatarPath);
                }
            }
        }
        
        try {
            // Update user information
            if ($profilePicture) {
                $stmt = $this->pdo->prepare("
                    UPDATE users 
                    SET fullname = ?, email = ?, profile_picture = ? 
                    WHERE user_id = ?
                ");
                $stmt->execute([$fullname, $email, $profilePicture, $userId]);
            } else {
                $stmt = $this->pdo->prepare("
                    UPDATE users 
                    SET fullname = ?, email = ? 
                    WHERE user_id = ?
                ");
                $stmt->execute([$fullname, $email, $userId]);
            }
            
            return ['success' => true, 'message' => 'Profile updated successfully!'];
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred while updating your profile.'];
        }
    }
    
    private function uploadAvatar($file) {
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $file['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
        }
        
        // Validate file size (max 5MB)
        $maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds 5MB limit.'];
        }
        
        // Create uploads directory if it doesn't exist
        $uploadDir = __DIR__ . '/../uploads/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            error_log("Failed to move uploaded file to: " . $targetPath);
            return ['success' => false, 'message' => 'Failed to upload file.'];
        }
        
        // Try to resize image if GD library is available
        if (extension_loaded('gd')) {
            $resizeResult = $this->resizeImage($targetPath, 200, 200);
            if (!$resizeResult) {
                error_log("Failed to resize image: " . $targetPath . " - but upload will continue");
            }
        } else {
            error_log("GD library not available - skipping image resize");
        }
        
        return ['success' => true, 'filename' => $filename];
    }
    
    private function resizeImage($filePath, $width, $height) {
        try {
            // Get image info
            $imageInfo = @getimagesize($filePath);
            if (!$imageInfo) {
                error_log("Failed to get image size for: " . $filePath);
                return false;
            }
            
            $mimeType = $imageInfo['mime'];
            
            // Create image resource based on type
            $source = null;
            switch ($mimeType) {
                case 'image/jpeg':
                    $source = @imagecreatefromjpeg($filePath);
                    break;
                case 'image/png':
                    $source = @imagecreatefrompng($filePath);
                    break;
                case 'image/gif':
                    $source = @imagecreatefromgif($filePath);
                    break;
                case 'image/webp':
                    if (function_exists('imagecreatefromwebp')) {
                        $source = @imagecreatefromwebp($filePath);
                    }
                    break;
                default:
                    error_log("Unsupported image type: " . $mimeType);
                    return false;
            }
            
            if (!$source) {
                error_log("Failed to create image resource from: " . $filePath);
                return false;
            }
            
            // Get original dimensions
            $origWidth = imagesx($source);
            $origHeight = imagesy($source);
            
            // Create new image
            $thumb = imagecreatetruecolor($width, $height);
            if (!$thumb) {
                imagedestroy($source);
                return false;
            }
            
            // Preserve transparency for PNG and GIF
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
                $transparent = imagecolorallocatealpha($thumb, 255, 255, 255, 127);
                imagefilledrectangle($thumb, 0, 0, $width, $height, $transparent);
            }
            
            // Resize
            $resizeSuccess = imagecopyresampled($thumb, $source, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);
            if (!$resizeSuccess) {
                imagedestroy($source);
                imagedestroy($thumb);
                return false;
            }
            
            // Save resized image
            $saveSuccess = false;
            switch ($mimeType) {
                case 'image/jpeg':
                    $saveSuccess = @imagejpeg($thumb, $filePath, 90);
                    break;
                case 'image/png':
                    $saveSuccess = @imagepng($thumb, $filePath, 9);
                    break;
                case 'image/gif':
                    $saveSuccess = @imagegif($thumb, $filePath);
                    break;
                case 'image/webp':
                    if (function_exists('imagewebp')) {
                        $saveSuccess = @imagewebp($thumb, $filePath, 90);
                    }
                    break;
            }
            
            // Free memory
            imagedestroy($source);
            imagedestroy($thumb);
            
            if (!$saveSuccess) {
                error_log("Failed to save resized image: " . $filePath);
                return false;
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Exception in resizeImage: " . $e->getMessage());
            return false;
        }
    }
}
?>
