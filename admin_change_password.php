<?php
session_start();
require 'db.php';

// ✅ Restrict to admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Fetch current password from DB
    $stmt = $conn->prepare("SELECT password FROM user_accounts WHERE user_id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($db_password);
    $stmt->fetch();
    $stmt->close();

    // ✅ Compare current password
    if (!password_verify($current_password, $db_password)) {
        $message = "❌ Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $message = "⚠️ New passwords do not match.";
    } else {
        // ✅ Hash and update new password
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE user_accounts SET password = ? WHERE user_id = ?");
        $update->bind_param("si", $hashed, $admin_id);
        $update->execute();

        $message = "✅ Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password — BarangayFix</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0d1b2a, #1b263b, #0f3460);
    color: white;
    margin: 0;
  }
  header {
    background: #111;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  header .logo {
    font-size: 1.4rem;
    font-weight: 700;
  }
  header nav a {
    margin-left: 15px;
    padding: 8px 15px;
    background: #1a61ad;
    color: white;
    border-radius: 6px;
    text-decoration: none;
  }
  header nav a.logout {
    background: #e74c3c;
  }

  .change-card {
    max-width: 480px;
    background: #1e293b;
    margin: 100px auto;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    text-align: center;
  }
  input[type="password"] {
    width: 80%;
    margin: 10px 0;
    padding: 10px;
    border-radius: 6px;
    border: none;
    font-size: 1rem;
  }
  button {
    background: #1a61ad;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
  }
  button:hover {
    background: #14508d;
  }
  .message {
    margin-top: 15px;
    font-weight: 600;
  }
</style>
</head>
<body>

<header>
  <div class="logo">BarangayFix — Admin Panel</div>
  <nav>
    <a href="admin_dashboard.php">📋 Dashboard</a>
    <a href="admin_profile.php">👤 Profile</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
  </nav>
</header>

<section class="change-card">
  <h2>Change Password</h2>

  <form method="POST">
    <input type="password" name="current_password" placeholder="Current Password" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
    <button type="submit">🔒 Update Password</button>
  </form>

  <?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>
</section>

</body>
</html>
