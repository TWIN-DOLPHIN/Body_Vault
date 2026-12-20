<?php include_once "components/auth.php";
// LOGIN CHECK 
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$x = (int) $_SESSION["user_id"];
// GET FAVORITES 
$y = $connection->prepare("     SELECT p.*, f.id AS saved_id     FROM favorites f     INNER JOIN products p ON f.product_id = p.id     WHERE f.user_id = ?     ORDER BY f.id DESC ");
$y->bind_param("i", $x);
$y->execute();
$a = $y->get_result();
// GET WISHLIST 
$b = $connection->prepare("     SELECT p.*, w.id AS saved_id     FROM wishlist w     INNER JOIN products p ON w.product_id = p.id     WHERE w.user_id = ?     ORDER BY w.id DESC ");
$b->bind_param("i", $x);
$b->execute();
$c = $b->get_result();
// GET RECEIPTS 
$l = $connection->prepare("     SELECT *     FROM orders     WHERE user_id = ?     ORDER BY id DESC ");
$l->bind_param("i", $x);
$l->execute();
$m = $l->get_result(); ?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity | BodyVault</title> <?php include_once "components/css.php"; ?>
</head>

<body>

    <?php include_once "components/header.php"; ?>

    <?php include_once "components/navbar.php"; ?>

    <section class="products">

        <h1 class="heading">
            <?php echo htmlspecialchars($_SESSION["username"]); ?>
            <span>Activity</span>
        </h1>

        <!-- FAVORITES -->
        <h2 class="sub__heading">Favorite Records</h2>

        <div class="box__container"
            data-list="favorite"
            data-empty-title="No Favorites Found"
            data-empty-message="Either you're innocent, or someone has already cleaned up the evidence.">

            <?php if ($a->num_rows > 0) { ?>

                <?php while ($n = $a->fetch_assoc()) { ?>

                    <div class="box">

                        <div class="icons">

                            <a href="product_detail.php?id=<?php echo $n['id']; ?>"
                                class="ri-eye-line"></a>

                            <form action="save_product.php" method="POST">
                                <input type="hidden" name="product_id"
                                    value="<?php echo $n['id']; ?>">

                                <button class="btn active" type="submit"
                                    name="action" value="favorite">
                                    <i class="ri-heart-line active"></i>
                                </button>
                            </form>

                        </div>

                        <div class="image">

                            <span class="tag">
                                <?php echo htmlspecialchars($n['tag']); ?>
                            </span>

                            <img src="<?php echo htmlspecialchars($n['image']); ?>"
                                alt="<?php echo htmlspecialchars($n['name']); ?>">

                        </div>

                        <div class="content">

                            <h3><?php echo htmlspecialchars($n['name']); ?></h3>

                            <div class="card__wrapper">

                                <div class="price">
                                    <?php echo number_format($n['price'], 0); ?> BTC
                                </div>

                                <div class="quantity">
                                    Qty: <?php echo str_pad($n['stock'], 2, '0', STR_PAD_LEFT); ?>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="empty__state">
                    <h3>No Favorites Found</h3>
                    <p>Either you're innocent, or someone has already cleaned up the evidence.</p>
                    <a href="shop.php" class="btn">Explore Inventory</a>
                </div>

            <?php } ?>

        </div>


        <!-- WISHLIST -->
        <h2 class="sub__heading">Wishlist Records</h2>

        <div class="box__container"
            data-list="wishlist"
            data-empty-title="No Wishlist Detected"
            data-empty-message="Either you're innocent, or someone has already cleaned up the evidence.">

            <?php if ($c->num_rows > 0) { ?>

                <?php while ($o = $c->fetch_assoc()) { ?>

                    <div class="box">

                        <div class="icons">

                            <a href="product_detail.php?id=<?php echo $o['id']; ?>"
                                class="ri-eye-line"></a>

                            <form action="save_product.php" method="POST">
                                <input type="hidden" name="product_id"
                                    value="<?php echo $o['id']; ?>">

                                <button class="btn active" type="submit"
                                    name="action" value="wishlist">
                                    <i class="ri-bookmark-line active"></i>
                                </button>
                            </form>

                        </div>

                        <div class="image">

                            <span class="tag">
                                <?php echo htmlspecialchars($o['tag']); ?>
                            </span>

                            <img src="<?php echo htmlspecialchars($o['image']); ?>"
                                alt="<?php echo htmlspecialchars($o['name']); ?>">

                        </div>

                        <div class="content">

                            <h3><?php echo htmlspecialchars($o['name']); ?></h3>

                            <div class="card__wrapper">

                                <div class="price">
                                    <?php echo number_format($o['price'], 0); ?> BTC
                                </div>

                                <div class="quantity">
                                    Qty: <?php echo str_pad($o['stock'], 2, '0', STR_PAD_LEFT); ?>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="empty__state">
                    <h3>No Wishlist Detected</h3>
                    <p>Either you're innocent, or someone has already cleaned up the evidence.</p>
                    <a href="shop.php" class="btn">Explore Inventory</a>
                </div>

            <?php } ?>

        </div>


        <!-- RECEIPTS -->
        <h2 class="sub__heading">Receipt Records</h2>

        <div class="activity__receipts">

            <?php if ($m->num_rows > 0) { ?>

                <?php while ($p = $m->fetch_assoc()) { ?>

                    <div class="receipt__item">

                        <h3>RECEIPT #<?php echo $p['id']; ?></h3>

                        <p>
                            Order Date:
                            <?php echo htmlspecialchars($p['created_at']); ?>
                        </p>

                        <p>
                            Status:
                            <?php echo htmlspecialchars($p['status']); ?>
                        </p>

                        <a href="receipt.php?order_id=<?php echo $p['id']; ?>"
                            class="btn">
                            View Receipt
                        </a>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="empty__state">
                    <h3>No Receipt Records Found</h3>
                    <p>Every transaction leaves a trace. Yours hasn't appeared yet.</p>
                </div>

            <?php } ?>

        </div>

    </section>

    <?php
    $y->close();
    $b->close();
    $l->close();
    ?>

    <?php include_once "components/footer.php"; ?>

    <?php include_once "components/js.php"; ?>

</body>

</html>