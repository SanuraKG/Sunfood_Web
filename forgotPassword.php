<?php

include "connection.php";

include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_GET["e"])) {
    $email = $_GET["e"];

    $frs = Database::search("SELECT * FROM `user` WHERE `email` = '" . $email . "'");
    $nr = $frs->num_rows;

    if ($nr == 1) {
        $code = uniqid();
        $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        $code = "SUNFOOD" . $randomNumber;

        Database::iud("UPDATE `user` SET `verify_code`='" . $code . "' WHERE `email`='" . $email . "'");






        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info.skgthegreat@gmail.com';
        $mail->Password = 'xuobgfkdwhxkxoda';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom('info.skgthegreat@gmail.com', 'Reset Password');
        $mail->addReplyTo('info.skgthegreat@gmail.com', 'Reset Password');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'eShop Forgot password Verification Code';
        $bodyContent = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .email-containeer {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .email-header {
             background: #4B9CD3;
            padding: 40px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 600;
            margin: 0;
        }
        .code-boxxx {
            background: #4B9CD3;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        .code-box h1 {
            color: #ffffff;
            font-size: 36px;
            letter-spacing: 8px;
            font-weight: 700;
            margin: 0;
        }
        .warning-box {
            background-color: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
        }
        .warning-box p {
            color: #856404;
            margin: 0;
            font-size: 14px;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <div class="email-containeer">
        
        <div class="email-header">
            <i class="bi bi-shield-lock" style="font-size: 48px; color: #ffffff;"></i>
            <h1 class="mt-3">Password Reset Request</h1>
        </div>
        
        
        <div class="p-4">
            <h2 class="mb-4" style="color: #F1EFF0; font-size: 24px;">Hello!</h2>
            
            <p class="mb-3" style="color: #666666; font-size: 16px; line-height: 1.8;">
                We received a request to reset your password for your <strong>SUN FOODS</strong> account.
            </p>
            
            <p class="mb-4" style="color: #666666; font-size: 16px; line-height: 1.8;">
                Use the verification code below to complete your password reset:
            </p>
            
            <!-- Verification Code -->
            <div class="code-boxxx">
                <h1>' . $code . '</h1>
            </div>
            
            <div class="alert alert-info mb-4" role="alert">
                <i class="bi bi-clock-history me-2"></i>
                <strong>Note:</strong> This code will expire in <strong>10 minutes</strong> for security reasons.
            </div>
            
            <p class="mb-4" style="color: #666666; font-size: 15px; line-height: 1.8;">
                If you didn\'t request a password reset, please ignore this email or contact our support team if you have concerns.
            </p>
            
            <!-- Security Warning -->
            <div class="warning-box">
                <p>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Security Tip:</strong> Never share this code with anyone. SUN FOODS will never ask for your verification code.
                </p>
            </div>
            
            
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <p class="mb-2" style="color: #999999; font-size: 14px;">
                Thank you for choosing <strong>SUN FOODS</strong>
            </p>
            <p class="mb-2" style="color: #999999; font-size: 12px;">
                © 2025 SUN FOODS. All rights reserved.
            </p>
            <p class="mb-0" style="color: #999999; font-size: 12px;">
                <i class="bi bi-geo-alt-fill me-1"></i>
                Suriya Paluwa State, Kadawatha
            </p>
            <div class="mt-3">
                <a href="mailto:stsunfoods@gmail.com" class="text-decoration-none me-3" style="color: #667eea;">
                    <i class="bi bi-envelope-fill"></i> stsunfoods@gmail.com
                </a>
                <a href="tel:+94077113859" class="text-decoration-none" style="color: #667eea;">
                    <i class="bi bi-telephone-fill"></i> +94 077 113 8595
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
';
        $mail->Body    = $bodyContent;

        if (!$mail->send()) {
            echo 'Verification code sending failed.';
        } else {
            echo 'Success';
        }
    } else {
        echo ("Invalid Email Address.");
    }
} else {
    echo ("Please enter your Email Address in Email Field.");
}
