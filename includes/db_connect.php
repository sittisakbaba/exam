<?php
// --- การตั้งค่าสำหรับ Localhost ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '123456788'; // ตามที่คุณระบุมา
$db_name = 'system_exam';

// --- การตั้งค่าสำหรับ HostAtom ---
// เมื่ออัปโหลดขึ้นโฮสต์จริง คุณจะต้องเปลี่ยนค่าเหล่านี้ตามที่ HostAtom ให้มา
// $db_host = 'localhost';
// $db_user = 'your_hostatom_user';
// $db_pass = 'your_hostatom_password';
// $db_name = 'your_hostatom_dbname';

// คำสั่งเชื่อมต่อฐานข้อมูล (สำหรับ PHP 5.2)
$conn = mysql_connect($db_host, $db_user, $db_pass);

if (!$conn) {
    die('Could not connect: ' . mysql_error());
}

mysql_select_db($db_name, $conn);
mysql_query("SET NAMES 'utf8'", $conn); // ตั้งค่าให้รองรับภาษาไทย

// เริ่มต้น Session เพื่อใช้เก็บข้อมูลการล็อกอิน
if (session_id() == '') {
    session_start();
}

/*
 * ข้อควรระวัง:
 * ฟังก์ชัน mysql_* เป็นฟังก์ชันที่ "เลิกใช้งานแล้ว (deprecated)" ใน PHP เวอร์ชันใหม่ๆ
 * และมีช่องโหว่ด้านความปลอดภัยหากใช้ไม่ระมัดระวัง (เช่น SQL Injection)
 * แต่เนื่องจากข้อจำกัดของ PHP 5.2 เราจึงจำเป็นต้องใช้ฟังก์ชันกลุ่มนี้ไปก่อน
 * ในทุกครั้งที่เราจะนำข้อมูลจากผู้ใช้ไปสร้างคำสั่ง SQL เราต้องใช้ mysql_real_escape_string() เสมอ!
 */
?>