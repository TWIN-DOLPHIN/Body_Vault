<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$x = $connection->query("SELECT * FROM team ORDER BY category ASC,id ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <div>
                            <h3>team records</h3><small>BODYVAULT // CONTROLLED RECORDS</small>
                        </div>
                        <div class="table__actions"><a href="team_create.php" class="admin__btn sm"><i class="ri-add-line"></i> add personnel</a></div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>image</th>
                                    <th>name</th>
                                    <th>position</th>
                                    <th>category</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody><?php if ($x && $x->num_rows): ?><?php while ($b = $x->fetch_assoc()): ?><tr>
                                    <td>#<?= (int)$b['id'] ?></td>
                                    <td><?php if ($b['image']): ?><img src="<?= admin_e(admin_image($b['image'])) ?>" alt="" style="width:4rem;height:4rem;object-fit:cover;border-radius:.6rem;"><?php endif; ?></td>
                                    <td><?= admin_e($b['name']) ?></td>
                                    <td><?= admin_e($b['position']) ?></td>
                                    <td><?= admin_e($b['category']) ?></td>
                                    <td>
                                        <div class="table__actions"><a class="admin__btn sm ghost" href="team_update.php?id=<?= (int)$b['id'] ?>">edit</a><a class="admin__btn sm danger" href="team_delete.php?id=<?= (int)$b['id'] ?>">delete</a></div>
                                    </td>
                                </tr><?php endwhile; ?><?php else: ?><tr>
                                    <td colspan="6">No records found.</td>
                                </tr><?php endif; ?></tbody>
                        </table>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>