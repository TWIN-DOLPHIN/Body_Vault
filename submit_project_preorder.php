<?php include_once "components/auth.php";
// LOGIN CHECK
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
// POST CHECK 
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: blog.php");
    exit;
}
$x = (int) $_SESSION["user_id"];
$y = filter_input(INPUT_POST, "blog_id", FILTER_VALIDATE_INT);
// VALIDATE PROJECT 
if (!$y || $y === 6) {
    header("Location: blog.php");
    exit;
}
try {
    $connection->begin_transaction();
    // GET PROJECT    
    $a = $connection->prepare("SELECT id, title          FROM blogs          WHERE id = ?          AND status = 'Published'          AND id != 6");
    $a->bind_param("i", $y);
    $a->execute();
    $b = $a->get_result();
    $c = $b->fetch_assoc();
    $a->close();
    if (!$c) {
        throw new Exception("Project not found.");
    }
    // CREATE PRE-ORDER REQUEST     
    $a = $connection->prepare("INSERT INTO orders         (user_id, total_btc, status, order_type, preorder_status)         VALUES (?, 0, 'pending', 'preorder', 'awaiting_release')");
    $a->bind_param("i", $x);
    $a->execute();
    $d = $connection->insert_id;
    $a->close();
    // SAVE PROJECT DETAILS     
    $a = $connection->prepare("INSERT INTO order_items         (             order_id,             product_id,             product_name,             price_btc,             quantity,             subtotal_btc,             is_preorder         )         VALUES (?, 0, ?, 0, 1, 0, 1)");
    $a->bind_param("is", $d, $c["title"]);
    $a->execute();
    $a->close();
    $connection->commit();      ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Pre-Order Submitted | BodyVault</title>

        <link rel="icon" href="images/bb-jolly-roger.gif">
        <?php include "components/css.php"; ?>
    </head>

    <body>

        <?php include "components/header.php"; ?>
        <?php include "components/navbar.php"; ?>

        <section class="payment">

            <div class="payment__container">

                <div class="payment__header">
                    <span>BODYVAULT // PROJECT DIVISION</span>
                    <h3>PRE-ORDER RECEIVED</h3>
                    <p>REQUEST #<?php echo str_pad($d, 5, "0", STR_PAD_LEFT); ?></p>
                </div>

                <div class="payment__details">

                    <div class="payment__row">
                        <span>PROJECT</span>

                        <strong>
                            <?php echo htmlspecialchars($c["title"]); ?>
                        </strong>
                    </div>

                    <div class="payment__row">
                        <span>REQUEST STATUS</span>
                        <strong>AWAITING RELEASE</strong>
                    </div>

                </div>

                <div class="payment__notice">
                    <h4>REQUEST SUCCESSFULLY SUBMITTED</h4>

                    <p>
                        Your project pre-order request has been recorded.
                    </p>
                </div>

                <a href="order_history.php" class="btn">
                    VIEW ORDER HISTORY
                </a>

                <a href="blog.php" class="btn">
                    RETURN TO ARCHIVE
                </a>

            </div>

        </section>

        <?php include "components/footer.php"; ?>
        <?php include "components/js.php"; ?>

    </body>

    </html>

<?php

} catch (Throwable $e) {

    $connection->rollback();

    echo "Pre-order Error: " . htmlspecialchars($e->getMessage());
}

?>