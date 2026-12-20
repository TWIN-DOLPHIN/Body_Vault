<?php include_once "components/auth.php";
    // LOGIN CHECK 
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
    // POST CHECK 
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: cart.php");
        exit;
    }
    $x = (int) $_SESSION["user_id"];
    $y = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
    if (!$y) {
        header("Location: cart.php");
        exit;
    }
    try {
        // START DATABASE TRANSACTION     
        $connection->begin_transaction();
        // GET AND LOCK ORDER + PAYMENT     
        $a = $connection->prepare("SELECT             orders.id,             orders.status,             payments.payment_status         FROM orders         INNER JOIN payments ON orders.id = payments.order_id         WHERE orders.id = ? AND orders.user_id = ?         FOR UPDATE");
        $a->bind_param("ii", $y, $x);
        $a->execute();
        $b = $a->get_result();
        $c = $b->fetch_assoc();
        $a->close();
        // CHECK ORDER     
        if (!$c) {
            throw new Exception("Order not found or access denied.");
        }
        // PREVENT DUPLICATE PAYMENT     
        if ($c["payment_status"] === "paid") {
            $connection->commit();
            header("Location: receipt.php?order_id=" . $y);
            exit;
        }
        if ($c["payment_status"] !== "pending") {
            throw new Exception("This payment cannot be confirmed.");
        }
        // GET ORDER ITEMS AND LOCK PRODUCTS    
        $a = $connection->prepare("SELECT             order_items.product_id,             order_items.quantity,             order_items.is_preorder,             products.stock         FROM order_items         INNER JOIN products ON order_items.product_id = products.id         WHERE order_items.order_id = ?         FOR UPDATE");
        $a->bind_param("i", $y);
        $a->execute();
        $b = $a->get_result();
        $d = [];
        while ($c = $b->fetch_assoc()) {
            // CHECK QUANTITY         
            if ($c["quantity"] < 1) {
                throw new Exception("Invalid product quantity.");
            }
            // CHECK STOCK ONLY FOR REGULAR PRODUCTS        
            if (!$c["is_preorder"] && $c["quantity"] > $c["stock"]) {
                throw new Exception("Insufficient product stock.");
            }
            $d[] = $c;
        }
        $a->close();
        // CHECK ORDER ITEMS    
        if (empty($d)) {
            throw new Exception("No products found in this order.");
        }
        // DEDUCT STOCK FROM REGULAR PRODUCTS ONLY    
        $a = $connection->prepare("UPDATE products         SET stock = stock - ?         WHERE id = ? AND stock >= ?");
        foreach ($d as $c) {
            // SKIP PRE-ORDER PRODUCTS         
            if ($c["is_preorder"]) {
                continue;
            }
            $e = (int) $c["quantity"];
            $f = (int) $c["product_id"];
            $a->bind_param("iii", $e, $f, $e);
            $a->execute();
            if ($a->affected_rows !== 1) {
                throw new Exception("Unable to update product stock.");
            }
        }
        $a->close();
        // UPDATE PAYMENT STATUS     
        $a = $connection->prepare("UPDATE payments         SET payment_status = 'paid',             paid_at = NOW()         WHERE order_id = ? AND payment_status = 'pending'");
        $a->bind_param("i", $y);
        $a->execute();
        if ($a->affected_rows !== 1) {
            throw new Exception("Payment confirmation failed.");
        }
        $a->close();
        // UPDATE ORDER STATUS    
        $a = $connection->prepare("UPDATE orders         SET status = 'paid'         WHERE id = ? AND user_id = ?");
        $a->bind_param("ii", $y, $x);
        $a->execute();
        $a->close();
        // SAVE EVERYTHING    
        $connection->commit();
        // GO TO RECEIPT    
        header("Location: receipt.php?order_id=" . $y);
        exit;
    } catch (Throwable $e) {
        // CANCEL DATABASE CHANGES    
        $connection->rollback();      ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Error | BodyVault</title>

    <?php include "components/css.php"; ?>
</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="payment">

        <div class="payment__message">

            <h3>TRANSACTION FAILED</h3>

            <p>
                <?php echo htmlspecialchars($e->getMessage()); ?>
            </p>

            <a
                href="payment.php?order_id=<?php echo (int) $y; ?>"
                class="btn">
                RETURN TO PAYMENT
            </a>

        </div>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>


<?php  }  ?>