<?php
session_start();
// ถ้าล็อกอินอยู่แล้ว ให้ redirect ไปยังหน้าที่เหมาะสม
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] == 'teacher') {
        header('Location: teacher/index.php');
    } else {
        header('Location: student/index.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบข้อสอบออนไลน์ - เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/bootstrap-4.6.2-dist/bootstrap-4.6.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f5f5f5;
        }
        .login-form {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="login-form text-center">
    <form id="loginForm">
        <h1 class="h3 mb-3 font-weight-normal">กรุณาเข้าสู่ระบบ</h1>
        
        <div id="alert-message" class="alert" style="display:none;"></div>

        <label for="username" class="sr-only">ชื่อผู้ใช้</label>
        <input type="text" id="username" name="username" class="form-control mb-2" placeholder="ชื่อผู้ใช้" required autofocus>
        
        <label for="password" class="sr-only">รหัสผ่าน</label>
        <input type="password" id="password" name="password" class="form-control mb-3" placeholder="รหัสผ่าน" required>
        
        <button class="btn btn-lg btn-primary btn-block" type="submit">เข้าสู่ระบบ</button>
        <p class="mt-5 mb-3 text-muted">&copy; 2025</p>
    </form>
</div>

<script src="assets/vendor/jquery/jquery-1.12.4.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault(); // ป้องกันไม่ให้ฟอร์ม submit แบบปกติ

        var username = $('#username').val();
        var password = $('#password').val();
        
        $.ajax({
            type: 'POST',
            url: 'api/login_handler.php',
            data: {
                username: username,
                password: password
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // แสดงข้อความสำเร็จและ redirect
                    $('#alert-message').removeClass('alert-danger').addClass('alert-success').html('เข้าสู่ระบบสำเร็จ! กำลังนำคุณไปยังหน้าหลัก...').show();
                    window.location.href = response.redirect;
                } else {
                    // แสดงข้อความผิดพลาด
                    $('#alert-message').removeClass('alert-success').addClass('alert-danger').html(response.message).show();
                }
            },
            error: function() {
                $('#alert-message').removeClass('alert-success').addClass('alert-danger').html('เกิดข้อผิดพลาดในการเชื่อมต่อกับเซิร์ฟเวอร์').show();
            }
        });
    });
});
</script>

</body>
</html>