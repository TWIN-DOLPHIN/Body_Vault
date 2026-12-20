<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$x = $connection->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <div>
                            <h3>VIP inventory</h3><small>BODYVAULT // CONTROLLED RECORDS</small>
                        </div>
                        <div class="table__actions"><a href="product_create.php" class="admin__btn sm"><i class="ri-add-line"></i> add product</a></div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>image</th>
                                    <th>name</th>
                                    <th>price</th>
                                    <th>stock</th>
                                    <th>tag</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody><?php if ($x && $x->num_rows): ?><?php while ($b = $x->fetch_assoc()): ?><tr>
                                    <td>#<?= (int)$b['id'] ?></td>
                                    <td><?php if (!empty($b['image'])): ?><img src="<?= admin_e(admin_image($b['image'])) ?>" alt="" style="width:4rem;height:4rem;object-fit:cover;border-radius:.6rem;"><?php endif; ?></td>
                                    <td><?= admin_e($b['name']) ?></td>
                                    <td><?= admin_e($b['price']) ?></td>
                                    <td><?= (int)$b['stock'] ?></td>
                                    <td><?= admin_e($b['tag'] ?? '') ?></td>
                                    <td>
                                        <div class="table__actions"><a class="admin__btn sm ghost" href="product_update.php?id=<?= (int)$b['id'] ?>"><i class="ri-pencil-line"></i> edit</a><a class="admin__btn sm danger" href="product_delete.php?id=<?= (int)$b['id'] ?>"><i class="ri-delete-bin-line"></i> delete</a></div>
                                    </td>
                                </tr><?php endwhile; ?><?php else: ?><tr>
                                    <td colspan="7">No records found.</td>
                                </tr><?php endif; ?></tbody>
                        </table>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>