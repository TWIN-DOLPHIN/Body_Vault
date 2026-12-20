<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: orders.php");
    exit;
}
$q = $connection->prepare("SELECT o.*,u.username,u.email,p.payment_method,p.amount,p.exchange_rate,p.payment_status,p.paid_at FROM orders o LEFT JOIN users u ON u.id=o.user_id LEFT JOIN payments p ON p.order_id=o.id WHERE o.id=?");
$q->bind_param("i", $id);
$q->execute();
$a = $q->get_result()->fetch_assoc();
$q->close();
if (!$a) {
    header("Location: orders.php");
    exit;
}
$q = $connection->prepare("SELECT oi.*,p.image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?");
$q->bind_param("i", $id);
$q->execute();
$x = $q->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <div>
                            <h3>order #<?= str_pad((int)$a['id'], 5, '0', STR_PAD_LEFT) ?></h3><small>BODYVAULT // TRANSACTION RECORD</small>
                        </div><a href="orders.php" class="admin__btn sm ghost">back to orders</a>
                    </div>
                    <div class="panel__body">
                        <table class="admin__table">
                            <tbody><?php foreach (['username' => 'customer', 'email' => 'email', 'created_at' => 'date', 'order_type' => 'type', 'status' => 'order status', 'preorder_status' => 'pre-order status', 'total_btc' => 'total BTC', 'payment_method' => 'payment method', 'amount' => 'payment amount', 'exchange_rate' => 'exchange rate', 'payment_status' => 'payment status', 'paid_at' => 'paid at'] as $k => $v): ?><tr>
                                        <th><?= admin_e($v) ?></th>
                                        <td style="text-transform:none;"><?= admin_e($a[$k] ?? '—') ?></td>
                                    </tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
                <div class="panel" style="margin-top:2rem">
                    <div class="panel__head">
                        <h3>ordered items</h3>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>image</th>
                                    <th>product</th>
                                    <th>price BTC</th>
                                    <th>quantity</th>
                                    <th>subtotal BTC</th>
                                    <th>type</th>
                                </tr>
                            </thead>
                            <tbody><?php if ($x->num_rows): while ($b = $x->fetch_assoc()): ?><tr>
                                            <td><?php if ($b['image']): ?><img src="<?= admin_e(admin_image($b['image'])) ?>" style="width:4rem;height:4rem;object-fit:cover" alt=""><?php endif; ?></td>
                                            <td><?= admin_e($b['product_name']) ?></td>
                                            <td><?= admin_e($b['price_btc']) ?></td>
                                            <td><?= (int)$b['quantity'] ?></td>
                                            <td><?= admin_e($b['subtotal_btc']) ?></td>
                                            <td><?= ((int)$b['is_preorder'] ? 'PRE-ORDER' : 'REGULAR') ?></td>
                                        </tr><?php endwhile;
                                        else: ?><tr>
                                        <td colspan="6">No line items found.</td>
                                    </tr><?php endif; ?></tbody>
                        </table>
                    </div>
                </div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>