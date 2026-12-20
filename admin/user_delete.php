<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || (int)$id === (int)$_SESSION["user_id"]) {
    header("Location: users.php");
    exit;
}
$q = $connection->prepare("SELECT id,username,email,role FROM users WHERE id=?");
$q->bind_param("i", $id);
$q->execute();
$a = $q->get_result()->fetch_assoc();
$q->close();
if (!$a) {
    header("Location: users.php");
    exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!admin_check_token()) $error = "Security token expired.";
    else {
        try {
            $q = $connection->prepare("DELETE FROM users WHERE id=?");
            $q->bind_param("i", $id);
            $q->execute();
            $q->close();
            admin_flash("User deleted.");
            header("Location: users.php");
            exit;
        } catch (Throwable $e) {
            $error = "This user has related records and cannot be deleted.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>delete user</h3><a href="users.php" class="admin__btn sm ghost">cancel</a>
                    </div>
                    <div class="panel__body"><?php if ($error): ?><p style="color:#d77;margin-bottom:1.5rem;"><?= admin_e($error) ?></p><?php endif; ?><p>Are you sure you want to delete this user?</p>
                        <table class="admin__table">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td>#<?= (int)$a['id'] ?></td>
                                </tr>
                                <tr>
                                    <th>Username</th>
                                    <td><?= admin_e($a['username']) ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= admin_e($a['email']) ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <form method="post" class="table__actions"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_token()) ?>"><button type="submit" class="admin__btn danger">confirm delete</button><a href="users.php" class="admin__btn ghost">cancel</a></form>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>