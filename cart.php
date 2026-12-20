<?php
include_once "components/auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = (int) $_SESSION["user_id"];

// UPDATE OR REMOVE CART ITEMS
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $a = filter_input(INPUT_POST, "cart_id", FILTER_VALIDATE_INT);
    $b = $_POST["action"] ?? "";

    if ($a && $b == "remove") {

        $c = $connection->prepare(
            "DELETE FROM cart WHERE id = ? AND user_id = ?"
        );

        $c->bind_param("ii", $a, $x);
        $c->execute();
        $c->close();

    } elseif ($a && $b == "update") {

        $c = $connection->prepare(
            "UPDATE cart
            JOIN products ON cart.product_id = products.id
            SET cart.quantity = cart.quantity + 1
            WHERE cart.id = ?
            AND cart.user_id = ?
            AND (
                (cart.is_preorder = 1 AND products.preorder_available = 1)
                OR
                (cart.is_preorder = 0 AND cart.quantity < products.stock)
            )"
        );

        $c->bind_param("ii", $a, $x);
        $c->execute();
        $c->close();
    }

    header("Location: cart.php");
    exit;
}

// GET CART PRODUCTS
$a = $connection->prepare(
    "SELECT
        cart.id AS cart_id,
        cart.quantity,
        cart.is_preorder,
        products.id AS product_id,
        products.name,
        products.image,
        products.price,
        products.stock
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ORDER BY cart.created_at DESC"
);

$a->bind_param("i", $x);
$a->execute();

$b = $a->get_result();

$y = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | BodyVault</title>

    <link rel="icon" href="images/bb-jolly-roger.gif">

    <?php include "components/css.php"; ?>
</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>Shopping Cart</h3>

        <p>
            <a href="index.php">home</a> /
            <a href="shop.php">shop</a> /
            <span>cart</span>
        </p>
    </section>

    <section class="cart">

        <h2>YOUR INVENTORY SELECTION</h2>

        <?php if ($b->num_rows > 0) { ?>

            <?php while ($c = $b->fetch_assoc()) {

                $d = $c["price"] * $c["quantity"];
                $y += $d;

            ?>

                <div class="cart__item">

                    <div class="image">

                        <img
                            src="<?php echo htmlspecialchars($c["image"]); ?>"
                            alt="<?php echo htmlspecialchars($c["name"]); ?>">

                    </div>

                    <div class="content">

                        <h3>
                            <?php echo htmlspecialchars($c["name"]); ?>
                        </h3>

                        <?php if ($c["is_preorder"]) { ?>

                            <p>PRE-ORDER ITEM</p>

                        <?php } ?>

                        <p>
                            Price:
                            <?php echo number_format($c["price"], 0); ?> BTC
                        </p>

                        <p>
                            Quantity:
                            <?php echo (int) $c["quantity"]; ?>
                        </p>

                        <p>
                            Subtotal:
                            <?php echo number_format($d, 0); ?> BTC
                        </p>

                        <form action="cart.php" method="POST">

                            <input
                                type="hidden"
                                name="cart_id"
                                value="<?php echo $c["cart_id"]; ?>">

                            <button
                                type="submit"
                                name="action"
                                value="update"
                                class="btn"
                                <?php echo (!$c["is_preorder"] && $c["quantity"] >= $c["stock"]) ? 'disabled' : ''; ?>>

                                ADD MORE

                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="remove"
                                class="btn">

                                REMOVE

                            </button>

                        </form>

                    </div>

                </div>

            <?php } ?>

            <div class="cart__total">

                <h3>
                    TOTAL:
                    <?php echo number_format($y, 0); ?> BTC
                </h3>

                <a href="checkout.php" class="btn">
                    PROCEED TO CHECKOUT
                </a>

            </div>

        <?php } else { ?>

            <div class="cart__empty">

                <h3>Your cart is empty.</h3>

                <p>No inventory has been selected.</p>

                <a href="shop.php" class="btn">
                    EXPLORE INVENTORY
                </a>

            </div>

        <?php } ?>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>