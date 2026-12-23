<?php
require __DIR__ . "/../includes/init.php";
requireLogin();
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Method Not Allowed"); }
deleteMenu($pdo, (int) input($_POST, "menu_id"));
redirect("menus.php");
