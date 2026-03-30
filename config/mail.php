<?php
return [
    'MAIL_MAILER' => 'smtp',
    'MAIL_HOST' => 'smtp.gmail.com',
    'MAIL_PORT' => 465,
    // [CẦN THIẾT LẬP] Thay đổi thông tin dưới đây thành tài khoản Email thực tế của bạn để hệ thống có thể gửi mail
    'MAIL_USERNAME' => 'your_email@gmail.com', // Điền địa chỉ Gmail của bạn
    'MAIL_PASSWORD' => 'your_app_password',    // Điền Mật khẩu Ứng dụng (App Password) 16 ký tự của Gmail
    'MAIL_ENCRYPTION' => 'ssl',
    'MAIL_FROM_ADDRESS' => 'your_email@gmail.com', // Thường giống với MAIL_USERNAME
    'MAIL_FROM_NAME' => 'Modern-Gent',
];
?>
