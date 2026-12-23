<?php
require __DIR__ . "/../includes/init.php";
requireLogin();
$keyword = input($_GET, "q");
$catId = (int) input($_GET, "cat");
$menus = getMenus($pdo, $catId, false, $keyword);
$pageTitle = "จัดการเมนู";
$base = "../";
require __DIR__ . "/../includes/header.php";
?>
<h2>จัดการเมนู</h2>
<p><a href="menu_form.php">+ เพิ่มเมนู</a> | <a href="index.php">รายการจอง</a></p>
<form method="get" class="inline">
  <input name="q" value="<?= e($keyword) ?>" placeholder="ชื่อเมนู">
  <select name="cat"><option value="0">ทุกหมวดหมู่</option>
    <?php foreach (getCategories($pdo) as $c): ?><option value="<?= (int) $c["category_id"] ?>" <?= (int) $c["category_id"] === $catId ? "selected" : "" ?>><?= e($c["name"]) ?></option><?php endforeach; ?>
  </select>
  <button>ค้นหา</button>
</form>
<table>
<tr><th>รูป</th><th>ชื่อเมนู</th><th>หมวดหมู่</th><th>ราคา</th><th>สถานะ</th><th>จัดการ</th></tr>
<?php foreach ($menus as $m): ?>
<tr>
  <td><img src="../../images/<?= e($m["image"] ?? "logo.png") ?>" width="48" alt="<?= e($m["name"]) ?>"></td>
  <td><?= e($m["name"]) ?></td>
  <td><?= e($m["category_name"]) ?></td>
  <td><?= number_format($m["price"], 2) ?></td>
  <td><?= $m["is_available"] ? "เปิดขาย" : "ปิดขาย" ?></td>
  <td><a href="menu_form.php?id=<?= (int) $m["menu_id"] ?>">แก้ไข</a>
    <form method="post" action="menu_delete.php" class="inline" onsubmit="return confirm('ยืนยันการลบเมนูนี้?')">
      <input type="hidden" name="menu_id" value="<?= (int) $m["menu_id"] ?>">
      <button>ลบ</button>
    </form></td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . "/../includes/footer.php"; ?>
