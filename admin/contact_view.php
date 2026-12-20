<?php
include_once "components/auth.php";
?>
<?php


$x = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$a = null;

if ($x) {
    $b = $connection->prepare(
        "SELECT * FROM contacts WHERE id = ?"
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contact | BodyVault</title>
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
                        <h3>contact message</h3>

                        <div class="table__actions">
                            <a href="contacts.php" class="admin__btn sm ghost">back</a>

                            <?php if ($a): ?>
                                <a href="contact_delete.php?id=<?php echo (int)$a['id']; ?>"
                                    class="admin__btn sm danger">
                                    <i class="ri-delete-bin-line"></i> delete
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="panel__body">

                        <?php if ($a): ?>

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
                                        <td style="text-transform:none;">
                                            #<?php echo (int)$a['id']; ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Name</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['name']); ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Number</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['phone'] ?? ''); ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Email</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['email']); ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Subject</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['subject'] ?: 'Not specified'); ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Date</td>
                                        <td style="text-transform:none;">
                                            <?php echo htmlspecialchars($a['created_at']); ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <p style="font-size:1.5rem;color:var(--text-muted);line-height:1.7;">
                                <?php echo nl2br(htmlspecialchars($a['message'])); ?>
                            </p>

                        <?php else: ?>

                            <p>Contact message not found.</p>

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