<?php

include_once "components/auth.php";

// LOGIN CHECK
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = (int) $_SESSION["user_id"];


// GET CART ITEMS
$a = $connection->prepare(
    "SELECT
        cart.id AS cart_id,
        cart.quantity,
        cart.is_preorder,
        products.id AS product_id,
        products.name,
        products.image,
        products.price,
        products.stock,
        products.preorder_available
    FROM cart
    INNER JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?"
);

$a->bind_param("i", $x);
$a->execute();

$b = $a->get_result();


// CALCULATE TOTAL AND CHECK ITEMS
$c = [];
$y = 0;
$z = "";

while ($d = $b->fetch_assoc()) {

    // CHECK PRE-ORDER STATUS
    if ($d["is_preorder"] && !$d["preorder_available"]) {
        $z = "A pre-order item is no longer available for pre-order. Please remove it from your cart.";
    }

    // CHECK NORMAL PRODUCT STOCK
    if (!$d["is_preorder"] && $d["quantity"] > $d["stock"]) {
        $z = "A product in your cart does not have enough stock. Please update your cart.";
    }

    $d["subtotal"] = $d["price"] * $d["quantity"];

    $y += $d["subtotal"];

    $c[] = $d;
}

$a->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | BodyVault</title>

    <link rel="icon" href="images/bb-jolly-roger.gif">

    <?php include "components/css.php"; ?>

</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>checkout</h3>
        <p>
            <a href="index.php">home</a> /
            <a href="shop.php">shop</a> /
            <a href="cart.php">cart</a> /
            <span>checkout</span>
        </p>
    </section>

    <section class="checkout">

        <h1 class="title">
            ORDER <span>REVIEW</span>
        </h1>

        <?php if (empty($c)) { ?>

            <div class="checkout__empty">

                <h3>YOUR CART IS EMPTY</h3>

                <p>
                    No products found in your shopping cart.
                </p>

                <a href="shop.php" class="btn">
                    RETURN TO INVENTORY
                </a>

            </div>

        <?php } elseif ($z != "") { ?>

            <div class="checkout__empty">

                <h3>ORDER CANNOT PROCEED</h3>

                <p>
                    <?php echo htmlspecialchars($z); ?>
                </p>

                <a href="cart.php" class="btn">
                    RETURN TO CART
                </a>

            </div>

        <?php } else { ?>

            <div class="checkout__container">

                <!-- ORDER SUMMARY -->

                <div class="checkout__summary">

                    <h3>CLASSIFIED ORDER DETAILS</h3>

                    <?php foreach ($c as $d) { ?>

                        <div class="checkout__item">

                            <div class="checkout__image">

                                <img
                                    src="<?php echo htmlspecialchars($d['image']); ?>"
                                    alt="<?php echo htmlspecialchars($d['name']); ?>">

                            </div>

                            <div class="checkout__info">

                                <h4>
                                    <?php echo htmlspecialchars($d['name']); ?>
                                </h4>

                                <?php if ($d["is_preorder"]) { ?>

                                    <p>
                                        PRE-ORDER ITEM
                                    </p>

                                <?php } ?>

                                <p>
                                    PRICE:
                                    <?php echo number_format($d['price'], 8); ?> BTC
                                </p>

                                <p>
                                    QUANTITY:
                                    <?php echo (int) $d['quantity']; ?>
                                </p>

                                <p>
                                    SUBTOTAL:
                                    <?php echo number_format($d['subtotal'], 8); ?> BTC
                                </p>

                            </div>

                        </div>

                    <?php } ?>

                    <div class="checkout__total">

                        <span>TOTAL AMOUNT</span>

                        <strong>
                            <?php echo number_format($y, 8); ?> BTC
                        </strong>

                    </div>

                </div>


                <!-- PAYMENT METHOD -->

                <div class="checkout__payment">

                    <h3>SELECT PAYMENT METHOD</h3>

                    <form action="place_order.php" method="POST">

                        <label class="checkout__option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="BTC"
                                checked
                                required>

                            <span>
                                ₿ BITCOIN (BTC)
                            </span>

                        </label>


                        <label class="checkout__option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="BNB"
                                required>

                            <span>
                                ◈ BINANCE COIN (BNB)
                            </span>

                        </label>


                        <p class="checkout__notice">
                            Payment will be simulated.
                            No actual cryptocurrency will be transferred.
                        </p>


                        <button type="submit" name="place_order" class="btn">
                            PLACE ORDER
                        </button>

                        <a href="cart.php" class="btn">
                            BACK TO CART
                        </a>

                    </form>

                </div>

            </div>

        <?php } ?>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>