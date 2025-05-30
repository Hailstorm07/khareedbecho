<?php
/**
 * Mail Service Functions for Khareed Becho
 */

/**
 * Sends a password reset email to the user
 * 
 * @param string $toEmail The recipient's email address
 * @param string $resetLink The password reset link
 * @return bool Returns true if the email was sent successfully, false otherwise
 */
function sendPasswordResetEmail($toEmail, $resetLink) {
    // Get site info
    $siteName = 'Khareed Becho';
    $siteEmail = 'noreply@khareedbecho.com';
    
    // Email subject
    $subject = 'Password Reset Request - ' . $siteName;
    
    // HTML email content
    $message = '
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #4A6FFF; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f8f9fa; }
            .button { display: inline-block; padding: 10px 20px; background-color: #4A6FFF; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .footer { font-size: 12px; color: #666; text-align: center; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>' . $siteName . ' - Password Reset</h2>
            </div>
            <div class="content">
                <p>Hello,</p>
                <p>We received a request to reset the password for your account. If you didn\'t make this request, you can ignore this email.</p>
                <p>To reset your password, click the button below:</p>
                <p style="text-align: center;">
                    <a href="' . $resetLink . '" class="button">Reset Your Password</a>
                </p>
                <p>Or copy and paste the following link in your browser:</p>
                <p>' . $resetLink . '</p>
                <p>This link will expire in 1 hour for security reasons.</p>
                <p>Thank you,<br>The ' . $siteName . ' Team</p>
            </div>
            <div class="footer">
                <p>This is an automated email, please do not reply. If you need assistance, please contact support.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    // Set email headers
    $headers = array(
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: ' . $siteName . ' <' . $siteEmail . '>',
        'Reply-To: ' . $siteEmail,
        'X-Mailer: PHP/' . phpversion()
    );
    
    // For local development/testing, you can use this to simulate email sending
    if ($_SERVER['SERVER_NAME'] === 'localhost') {
        // Log the email instead of sending it
        error_log("Password reset email to: $toEmail\nSubject: $subject\nLink: $resetLink");
        return true;
    }
    
    // Send the email
    return mail($toEmail, $subject, $message, implode("\r\n", $headers));
}
?> 