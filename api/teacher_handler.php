<?php
require_once('../includes/db_connect.php');

header('Content-Type: application/json');
$response = array('success' => false, 'message' => '');

// ตรวจสอบว่าเป็นการเรียกใช้จากครูที่ล็อกอินอยู่จริงๆ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'teacher') {
    $response['message'] = 'ไม่ได้รับอนุญาต';
    echo json_encode($response);
    exit();
}

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'add_student') {
        // รับค่าและป้องกัน SQL Injection
        $full_name = mysql_real_escape_string($_POST['full_name']);
        $username = mysql_real_escape_string($_POST['username']);
        $password = mysql_real_escape_string($_POST['password']);
        $class_group = mysql_real_escape_string($_POST['class_group']);

        // ตรวจสอบข้อมูลเบื้องต้น
        if (empty($full_name) || empty($username) || empty($password)) {
            $response['message'] = 'กรุณากรอกข้อมูลที่จำเป็นให้ครบ (ชื่อ, username, password)';
            echo json_encode($response);
            exit();
        }

        // ตรวจสอบว่า username ซ้ำหรือไม่
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_result = mysql_query($check_sql);
        if (mysql_num_rows($check_result) > 0) {
            $response['message'] = 'Username นี้มีผู้ใช้งานแล้ว กรุณาใช้ชื่ออื่น';
            echo json_encode($response);
            exit();
        }

        // เข้ารหัสผ่าน (MD5 เนื่องจากข้อจำกัด)
        $hashed_password = md5($password);

        // เพิ่มข้อมูลลงฐานข้อมูล
        $insert_sql = "INSERT INTO users (full_name, username, password, class_group, user_role) 
                       VALUES ('$full_name', '$username', '$hashed_password', '$class_group', 'student')";

        if (mysql_query($insert_sql)) {
            $response['success'] = true;
            $response['message'] = 'เพิ่มนักเรียนสำเร็จ!';
        } else {
            $response['message'] = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . mysql_error();
        }
    }
    // เราจะเพิ่ม action อื่นๆ เช่น edit, delete, upload ที่นี่ในอนาคต

} else {
    $response['message'] = 'ไม่ระบุ Action ที่ต้องการ';
}

echo json_encode($response);

?>