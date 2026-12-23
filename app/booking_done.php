<?php
session_start();
require __DIR__ . "/includes/init.php";
// แสดงเฉพาะรายการที่ผู้ใช้คนนี้เพิ่งจอง
$b = getBooking($pdo, (int) ($_SESSION["booking_id"] ?? 0));
if (!$b) { http_response_code(404); exit("ไม่พบข้อมูลการจอง"); }
$pageTitle = "จองสำเร็จ";
require __DIR__ . "/includes/header.php";
?>
<p class="success">บันทึกการจองเรียบร้อย</p>
<table>
<tr><th colspan="2">การจองรหัส <?= bookingCode($b["booking_id"]) ?></th></tr>
<tr><td>ชื่อ</td><td><?= e($b["fullname"]) ?></td></tr>
<tr><td>วันเวลา</td><td><?= thaiDate($b["booking_date"]) ?> <?= e(substr($b["booking_time"], 0, 5)) ?> น.</td></tr>
<tr><td>จำนวน</td><td><?= (int) $b["people"] ?> คน (<?= e($b["zone"]) ?>)</td></tr>
<tr><td>สถานะ</td><td><?= e($b["status"]) ?></td></tr>
</table>
<?php require __DIR__ . "/includes/footer.php"; ?>
