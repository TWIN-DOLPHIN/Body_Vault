<?php
include_once "components/auth.php";

$x = $connection->query(
    "SELECT * FROM blogs WHERE status = 'Published' ORDER BY id ASC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>our blogs</h3>
        <p><a href="index.php">home</a> / <span>blog</span></p>
    </section>

    <section class="blog">

        <div class="archive__header">
            <h1>BODYVAULT // ARCHIVE DIVISION</h1>
            <p>UNAUTHORIZED ACCESS IS PROHIBITED</p>

            <div class="archive__meta">
                <span>ESTABLISHED: 08.08.1988</span>
                <span>FOUNDING AUTHORITY: NAZER</span>
                <span>ARCHIVE STATUS: ACTIVE</span>
            </div>
        </div>

        <div class="box__container">

            <?php if ($x && $x->num_rows > 0) { ?>

                <?php while ($a = $x->fetch_assoc()) { ?>

                    <div class="box">

                        <div class="image">
                            <img src="<?php echo htmlspecialchars($a['image']); ?>"
                                alt="<?php echo htmlspecialchars($a['title']); ?>">
                        </div>

                        <div class="content">

                            <span class="archive__stamp">
                                <?php echo htmlspecialchars(strtoupper($a['classification'])); ?>
                            </span>

                            <span class="archive__number">
                                BV-SCA-<?php echo str_pad($a['id'], 3, '0', STR_PAD_LEFT); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars(strtoupper($a['title'])); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($a['description']); ?>
                            </p>

                            <div class="icons">
                                <a href="#">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo strtoupper(date('d M, Y', strtotime($a['created_at']))); ?>
                                </a>

                                <a href="#">
                                    <i class="fas fa-user-secret"></i>
                                    BY <?php echo htmlspecialchars(strtoupper($a['author'])); ?>
                                </a>
                            </div>

                            <a href="blog_detail.php?id=<?php echo $a['id']; ?>"
                                class="btn">READ FILE</a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No published archive records are currently available.</p>

            <?php } ?>

        </div>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>