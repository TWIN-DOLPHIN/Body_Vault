<?php include_once "components/auth.php";
include_once "components/admin_helpers.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!admin_check_token()) {
        $error = "Security token expired.";
    } else {
        $id = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $connection->begin_transaction();
                $q = $connection->prepare("DELETE FROM order_items WHERE order_id = ?");
                $q->bind_param("i", $id);
                $q->execute();
                $q->close();
                $q = $connection->prepare("DELETE FROM payments WHERE order_id = ?");
                $q->bind_param("i", $id);
                $q->execute();
                $q->close();
                $q = $connection->prepare("DELETE FROM orders WHERE id = ?");
                $q->bind_param("i", $id);
                $q->execute();
                if ($q->affected_rows === 0) {
                    throw new Exception("Order not found.");
                }
                $q->close();
                $connection->commit();
                admin_flash("Order permanently erased.");
                header("Location: orders.php");
                exit;
            } catch (Throwable $e) {
                $connection->rollback();
                $error = "Unable to erase this order. Please try again.";
            }
        } else {
            $error = "Invalid order.";
        }
    }
}
$x = $connection->query("     SELECT         o.id,         o.user_id,         o.total_btc,         o.status,         o.order_type,         o.created_at,         u.username,         p.payment_method     FROM orders o     LEFT JOIN users u ON o.user_id = u.id     LEFT JOIN payments p ON p.order_id = o.id     WHERE o.order_type <> 'preorder' OR o.order_type IS NULL     ORDER BY o.id DESC "); ?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">

    <div class="admin__shell">

        <?php include "components/sidebar.php"; ?>

        <div class="admin__main">

            <?php include "components/topbar.php"; ?>

            <main class="admin__content">

                <div class="dashboard__heading">
                    <span>BODYVAULT // TRANSACTION DIVISION</span>
                    <h2>Order Management</h2>
                </div>

                <?php if ($error): ?>
                    <p style="color:#d77;"><?= admin_e($error) ?></p>
                <?php endif; ?>

                <div class="panel">

                    <div class="panel__head">
                        <div>
                            <h3>customer orders</h3>
                            <small>REGULAR & MIXED ORDERS // PRE-ORDERS ARE LISTED SEPARATELY</small>
                        </div>
                    </div>

                    <div class="panel__body flush">

                        <table class="admin__table">

                            <thead>
                                <tr>
                                    <th>order</th>
                                    <th>customer</th>
                                    <th>type</th>
                                    <th>total BTC</th>
                                    <th>date</th>
                                    <th>status</th>
                                    <th>payment</th>
                                    <th>actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($x && $x->num_rows): ?>

                                    <?php while ($b = $x->fetch_assoc()): ?>

                                        <tr>

                                            <td>
                                                #<?= str_pad((int)$b['id'], 5, '0', STR_PAD_LEFT) ?>
                                            </td>

                                            <td>
                                                <?= admin_e($b['username'] ?? 'Unknown') ?>
                                            </td>

                                            <td>
                                                <?= admin_e($b['order_type'] ?? 'regular') ?>
                                            </td>

                                            <td>
                                                <?= admin_e($b['total_btc']) ?>
                                            </td>

                                            <td>
                                                <?= admin_e($b['created_at']) ?>
                                            </td>

                                            <td>
                                                <?= admin_e(strtoupper($b['status'] ?? 'pending')) ?>
                                            </td>

                                            <td>
                                                <?= admin_e(strtoupper($b['payment_method'] ?? '—')) ?>
                                            </td>

                                            <td>
                                                <div class="table__actions">

                                                    <a class="admin__btn sm ghost"
                                                        href="order_view.php?id=<?= (int)$b['id'] ?>">
                                                        view
                                                    </a>

                                                    <form method="post"
                                                        onsubmit="return confirm('Permanently erase this order and all its related records? This cannot be undone.');">

                                                        <input type="hidden"
                                                            name="csrf_token"
                                                            value="<?= admin_e(admin_token()) ?>">

                                                        <input type="hidden"
                                                            name="order_id"
                                                            value="<?= (int)$b['id'] ?>">

                                                        <button class="admin__btn sm"
                                                            type="submit">
                                                            erase
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="8">No customer orders found.</td>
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