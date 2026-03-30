<?php
requireRole(['staff']);
checkPasswordChangeRequired();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Modern Gent POS' ?></title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="/modern-gent/assets/css/custom.css?v=<?= time() ?>" rel="stylesheet">
    <link href="/modern-gent/assets/css/dark-mode.css?v=<?= time() ?>" rel="stylesheet">
    <link href="/modern-gent/assets/css/toast.css?v=<?= time() ?>" rel="stylesheet">
    <?= $additionalCSS ?? '' ?>
</head>
<body>
    <div class="layout-container">
        <?php include __DIR__ . '/../shared/sidebar_staff.php'; ?>
        
        <div class="main-content-wrapper">
            <?php include __DIR__ . '/../shared/header.php'; ?>
            
            <div class="content-area">
                <div class="container-fluid p-4">
                    <?php include $contentView; ?>

                    <?php
                    // Render PHP alerts as toast notifications
                    $toasts = [];
                    if (!empty($error))   $toasts[] = ['type' => 'error',   'msg' => $error];
                    if (!empty($success)) $toasts[] = ['type' => 'success', 'msg' => $success];
                    if (!empty($info))    $toasts[] = ['type' => 'info',    'msg' => $info];
                    if (!empty($warning)) $toasts[] = ['type' => 'warning', 'msg' => $warning];
                    if (!empty($toasts)):
                    ?>
                    <script>
                    (function(){
                        function waitToast(cb){ typeof showToast==='function'?cb():setTimeout(function(){waitToast(cb);},50); }
                        waitToast(function(){
                            <?php foreach ($toasts as $t): ?>
                            showToast(<?= json_encode(htmlspecialchars_decode($t['msg'])) ?>, '<?= $t['type'] ?>', 5000);
                            <?php endforeach; ?>
                        });
                    })();
                    </script>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/modern-gent/assets/js/theme-toggle.js?v=<?= time() ?>"></script>
    <script src="/modern-gent/assets/js/toast.js?v=<?= time() ?>"></script>
    <?= $additionalJS ?? '' ?>
</body>
</html>
