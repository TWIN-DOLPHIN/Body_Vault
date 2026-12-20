<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
?>
<?php


$x = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$a = null;

if ($x) {
    $b = $connection->prepare(
        "SELECT * FROM subscribers WHERE id = ?"
    );

    $b->bind_param("i", $x);
    $b->execute();

    $c = $b->get_result();
    $a = $c->fetch_assoc();

    $b->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {
    if (!admin_check_token()) { header("Location: subscribers.php"); exit; }
    $x = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($x) {
        $b = $connection->prepare(
            "DELETE FROM subscribers WHERE id = ?"
        );

        $b->bind_param("i", $x);
        $b->execute();
        $b->close();
    }

    header("Location: subscribers.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Subscriber | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">

    <div class="admin__shell">

        <?php include "components/sidebar.php"; ?>

        <div class="admin__main">

            <?php include "components/topbar.php"; ?>

            <main class="admin__content">

                <div class="panel">

                    <div class="panel__head">
                        <h3>delete subscriber</h3>
                        <a href="subscribers.php" class="admin__btn sm ghost">cancel</a>
                    </div>

                    <div class="panel__body">

                        <?php if ($a): ?>

                            <p style="font-size:1.5rem;color:var(--text-muted);margin-bottom:1.6rem;">
                                Are you sure you want to delete this subscriber?
                            </p>

                            <table class="admin__table" style="margin-bottom:2rem;">

                                <thead>
                                    <tr>
                                        <th>field</th>
                                        <th>value</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>ID</td>
                                        <td style="text-transform:none;">#<?php echo (int)$a['id']; ?></td>
                                    </tr>

                                    <tr>
                                        <td>Email</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['email']); ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Subscribed at</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['created_at']); ?>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                            <form method="post" class="table__actions">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(admin_token()); ?>">

                                <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">

                                <button type="submit" name="delete" class="admin__btn danger">
                                    <i class="ri-delete-bin-line"></i> confirm delete
                                </button>

                                <a href="subscribers.php" class="admin__btn ghost">cancel</a>

                            </form>

                        <?php else: ?>

                            <p style="font-size:1.5rem;color:var(--text-muted);">
                                Subscriber not found.
                            </p>

                            <a href="subscribers.php" class="admin__btn ghost">
                                back to subscribers
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </main>

            <?php include "components/footer.php"; ?>

        </div>

    </div>

    <?php include "components/js.php"; ?>

</body>
</html>