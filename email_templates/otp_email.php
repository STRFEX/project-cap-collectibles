<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f8f9fa; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0d6efd; padding-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #0d6efd; text-decoration: none; }
        .otp-box { background-color: #e7f1ff; border: 2px dashed #0d6efd; border-radius: 8px; padding: 20px; text-align: center; margin: 30px 0; }
        .otp-code { font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #0d6efd; }
        .footer { font-size: 12px; color: #6c757d; text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="<?php echo SITE_URL; ?>" class="logo">Collectibles Shop</a>
        </div>
        
        <p>Hello <?php echo htmlspecialchars($userName); ?>,</p>
        
        <p>We received a request to reset the password for your account. Please use the following One-Time Password (OTP) to complete the process:</p>
        
        <div class="otp-box">
            <div class="otp-code"><?php echo htmlspecialchars($otpCode, ENT_QUOTES, 'UTF-8'); ?></div>
            <small style="display: block; margin-top: 10px;">Valid for <?php echo OTP_EXPIRY_MINUTES; ?> minutes</small>
        </div>
        
        <p>If you did not request this password reset, please ignore this email. Your account remains secure.</p>
        
        <p>Do not share this code with anyone.</p>
        
        <div class="footer">
            &copy; <?php echo date('Y'); ?> Collectibles Shop. All rights reserved.
        </div>
    </div>
</body>
</html>
