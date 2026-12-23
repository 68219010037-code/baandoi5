<?php
function e($text): string { return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8"); }
function redirect(string $url): void { header("Location: $url"); exit; }
function bookingCode($id): string { return sprintf("BK%05d", $id); }
function thaiDate(string $date): string
{
    $t = strtotime($date);
    return date("j/n/", $t) . (date("Y", $t) + 543);
}
// รับค่าจากฟอร์มหรือ URL เป็นข้อความเสมอ (กันกรณีส่งมาเป็นอาร์เรย์)
function input(array $source, string $key): string
{
    return is_string($source[$key] ?? null) ? trim($source[$key]) : "";
}
function requireLogin(): void
{
    session_start();
    if (empty($_SESSION["user"])) redirect("login.php");
}
function uploadImage(array $f): string
{
    $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    if ($f["error"] !== UPLOAD_ERR_OK) throw new RuntimeException("อัปโหลดไฟล์ไม่สำเร็จ");
    if ($f["size"] > 2 * 1024 * 1024) throw new RuntimeException("รูปภาพต้องมีขนาดไม่เกิน 2 MB");
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
    if (!isset($allowed[$mime])) throw new RuntimeException("อนุญาตเฉพาะไฟล์ JPG, PNG หรือ WebP");
    $name = "menu_" . date("Ymd_His") . "_" . bin2hex(random_bytes(3)) . "." . $allowed[$mime];
    if (!move_uploaded_file($f["tmp_name"], __DIR__ . "/../../images/" . $name)) {
        throw new RuntimeException("บันทึกรูปภาพไม่สำเร็จ");
    }
    return $name;
}
