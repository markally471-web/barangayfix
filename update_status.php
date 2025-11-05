<?php
session_start();
if ($_SESSION['role'] !== 'admin') { exit("Not allowed."); }

$conn = new mysqli("localhost", "root", "", "registration");
$report_id = $_POST['report_id'];
$status = $_POST['status'];

$conn->query("UPDATE reports SET status='$status' WHERE id=$report_id");
header("Location: admin_dashboard.php");
exit();
