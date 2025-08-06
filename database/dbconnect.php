<?php
// โหลดการตั้งค่าจากไฟล์ .env
require_once __DIR__ . '/../config/config.php';

// ดึงค่าการตั้งค่าฐานข้อมูลจาก environment variables
$servername = env('DB_HOST', 'localhost');
$username = env('DB_USERNAME', 'root');
$password = env('DB_PASSWORD', '');
$dbname = env('DB_NAME', 'valorian_pizza');

// สร้างการเชื่อมต่อฐานข้อมูล
$dbconn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if($dbconn->connect_error){
    die("Connection Failed: " . $dbconn->connect_error);
}

// ตั้งค่า charset เป็น UTF-8
$dbconn->set_charset("utf8");
?>