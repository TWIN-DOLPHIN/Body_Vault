<?php include_once "components/auth.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$x = (int) $_SESSION["user_id"];
$y = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$z = $_POST["return_to"] ?? "shop.php";
if (!preg_match('/^(shop\.php|product_detail\.php\?id=\d+)$/', $z)) {
    $z = "shop.php";
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && $y) {
    $a = $connection->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $a->bind_param("ii", $x, $y);
    $a->execute();
    $a->close();
}
header("Location: " . $z);
exit;
