<?php
include_once __DIR__ . "/connection.php";

$a = "";
$type = "";
$title = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["subscribe"])) {

    $x = trim($_POST["email"]);

    if (!filter_var($x, FILTER_VALIDATE_EMAIL)) {

        $a = "Invalid email address.";
        $type = "error";
        $title = "TRANSMISSION FAILED";

    } else {

        $b = $connection->prepare(
            "INSERT INTO subscribers (email) VALUES (?)"
        );

        $b->bind_param("s", $x);

        try {

            if ($b->execute()) {

                $a = "Thank you for joining our network!\nWe hope you don't step on a bee, step on a flea, or lose a knee! :3";

                $type = "success";
                $title = "WELCOME ABOARD";
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {

                $a = "This email is already subscribed.";

            } else {

                $a = "Subscription failed. Please try again.";
            }

            $type = "error";
            $title = "TRANSMISSION FAILED";
        }

        $b->close();
    }
}

// ACCOUNT LINKS
$x = "login.php";
$y = "login.php";
$z = "login.php";

if (isset($_SESSION["user_id"])) {
    $x = "customer_wishlist.php";
    $y = "customer_activity.php";
    $z = "customer_favourite.php";
}
?>

<section class="footer">

<div class="box__container">

<div class="box" id="footer_navigation">
    <h3>Navigation</h3>

    <a href="index.php"><i class="ri-arrow-right-line"></i> Home</a>
    <a href="shop.php"><i class="ri-arrow-right-line"></i> Shop</a>
    <a href="about.php"><i class="ri-arrow-right-line"></i> About</a>
    <a href="team.php"><i class="ri-arrow-right-line"></i> Team</a>
    <a href="blog.php"><i class="ri-arrow-right-line"></i> Archive</a>
    <a href="contact.php"><i class="ri-arrow-right-line"></i> Contact</a>
</div>

<div class="box" id="footer_account">
    <h3>Account Access</h3>

    <a href="<?php echo $x; ?>">
        <i class="ri-arrow-right-line"></i> My Wishlist
    </a>

    <a href="<?php echo $y; ?>">
        <i class="ri-arrow-right-line"></i> My Account
    </a>

    <a href="<?php echo $z; ?>">
        <i class="ri-arrow-right-line"></i> My Favorites
    </a>

    <a href="term.php">
        <i class="ri-arrow-right-line"></i> Terms of Use
    </a>

    <?php if (isset($_SESSION["user_id"])) { ?>
        <a href="logout.php">
            <i class="ri-arrow-right-line"></i> Logout
        </a>
    <?php } ?>
</div>

<div class="box" id="footer_networks">
    <h3>External Networks</h3>

    <a href="https://www.facebook.com/login/" target="_blank" rel="noopener noreferrer">
        <i class="ri-facebook-fill"></i> Facebook
    </a>

    <a href="https://x.com/i/flow/login" target="_blank" rel="noopener noreferrer">
        <i class="ri-twitter-fill"></i> Twitter
    </a>

    <a href="https://www.instagram.com/accounts/login/" target="_blank" rel="noopener noreferrer">
        <i class="ri-instagram-fill"></i> Instagram
    </a>

    <a href="https://www.linkedin.com/login" target="_blank" rel="noopener noreferrer">
        <i class="ri-linkedin-box-fill"></i> LinkedIn
    </a>

    <a href="https://www.pinterest.com/login/" target="_blank" rel="noopener noreferrer">
        <i class="ri-pinterest-fill"></i> Pinterest
    </a>
</div>

<div class="box" id="footer_updates">
    <h3>Network Updates</h3>

    <p>Receive classified updates from BodyVault.</p>

    <form method="post" action="">
        <input
            type="email"
            name="email"
            placeholder="Enter your email..."
            required
        >

        <input
            type="submit"
            name="subscribe"
            value="JOIN THE NETWORK"
            class="btn"
        >
    </form>
</div>

</div>

</section>

<section class="credit">
    Every Body Has Its Own Value. | <span>© 2026 BodyVault</span>
</section>

<?php if ($a != "") { ?>

<div class="auth__toast auth__toast--<?php echo htmlspecialchars($type); ?>" id="subscribe_toast">

<span class="auth__toast__icon">
    <?php echo $type == "success" ? "✔" : "✕"; ?>
</span>

<div class="auth__toast__content">
    <h3><?php echo htmlspecialchars($title); ?></h3>

    <p><?php echo nl2br(htmlspecialchars($a)); ?></p>
</div>

<button type="button" id="subscribe_close">&times;</button>

</div>

<?php } ?>

<script>
    const toast = document.getElementById("subscribe_toast");
    const close = document.getElementById("subscribe_close");

    if (toast) {

        const timer = setTimeout(function() {
            toast.classList.add("auth__toast--hide");
        }, 5000);

        close.addEventListener("click", function() {
            clearTimeout(timer);
            toast.classList.add("auth__toast--hide");
        });

        toast.addEventListener("transitionend", function() {
            if (toast.classList.contains("auth__toast--hide")) {
                toast.remove();
            }
        });
    }
</script>