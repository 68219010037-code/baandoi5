<?php
const STATUSES = ["รอยืนยัน", "ยืนยันแล้ว", "ยกเลิก"];
const ZONES = ["ในร้าน", "สวนวิวดอย"];

function likeValue(string $keyword): string { return "%" . addcslashes($keyword, "\\%_") . "%"; }

function getCategories(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM categories ORDER BY category_id")->fetchAll();
}
function getMenus(PDO $pdo, int $categoryId = 0, bool $onlyAvailable = true, string $keyword = ""): array
{
    $sql = "SELECT m.*, c.name AS category_name FROM menus m
            JOIN categories c ON m.category_id = c.category_id WHERE 1 = 1";
    $params = [];
    if ($categoryId > 0) { $sql .= " AND m.category_id = ?"; $params[] = $categoryId; }
    if ($onlyAvailable) { $sql .= " AND m.is_available = 1"; }
    if ($keyword !== "") { $sql .= " AND m.name LIKE ?"; $params[] = likeValue($keyword); }
    $stmt = $pdo->prepare($sql . " ORDER BY m.category_id, m.menu_id");
    $stmt->execute($params);
    return $stmt->fetchAll();
}
function getMenu(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE menu_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
function saveMenu(PDO $pdo, array $m, int $id = 0): int
{
    $params = [$m["name"], $m["category_id"], $m["price"], $m["is_available"], $m["image"]];
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE menus SET name = ?, category_id = ?, price = ?, is_available = ?, image = ? WHERE menu_id = ?");
        $stmt->execute([...$params, $id]);
        return $id;
    }
    $stmt = $pdo->prepare("INSERT INTO menus (name, category_id, price, is_available, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}
function deleteMenu(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare("DELETE FROM menus WHERE menu_id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() === 1;
}
function saveBooking(PDO $pdo, array $d): int
{
    $stmt = $pdo->prepare("INSERT INTO bookings (fullname, phone, booking_date, booking_time, people, zone, note, created_at)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$d["fullname"], $d["phone"], $d["booking_date"], $d["booking_time"],
        (int) $d["people"], $d["zone"], $d["note"] !== "" ? $d["note"] : null, date("Y-m-d H:i:s")]);
    return (int) $pdo->lastInsertId();
}
function getBooking(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
function getBookings(PDO $pdo, string $status = "", string $keyword = ""): array
{
    $sql = "SELECT * FROM bookings WHERE 1 = 1";
    $params = [];
    if ($status !== "") { $sql .= " AND status = ?"; $params[] = $status; }
    if ($keyword !== "") {
        $sql .= " AND (fullname LIKE ? OR phone LIKE ?)";
        array_push($params, likeValue($keyword), likeValue($keyword));
    }
    $stmt = $pdo->prepare($sql . " ORDER BY booking_date, booking_time");
    $stmt->execute($params);
    return $stmt->fetchAll();
}
function updateStatus(PDO $pdo, int $id, string $status): bool
{
    if (!in_array($status, STATUSES, true)) return false;
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->execute([$status, $id]);
    return $stmt->rowCount() === 1;
}
function deleteBooking(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ? AND status = ?");
    $stmt->execute([$id, "ยกเลิก"]);
    return $stmt->rowCount() === 1;
}
function getUser(PDO $pdo, string $username): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch() ?: null;
}
function countBookingsByDate(PDO $pdo, string $date): int
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date = ?");
    $stmt->execute([$date]);
    return (int) $stmt->fetchColumn();
}