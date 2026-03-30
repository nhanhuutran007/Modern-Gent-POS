<!-- Path: C:\xampp\htdocs\modern-gent\views\auth\login.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Modern Gent POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../modern-gent/assets/css/custom.css">
</head>
<body class="auth-body">
    <!-- Logo -->
    <div class="auth-logo">
        <div class="auth-logo-icon">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M29.4507 36.1804C27.045 38.5429 23.7471 40 20.109 40C16.4708 40 13.1729 38.5428 10.7672 36.1803C7.5184 35.2781 4.6076 33.1507 2.7886 30C0.9695 26.8492 0.5825 23.2647 1.4256 20C0.5825 16.7353 0.9695 13.1507 2.7886 10C4.6076 6.8492 7.5185 4.7218 10.7673 3.8196C13.1731 1.4571 16.4709 0 20.109 0C23.7472 0 27.045 1.4571 29.4507 3.8196C32.6996 4.7217 35.6105 6.8492 37.4297 10C39.2488 13.1508 39.6357 16.7354 38.7926 20.0001C39.6357 23.2647 39.2487 26.8493 37.4296 30C35.6105 33.1508 32.6996 35.2782 29.4507 36.1804Z" fill="white"/>
                <path d="M33.4424 13.3333C33.4424 20.6971 27.4729 26.6667 20.1091 26.6667C12.7453 26.6667 6.7757 20.6971 6.7757 13.3333C6.7757 5.9695 12.7453 0 20.1091 0C27.4729 0 33.4424 5.9695 33.4424 13.3333Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M33.4424 26.6667C33.4424 34.0305 27.4729 40 20.1091 40C12.7453 40 6.7757 34.0305 6.7757 26.6667C6.7757 19.3029 12.7453 13.3333 20.1091 13.3333C27.4729 13.3333 33.4424 19.3029 33.4424 26.6667Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M21.0022 5.1197C27.3795 8.8016 29.5645 16.9561 25.8826 23.3333C22.2007 29.7106 14.0461 31.8956 7.6689 28.2137C1.2917 24.5318 -0.8933 16.3772 2.7886 10C6.4705 3.6228 14.625 1.4378 21.0022 5.1197Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M32.5492 11.7863C38.9265 15.4682 41.1115 23.6228 37.4296 30C33.7477 36.3772 25.5931 38.5622 19.2159 34.8803C12.8387 31.1984 10.6537 23.0439 14.3356 16.6667C18.0175 10.2894 26.172 8.1044 32.5492 11.7863Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M7.6689 11.7863C14.0462 8.1044 22.2007 10.2894 25.8826 16.6667C29.5645 23.0439 27.3795 31.1984 21.0023 34.8803C14.625 38.5622 6.4705 36.3772 2.7886 30C-0.8933 23.6228 1.2917 15.4682 7.6689 11.7863Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M19.2159 5.1197C25.5932 1.4378 33.7477 3.6228 37.4296 10C41.1115 16.3772 38.9265 24.5318 32.5493 28.2137C26.172 31.8956 18.0175 29.7106 14.3356 23.3333C10.6537 16.9561 12.8387 8.8016 19.2159 5.1197Z" fill="#FF7A00" fill-opacity="0.2"/>
            </svg>
        </div>
        <span class="auth-logo-text">modern-gent</span>
    </div>
    
    <!-- Sign In Container -->
    <div class="auth-container">
        <h1>Sign In</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success-message"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        
        <!-- Login Form -->
        <form method="POST" action="/modern-gent/index.php?route=login">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            
            <!-- Email Input -->
            <div class="auth-form-group">
                <label for="username">Email</label>
                <input type="text" id="username" name="username" placeholder="email@address.com" required autofocus>
            </div>
            
            <!-- Password Input -->
            <div class="auth-form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <mask id="mask0_password" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20">
                                <rect width="20" height="20" fill="#D9D9D9"/>
                            </mask>
                            <g mask="url(#mask0_password)">
                                <path id="eye-icon" d="M16.08 13.75L13.42 11.083C13.53 10.847 13.61 10.608 13.67 10.365C13.72 10.122 13.75 9.861 13.75 9.583C13.75 8.542 13.39 7.656 12.66 6.927C11.93 6.198 11.04 5.833 10 5.833C9.72 5.833 9.46 5.861 9.22 5.917C8.98 5.972 8.74 6.056 8.5 6.167L6.38 4.042C6.94 3.806 7.53 3.628 8.13 3.51C8.72 3.392 9.35 3.333 10 3.333C11.99 3.333 13.77 3.858 15.35 4.906C16.94 5.955 18.13 7.319 18.92 9C18.96 9.069 18.99 9.156 19 9.26C19.01 9.364 19.02 9.472 19.02 9.583C19.02 9.694 19.01 9.802 18.99 9.906C18.97 10.01 18.94 10.097 18.92 10.167C18.6 10.875 18.2 11.535 17.72 12.146C17.24 12.757 16.69 13.292 16.08 13.75ZM15.92 18.25L13 15.375C12.51 15.528 12.02 15.643 11.53 15.719C11.04 15.795 10.53 15.833 10 15.833C8.01 15.833 6.23 15.309 4.65 14.261C3.06 13.212 1.88 11.847 1.08 10.167C1.04 10.097 1.01 10.01 1 9.906C0.99 9.802 0.98 9.694 0.98 9.583C0.98 9.472 0.99 9.368 1 9.271C1.01 9.174 1.04 9.09 1.08 9.021C1.38 8.396 1.72 7.819 2.13 7.292C2.53 6.764 2.97 6.278 3.46 5.833L1.73 4.083C1.58 3.931 1.5 3.739 1.5 3.51C1.5 3.281 1.58 3.083 1.75 2.917C1.9 2.764 2.1 2.688 2.33 2.688C2.57 2.688 2.76 2.764 2.92 2.917L17.08 17.083C17.24 17.236 17.32 17.427 17.32 17.657C17.33 17.886 17.25 18.083 17.08 18.25C16.93 18.403 16.74 18.479 16.5 18.479C16.26 18.479 16.07 18.403 15.92 18.25ZM10 13.333C10.15 13.333 10.3 13.326 10.43 13.313C10.56 13.299 10.7 13.271 10.85 13.229L6.35 8.729C6.31 8.882 6.29 9.024 6.27 9.157C6.26 9.288 6.25 9.431 6.25 9.583C6.25 10.625 6.61 11.511 7.34 12.24C8.07 12.969 8.96 13.333 10 13.333ZM12.21 9.875L9.71 7.375C10.5 7.25 11.15 7.472 11.65 8.042C12.15 8.611 12.33 9.222 12.21 9.875Z" fill="#3B4758"/>
                            </g>
                        </svg>
                    </span>
                </div>
            </div>
            
            <!-- Remember Me & Forgot Password -->
            <div class="remember-forgot">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <a href="/modern-gent/index.php?route=forgot-password" class="forgot-password">Forgot password?</a>
            </div>
            
            <!-- Sign In Button -->
            <button type="submit" class="auth-btn">Sign in</button>
        </form>
        

    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change to visible eye icon
                eyeIcon.setAttribute('d', 'M10 7C11.66 7 13 8.34 13 10C13 11.66 11.66 13 10 13C8.34 13 7 11.66 7 10C7 8.34 8.34 7 10 7ZM10 3.5C14 3.5 17.27 6.11 18 10C17.27 13.89 14 16.5 10 16.5C6 16.5 2.73 13.89 2 10C2.73 6.11 6 3.5 10 3.5ZM3.18 10C3.98 12.79 6.81 14.5 10 14.5C13.19 14.5 16.02 12.79 16.82 10C16.02 7.21 13.19 5.5 10 5.5C6.81 5.5 3.98 7.21 3.18 10Z');
            } else {
                passwordInput.type = 'password';
                // Change back to hidden eye icon
                eyeIcon.setAttribute('d', 'M16.08 13.75L13.42 11.083C13.53 10.847 13.61 10.608 13.67 10.365C13.72 10.122 13.75 9.861 13.75 9.583C13.75 8.542 13.39 7.656 12.66 6.927C11.93 6.198 11.04 5.833 10 5.833C9.72 5.833 9.46 5.861 9.22 5.917C8.98 5.972 8.74 6.056 8.5 6.167L6.38 4.042C6.94 3.806 7.53 3.628 8.13 3.51C8.72 3.392 9.35 3.333 10 3.333C11.99 3.333 13.77 3.858 15.35 4.906C16.94 5.955 18.13 7.319 18.92 9C18.96 9.069 18.99 9.156 19 9.26C19.01 9.364 19.02 9.472 19.02 9.583C19.02 9.694 19.01 9.802 18.99 9.906C18.97 10.01 18.94 10.097 18.92 10.167C18.6 10.875 18.2 11.535 17.72 12.146C17.24 12.757 16.69 13.292 16.08 13.75ZM15.92 18.25L13 15.375C12.51 15.528 12.02 15.643 11.53 15.719C11.04 15.795 10.53 15.833 10 15.833C8.01 15.833 6.23 15.309 4.65 14.261C3.06 13.212 1.88 11.847 1.08 10.167C1.04 10.097 1.01 10.01 1 9.906C0.99 9.802 0.98 9.694 0.98 9.583C0.98 9.472 0.99 9.368 1 9.271C1.01 9.174 1.04 9.09 1.08 9.021C1.38 8.396 1.72 7.819 2.13 7.292C2.53 6.764 2.97 6.278 3.46 5.833L1.73 4.083C1.58 3.931 1.5 3.739 1.5 3.51C1.5 3.281 1.58 3.083 1.75 2.917C1.9 2.764 2.1 2.688 2.33 2.688C2.57 2.688 2.76 2.764 2.92 2.917L17.08 17.083C17.24 17.236 17.32 17.427 17.32 17.657C17.33 17.886 17.25 18.083 17.08 18.25C16.93 18.403 16.74 18.479 16.5 18.479C16.26 18.479 16.07 18.403 15.92 18.25ZM10 13.333C10.15 13.333 10.3 13.326 10.43 13.313C10.56 13.299 10.7 13.271 10.85 13.229L6.35 8.729C6.31 8.882 6.29 9.024 6.27 9.157C6.26 9.288 6.25 9.431 6.25 9.583C6.25 10.625 6.61 11.511 7.34 12.24C8.07 12.969 8.96 13.333 10 13.333ZM12.21 9.875L9.71 7.375C10.5 7.25 11.15 7.472 11.65 8.042C12.15 8.611 12.33 9.222 12.21 9.875Z');
            }
        }
    </script>
</body>
</html>
