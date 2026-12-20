<div id="closer" class="ri-close-line"></div>

<nav class="navbar">

    <a href="index.php">home</a>
    <a href="shop.php">shop</a>
    <a href="about.php">about</a>
    <a href="team.php">team</a>
    <a href="blog.php">blog</a>
    <a href="contact.php">contact</a>

    <?php if (isset($_SESSION["user_id"])) { ?>
        <a href="order_history.php">order history</a>
    <?php } ?>

</nav>