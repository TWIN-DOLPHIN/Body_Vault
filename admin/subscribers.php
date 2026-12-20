<?php
include_once "components/auth.php";
?>
<?php


$x = $connection->query(
    "SELECT * FROM subscribers ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers | BodyVault</title>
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
                        <h3>newsletter subscribers</h3>
                    </div>

                    <div class="panel__body flush">

                        <table class="admin__table">

                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>email</th>
                                    <th>subscribed at</th>
                                    <th>actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($x && $x->num_rows > 0): ?>

                                    <?php while ($b = $x->fetch_assoc()): ?>

                                        <tr>

                                            <td>#<?php echo (int)$b['id']; ?></td>

                                            <td style="text-transform:none;">
                                                <?php echo htmlspecialchars($b['email']); ?>
                                            </td>

                                            <td style="text-transform:none;">
                                                <?php echo htmlspecialchars($b['created_at']); ?>
                                            </td>

                                            <td>
                                                <div class="table__actions">

                                                    <a class="admin__btn sm danger"
                                                        href="subscriber_delete.php?id=<?php echo (int)$b['id']; ?>">

                                                        <i class="ri-delete-bin-line"></i> delete

                                                    </a>

                                                </div>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="4">No subscribers found.</td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </main>

            <?php include "components/footer.php"; ?>

        </div>

    </div>

    <?php include "components/js.php"; ?>

</body>
</html>