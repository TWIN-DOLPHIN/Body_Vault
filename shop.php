<?php
include_once "components/auth.php";

$x = $connection->query("SELECT * FROM products WHERE category = 'VIP' ORDER BY id ASC");

$y = $connection->query("SELECT * FROM products WHERE category = 'Regular' ORDER BY id ASC");

// CHECK FAVORITES
$e = [];

if (isset($_SESSION["user_id"])) {

    $b = $connection->prepare(
        "SELECT product_id FROM favorites WHERE user_id = ?"
    );

    $b->bind_param("i", $_SESSION["user_id"]);
    $b->execute();

    $c = $b->get_result();

    while ($d = $c->fetch_assoc()) {
        $e[$d["product_id"]] = true;
    }

    $b->close();
}

// CHECK WISHLIST
$f = [];

if (isset($_SESSION["user_id"])) {

    $b = $connection->prepare(
        "SELECT product_id FROM wishlist WHERE user_id = ?"
    );

    $b->bind_param("i", $_SESSION["user_id"]);
    $b->execute();

    $c = $b->get_result();

    while ($d = $c->fetch_assoc()) {
        $f[$d["product_id"]] = true;
    }

    $b->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>Classified Inventory</h3>
        <p><a href="index.php">Home</a> / <span>shop</span></p>
    </section>

    <!-- VIP INVENTORY -->
    <section class="products vip__product">
        <div class="title">
            <span>VIP Inventory</span>
            <a href="#">Restricted Access</a>
        </div>

        <div class="box__container">

            <?php while ($a = $x->fetch_assoc()) { ?>

                <div class="box <?php echo $a['id'] == 1 ? 'vip__featured' : ''; ?>">

                    <div class="icons">

                        <a href="product_detail.php?id=<?php echo $a['id']; ?>"
                            class="ri-eye-line"></a>

                        <form action="save_product.php" method="POST">
                            <input type="hidden" name="product_id"
                                value="<?php echo $a['id']; ?>">

                            <button class="btn" type="submit" name="action" value="favorite">
                                <i class="ri-heart-line <?php echo isset($e[$a['id']]) ? 'active' : ''; ?>"></i>
                            </button>
                        </form>

                        <form action="save_product.php" method="POST">
                            <input type="hidden" name="product_id"
                                value="<?php echo $a['id']; ?>">

                            <button class="btn" type="submit" name="action" value="wishlist">
                                <i class="ri-bookmark-line <?php echo isset($f[$a['id']]) ? 'active' : ''; ?>"></i>
                            </button>
                        </form>

                    </div>

                    <div class="image">
                        <span class="tag"><?php echo htmlspecialchars($a['tag']); ?></span>

                        <img src="<?php echo htmlspecialchars($a['image']); ?>"
                            alt="<?php echo htmlspecialchars($a['name']); ?>">
                    </div>

                    <div class="content">
                        <h3><?php echo htmlspecialchars($a['name']); ?></h3>

                        <div class="card__wrapper">
                            <div class="price">
                                <?php echo number_format($a['price'], 0); ?> BTC
                            </div>

                            <div class="quantity">
                                Qty: <?php echo str_pad($a['stock'], 2, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>
                    </div>

                </div>

            <?php } ?>

        </div>
    </section>

    <!-- REGULAR INVENTORY -->
    <section class="products">
        <div class="box__container">

            <?php while ($a = $y->fetch_assoc()) { ?>

                <div class="box">

                    <div class="icons">

                        <a href="product_detail.php?id=<?php echo $a['id']; ?>"
                            class="ri-eye-line"></a>

                        <form action="save_product.php" method="POST">
                            <input type="hidden" name="product_id"
                                value="<?php echo $a['id']; ?>">

                            <button class="btn" type="submit" name="action" value="favorite">
                                <i class="ri-heart-line <?php echo isset($e[$a['id']]) ? 'active' : ''; ?>"></i>
                            </button>
                        </form>

                        <form action="save_product.php" method="POST">
                            <input type="hidden" name="product_id"
                                value="<?php echo $a['id']; ?>">

                            <button class="btn" type="submit" name="action" value="wishlist">
                                <i class="ri-bookmark-line <?php echo isset($f[$a['id']]) ? 'active' : ''; ?>"></i>
                            </button>
                        </form>

                    </div>

                    <div class="image">
                        <span class="tag"><?php echo htmlspecialchars($a['tag']); ?></span>

                        <img src="<?php echo htmlspecialchars($a['image']); ?>"
                            alt="<?php echo htmlspecialchars($a['name']); ?>">
                    </div>

                    <div class="content">
                        <h3><?php echo htmlspecialchars($a['name']); ?></h3>

                        <div class="card__wrapper">
                            <div class="price">
                                <?php echo number_format($a['price'], 0); ?> BTC
                            </div>

                            <div class="quantity">
                                Qty: <?php echo str_pad($a['stock'], 2, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>
                    </div>

                </div>

            <?php } ?>

        </div>
    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>
</html>