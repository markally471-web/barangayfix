<?php
session_start();
require 'db.php';

// ✅ Ensure only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// ✅ Fetch current admin details
$stmt = $conn->prepare("SELECT fullname, email, profile_picture FROM user_accounts WHERE user_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// ✅ Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    // Handle profile picture upload
    $profile_picture = $admin['profile_picture']; // Keep old one by default
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "uploads/profile_pictures/";
        $filename = time() . "_" . basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture = $target_file;
        }
    }

    $update = $conn->prepare("UPDATE user_accounts SET fullname=?, email=?, profile_picture=? WHERE user_id=?");
    $update->bind_param("sssi", $fullname, $email, $profile_picture, $admin_id);
    $update->execute();

    echo "<script>alert('Profile updated successfully!'); window.location.href='admin_profile.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Admin Profile — BarangayFix</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #0d1b2a, #1b263b, #0f3460);
      color: #fff;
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
      font-size: 0.9rem;
    }
    header nav a.logout {
      background: #e74c3c;
    }
    main {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 90vh;
    }
    .edit-card {
      background: #1e293b;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      text-align: center;
      max-width: 500px;
      width: 100%;
    }
    h2 {
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    input[type="text"], input[type="email"] {
      width: 80%;
      padding: 10px;
      border: none;
      border-radius: 6px;
      margin: 10px 0;
      font-size: 1rem;
    }
    input[type="file"] {
      margin: 10px 0;
      color: #ccc;
    }
    .preview {
      margin: 15px 0;
    }
    .preview img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 3px solid #1a61ad;
      object-fit: cover;
    }
    button {
      background: #1a61ad;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.2s;
    }
    button:hover {
      background: #14508d;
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

  <main>
    <section class="edit-card">
      <h2>Edit Profile</h2>

      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="fullname" value="<?= htmlspecialchars($admin['fullname']); ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']); ?>" required>

        <label for="profile_picture">Profile Picture:</label>
        <input type="file" name="profile_picture" id="profile_picture" accept="image/*">

        <div class="preview">
          <img id="previewImage" 
               src="<?= htmlspecialchars($admin['profile_picture'] ?? 'default_avatar.png'); ?>" 
               alt="Preview">
        </div>

        <button type="submit"> Save Changes</button>
      </form>
    </section>
  </main>

  <script>
    // 🖼️ Live image preview
    const fileInput = document.getElementById('profile_picture');
    const previewImage = document.getElementById('previewImage');

    fileInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        previewImage.src = URL.createObjectURL(file);
      }
    });
  </script>

</body>
</html>
