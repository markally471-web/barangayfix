<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BaranggayFix Dashboard</title>
  <link rel="stylesheet" href="dashboard.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="logo"> <b>BaranggayFix </b></div>
    <nav>
      <a href="profile.php" class="btn">👤 Profile</a>
      <a href="logout.php" class="btn logout">🚪 Logout</a>
    </nav>
  </header>

  
  <section class="welcome">
    <h1> Welcome to your dashboard, <span><?php echo htmlspecialchars($_SESSION['fullname']); ?> 👋</span>
</h1>
  </section>

  
  <section class="cards">
    <div class="card">
      <h2>📢 Submit a Report</h2>
      <p>Report issues in your baranggay such as streetlights, garbage, or safety concerns.</p>
      <a href="create_report.php" class="action-btn">Create Report</a>
    </div>

    <div class="card">
      <h2>📑 My Reports</h2>
      <p>View and track the status of your submitted complaints and requests.</p>
      <a href="view_reports.php" class="action-btn">View Reports</a>
    </div>

    <div class="card">
      <h2>ℹ️ Baranggay Info</h2>
      <p>Check baranggay announcements, schedules, and helpful contacts.</p>
      <a href="baranggay_info.php" class="action-btn">View Info</a>
    </div>
  </section>
</body>
</html>