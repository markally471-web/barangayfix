<?php
session_start();

// check if user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); 
    exit();
}

// connect to database
$conn = new mysqli("localhost", "root", "", "registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $details = $conn->real_escape_string($_POST['details']);

    $attachment = null;
    if (!empty($_FILES['attachment']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $attachment = $targetDir . time() . "_" . basename($_FILES['attachment']['name']);
        move_uploaded_file($_FILES['attachment']['tmp_name'], $attachment);
    }

    $sql = "INSERT INTO reports (user_id, title, category, details, attachment, status) 
            VALUES ('$user_id', '$title', '$category', '$details', '$attachment', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_reports.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Report - BaranggayFix</title>
  <link rel="stylesheet" href="dashboard.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    .form-card {
      max-width: 700px;
      margin: 40px auto;
      padding: 40px;
      background: var(--card-bg, #2c2f33);
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      color: #fff;
    }

    .form-card h2 {
      margin-bottom: 20px;
      font-size: 1.8rem;
      text-align: center;
      font-weight: 700;
    }

    .form-card label {
      font-weight: 600;
      margin-top: 15px;
      display: block;
    }

    .form-card input,
    .form-card select,
    .form-card textarea {
      width: 100%;
      padding: 14px;
      margin-top: 8px;
      border: none;
      border-radius: 8px;
      background: #23272a;
      color: #fff;
      font-size: 1rem;
    }

    .form-card textarea {
      resize: none;
    }

    .form-card button {
      margin-top: 20px;
      width: 100%;
      padding: 16px;
      background: #5865f2;
      border: none;
      border-radius: 10px;
      font-size: 1.2rem;
      font-weight: 600;
      color: #fff;
      cursor: pointer;
      transition: 0.2s;
    }

    .form-card button:hover {
      background: #4752c4;
      transform: scale(1.03);
    }

    .back-btn {
      display: inline-block;
      margin-top: 15px;
      text-align: center;
      background: #99aab5;
      padding: 10px 20px;
      border-radius: 8px;
      color: #000;
      text-decoration: none;
      font-weight: 600;
    }

    .back-btn:hover {
      background: #7f8c8d;
    }

    /* Terms box */
    .terms-box {
      margin-top: 15px;
      padding: 12px;
      background: #23272a;
      border-radius: 8px;
      font-size: 14px;
      line-height: 1.5;
    }

    .terms-box label {
      font-weight: normal;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      cursor: pointer;
    }

    .terms-box input[type="checkbox"] {
      transform: scale(1.2);
      margin-top: 3px;
      cursor: pointer;
    }

    /* Hidden / expand text */
    .hidden-text {
      display: block;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      transition: max-height 0.5s ease, opacity 0.5s ease;
    }

    .hidden-text.show {
      max-height: 500px;
      opacity: 1;
    }

    .read-more-link {
      color: #4a90e2;
      text-decoration: underline;
      cursor: pointer;
      display: inline-block;
      margin-left: 5px;
    }
  </style>
</head>
<body>
  <!-- navbar -->
  <header class="navbar">
    <div class="logo">BaranggayFix</div>
    <nav>
      <a href="profile.php" class="btn">Profile</a>
      <a href="logout.php" class="btn logout">Logout</a>
    </nav>
  </header>

  <!-- bigger form -->
  <section>
    <div class="form-card">
      <h2>📢 Submit a Report</h2>
      <form method="POST" enctype="multipart/form-data">
        <label for="title">Report Title</label>
        <input type="text" name="title" id="title" required>

        <label for="category">Category</label>
        <select name="category" id="category" required>
          <option value="">-- Select Category --</option>
          <option value="Streetlight">Streetlight</option>
          <option value="Garbage">Garbage</option>
          <option value="Safety">Safety</option>
          <option value="Other">Other</option>
        </select>

        <label for="details">Details</label>
        <textarea name="details" id="details" rows="6" required></textarea>

        <label for="attachment">Attachment (optional)</label>
        <input type="file" name="attachment" id="attachment">

        <!-- Terms & Conditions with Read More -->
        <div class="terms-box">
          <label for="terms">
            <input type="checkbox" id="terms" name="terms" required>
            <span>
              By submitting this report, I confirm that any photo or file I upload will be used solely for verification and assistance purposes by the barangay officials.
              <span id="more-text" class="hidden-text">
                I understand that my uploaded files will not be shared publicly or used for any purpose other than addressing my reported concern.
              </span>
              <a href="javascript:void(0);" id="read-more" class="read-more-link">Read more</a>
            </span>
          </label>
        </div>

        <button type="submit"> Submit Report</button>
      </form>
      <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
  </section>

  <script>
    const readMoreLink = document.getElementById("read-more");
    const moreText = document.getElementById("more-text");

    readMoreLink.addEventListener("click", function() {
      if (moreText.classList.contains("show")) {
        moreText.classList.remove("show");
        this.textContent = "Read more";
      } else {
        moreText.classList.add("show");
        this.textContent = "Read less";
      }
    });
  </script>
</body>
</html>
