<?php
include_once "components/auth.php";

// LOGIN CHECK
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = (int) $_SESSION["user_id"];

// GET CUSTOMER ORDERS
$a = $connection->prepare(
    "SELECT
        orders.id,
        orders.total_btc,
        orders.status,
        orders.created_at,
        payments.payment_method,
        payments.amount,
        payments.payment_status
    FROM orders
    LEFT JOIN payments ON orders.id = payments.order_id
    WHERE orders.user_id = ?
    ORDER BY orders.created_at DESC"
);

$a->bind_param("i", $x);
$a->execute();

$b = $a->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order History | BodyVault</title>

    <link rel="icon" href="images/bb-jolly-roger.gif">

    <?php include "components/css.php"; ?>
</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>Order History</h3>

        <p>
            <a href="index.php">home</a> /
            <a href="shop.php">shop</a> /
            <span>order history</span>
        </p>
    </section>

    <section class="order_history">

        <h2>YOUR TRANSACTION RECORDS</h2>

        <?php if ($b->num_rows > 0) { ?>

            <?php while ($c = $b->fetch_assoc()) { ?>

                <div class="order_history__item">

                    <h3>
                        ORDER #<?php echo (int) $c["id"]; ?>
                    </h3>

                    <p>
                        Date:
                        <?php echo htmlspecialchars($c["created_at"]); ?>
                    </p>

                    <p>
                        Total:
                        <?php echo number_format($c["total_btc"], 8); ?> BTC
                    </p>

                    <p>
                        Payment Method:
                        <?php echo htmlspecialchars($c["payment_method"] ?? "N/A"); ?>
                    </p>

                    <p>
                        Payment Amount:
                        <?php echo number_format($c["amount"] ?? 0, 8); ?>

                        <?php echo htmlspecialchars($c["payment_method"] ?? ""); ?>
                    </p>

                    <p>
                        Order Status:
                        <?php echo htmlspecialchars($c["status"]); ?>
                    </p>

                    <p>
                        Payment Status:
                        <?php echo htmlspecialchars($c["payment_status"] ?? "N/A"); ?>
                    </p>

                    <a
                        href="receipt.php?order_id=<?php echo (int) $c["id"]; ?>"
                        class="btn">
                        VIEW RECEIPT
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="order_history__empty">

                <h3>No transaction records found.</h3>

                <p>Your order history is currently empty.</p>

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


<?php
// No closing statement needed here.
?>