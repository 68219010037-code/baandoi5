<?php
require __DIR__ . "/../includes/init.php";
requireLogin();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) input($_POST, "booking_id");
    if (input($_POST, "action") === "delete") deleteBooking($pdo, $id);
    else updateStatus($pdo, $id, input($_POST, "status"));
    redirect("index.php");
}
$filter = input($_GET, "status");
$keyword = input($_GET, "q");
$bookings = getBookings($pdo, $filter, $keyword);
$pageTitle = "รายการจอง";
$base = "../";
require __DIR__ . "/../includes/header.php";
?>
<h2>รายการจอง (<?= count($bookings) ?> รายการ)</h2>
<p>จองวันนี้: <?= countBookingsByDate($pdo, date("Y-m-d")) ?> รายการ</p>
<p><a href="menus.php">จัดการเมนู</a> | <a href="logout.php">ออกจากระบบ</a></p>
<form method="get" class="inline">
  <input name="q" value="<?= e($keyword) ?>" placeholder="ชื่อหรือเบอร์โทร">
  <select name="status"><option value="">ทุกสถานะ</option>
    <?php foreach (STATUSES as $s): ?><option <?= $s === $filter ? "selected" : "" ?>><?= e($s) ?></option><?php endforeach; ?>
  </select>
  <button>ค้นหา</button>
</form>
<table>
<tr><th>รหัส</th><th>วันเวลา</th><th>ชื่อ / โทร</th><th>คน / โซน</th><th>หมายเหตุ</th><th>สถานะ</th><th>ลบ</th></tr>
<?php foreach ($bookings as $b): ?>
<tr>
  <td><?= bookingCode($b["booking_id"]) ?></td>
  <td><?= thaiDate($b["booking_date"]) ?><br><?= e(substr($b["booking_time"], 0, 5)) ?> น.</td>
  <td><?= e($b["fullname"]) ?><br><?= e($b["phone"]) ?></td>
  <td><?= (int) $b["people"] ?> คน<br><?= e($b["zone"]) ?></td>
  <td><?= e($b["note"]) ?></td>
  <td><form method="post" class="inline">
    <input type="hidden" name="booking_id" value="<?= (int) $b["booking_id"] ?>">
    <select name="status"><?php foreach (STATUSES as $s): ?><option <?= $s === $b["status"] ? "selected" : "" ?>><?= e($s) ?></option><?php endforeach; ?></select>
    <button>บันทึก</button>
  </form></td>
  <td><?php if ($b["status"] === "ยกเลิก"): ?>
    <form method="post" onsubmit="return confirm('ยืนยันการลบ?')">
      <input type="hidden" name="booking_id" value="<?= (int) $b["booking_id"] ?>">
      <input type="hidden" name="action" value="delete">
      <button>ลบ</button>
    </form>
  <?php endif; ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . "/../includes/footer.php"; ?>