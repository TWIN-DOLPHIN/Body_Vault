<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: products.php");
    exit;
}
$q = $connection->prepare("SELECT * FROM products WHERE id=?");
$q->bind_param("i", $id);
$q->execute();
$a = $q->get_result()->fetch_assoc();
$q->close();
if (!$a) {
    header("Location: products.php");
    exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!admin_check_token()) $error = "Security token expired.";
    else {
        try {
            $q = $connection->prepare("DELETE FROM products WHERE id=?");
            $q->bind_param("i", $id);
            $q->execute();
            $q->close();
            admin_flash("Record deleted.");
            header("Location: products.php");
            exit;
        } catch (Throwable $e) {
            $error = "This record cannot be deleted because other records may depend on it.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>delete product</h3><a href="products.php" class="admin__btn sm ghost">cancel</a>
                    </div>
                    <div class="panel__body"><?php if ($error): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><p style="font-size:1.5rem;color:var(--text-muted);margin-bottom:1.6rem;">Are you sure you want to delete this record?</p>
                        <table class="admin__table" style="margin-bottom:2rem;">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td>#<?= (int)$a['id'] ?></td>
                                </tr>
                                <tr>
                                    <th>Product</th>
                                    <td><?= admin_e($a["name"]) ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <form method="post" class="table__actions"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>"><button type="submit" class="admin__btn danger"><i class="ri-delete-bin-line"></i> confirm delete</button><a href="products.php" class="admin__btn ghost">cancel</a></form>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>