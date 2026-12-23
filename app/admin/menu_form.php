<?php
require __DIR__ . "/../includes/init.php";
requireLogin();
$id = (int) input($_GET, "id");
$menu = ["name" => "", "category_id" => 1, "price" => "", "is_available" => 1, "image" => null];
if ($id > 0) $menu = getMenu($pdo, $id) ?? exit("ไม่พบเมนู");
$categories = getCategories($pdo);
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $menu["name"] = input($_POST, "name");
    $menu["category_id"] = (int) input($_POST, "category_id");
    $menu["price"] = input($_POST, "price");
    $menu["is_available"] = isset($_POST["is_available"]) ? 1 : 0;
    if ($menu["name"] === "" || mb_strlen($menu["name"]) > 100) $errors[] = "กรุณากรอกชื่อเมนูไม่เกิน 100 ตัวอักษร";
    if (!is_numeric($menu["price"]) || $menu["price"] <= 0 || $menu["price"] > 9999) $errors[] = "ราคาต้องมากกว่า 0 และไม่เกิน 9,999";
    if (!in_array($menu["category_id"], array_map("intval", array_column($categories, "category_id")), true)) $errors[] = "กรุณาเลือกหมวดหมู่";
    if (!$errors && !empty($_FILES["image"]["name"])) {
        try { $menu["image"] = uploadImage($_FILES["image"]); }
        catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
    }
    if (!$errors) { saveMenu($pdo, $menu, $id); redirect("menus.php"); }
}
$pageTitle = ($id ? "แก้ไข" : "เพิ่ม") . "เมนู";
$base = "../";
require __DIR__ . "/../includes/header.php";
?>
<h2><?= e($pageTitle) ?></h2>
<?php foreach ($errors as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>
<form method="post" enctype="multipart/form-data">
  <label>ชื่อเมนู <input name="name" value="<?= e($menu["name"]) ?>" required></label>
  <label>หมวดหมู่ <select name="category_id">
    <?php foreach ($categories as $c): ?><option value="<?= (int) $c["category_id"] ?>" <?= (int) $c["category_id"] === (int) $menu["category_id"] ? "selected" : "" ?>><?= e($c["name"]) ?></option><?php endforeach; ?>
  </select></label>
  <label>ราคา (บาท) <input name="price" type="number" step="0.25" value="<?= e($menu["price"]) ?>" required></label>
  <label>รูปภาพ <input name="image" type="file" accept="image/*"></label>
  <label><input type="checkbox" name="is_available" <?= $menu["is_available"] ? "checked" : "" ?>> เปิดขาย</label>
  <button>บันทึก</button> <a href="menus.php">ยกเลิก</a>
</form>
<?php require __DIR__ . "/../includes/footer.php"; ?>
