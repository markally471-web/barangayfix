<?php
// forgot_password.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // make sure PHPMailer is installed via composer

$conn = mysqli_connect("localhost", "root", "", "registration");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "SELECT * FROM user_accounts WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $code = rand(100000, 999999); // 6-digit code
        mysqli_query($conn, "UPDATE user_accounts SET reset_code='$code' WHERE email='$email'");

        // Send email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Gmail SMTP
            $mail->SMTPAuth = true;
            $mail->Username = 'your_email@gmail.com'; // your Gmail
            $mail->Password = 'your_app_password'; // app password from Google
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('your_email@gmail.com', 'BarangayFix Support');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Code';
            $mail->Body = "<p>Your password reset code is <b>$code</b>.</p>";

            $mail->send();
            echo "<script>alert('Reset code sent to your email.'); window.location='reset_password.php';</script>";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('No account found with that email.'); window.location='forgot_password.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
</head>
<body>
<h2>Forgot Password</h2>
<form method="POST">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
    <button type="submit">Send Reset Code</button>
</form>
</body>
</html>
