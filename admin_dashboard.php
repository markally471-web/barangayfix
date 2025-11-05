<?php
session_start();

// Only allow admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Database connect
$conn = new mysqli("localhost", "root", "", "registration");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Handle status and note update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'], $_POST['status'])) {
    $report_id = (int) $_POST['report_id'];
    $status = $_POST['status'];
    $note = isset($_POST['admin_note']) ? trim($_POST['admin_note']) : '';

    $stmt = $conn->prepare("UPDATE reports SET status = ?, admin_note = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $note, $report_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all reports
$query = "SELECT r.id, r.title, r.category, r.details, r.attachment, r.created_at, r.status, r.admin_note, u.fullname 
          FROM reports r 
          JOIN user_accounts u ON r.user_id = u.user_id 
          ORDER BY r.created_at DESC";
$res = $conn->query($query);
$reports = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - BarangayFix</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: linear-gradient(to bottom right, #0d1b2a, #1b263b, #0f3460);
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
    section {
      padding: 30px;
    }
    h1 {
      font-size: 1.8rem;
      margin-bottom: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #1e293b;
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 12px;
      text-align: left;
      vertical-align: middle;
    }
    thead {
      background: #1a61ad;
      color: #fff;
    }
    tbody tr:nth-child(even) {
      background: #243447;
    }
    .status-pending { color: #e67e22; font-weight: bold; }
    .status-resolved { color: #2ecc71; font-weight: bold; }
    .status-inprogress { color: #f1c40f; font-weight: bold; }
    form select, form button, form textarea {
      width: 100%;
      margin-top: 5px;
      padding: 6px;
      border: none;
      border-radius: 5px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.9rem;
    }
    form textarea {
      resize: vertical;
      min-height: 60px;
      background: #2c3e50;
      color: #fff;
    }
    form button {
      background: #1a61ad;
      color: white;
      cursor: pointer;
      margin-top: 5px;
    }
    form button:hover {
      background: #14508d;
    }
    .attachment-thumb {
      width: 100px;
      height: 80px;
      object-fit: cover;
      border-radius: 5px;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .attachment-thumb:hover {
      transform: scale(1.5);
      box-shadow: 0 0 10px rgba(255,255,255,0.4);
    }
    .note-label {
      font-size: 0.85rem;
      font-weight: 600;
      color: #a5b4fc;
      margin-top: 5px;
      display: block;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">BarangayFix — Admin Panel</div>
    <nav>
      <a href="admin_profile.php" class="profile">👤 Admin Profile</a>
      <a href="logout.php" class="logout">🚪 Logout</a>
    </nav>
  </header>

  <section>
    <h1>📋 All Submitted Reports</h1>
    <table>
      <thead>
        <tr>
          <th>Reporter</th>
          <th>Title</th>
          <th>Category</th>
          <th>Details</th>
          <th>Attachment</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reports as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['fullname']); ?></td>
            <td><?= htmlspecialchars($r['title']); ?></td>
            <td><?= htmlspecialchars($r['category']); ?></td>
            <td style="max-width:250px; white-space:pre-wrap;"><?= nl2br(htmlspecialchars($r['details'])); ?></td>
            <td>
              <?php if (!empty($r['attachment'])): ?>
                <a href="<?= htmlspecialchars($r['attachment']); ?>" target="_blank">
                  <img src="<?= htmlspecialchars($r['attachment']); ?>" alt="Attachment" class="attachment-thumb">
                </a>
              <?php else: ?>
                <i>No attachment</i>
              <?php endif; ?>
            </td>
            <td><?= date('M d, Y H:i', strtotime($r['created_at'])); ?></td>
            <td class="status-<?= strtolower(str_replace(' ', '', $r['status'])); ?>">
              <?= htmlspecialchars($r['status']); ?>
            </td>
            <td>
              <form method="POST">
                <input type="hidden" name="report_id" value="<?= $r['id']; ?>">
                <select name="status">
                  <option value="Pending" <?= $r['status']=="Pending"?"selected":""; ?>>Pending</option>
                  <option value="In Progress" <?= $r['status']=="In Progress"?"selected":""; ?>>In Progress</option>
                  <option value="Resolved" <?= $r['status']=="Resolved"?"selected":""; ?>>Resolved</option>
                </select>

                <label class="note-label">Admin Note:</label>
                <textarea name="admin_note" placeholder="Add note about this report..."><?= htmlspecialchars($r['admin_note'] ?? ''); ?></textarea>

                <button type="submit">Update</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</body>
</html>
