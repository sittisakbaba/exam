<?php
require_once('db_connect.php'); // เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล

// --- Security Check ---
// ตรวจสอบว่ามี session user_id อยู่หรือไม่ (เคยล็อกอินหรือยัง)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); // ถ้ายังไม่ได้ล็อกอิน ให้เด้งไปหน้า login
    exit();
}
// ตรวจสอบว่า role เป็น teacher หรือไม่
if ($_SESSION['user_role'] != 'teacher') {
    die('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); // ถ้าไม่ใช่ครู ให้หยุดการทำงานและแสดงข้อความ
}

$current_page = basename($_SERVER['PHP_SELF']); // ดึงชื่อไฟล์ปัจจุบันเพื่อทำ active menu
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบหลังบ้าน - ระบบข้อสอบออนไลน์</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">ระบบหลังบ้าน (ครู)</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#teacherNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="teacherNavbar">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="index.php">หน้าหลัก</a>
            </li>
            <li class="nav-item <?php echo ($current_page == 'manage_students.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="manage_students.php">จัดการนักเรียน</a>
            </li>
            <li class="nav-item <?php echo ($current_page == 'upload_questions.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="upload_questions.php">จัดการข้อสอบ</a>
            </li>
            <li class="nav-item <?php echo ($current_page == 'view_scores.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="view_scores.php">ดูคะแนน</a>
            </li>
        </ul>
        <span class="navbar-text text-white mr-3">
            สวัสดี, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
        </span>
        <a href="../logout.php" class="btn btn-outline-danger">ออกจากระบบ</a>
    </div>
</nav>

<div class="container mt-4">