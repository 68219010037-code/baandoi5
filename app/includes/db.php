<?php
// เชื่อมต่อฐานข้อมูล baandoi_db ด้วย PDO
date_default_timezone_set("Asia/Bangkok");
try {
    $pdo = new PDO("mysql:host=localhost;dbname=baandoi_db;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("ขออภัย ระบบไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้");
}
