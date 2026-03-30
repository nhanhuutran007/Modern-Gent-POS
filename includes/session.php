<?php
// Session configuration with security settings
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
        'use_cookies'     => true,
        'use_only_cookies'=> true
    ]);
}
?>
