<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
function admin_e($x) { return htmlspecialchars((string)($x ?? ""), ENT_QUOTES, "UTF-8"); }
function admin_token() { if (empty($_SESSION["admin_csrf"])) { $_SESSION["admin_csrf"] = bin2hex(random_bytes(32)); } return $_SESSION["admin_csrf"]; }
function admin_check_token() { return isset($_POST["csrf_token"], $_SESSION["admin_csrf"]) && hash_equals($_SESSION["admin_csrf"], $_POST["csrf_token"]); }
function admin_flash($x, $type = "success") { $_SESSION["admin_flash"] = ["message" => $x, "type" => $type]; }
function admin_take_flash() { $x = $_SESSION["admin_flash"] ?? null; unset($_SESSION["admin_flash"]); return $x; }
function admin_upload($x, $old = "") {
    if (!isset($_FILES[$x]) || $_FILES[$x]["error"] === UPLOAD_ERR_NO_FILE) return $old;
    if ($_FILES[$x]["error"] !== UPLOAD_ERR_OK) throw new RuntimeException("Image upload failed.");
    if ($_FILES[$x]["size"] > 8 * 1024 * 1024) throw new RuntimeException("Image must be smaller than 8 MB.");
    $y = new finfo(FILEINFO_MIME_TYPE);
    $z = $y->file($_FILES[$x]["tmp_name"]);
    $a = ["image/jpeg"=>"jpg", "image/png"=>"png", "image/gif"=>"gif", "image/webp"=>"webp"];
    if (!isset($a[$z])) throw new RuntimeException("Only JPG, PNG, GIF and WEBP images are allowed.");
    $b = "bv_" . bin2hex(random_bytes(12)) . "." . $a[$z];
    $c = dirname(__DIR__, 2) . "/images/" . $b;
    if (!move_uploaded_file($_FILES[$x]["tmp_name"], $c)) throw new RuntimeException("Could not save uploaded image.");
    return "images/" . $b;
}
function admin_image($x) { $x = (string)$x; return $x !== "" ? "../" . ltrim($x, "/") : ""; }
?>