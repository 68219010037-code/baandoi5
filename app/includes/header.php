<?php $base = $base ?? ""; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
<header>
<h1>ร้านกาแฟบ้านดอย</h1>
<nav><a href="<?= $base ?>index.php">เมนู</a> | <a href="<?= $base ?>booking.php">จองโต๊ะ</a> | <a href="<?= $base ?>admin/index.php">พนักงาน</a></nav>
</header>
<main>
