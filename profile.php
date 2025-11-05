<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: test.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT fullname, email, address FROM user_accounts WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile - BarangayFix</title>
<link rel="stylesheet" href="dashboard.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  body {
    background-color: #1e1e2f;
    color: #f0f0f0;
  }

  .profile-card {
      background: #2a2a40;
      border-radius: 12px;
      padding: 2rem;
      max-width: 700px;
      margin: 2rem auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.5);
  }

  .profile-card h1 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #f9f9f9;
  }

  .profile-item {
      display: flex;
      justify-content: space-between;
      padding: 12px 16px;
      margin-bottom: 10px;
      border: 1px solid #444;
      border-radius: 8px;
      background: #333353;
  }

  .profile-label {
      font-weight: 600;
      color: #a0a0ff;
  }

  .btn-back {
      display: inline-block;
      margin: 1.5rem auto 0;
      padding: 10px 20px;
      background: #4a63eb;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      text-align: center;
      display: block;
      width: fit-content;
      transition: 0.3s;
  }

  .btn-back:hover {
      background: #2d3ecf;
  }

  .navbar {
    background: #2a2a40;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .navbar .logo {
    color: #fff;
    font-weight: 700;
    font-size: 1.5rem;
  }

  .navbar .btn {
    background: #4a63eb;
    color: #fff;
    padding: 0.6rem 1.2rem;
    margin-left: 0.5rem;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
  }

  .navbar .btn:hover {
    background: #2d3ecf;
  }

  .welcome h1 {
    color: #f0f0f0;
  }

  .welcome p {
    color: #d0d0d0;
  }
</style>
</head>
<body>

<!-- Navbar -->
<header class="navbar">
  <div class="logo">BarangayFix</div>
  <nav>
    <a href="dashboard.php" class="btn">⬅ Dashboard</a>
    <a href="profile.php" class="btn">👤 Profile</a>
    <a href="logout.php" class="btn logout">🚪 Logout</a>
  </nav>
</header>

<!-- Page Content -->
<section class="welcome">
  <h1>👤 My Profile</h1>
  <p>Welcome, <span><?php echo htmlspecialchars($user['fullname']); ?></span>! Here is your account information.</p>
</section>

<section class="cards">
  <div class="profile-card">
    <div class="profile-item">
      <span class="profile-label">Full Name:</span>
      <span><?php echo htmlspecialchars($user['fullname']); ?></span>
    </div>
    <div class="profile-item">
      <span class="profile-label">Email:</span>
      <span><?php echo htmlspecialchars($user['email']); ?></span>
    </div>
    <div class="profile-item">
      <span class="profile-label">Address:</span>
      <span><?php echo htmlspecialchars($user['address']); ?></span>
    </div>
    <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>
  </div>
</section>

</body>
</html>
