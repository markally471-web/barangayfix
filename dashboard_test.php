<?php
// dashboard_test.php
session_start();
// For testing convenience: set demo session values if missing.
// Remove or comment out these lines if you use real login.
if (!isset($_SESSION['role'])) $_SESSION['role'] = 'user';
if (!isset($_SESSION['fullname'])) $_SESSION['fullname'] = 'Demo User';

// If you want the real redirect rule re-enabled, uncomment:
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') { header("Location: login.php"); exit(); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Dashboard Test — Animated Dark Gradient</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%}
  body{font-family:'Poppins',sans-serif; color:#fff; transition:background .6s ease}
  /* default static dark */
  body { background: linear-gradient(135deg,#151521,#232634 40%,#1a1c24 100%); background-size: 400% 400%; }
  /* animated gradient (class added by JS) */
  body.animated {
    animation: darkGradient 12s ease infinite;
    background: linear-gradient(-45deg, #0f1b2b, #17243a, #1a2b3e, #11202a);
    background-size: 400% 400%;
  }
  @keyframes darkGradient {
    0%{background-position:0% 50%}
    25%{background-position:50% 50%}
    50%{background-position:100% 50%}
    75%{background-position:50% 50%}
    100%{background-position:0% 50%}
  }

  .navbar{display:flex;justify-content:space-between;align-items:center;padding:18px 28px;background:rgba(0,0,0,0.36);backdrop-filter:blur(6px)}
  .logo{font-weight:700;font-size:1.25rem}
  .nav-right{display:flex;gap:10px;align-items:center}
  .btn{background:#5865f2;padding:9px 14px;border-radius:8px;color:#fff;border:0;cursor:pointer;font-weight:600}
  .btn:hover{transform:translateY(-3px);background:#4752c4}
  .logout{background:#e26666}
  .container{max-width:1100px;margin:36px auto;padding:0 18px}
  .welcome{text-align:center;padding:24px}
  .welcome h1{font-size:1.8rem}
  .welcome span{color:#7fd2ff;font-weight:600}
  .cards{display:flex;flex-wrap:wrap;gap:22px;justify-content:center;padding:18px}
  .card{width:300px;background:rgba(30,34,41,.85);border-radius:14px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,.45);transition:transform .3s,background .3s}
  .card:hover{transform:translateY(-6px);background:rgba(45,48,57,.95)}
  .card h2{margin-bottom:10px}
  .card p{color:#cbd7ee;margin-bottom:14px}
  .action-btn{display:inline-block;background:#5865f2;padding:10px 14px;border-radius:8px;color:#fff;text-decoration:none;font-weight:600}
  .action-btn:hover{background:#4752c4}
  /* small toggle indicator */
  .indicator{font-size:0.85rem;padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.04);margin-left:8px;color:#ddd}
  @media (max-width:720px){ .cards{flex-direction:column;align-items:center} .navbar{padding:12px} }
</style>
</head>
<body>
<header class="navbar">
  <div class="logo">BaranggayFix</div>
  <div class="nav-right">
    <button id="toggleBtn" class="btn">Enable Animation <span id="ind" class="indicator">OFF</span></button>
    <a href="profile.php" class="btn">👤 Profile</a>
    <a href="logout.php" class="btn logout">🚪 Logout</a>
  </div>
</header>

<main class="container">
  <section class="welcome">
    <h1>Welcome, <span><?php echo htmlspecialchars($_SESSION['fullname']); ?></span> 👋</h1>
    <p style="opacity:.9;margin-top:8px">Click the button to toggle the animated dark gradient. The animation is smooth and subtle.</p>
  </section>

  <section class="cards" role="region" aria-label="dashboard cards">
    <div class="card">
      <h2>📢 Submit a Report</h2>
      <p>Report streetlights, garbage, or safety concerns.</p>
      <a href="create_report.php" class="action-btn">Create Report</a>
    </div>

    <div class="card">
      <h2>📑 My Reports</h2>
      <p>View and track the status of your submitted reports.</p>
      <a href="view_reports.php" class="action-btn">View Reports</a>
    </div>

    <div class="card">
      <h2>ℹ️ Baranggay Info</h2>
      <p>Announcements, schedules, and helpful contacts.</p>
      <a href="baranggay_info.php" class="action-btn">View Info</a>
    </div>
  </section>
</main>

<script>
(function(){
  const body = document.body;
  const btn = document.getElementById('toggleBtn');
  const ind = document.getElementById('ind');

  // restore preference
  const pref = localStorage.getItem('bf_anim');
  if (pref === '1') { body.classList.add('animated'); ind.textContent = 'ON'; btn.textContent = 'Disable Animation '; btn.appendChild(ind); }

  btn.addEventListener('click', function(){
    const isOn = body.classList.toggle('animated');
    if (isOn) {
      ind.textContent = 'ON';
      btn.textContent = 'Disable Animation ';
      btn.appendChild(ind);
      localStorage.setItem('bf_anim','1');
    } else {
      ind.textContent = 'OFF';
      btn.textContent = 'Enable Animation ';
      btn.appendChild(ind);
      localStorage.setItem('bf_anim','0');
    }
    console.log('animation toggled:', isOn);
  });

  console.log('animation script loaded. animated:', body.classList.contains('animated'));
})();
</script>
</body>
</html>
