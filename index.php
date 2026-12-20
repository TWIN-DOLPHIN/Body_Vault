<?php
include_once "components/auth.php";

$x = $connection->query(
    "SELECT * FROM products WHERE category = 'VIP' ORDER BY id ASC"
);

$y = $connection->query(
    "SELECT * FROM products WHERE id IN (7, 10, 11)
    ORDER BY FIELD(id, 7, 10, 11)"
);
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Home | BodyVault</title>
<link rel="icon" href="images/bb-jolly-roger.gif">

<?php include "components/css.php"; ?>

</head>

<body>
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

<section class="home">
    <div class="slides__container">

        <?php while ($a = $x->fetch_assoc()) { ?>

            <?php
            $b = preg_split('/(?<=[.!?])\s+/', trim($a['description']), 3);
            $b = implode(' ', array_slice($b, 0, 2));
            ?>

            <a href="product_detail.php?id=<?php echo $a['id']; ?>"
                class="slide <?php echo $a['id'] == 1 ? 'active' : ''; ?>">

                <div class="content">
                    <span>
                        VIP Inventory / <?php echo str_pad($a['id'], 3, '0', STR_PAD_LEFT); ?>
                    </span>

                    <h3><?php echo htmlspecialchars($a['name']); ?></h3>

                    <p>
                        <?php echo htmlspecialchars($b); ?>
                        <span>See More →</span>
                    </p>
                </div>

                <div class="image">
                    <img src="<?php echo htmlspecialchars($a['image']); ?>"
                        alt="<?php echo htmlspecialchars($a['name']); ?>">
                </div>

            </a>

        <?php } ?>

    </div>

    <div id="slide-next" onclick="next()" class="ri-arrow-right-line"></div>
    <div id="slide-prev" onclick="prev()" class="ri-arrow-left-line"></div>
</section>

<section class="products">
    <div class="heading">
        <span>Selected Inventory</span>
        <h3>Featured Products</h3>
    </div>

    <div class="index__container">

        <?php while ($a = $y->fetch_assoc()) { ?>

            <a href="shop.php" class="box">

                <div class="image">
                    <img src="<?php echo htmlspecialchars($a['image']); ?>"
                        alt="<?php echo htmlspecialchars($a['name']); ?>">
                </div>

                <div class="content">
                    <span><?php echo htmlspecialchars($a['tag']); ?></span>

                    <h3><?php echo htmlspecialchars($a['name']); ?></h3>

                    <div class="price">
                        <?php echo number_format($a['price'], 0); ?> BTC
                    </div>
                </div>

            </a>

        <?php } ?>

    </div>
</section>

<section class="discover">
    <div class="heading">
        <span>Know The Network</span>
        <h3>Beyond The Inventory</h3>
    </div>

    <div class="discover__container">

        <!-- ABOUT -->
        <a href="about.php" class="discover__banner">
            <img src="images/cat_tower.png" alt="About BodyVault">

            <div class="content">
                <span>FILE 001 / CLASSIFIED</span>
                <h3>Behind The Vault</h3>
                <p>
                    Every body has its own value.
                    Discover the network behind BodyVault.
                </p>
            </div>
        </a>

        <!-- BLOG -->
        <a href="blog.php" class="discover__banner">
            <img src="images/blog_blog.png" alt="BodyVault Blog">

            <div class="content">
                <span>FILE 002 / RESTRICTED</span>
                <h3>Network Archives</h3>
                <p>
                    Reports, records and information
                    from inside the network.
                </p>
            </div>
        </a>

        <!-- CONTACT -->
        <a href="contact.php" class="discover__banner">
            <img src="images/contact.png" alt="Contact BodyVault">

            <div class="content">
                <span>FILE 003 / CONFIDENTIAL</span>
                <h3>Contact The Network</h3>
                <p>
                    Need assistance?
                    Establish a communication channel.
                </p>
            </div>
        </a>

    </div>
</section>

<?php include "components/footer.php"; ?>
<?php include "components/js.php"; ?>

</body>
</html>