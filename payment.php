<?php

include_once "components/auth.php";

// LOGIN CHECK
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = (int) $_SESSION["user_id"];

// GET ORDER ID
$y = filter_input(INPUT_GET, "order_id", FILTER_VALIDATE_INT);

if (!$y) {
    header("Location: cart.php");
    exit;
}

// GET ORDER AND PAYMENT
$a = $connection->prepare(
    "SELECT
        orders.id,
        orders.total_btc,
        orders.status,
        orders.created_at,
        payments.payment_method,
        payments.amount,
        payments.exchange_rate,
        payments.payment_status
    FROM orders
    INNER JOIN payments ON orders.id = payments.order_id
    WHERE orders.id = ? AND orders.user_id = ?"
);

$a->bind_param("ii", $y, $x);
$a->execute();

$b = $a->get_result();
$c = $b->fetch_assoc();

$a->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Terminal | BodyVault</title>

    <?php include "components/css.php"; ?>
</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="payment">

        <div class="heading">
            <h3>PAYMENT <span>TERMINAL</span></h3>
            <p>BODYVAULT // SECURE TRANSACTION DIVISION</p>
        </div>

        <?php if (!$c): ?>

            <div class="payment__message">
                <h3>TRANSACTION NOT FOUND</h3>
                <p>This order does not exist or access is restricted.</p>

                <a href="shop.php" class="btn">
                    RETURN TO INVENTORY
                </a>
            </div>

        <?php else: ?>

            <div class="payment__container">

                <div class="payment__header">
                    <span>CLASSIFIED TRANSACTION</span>
                    <h3>ORDER #<?php echo str_pad($c["id"], 5, "0", STR_PAD_LEFT); ?></h3>
                    <p>AUTHORIZED CUSTOMER ACCESS ONLY</p>
                </div>

                <div class="payment__details">

                    <div class="payment__row">
                        <span>ORDER TOTAL</span>

                        <strong>
                            <?php echo number_format($c["total_btc"], 8); ?> BTC
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>PAYMENT METHOD</span>

                        <strong>
                            <?php echo htmlspecialchars($c["payment_method"]); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>DEMO EXCHANGE RATE</span>

                        <strong>
                            1 BTC = <?php echo number_format($c["exchange_rate"], 2); ?>
                            <?php echo htmlspecialchars($c["payment_method"]); ?>
                        </strong>
                    </div>

                    <div class="payment__row payment__total">
                        <span>AMOUNT TO PAY</span>

                        <strong>
                            <?php echo number_format($c["amount"], 8); ?>
                            <?php echo htmlspecialchars($c["payment_method"]); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>PAYMENT STATUS</span>

                        <strong class="payment__status">
                            <?php echo strtoupper(htmlspecialchars($c["payment_status"])); ?>
                        </strong>
                    </div>

                </div>

                <div class="payment__notice">

                    <h4>SIMULATED PAYMENT SYSTEM</h4>

                    <p>
                        This is a demonstration transaction.
                        No real cryptocurrency will be transferred.
                    </p>

                    <p>
                        The exchange rate is fixed for demonstration purposes
                        and does not represent the live market rate.
                    </p>

                </div>

                <?php if ($c["payment_status"] === "pending"): ?>

                    <form action="confirm_payment.php" method="POST">

                        <input
                            type="hidden"
                            name="order_id"
                            value="<?php echo (int) $c["id"]; ?>"
                        >

                        <button type="submit" class="btn">
                            CONFIRM SIMULATED PAYMENT
                        </button>

                    </form>

                <?php elseif ($c["payment_status"] === "paid"): ?>

                    <div class="payment__success">
                        PAYMENT CONFIRMED
                    </div>

                    <a
                        href="receipt.php?order_id=<?php echo (int) $c["id"]; ?>"
                        class="btn"
                    >
                        VIEW RECEIPT
                    </a>

                <?php else: ?>

                    <div class="payment__message">
                        PAYMENT IS <?php echo strtoupper(htmlspecialchars($c["payment_status"])); ?>
                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>