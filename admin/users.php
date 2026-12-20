<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$x = $connection->query("SELECT id,username,email,role FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <div>
                            <h3>registered identities</h3><small>BODYVAULT // CONTROLLED RECORDS</small>
                        </div>
                        <div class="table__actions"><a href="user_create.php" class="admin__btn sm"><i class="ri-add-line"></i> create user</a></div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>username</th>
                                    <th>email</th>
                                    <th>role</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody><?php if ($x && $x->num_rows): ?><?php while ($b = $x->fetch_assoc()): ?><tr>
                                    <td>#<?= (int)$b['id'] ?></td>
                                    <td><?= admin_e($b['username']) ?></td>
                                    <td style="text-transform:none;"><?= admin_e($b['email']) ?></td>
                                    <td><?= admin_e($b['role']) ?></td>
                                    <td>
                                        <div class="table__actions"><a class="admin__btn sm ghost" href="user_update.php?id=<?= (int)$b['id'] ?>">edit</a><?php if ((int)$b['id'] !== (int)$_SESSION['user_id']): ?><a class="admin__btn sm danger" href="user_delete.php?id=<?= (int)$b['id'] ?>">delete</a><?php endif; ?></div>
                                    </td>
                                </tr><?php endwhile; ?><?php else: ?><tr>
                                    <td colspan="5">No records found.</td>
                                </tr><?php endif; ?></tbody>
                        </table>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>