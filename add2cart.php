<?php
include_once "components/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: shop.php");
    exit;
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
$y = (int) $_SESSION["user_id"];

$z = $_POST["return_to"] ?? "shop.php";

if (!preg_match('/^(shop\.php|product_detail\.php\?id=\d+)$/', $z)) {
    $z = "shop.php";
}

if (!$x) {
    header("Location: shop.php");
    exit;
}

// GET PRODUCT STOCK AND PRE-ORDER STATUS
$a = $connection->prepare(
    "SELECT stock, preorder_available
    FROM products
    WHERE id = ?"
);

$a->bind_param("i", $x);
$a->execute();

$b = $a->get_result()->fetch_assoc();
$a->close();

if (!$b) {
    header("Location: shop.php");
    exit;
}

// CHECK PRE-ORDER STATUS
$preorder = (int) $b["preorder_available"];

if (!$preorder && $b["stock"] < 1) {
    header("Location: " . $z);
    exit;
}

// CHECK EXISTING CART ITEM
$a = $connection->prepare(
    "SELECT id, quantity
    FROM cart
    WHERE user_id = ? AND product_id = ?"
);

$a->bind_param("ii", $y, $x);
$a->execute();

$c = $a->get_result()->fetch_assoc();
$a->close();

if ($c) {

    // UPDATE EXISTING ITEM
    if ($preorder || $c["quantity"] < $b["stock"]) {

        $a = $connection->prepare(
            "UPDATE cart
            SET quantity = quantity + 1,
                is_preorder = ?
            WHERE user_id = ? AND product_id = ?"
        );

        $a->bind_param("iii", $preorder, $y, $x);
        $a->execute();
        $a->close();
    }

} else {

    // ADD NEW ITEM
    $a = $connection->prepare(
        "INSERT INTO cart
        (user_id, product_id, quantity, is_preorder)
        VALUES (?, ?, 1, ?)"
    );

    $a->bind_param("iii", $y, $x, $preorder);
    $a->execute();
    $a->close();
}

header("Location: " . $z);
exit;
?>