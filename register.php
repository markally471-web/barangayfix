<?php
session_start();
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $address = trim($_POST['address']);

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Default role
    $role = "user";

    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM user_accounts WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
                alert('Email already exists. Please use another one or log in.');
                window.location.href = 'index.html';
              </script>";
        exit();
    }
    $check->close();

    // Insert new account
    $stmt = $conn->prepare("INSERT INTO user_accounts (fullname, email, password, address, role) 
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $email, $hashedPassword, $address, $role);

    if ($stmt->execute()) {
        // Optional: Store session info
        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;

        // Success message + countdown redirect
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Account Created</title>
            <style>
                body {
                    font-family: 'Segoe UI', Arial, sans-serif;
                    background: linear-gradient(135deg, #2563eb, #1e40af);
                    color: #fff;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .message-box {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 30px 40px;
                    border-radius: 15px;
                    text-align: center;
                    backdrop-filter: blur(10px);
                    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                    max-width: 400px;
                }
                h2 {
                    font-size: 22px;
                    margin-bottom: 10px;
                }
                p {
                    font-size: 16px;
                    margin: 5px 0;
                }
                .countdown {
                    font-weight: bold;
                    color: #ffda79;
                }
            </style>
        </head>
        <body>
            <div class='message-box'>
                <h2>✅ Account Created Successfully!</h2>
                <p>You can now log in to your account.</p>
                <p>Redirecting you in <span class='countdown' id='countdown'>3</span> seconds...</p>
            </div>

            <script>
                let counter = 3;
                const countdownElement = document.getElementById('countdown');
                const interval = setInterval(() => {
                    counter--;
                    countdownElement.textContent = counter;
                    if (counter === 0) {
                        clearInterval(interval);
                        window.location.href = 'test.html';
                    }
                }, 1000);
            </script>
        </body>
        </html>";
        exit();
    } else {
        echo "<script>alert('Error creating account: " . addslashes($stmt->error) . "');</script>";
    }

    $stmt->close();
}
$conn->close();
?>
