<?php
include_once "components/auth.php";

$x = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$a = null;

if ($x) {
    $b = $connection->prepare(
        "SELECT * FROM blogs
         WHERE id = ? AND status = 'Published'"
    );

    $b->bind_param("i", $x);
    $b->execute();

    $c = $b->get_result();
    $a = $c->fetch_assoc();

    $b->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $a ? htmlspecialchars($a['title']) : 'Archive Not Found'; ?> | BodyVault
    </title>

    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>

    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="archive__header blogd">
        <h1>BODYVAULT // ARCHIVE DIVISION</h1>
        <p>UNAUTHORIZED ACCESS IS PROHIBITED</p>

        <div class="archive__meta">
            <span>ESTABLISHED: 08.08.1988</span>
            <span>FOUNDING AUTHORITY: NAZER</span>
            <span>ARCHIVE STATUS: ACTIVE</span>
        </div>
    </section>

    <?php if ($a) { ?>

        <section class="blog__detail">

            <div class="document__header">

                <div class="document__top">
                    <span>
                        BV-SCA-<?php echo str_pad($a['id'], 3, '0', STR_PAD_LEFT); ?>
                    </span>

                    <span class="document__stamp">
                        <?php echo htmlspecialchars(strtoupper($a['classification'])); ?>
                    </span>
                </div>

                <h1><?php echo htmlspecialchars(strtoupper($a['title'])); ?></h1>

                <p>BODYVAULT INTERNAL ARCHIVE</p>

            </div>

            <div class="image">
                <img
                    src="<?php echo htmlspecialchars($a['image']); ?>"
                    alt="<?php echo htmlspecialchars($a['title']); ?>">
            </div>

            <div class="content">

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

                <div class="document__body">
                    <?php echo nl2br(htmlspecialchars($a['content'])); ?>
                </div>

                <?php if ((int) $a['id'] !== 6) { ?>

                    <form action="submit_project_preorder.php" method="POST">

                        <input
                            type="hidden"
                            name="blog_id"
                            value="<?php echo (int) $a['id']; ?>">

                        <button type="submit" class="btn">
                            PRE-ORDER NOW
                        </button>

                    </form>

                <?php } ?>

                <a href="blog.php" class="btn">RETURN TO ARCHIVE</a>

            </div>

        </section>

    <?php } else { ?>

        <section class="blog__detail">
            <div class="content">
                <h1>ARCHIVE NOT FOUND</h1>

                <p>
                    This archive record does not exist,
                    or its publication has been restricted.
                </p>

                <a href="blog.php" class="btn">RETURN TO ARCHIVE</a>
            </div>
        </section>

    <?php } ?>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>