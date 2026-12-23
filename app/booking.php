<?php
session_start();
require __DIR__ . "/includes/init.php";
$data = ["fullname" => "", "phone" => "", "booking_date" => "", "booking_time" => "", "people" => "", "zone" => ZONES[0], "note" => ""];
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($data as $key => $v) $data[$key] = input($_POST, $key);
    if ($data["fullname"] === "" || mb_strlen($data["fullname"]) > 100) $errors[] = "กรุณากรอกชื่อไม่เกิน 100 ตัวอักษร";
    if (!preg_match('/^0[0-9]{8,9}$/', $data["phone"])) $errors[] = "เบอร์โทรต้องเป็นตัวเลข 9-10 หลัก ขึ้นต้นด้วย 0";
    $d = DateTime::createFromFormat("Y-m-d", $data["booking_date"]);
    if (!$d || $d->format("Y-m-d") !== $data["booking_date"] || $data["booking_date"] < date("Y-m-d")) $errors[] = "กรุณาเลือกวันที่ตั้งแต่วันนี้เป็นต้นไป";
    $t = $data["booking_time"];
    if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $t) || $t < "07:00" || $t > "17:00") $errors[] = "กรุณาเลือกเวลา 07:00 - 17:00";
    if (filter_var($data["people"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 10]]) === false) $errors[] = "จำนวนคนต้องอยู่ระหว่าง 1 ถึง 10";
    if (!in_array($data["zone"], ZONES, true)) $errors[] = "กรุณาเลือกโซน";
    if (!$errors) {
        $_SESSION["booking_id"] = saveBooking($pdo, $data);
        redirect("booking_done.php");
    }
}
$pageTitle = "จองโต๊ะ";
require __DIR__ . "/includes/header.php";
?>
<h2>จองโต๊ะ</h2>
<?php foreach ($errors as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>
<form method="post">
  <label>ชื่อ <input name="fullname" maxlength="100" value="<?= e($data["fullname"]) ?>" required></label>
  <label>เบอร์โทร <input name="phone" type="tel" value="<?= e($data["phone"]) ?>" required></label>
  <label>วันที่ <input name="booking_date" type="date" min="<?= date("Y-m-d") ?>" value="<?= e($data["booking_date"]) ?>" required></label>
  <label>เวลา <input name="booking_time" type="time" min="07:00" max="17:00" value="<?= e($data["booking_time"]) ?>" required></label>
  <label>จำนวนคน <input name="people" type="number" min="1" max="10" value="<?= e($data["people"]) ?>" required></label>
  <label>โซน <select name="zone">
    <?php foreach (ZONES as $z): ?><option <?= $z === $data["zone"] ? "selected" : "" ?>><?= e($z) ?></option><?php endforeach; ?>
  </select></label>
  <label>หมายเหตุ <textarea name="note"><?= e($data["note"]) ?></textarea></label>
  <button>ยืนยันการจอง</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
