<?php
// dashboard_live.php
session_start();

// For convenience while testing locally: if session values don't exist, set demo values.
// Remove or keep depending on your environment.
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'user';      // change to 'admin' if you want admin view
}
if (!isset($_SESSION['fullname'])) {
    $_SESSION['fullname'] = 'Demo User';
}

// Optional: If you want the real redirect behavior, uncomment this block:
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
//     header("Location: login.php");
//     exit();
// }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>BaranggayFix — Dashboard (live theme)</title>

<!-- Inline CSS so this single file works without external CSS -->
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

  *{box-sizing:border-box;margin:0;padding:0;font-family:"Poppins",sans-serif}
  html,body{height:100%}

  /* Default static dark background */
  body {
    background: linear-gradient(135deg,#1e1f29,#2c2f48,#202225);
    color:#fff;
    min-height:100vh;
    transition:background .8s ease;
  }

  /* Animated background when the .animated-bg class is present */
  body.animated-bg {
    background: linear-gradient(-45deg,#1b2b40,#2b3b5a,#2a2f3a,#13202b);
    background-size:400% 400%;
    animation:gradientShift 12s ease infinite;
  }
  @keyframes gradientShift{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
  }

  /* page chrome */
  .navbar{
    display:flex;justify-content:space-between;align-items:center;padding:18px 28px;
    background:rgba(0,0,0,.45);backdrop-filter:blur(8px);border-bottom:1px solid rgba(255,255,255,.06)
  }
  .logo{font-weight:700;font-size:1.3rem}
  .nav-right{display:flex;align-items:center;gap:10px}

  .btn{
    background:#5865f2;border:none;padding:9px 14px;border-radius:8px;color:#fff;font-weight:600;cursor:pointer;
    transition:all .25s ease;display:inline-flex;align-items:center;gap:8px;
  }
  .btn:hover{transform:translateY(-3px);background:#4752c4}
  .logout{background:#e26666}
  .logout:hover{background:#cc3d3d}

  .container{max-width:1100px;margin:40px auto;padding:0 20px}

  .welcome{text-align:center;padding:28px 10px}
  .welcome h1{font-size:2rem;margin-bottom:6px}
  .welcome span{color:#00b0f4;font-weight:600}

  .cards{display:flex;flex-wrap:wrap;gap:24px;justify-content:center;padding:18px}
  .card{
    width:300px;background:rgba(47,49,54,.9);border-radius:16px;padding:20px;box-shadow:0 8px 20px rgba(0,0,0,.45);
    transition:transform .35s ease,background .35s ease;backdrop-filter:blur(8px);
  }
  .card:hover{transform:translateY(-8px) scale(1.03);background:rgba(58,61,69,.98)}
  .card h2{font-size:1.25rem;margin-bottom:10px}
  .card p{color:#cdd3f0;margin-bottom:16px}
  .action-btn{display:inline-block;background:#5865f2;padding:10px 16px;border-radius:8px;color:#fff;text-decoration:none;font-weight:600}
  .action-btn:hover{background:#4752c4}

  /* small helper for status */
  .toggle-indicator{font-size:.9rem;color:#ddd;margin-left:8px;padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.04)}

  /* responsive */
  @media (max-width:720px){
    .cards{flex-direction:column;align-items:center}
    .navbar{padding:12px}
  }
</style>
</head>
<body>

<header class="navbar">
  <div class="logo">BaranggayFix</div>
  <div class="nav-right">
    <button id="themeToggle" class="btn">🌈 Animate BG <span id="indicator" class="toggle-indicator">OFF</span></button>
    <a href="profile.php" class="btn">👤 Profile</a>
    <a href="logout.php" class="btn logout">🚪 Logout</a>
  </div>
</header>

<main class="container">
  <section class="welcome">
    <h1>Welcome to your dashboard, <span><?php echo htmlspecialchars($_SESSION['fullname']); ?> 👋</span></h1>
    <p style="opacity:.85;margin-top:8px">Toggle the animated dark gradient using the button on the top-right.</p>
  </section>

  <section class="cards" role="region" aria-label="dashboard cards">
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
</main>

<!-- Inline JS to toggle the animated background class and update indicator -->
<script>
(function(){
  const body = document.body;
  const toggle = document.getElementById('themeToggle');
  const indicator = document.getElementById('indicator');

  // Load previous preference from localStorage if set
  const stored = localStorage.getItem('bf_animated_bg');
  if (stored === '1') {
    body.classList.add('animated-bg');
    indicator.textContent = 'ON';
  }

  toggle.addEventListener('click', () => {
    const isAnimated = body.classList.toggle('animated-bg');
    indicator.textContent = isAnimated ? 'ON' : 'OFF';

    // store preference
    localStorage.setItem('bf_animated_bg', isAnimated ? '1' : '0');
  });

  // Debug: show console message to ensure script runs
  console.log('Dashboard live script loaded. animated-bg:', body.classList.contains('animated-bg'));
})();
</script>
</body>
</html>
