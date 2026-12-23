<?php
require __DIR__ . "/includes/init.php";
$catId = (int) input($_GET, "cat");
$menus = getMenus($pdo, $catId);
$pageTitle = "เมนู - ร้านกาแฟบ้านดอย";
require __DIR__ . "/includes/header.php";
?>
<h2>เมนูของร้าน</h2>
<p><a href="index.php">ทั้งหมด</a>
<?php foreach (getCategories($pdo) as $c): ?>
 | <a href="index.php?cat=<?= (int) $c["category_id"] ?>"><?= e($c["name"]) ?></a>
<?php endforeach; ?></p>
<div class="grid">
<?php foreach ($menus as $m): ?>
  <div class="card">
    <img src="../images/<?= e($m["image"] ?? "logo.png") ?>" alt="<?= e($m["name"]) ?>">
    <small><?= e($m["category_name"]) ?></small><br>
    <b><?= e($m["name"]) ?></b><br><?= number_format($m["price"], 2) ?> บาท
  </div>
<?php endforeach; ?>
</div>
<?php if (!$menus): ?><p>ไม่พบเมนูในหมวดหมู่นี้</p><?php endif; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>
