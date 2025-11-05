<?php
session_start();
require 'db.php';

// ✅ Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// ✅ Fetch admin info
$stmt = $conn->prepare("SELECT fullname, email, profile_picture, role FROM user_accounts WHERE user_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// ✅ Determine correct image path
$default_image = "assets/default_avatar.png"; // <-- create this file if you don’t have one
$profile_picture = !empty($admin['profile_picture']) && file_exists($admin['profile_picture'])
    ? $admin['profile_picture']
    : $default_image;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile — BarangayFix</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0d1b2a, #1b263b, #0f3460);
      color: #fff;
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
      font-size: 0.9rem;
    }
    header nav a.logout {
      background: #e74c3c;
    }

    .profile-card {
      max-width: 480px;
      background: #1e293b;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      margin: 100px auto;
      text-align: center;
    }

    .profile-card img {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      border: 3px solid #1a61ad;
      object-fit: cover;
      margin-bottom: 15px;
    }

    h2 {
      margin: 10px 0 5px 0;
      font-size: 1.5rem;
    }

    p.role {
      color: #ccc;
      font-size: 0.95rem;
      margin-bottom: 20px;
    }

    .info {
      text-align: left;
      margin-top: 20px;
    }

    .info p {
      margin: 6px 0;
      font-size: 0.95rem;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      color: #fff;
      cursor: pointer;
      margin-top: 20px;
    }

    .edit-btn {
      background: #1a61ad;
    }
    .edit-btn:hover {
      background: #14508d;
    }

    .change-pass-btn {
      background: #f1c40f;
      color: #111;
    }
    .change-pass-btn:hover {
      background: #d4ac0d;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">BarangayFix — Admin Panel</div>
  <nav>
    <a href="admin_dashboard.php">📋 Dashboard</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
  </nav>
</header>

<div class="profile-card">
  <img src="<?= htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
  <h2><?= htmlspecialchars($admin['fullname']); ?></h2>
  <p class="role"><?= htmlspecialchars(ucfirst($admin['role'])); ?></p>

  <div class="info">
    <p><strong>Email:</strong> <?= htmlspecialchars($admin['email']); ?></p>
    <p><strong>Member Since:</strong> January 2024</p>
  </div>

  <a href="admin_edit_profile.php" class="btn edit-btn">✏️ Edit Profile</a>
  <a href="admin_change_password.php" class="btn change-pass-btn">🔒 Change Password</a>
</div>

</body>
</html>
