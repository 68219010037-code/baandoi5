<?php
session_start();
require __DIR__ . "/../includes/init.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = getUser($pdo, input($_POST, "username"));
    if ($user && password_verify(input($_POST, "password"), $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $user["username"];
        redirect("index.php");
    }
    $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
}
$pageTitle = "เข้าสู่ระบบ";
$base = "../";
require __DIR__ . "/../includes/header.php";
?>
<h2>เข้าสู่ระบบพนักงาน</h2>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <label>ชื่อผู้ใช้ <input name="username" required></label>
  <label>รหัสผ่าน <input name="password" type="password" required></label>
  <button>เข้าสู่ระบบ</button>
</form>
<?php require __DIR__ . "/../includes/footer.php"; ?>
