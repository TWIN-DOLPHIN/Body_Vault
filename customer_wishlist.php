<?php
include_once "components/auth.php";

// LOGIN CHECK
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$x = (int) $_SESSION["user_id"];

// GET WISHLIST PRODUCTS
$y = $connection->prepare("
    SELECT p.*
    FROM wishlist w
    INNER JOIN products p ON w.product_id = p.id
    WHERE w.user_id = ?
    ORDER BY w.id DESC
");

$y->bind_param("i", $x);
$y->execute();

$z = $y->get_result();
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>

<?php include "components/header.php"; ?>
<?php include "components/navbar.php"; ?>

<section class="heading">
    <h3>My Wishlist</h3>
    <p><a href="index.php">Home</a> / <span>Wishlist</span></p>
</section>

<section class="products">

    <div class="title">
        <span>Personal Watchlist</span>
        <a href="shop.php">Return to Shop</a>
    </div>

    <div class="box__container"
        data-list="wishlist"
        data-empty-title="No Wishlist Records detected"
        data-empty-message="Either you're innocent, or someone has already cleaned up the evidence">

        <?php if ($z->num_rows > 0) { ?>

            <?php while ($e = $z->fetch_assoc()) { ?>

                <div class="box">

                    <div class="icons">

                        <a href="product_detail.php?id=<?php echo $e['id']; ?>"
                            class="ri-eye-line"></a>

                        <!-- REMOVE WISHLIST -->
                        <form action="save_product.php" method="POST">
                            <input type="hidden" name="product_id"
                                value="<?php echo $e['id']; ?>">

                            <button class="btn active" type="submit"
                                name="action" value="wishlist">
                                <i class="ri-bookmark-line active"></i>
                            </button>
                        </form>

                    </div>

                    <div class="image">
                        <span class="tag">
                            <?php echo htmlspecialchars($e['tag']); ?>
                        </span>

                        <img src="<?php echo htmlspecialchars($e['image']); ?>"
                            alt="<?php echo htmlspecialchars($e['name']); ?>">
                    </div>

                    <div class="content">
                        <h3><?php echo htmlspecialchars($e['name']); ?></h3>

                        <div class="card__wrapper">
                            <div class="price">
                                <?php echo number_format($e['price'], 0); ?> BTC
                            </div>

                            <div class="quantity">
                                Qty: <?php echo str_pad($e['stock'], 2, '0', STR_PAD_LEFT); ?>
                            </div>
                        </div>
                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty__state">
                <h3>No Wishlist Records detected</h3>
                <p>Either you're innocent, or someone has already cleaned up the evidence</p>
                <a href="shop.php" class="btn">Explore Inventory</a>
            </div>

        <?php } ?>

    </div>

</section>

<?php $y->close(); ?>

<?php include "components/footer.php"; ?>
<?php include "components/js.php"; ?>

</body>

</html>