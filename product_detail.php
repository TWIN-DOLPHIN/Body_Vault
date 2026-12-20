<?php include_once "components/auth.php";  $x = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);  $a = null; $y = 0; $z = 0; 
 
 // GET PRODUCT 
 if ($x) {      $b = $connection->prepare(         "SELECT * FROM products WHERE id = ?"     );      $b->bind_param("i", $x);     $b->execute();      $c = $b->get_result();     $a = $c->fetch_assoc();      $b->close(); }  
 // CHECK CUSTOMER CART 
 if ($a && isset($_SESSION["user_id"])) {      $b = $connection->prepare(         "SELECT quantity FROM cart         WHERE user_id = ? AND product_id = ?"     );      $b->bind_param("ii", $_SESSION["user_id"], $x);     $b->execute();      $c = $b->get_result()->fetch_assoc();      if ($c) {         $y = (int) $c["quantity"];     }      $b->close(); } 
  // CHECK PRE-ORDER STATUS
   $preorder = false;  if ($a) {      $preorder = (int) $a["preorder_available"] === 1;      $z = max(0, (int) $a["stock"] - $y); } ?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?php echo $a ? htmlspecialchars($a['name']) : 'Product Not Found'; ?> | BodyVault
</title>

<link rel="icon" href="images/bb-jolly-roger.gif">

<?php include "components/css.php"; ?>

</head>

<body>

<?php include "components/header.php"; ?>
<?php include "components/navbar.php"; ?>

<section class="heading">

    <h3>product detail</h3>

    <p>
        <a href="index.php">home</a> /
        <a href="shop.php">shop</a> /
        <span>detail</span>
    </p>

</section>

<?php if ($a) { ?>

    <section class="product__detail">

        <div class="image">

            <img
                src="<?php echo htmlspecialchars($a['image']); ?>"
                alt="<?php echo htmlspecialchars($a['name']); ?>">

        </div>

        <div class="content">

            <h3>
                <?php echo htmlspecialchars($a['name']); ?>
            </h3>

            <!-- PRICE -->
            <div class="price">

                <?php if ($preorder) { ?>

                    PRICE: UPON REQUEST

                <?php } else { ?>

                    <?php echo number_format($a['price'], 0); ?> BTC

                <?php } ?>

            </div>

            <!-- AVAILABILITY -->
            <?php if ($preorder) { ?>

                <div class="quantity">
                    PRE-ORDER AVAILABLE
                </div>

            <?php } else { ?>

                <div class="quantity">
                    QTY: <?php echo str_pad($z, 2, '0', STR_PAD_LEFT); ?>
                </div>

            <?php } ?>

            <!-- DESCRIPTION -->
            <p>
                <?php echo nl2br(htmlspecialchars($a['description'])); ?>
            </p>

            <!-- CUSTOMER ACTIONS -->
            <?php if (!isset($_SESSION["user_id"])) { ?>

                <a href="login.php" class="btn">

                    LOGIN TO <?php echo $preorder ? 'PRE-ORDER' : 'ADD CART'; ?>

                </a>

            <?php } else { ?>

                <!-- PRE-ORDER -->
                <?php if ($preorder) { ?>

                    <form action="add2cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo $a['id']; ?>">

                        <input
                            type="hidden"
                            name="return_to"
                            value="product_detail.php?id=<?php echo $a['id']; ?>">

                        <input
                            type="hidden"
                            name="preorder"
                            value="1">

                        <button type="submit" class="btn">
                            PRE-ORDER NOW
                        </button>

                    </form>

                <!-- OUT OF STOCK -->
                <?php } elseif ($z < 1) { ?>

                    <button type="button" class="btn" disabled>

                        <?php echo $y > 0 ? 'STOCK LIMIT REACHED' : 'OUT OF STOCK'; ?>

                    </button>

                <!-- ADD TO CART -->
                <?php } else { ?>

                    <form action="add2cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo $a['id']; ?>">

                        <input
                            type="hidden"
                            name="return_to"
                            value="product_detail.php?id=<?php echo $a['id']; ?>">

                        <button
                            type="submit"
                            class="btn <?php echo $y > 0 ? 'active' : ''; ?>">

                            <?php if ($y > 0) { ?>

                                ADD MORE ×<?php echo $y; ?>

                            <?php } else { ?>

                                ADD TO CART

                            <?php } ?>

                        </button>

                    </form>

                <?php } ?>

                <!-- REMOVE FROM CART -->
                <?php if ($y > 0 && !$preorder) { ?>

                    <form action="remove_cart.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo $a['id']; ?>">

                        <input
                            type="hidden"
                            name="return_to"
                            value="product_detail.php?id=<?php echo $a['id']; ?>">

                        <button type="submit" class="btn remove__btn">
                            REMOVE FROM CART
                        </button>

                    </form>

                <?php } ?>

            <?php } ?>

            <a href="shop.php" class="btn">
                Return to inv
            </a>

        </div>

    </section>

<?php } else { ?>

    <!-- PRODUCT NOT FOUND -->
    <section class="product__detail">

        <div class="content">

            <h3>Product Not Found</h3>

            <p>
                This inventory record does not exist or is unavailable.
            </p>

            <a href="shop.php" class="btn">
                Return to inv
            </a>

        </div>

    </section>

<?php } ?>

<?php include "components/footer.php"; ?>
<?php include "components/js.php"; ?>

</body>

</html>