<?php

// Require PHPMailer classes manually
require_once __DIR__ . '/../vendor/PHPMailer/Exception.php';
require_once __DIR__ . '/../vendor/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Gửi email kích hoạt tài khoản
 *
 * @param string $email Địa chỉ email nhận
 * @param string $fullname Họ tên nhân viên
 * @param string $activationLink Link kích hoạt
 * @param string $username Username đăng nhập
 * @param string $tempPassword Mật khẩu tạm thời
 * @return array Mảng chứa kết quả ['success' => bool, 'message' => string]
 */
function sendActivationEmail($email, $fullname, $activationLink, $username, $tempPassword) {
    $config = require __DIR__ . '/../config/mail.php';

    $mail = new PHPMailer(true);

    try {
        // Cấu hình Server
        $mail->isSMTP();
        $mail->Host       = $config['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['MAIL_USERNAME'];
        $mail->Password   = $config['MAIL_PASSWORD'];
        $mail->SMTPSecure = $config['MAIL_ENCRYPTION'];
        $mail->Port       = $config['MAIL_PORT'];
        $mail->CharSet    = 'UTF-8';

        // Người gửi & Người nhận
        $mail->setFrom($config['MAIL_FROM_ADDRESS'], $config['MAIL_FROM_NAME']);
        $mail->addAddress($email, $fullname);

        // Tiêu đề
        $mail->isHTML(true);
        $mail->Subject = '✅ Modern-Gent - Kích hoạt tài khoản nhân viên';

        $fromEmail = $config['MAIL_FROM_ADDRESS'];

        $body = <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body, table, td, p, a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
        table, td { mso-table-lspace:0; mso-table-rspace:0; border-collapse:collapse !important; }
        img { border:0; height:auto; outline:0; text-decoration:none; -ms-interpolation-mode:bicubic; }
        body { margin:0; padding:0; background-color:#F2F4F7; width:100% !important; }
        #bodyTable { width:100% !important; height:100% !important; }
        @media only screen and (max-width:640px) {
            #templateContainer { width:100% !important; }
            .body-pad { padding:20px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#F2F4F7;">
<center>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" id="bodyTable"
       style="background-color:#F2F4F7;padding:30px 0;">
    <tr>
        <td align="center" valign="top">
            <!-- MAIN CONTAINER -->
            <table border="0" cellpadding="0" cellspacing="0" id="templateContainer"
                   style="width:620px;max-width:620px;background-color:#ffffff;border-radius:12px;
                          overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.09);">

                <!-- ===== HEADER ===== -->
                <tr>
                    <td>
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 55%,#0f3460 100%);
                                           padding:36px 40px 32px;text-align:center;">
                                    <!-- Logo Text -->
                                    <div style="font-family:'Inter',Arial,sans-serif;font-size:30px;font-weight:700;
                                                color:#ffffff;letter-spacing:4px;text-transform:uppercase;line-height:1;">
                                        MODERN<span style="color:#e8a04a;">-</span>GENT
                                    </div>
                                    <div style="font-family:'Inter',Arial,sans-serif;font-size:10px;font-weight:500;
                                                color:rgba(255,255,255,0.5);letter-spacing:5px;text-transform:uppercase;
                                                margin-top:6px;">
                                        THỜI TRANG NAM CAO CẤP
                                    </div>
                                    <div style="width:48px;height:2px;background:#e8a04a;margin:16px auto 0;border-radius:2px;"></div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- BODY -->
                <tr>
                    <td class="body-pad" style="padding:36px 40px;font-family:'Inter',Arial,sans-serif;
                                                font-size:15px;color:#4a5568;line-height:1.75;">

                        <!-- Icon badge -->
                        <div style="text-align:center;margin-bottom:22px;">
                            <div style="display:inline-block;width:62px;height:62px;
                                        background:linear-gradient(135deg,#e8a04a,#c97d2a);
                                        border-radius:50%;text-align:center;line-height:62px;font-size:26px;">
                                🏷️
                            </div>
                        </div>

                        <!-- Title -->
                        <div style="font-size:20px;font-weight:700;color:#1a202c;text-align:center;margin-bottom:6px;">
                            Kích Hoạt Tài Khoản Nhân Viên
                        </div>
                        <div style="font-size:13px;color:#a0aec0;text-align:center;margin-bottom:30px;">
                            Hệ thống quản lý bán hàng Modern-Gent POS
                        </div>

                        <!-- Greeting -->
                        <p style="margin:0 0 12px;color:#2d3748;">
                            Xin chào <strong style="color:#1a202c;">{$fullname}</strong>,
                        </p>
                        <p style="margin:0 0 26px;color:#4a5568;">
                            Ban quản trị đã tạo tài khoản nhân viên cho bạn trên hệ thống
                            <strong style="color:#1a202c;">Modern-Gent POS</strong>.
                            Dưới đây là thông tin đăng nhập và hướng dẫn kích hoạt:
                        </p>

                        <!-- Account Info Table -->
                        <table border="0" cellpadding="0" cellspacing="0" width="100%"
                               style="background:#EEF4FF;border:1px solid #C3D7FF;border-radius:8px;margin-bottom:22px;">
                            <tr>
                                <td style="padding:20px 24px;">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <!-- Row 1 -->
                                        <tr>
                                            <td style="padding:9px 0;border-bottom:1px dashed #C3D7FF;
                                                        font-size:13px;font-weight:600;color:#4a5568;
                                                        text-transform:uppercase;letter-spacing:0.4px;width:45%;">
                                                Tên đăng nhập
                                            </td>
                                            <td style="padding:9px 0;border-bottom:1px dashed #C3D7FF;text-align:right;">
                                                <span style="font-family:'Courier New',monospace;font-size:14px;
                                                             font-weight:700;color:#1a202c;background:#fff;
                                                             padding:3px 10px;border-radius:4px;border:1px solid #C3D7FF;">
                                                    {$username}
                                                </span>
                                            </td>
                                        </tr>
                                        <!-- Row 2 -->
                                        <tr>
                                            <td style="padding:9px 0;border-bottom:1px dashed #C3D7FF;
                                                        font-size:13px;font-weight:600;color:#4a5568;
                                                        text-transform:uppercase;letter-spacing:0.4px;">
                                                Mật khẩu tạm thời
                                            </td>
                                            <td style="padding:9px 0;border-bottom:1px dashed #C3D7FF;text-align:right;">
                                                <span style="font-family:'Courier New',monospace;font-size:14px;
                                                             font-weight:700;color:#1a202c;background:#fff;
                                                             padding:3px 10px;border-radius:4px;border:1px solid #C3D7FF;">
                                                    {$tempPassword}
                                                </span>
                                            </td>
                                        </tr>
                                        <!-- Row 3 -->
                                        <tr>
                                            <td style="padding:9px 0;font-size:13px;font-weight:600;color:#4a5568;
                                                        text-transform:uppercase;letter-spacing:0.4px;">
                                                Hiệu lực link
                                            </td>
                                            <td style="padding:9px 0;text-align:right;">
                                                <span style="font-size:13px;font-weight:600;color:#c53030;
                                                             background:#FFF5F5;padding:3px 10px;border-radius:4px;
                                                             border:1px solid #FED7D7;">
                                                    ⏱ 5 phút
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Warning Box -->
                        <table border="0" cellpadding="0" cellspacing="0" width="100%"
                               style="background:#FFFBEB;border-left:4px solid #e8a04a;
                                      border-radius:0 6px 6px 0;margin-bottom:30px;">
                            <tr>
                                <td style="padding:14px 18px;font-size:13px;color:#744210;line-height:1.6;">
                                    ⚠️ <strong>Lưu ý:</strong> Link kích hoạt chỉ có hiệu lực trong <strong>5 phút</strong>
                                    kể từ khi nhận được email này. Vui lòng nhấn nút bên dưới ngay.
                                    Nếu link hết hạn, hãy liên hệ Admin để được cấp link mới.
                                </td>
                            </tr>
                        </table>

                        <!-- ---- CTA Button ---- -->
                        <div style="text-align:center;margin-bottom:20px;">
                            <a href="{$activationLink}"
                               style="display:inline-block;padding:15px 44px;
                                      background:linear-gradient(135deg,#1a1a2e,#0f3460);
                                      color:#ffffff;font-family:'Inter',Arial,sans-serif;
                                      font-size:15px;font-weight:600;text-decoration:none;
                                      border-radius:8px;letter-spacing:0.5px;">
                                🔓 &nbsp;Kích Hoạt Tài Khoản
                            </a>
                        </div>

                        <!-- Plain link -->
                        <p style="margin:0 0 4px;font-size:12px;color:#a0aec0;text-align:center;">
                            Hoặc truy cập link trực tiếp:
                        </p>
                        <p style="margin:0 0 30px;font-size:12px;text-align:center;word-break:break-all;">
                            <a href="{$activationLink}" style="color:#4299e1;text-decoration:underline;">{$activationLink}</a>
                        </p>

                        <!-- Steps -->
                        <p style="margin:0 0 8px;font-size:14px;font-weight:600;color:#2d3748;">
                            Sau khi kích hoạt thành công:
                        </p>
                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:28px;">
                            <tr>
                                <td style="padding:5px 0;font-size:14px;color:#4a5568;">
                                    &nbsp;&nbsp;① &nbsp;Bạn sẽ được yêu cầu đặt lại mật khẩu cá nhân (bắt buộc).
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:5px 0;font-size:14px;color:#4a5568;">
                                    &nbsp;&nbsp;② &nbsp;Đăng nhập bằng mật khẩu mới để bắt đầu làm việc.
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0;font-size:14px;color:#718096;">Trân trọng,</p>
                        <p style="margin:4px 0 0;font-size:14px;font-weight:700;color:#1a202c;">
                            Ban Quản Trị – Modern-Gent POS
                        </p>
                    </td>
                </tr>

                <!-- DIVIDER -->
                <tr>
                    <td style="padding:0 40px;">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td style="border-top:1px solid #E2E8F0;font-size:0;">&nbsp;</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td style="padding:24px 40px 28px;background-color:#F7F9FF;border-radius:0 0 12px 12px;">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td>
                                    <div style="font-family:'Inter',Arial,sans-serif;font-size:12px;font-weight:700;
                                                color:#2d3748;margin-bottom:10px;text-transform:uppercase;letter-spacing:1.5px;">
                                        &#9830; MODERN-GENT
                                    </div>
                                    <div style="font-size:12px;color:#718096;line-height:2.0;">
                                        &#128205; &nbsp;Trường Đại học Tôn Đức Thắng, TP. Hồ Chí Minh<br>
                                        &#128231; &nbsp;<a href="mailto:{$fromEmail}" style="color:#4299e1;text-decoration:none;">{$fromEmail}</a><br>
                                        &#127760; &nbsp;Hệ thống POS quản lý bán hàng thời trang nam
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-top:16px;">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td style="border-top:1px dashed #CBD5E0;padding-top:14px;">
                                                <p style="margin:0;font-size:11px;color:#a0aec0;
                                                           text-align:center;font-style:italic;">
                                                    Đây là email được gửi tự động từ hệ thống Modern-Gent POS.
                                                    Vui lòng không phản hồi lại email này.
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>
            <!-- END MAIN CONTAINER -->
        </td>
    </tr>
</table>
</center>
</body>
</html>
HTML;

        $mail->Body    = $body;
        $mail->AltBody = "Xin chào $fullname,\n\nTài khoản nhân viên của bạn đã được tạo trên hệ thống Modern-Gent POS.\n\nThông tin đăng nhập:\n- Username: $username\n- Mật khẩu tạm: $tempPassword\n\nVui lòng truy cập link sau để kích hoạt trong vòng 5 phút:\n$activationLink\n\nNếu link hết hạn, hãy liên hệ Admin để được cấp lại.\n\nTrân trọng,\nBan Quản Trị Modern-Gent POS";

        $mail->send();
        return ['success' => true, 'message' => 'Email đã được gửi thành công.'];
    } catch (Exception $e) {
        error_log("Mail error: " . $mail->ErrorInfo);
        return ['success' => false, 'message' => "Không thể gửi email. Lỗi Mailer: {$mail->ErrorInfo}"];
    }
}
?>
