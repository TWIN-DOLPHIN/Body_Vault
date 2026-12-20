<?php session_start();
include "components/connection.php";
// CHECK ACCOUNT ROLE BEFORE CLEARING SESSION 
$x = $_SESSION["role"] ?? "";
// REMOVE REMEMBER-DEVICE TOKEN 
if (isset($_COOKIE["remember_device"])) {
    $y = explode(":", $_COOKIE["remember_device"]);
    if (count($y) == 2) {
        $a = $connection->prepare("DELETE FROM remember_tokens WHERE selector = ?");
        $a->bind_param("s", $y[0]);
        $a->execute();
        $a->close();
    }
    setcookie("remember_device", "", ["expires" => time() - 3600,         "path" => "/",         "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",         "httponly" => true,         "samesite" => "Lax"]);
}
// ADMIN LOGOUT 
if ($x === "admin") {
    $_SESSION = [];
    // Delete PHP session cookie     
    if (ini_get("session.use_cookies")) {
        $y = session_get_cookie_params();
        setcookie(session_name(),             "",             time() - 42000,             $y["path"],             $y["domain"],             $y["secure"],             $y["httponly"]);
    }
    session_destroy();
    header("Location: /Body_Vault/admin/");
    exit;
}
// CUSTOMER LOGOUT 
$_SESSION = [];
session_regenerate_id(true);
$_SESSION["flash"] = ["message" => "Thank you for visiting BodyVault.",     "type" => "success",     "title" => "SESSION TERMINATED"];
header("Location: login.php");
exit;
