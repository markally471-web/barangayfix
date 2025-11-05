<?php
$conn = mysqli_connect("localhost", "root", "", "registration");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM user_accounts WHERE email='$email' AND reset_code='$code'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE user_accounts SET password='$new_password', reset_code=NULL WHERE email='$email'");
        echo "<script>alert('Password successfully updated! You can now log in.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Invalid code or email.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
</head>
<body>
<h2>Reset Password</h2>
<form method="POST">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Reset Code</label><br>
    <input type="text" name="code" required><br><br>

    <label>New Password</label><br>
    <input type="password" name="new_password" required><br><br>

    <button type="submit">Reset Password</button>
</form>
</body>
</html>
