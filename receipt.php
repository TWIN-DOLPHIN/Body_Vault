<?php include_once "components/auth.php";
// LOGIN CHECK 
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$x = (int) $_SESSION["user_id"];
// GET ORDER ID 
$y = filter_input(INPUT_GET, "order_id", FILTER_VALIDATE_INT);
if (!$y) {
    header("Location: shop.php");
    exit;
}
// GET ORDER AND PAYMENT 
$a = $connection->prepare("SELECT         orders.id,         orders.total_btc,         orders.status,         orders.order_type,         orders.preorder_status,         orders.created_at,         payments.payment_method,         payments.amount,         payments.exchange_rate,         payments.payment_status,         payments.paid_at     FROM orders     LEFT JOIN payments ON orders.id = payments.order_id     WHERE orders.id = ? AND orders.user_id = ?");
$a->bind_param("ii", $y, $x);
$a->execute();
$b = $a->get_result();
$c = $b->fetch_assoc();
$a->close();
// CHECK PROJECT  PRE-ORDER
$is_project_preorder = ($c &&     $c["order_type"] === "preorder" &&     $c["payment_method"] === null);
// GET ORDER ITEMS 
$d = [];
if ($c) {
    $a = $connection->prepare("SELECT             order_items.product_name,             order_items.price_btc,             order_items.quantity,             order_items.subtotal_btc,             order_items.is_preorder,             products.image         FROM order_items         LEFT JOIN products ON order_items.product_id = products.id         WHERE order_items.order_id = ?");
    $a->bind_param("i", $y);
    $a->execute();
    $b = $a->get_result();
    while ($e = $b->fetch_assoc()) {
        $d[] = $e;
    }
    $a->close();
}  ?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Receipt | BodyVault</title>

    <?php include "components/css.php"; ?>

</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="payment">

        <div class="heading">
            <h3>TRANSACTION <span>RECEIPT</span></h3>
            <p>BODYVAULT // TRANSACTION RECORD DIVISION</p>
        </div>

        <?php if (!$c): ?>

            <div class="payment__message">

                <span>RECORD STATUS // 404</span>

                <h3>RECORD UNAVAILABLE</h3>

                <p>
                    No transaction record could be located under this account.
                </p>

                <a href="order_history.php" class="btn">
                    RETURN TO ORDER HISTORY
                </a>

            </div>

        <?php else: ?>

            <div class="payment__container">

                <div class="payment__header">

                    <?php if ($is_project_preorder): ?>

                        <h3>PROJECT PRE-ORDER RECEIVED</h3>

                    <?php elseif ($c["payment_status"] === "paid"): ?>

                        <h3>ROBBING SUCCESSFUL</h3>

                    <?php else: ?>

                        <h3>PAYMENT PENDING</h3>
                        <span>TRANSACTION NOT YET VERIFIED</span>

                    <?php endif; ?>

                </div>

                <div class="payment__details">

                    <div class="payment__row">
                        <span>RECEIPT NUMBER</span>
                        <strong>
                            #<?php echo str_pad($c["id"], 5, "0", STR_PAD_LEFT); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>ORDER DATE</span>
                        <strong>
                            <?php echo htmlspecialchars($c["created_at"]); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>ORDER STATUS</span>
                        <strong>
                            <?php echo strtoupper(htmlspecialchars($c["status"])); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>ORDER TYPE</span>
                        <strong>
                            <?php echo strtoupper(htmlspecialchars($c["order_type"])); ?>
                        </strong>
                    </div>

                    <?php if ($c["preorder_status"]): ?>

                        <div class="payment__row">
                            <span>PRE-ORDER STATUS</span>
                            <strong>
                                <?php
                                echo $c["preorder_status"] === "awaiting_release"
                                    ? "AWAITING"
                                    : strtoupper(htmlspecialchars($c["preorder_status"]));
                                ?>
                            </strong>
                        </div>

                    <?php endif; ?>

                    <div class="payment__row">
                        <span>PAYMENT METHOD</span>
                        <strong>
                            <?php echo $c["payment_method"]
                                ? htmlspecialchars($c["payment_method"])
                                : "N/A"; ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>PAYMENT STATUS</span>
                        <strong class="payment__status">
                            <?php echo $c["payment_status"]
                                ? strtoupper(htmlspecialchars($c["payment_status"]))
                                : "NOT REQUIRED"; ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>ORDER TOTAL</span>
                        <strong>
                            <?php echo number_format($c["total_btc"], 8); ?> BTC
                        </strong>
                    </div>

                    <div class="payment__row payment__total">
                        <span>AMOUNT PAID</span>
                        <strong>
                            <?php if ($c["amount"] !== null): ?>
                                <?php echo number_format($c["amount"], 8); ?>
                                <?php echo htmlspecialchars($c["payment_method"]); ?>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </strong>
                    </div>

                    <?php if ($c["paid_at"]): ?>

                        <div class="payment__row">
                            <span>PAYMENT DATE</span>
                            <strong>
                                <?php echo htmlspecialchars($c["paid_at"]); ?>
                            </strong>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="payment__items">

                    <h3>ORDER ITEMS</h3>

                    <?php foreach ($d as $e): ?>

                        <div class="payment__row">

                            <span>
                                <?php echo htmlspecialchars($e["product_name"]); ?>

                                × <?php echo (int) $e["quantity"]; ?>

                                <?php if ($e["is_preorder"]): ?>
                                    <br>
                                    <small>PRE-ORDER ITEM</small>
                                <?php endif; ?>
                            </span>

                            <strong>
                                <?php echo number_format($e["subtotal_btc"], 8); ?>
                                BTC
                            </strong>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="payment__notice">

                    <h4>
                        <?php echo $is_project_preorder
                            ? "REQUEST CONFIRMATION"
                            : "TRANSACTION RECORD"; ?>
                    </h4>

                    <?php if ($is_project_preorder): ?>

                        <p>
                            Your project pre-order has been successfully registered. The request is now awaiting release.
                        </p>
                    <?php else: ?>

                        <p>Thanks for buying!</p>
                        <p>I'm f*king rich now! Meow!</p>

                    <?php endif; ?>

                </div>

                <?php if (!$is_project_preorder && $c["payment_status"] === "pending"): ?>

                    <a
                        href="payment.php?order_id=<?php echo (int) $c["id"]; ?>"
                        class="btn">
                        COMPLETE PAYMENT
                    </a>

                <?php else: ?>

                    <a href="order_history.php" class="btn">
                        VIEW ORDER HISTORY
                    </a>

                <?php endif; ?>

                <button type="button" class="print__btn" onclick="window.print()">
                    <i class="ri-printer-line"></i> PRINT RECEIPT
                </button>

            </div>

        <?php endif; ?>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>