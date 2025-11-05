<?php
session_start();

// Redirect to login if no session
if (!isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// DB connect
$conn = new mysqli("localhost", "root", "", "registration");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Determine user_id
if (!empty($_SESSION['user_id'])) {
    $user_id = (int) $_SESSION['user_id'];
} else {
    $username = $_SESSION['username'];
    $stmt = $conn->prepare("SELECT user_id FROM user_accounts WHERE username = ? LIMIT 1");
    if (!$stmt) {
        die("Prepare failed (user lookup): " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($user_id);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("User not found for username: " . htmlspecialchars($username));
    }
    $stmt->close();
}

// Fetch reports (now includes admin_note)
$query = "SELECT id, title, category, details, attachment, created_at, status, admin_note 
          FROM reports 
          WHERE user_id = ? 
          ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed (reports): " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();

$reports = [];
if (method_exists($stmt, 'get_result')) {
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $reports[] = $row;
    }
} else {
    $stmt->bind_result($id, $title, $category, $details, $attachment, $created_at, $status, $admin_note);
    while ($stmt->fetch()) {
        $reports[] = [
            'id' => $id,
            'title' => $title,
            'category' => $category,
            'details' => $details,
            'attachment' => $attachment,
            'created_at' => $created_at,
            'status' => $status,
            'admin_note' => $admin_note
        ];
    }
}
$stmt->close();
$conn->close();

function status_color($s) {
    $s_l = strtolower((string)$s);
    if ($s_l === 'pending') return '#e67e22';
    if ($s_l === 'resolved') return '#27ae60';
    return '#2980b9';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Reports - BarangayFix</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="dashboard.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    .cards {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
    }

    .cards .card {
      width: 100%;
      max-width: 100%;
    }

    .table-wrap {
      width: 100%;
      overflow-x: auto;
    }

    table.report-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.95rem;
    }

    table.report-table th, table.report-table td {
      padding: 10px;
      vertical-align: top;
      text-align: left;
    }

    table.report-table thead th {
      background: #1a61ad;
      color: #fff;
      border-radius: 4px;
    }

    table.report-table tbody tr {
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    table.report-table a {
      color: #1a61ad;
      text-decoration: none;
    }

    /* Admin Note box style */
    .note-box {
      margin-top: 6px;
      background: rgba(255, 255, 255, 0.07);
      padding: 10px;
      border-radius: 8px;
      color: #e2e8f0;
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .note-label {
      font-weight: 600;
      color: #60a5fa;
      font-size: 0.85rem;
      display: block;
      margin-bottom: 4px;
    }

    i.no-note {
      color: #94a3b8;
      font-style: italic;
    }

    /* 🔍 Search bar style */
    .search-container {
      text-align: right;
      margin-bottom: 15px;
    }
    #searchInput {
      padding: 8px 12px;
      border-radius: 6px;
      border: none;
      outline: none;
      font-size: 0.9rem;
      width: 250px;
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff;
    }
    #searchInput::placeholder {
      color: #ccc;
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

  <section class="welcome">
    <h1>📋 My Reports</h1>
    <p>Here are the reports you have submitted, 
      <span><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'User'); ?></span>.
    </p>
  </section>

  <section class="cards">
    <div class="card">

      <!-- 🔍 Search bar -->
      <div class="search-container">
        <input type="text" id="searchInput" placeholder="Search reports...">
      </div>

      <?php if (!empty($reports)): ?>
        <div class="table-wrap">
          <table class="report-table" role="table" id="reportsTable">
            <thead>
              <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Details</th>
                <th>Attachment</th>
                <th>Date</th>
                <th>Status</th>
                <th>Admin Note</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($reports as $r): 
                $created = $r['created_at'] ? date('M d, Y H:i', strtotime($r['created_at'])) : '-';
                $attach = $r['attachment'] ? htmlspecialchars($r['attachment']) : '';
                $statusColor = status_color($r['status'] ?? '');
              ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['title']); ?></td>
                  <td><?php echo htmlspecialchars($r['category']); ?></td>
                  <td style="max-width:600px; white-space:pre-wrap;"><?php echo nl2br(htmlspecialchars($r['details'])); ?></td>
                  <td><?php if ($attach): ?><a href="<?php echo $attach; ?>" target="_blank" rel="noopener">View</a><?php else: ?>None<?php endif; ?></td>
                  <td><?php echo htmlspecialchars($created); ?></td>
                  <td style="font-weight:600; color:<?php echo $statusColor; ?>;"><?php echo htmlspecialchars($r['status'] ?? 'Pending'); ?></td>
                  <td>
                    <?php if (!empty($r['admin_note'])): ?>
                      <div class="note-box">
                        <span class="note-label">Admin Note:</span>
                        <?php echo nl2br(htmlspecialchars($r['admin_note'])); ?>
                      </div>
                    <?php else: ?>
                      <i class="no-note">No note yet</i>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p>No reports submitted yet.</p>
      <?php endif; ?>
    </div>
  </section>

  <script>
    // 🔍 Real-time search
    document.getElementById("searchInput").addEventListener("keyup", function() {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll("#reportsTable tbody tr");

      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
  </script>
</body>
</html>
