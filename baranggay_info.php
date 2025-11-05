<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barangay Information</title>
  <link rel="stylesheet" href="dashboard.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
    <h1>📢 Barangay Information</h1>
    <p>Welcome, <span><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>! Here are the latest updates and resources from your barangay.</p>
  </section>

  <section class="cards">
    <div class="card">
      <h2>📅 Announcements</h2>
      <p>


      
      </p>
    </div>

    <div class="card">
      <h2>📌 Baranggay Contacts</h2>
      <p>
        - Barangay Hall: (02) 123-4567 <br>
        - Phone No: 09624658755 Or<br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        09273704851<br>
        - Telephone No: (02) 87-334-&nbsp;&nbsp;&nbsp;558 Or (02) 87-353-663
      </p>
    </div>

    <div class="card">
      <h2>🕒 Office Hours <br> (on site) </h2>
      <p>
-Sunday	Open 24 hours <br>
-Monday	Open 24 hours <br>
-Tuesday	Open 24 hours <br>
-Wednesday	Open 24 hours <br>
-Thursday	Open 24 hours <br> 
-Friday	    Open 24 hours <br>
-Saturday	Open 24 hours 
</p>
    </div>
  </section>
</body>
</html>
