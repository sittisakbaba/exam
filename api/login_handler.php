<?php
require_once('../includes/db_connect.php'); // เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล

// สร้างตัวแปรสำหรับเก็บผลลัพธ์ที่จะส่งกลับเป็น JSON
$response = array('success' => false, 'message' => '', 'redirect' => '');

if (isset($_POST['username']) && isset($_POST['password'])) {
    
    // ป้องกัน SQL Injection ด้วย mysql_real_escape_string()
    $username = mysql_real_escape_string($_POST['username']);
    
    // เข้ารหัสผ่านด้วย MD5 เพื่อเปรียบเทียบกับในฐานข้อมูล
    // **คำเตือน**: MD5 ไม่ปลอดภัยสำหรับการใช้งานจริงในปัจจุบัน
    // แต่เนื่องจากข้อจำกัด PHP 5.2 เราจะใช้ไปก่อน
    // หากเป็นไปได้ ควรใช้ SHA1 หรือดีกว่านั้น
    $password = md5($_POST['password']); 

    $sql = "SELECT id, full_name, user_role FROM users WHERE username = '$username' AND password = '$password' AND status = 'active'";
    $result = mysql_query($sql);

    if (mysql_num_rows($result) == 1) {
        // ล็อกอินสำเร็จ
        $user = mysql_fetch_assoc($result);
        
        // เก็บข้อมูลผู้ใช้ลงใน Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['user_role'];

        $response['success'] = true;

        // กำหนดหน้าที่จะ redirect ไปหลังจากล็อกอินสำเร็จ
        if ($user['user_role'] == 'teacher') {
            $response['redirect'] = 'teacher/index.php';
        } else {
            $response['redirect'] = 'student/index.php';
        }

    } else {
        // ล็อกอินไม่สำเร็จ
        $response['message'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }

} else {
    $response['message'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
}

// ส่งผลลัพธ์กลับไปให้ AJAX ในรูปแบบ JSON
header('Content-Type: application/json');
echo json_encode($response);
?>