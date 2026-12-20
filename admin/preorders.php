<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";

$error = "";

// UPDATE PRE-ORDER STATUS
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!admin_check_token()) {
        $error = "Security token expired.";
    } else {

        $x = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
        $y = $_POST["preorder_status"] ?? "";

        $a = ["awaiting_release", "processing", "ready", "completed", "removed"];

        if ($x && in_array($y, $a, true)) {

            $b = $connection->prepare(
                "UPDATE orders
                SET preorder_status = ?
                WHERE id = ?
                AND EXISTS (
                    SELECT 1
                    FROM order_items
                    WHERE order_items.order_id = orders.id
                    AND order_items.is_preorder = 1
                )"
            );

            $b->bind_param("si", $y, $x);
            $b->execute();
            $b->close();
        }
    }

    header("Location: preorders.php");
    exit;
}

// GET PRE-ORDER RECORDS
$a = $connection->prepare(
    "SELECT
        orders.id AS order_id,
        orders.created_at,
        orders.preorder_status,
        users.username,
        order_items.product_name,
        order_items.quantity,
        payments.payment_method
    FROM orders
    INNER JOIN order_items
        ON orders.id = order_items.order_id
    INNER JOIN users
        ON orders.user_id = users.id
    LEFT JOIN payments
        ON orders.id = payments.order_id
    WHERE order_items.is_preorder = 1
    AND (
        orders.preorder_status IS NULL
        OR orders.preorder_status NOT IN ('removed', 'cancelled')
    )
    ORDER BY orders.id DESC"
);

$a->execute();
$b = $a->get_result();
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pre-Orders | BodyVault</title>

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

                    <span>BODYVAULT // RESERVED INVENTORY</span>

                    <h2>Pre-Order Management</h2>

                </div>

                <div class="panel">

                    <div class="panel__head">

                        <div>
                            <h3>pre-order records</h3>
                            <small>BODYVAULT // AWAITING RELEASE</small>
                        </div>

                    </div>

                    <div class="panel__body flush">

                        <table class="admin__table preorders__table">

                            <thead>
                                <tr>
                                    <th>order id</th>
                                    <th>customer</th>
                                    <th>product</th>
                                    <th>quantity</th>
                                    <th>order date</th>
                                    <th>payment</th>
                                    <th>pre-order status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($b->num_rows > 0) { ?>

                                    <?php while ($c = $b->fetch_assoc()) { ?>

                                        <tr>

                                            <td>
                                                #<?php echo str_pad($c["order_id"], 5, "0", STR_PAD_LEFT); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($c["username"]); ?>
                                            </td>

                                            <td>
                                                <div class="preorders__product"
                                                    title="<?php echo htmlspecialchars($c["product_name"]); ?>">
                                                    <?php echo htmlspecialchars($c["product_name"]); ?>
                                                </div>
                                            </td>

                                            <td>
                                                <?php echo (int) $c["quantity"]; ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($c["created_at"]); ?>
                                            </td>

                                            <td>
                                                <?php echo strtoupper(htmlspecialchars($c["payment_method"] ?? "unknown")); ?>
                                            </td>

                                            <td>

                                                <form method="POST">

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?php echo htmlspecialchars(admin_token()); ?>">

                                                    <input
                                                        type="hidden"
                                                        name="order_id"
                                                        value="<?php echo (int) $c["order_id"]; ?>">

                                                    <select name="preorder_status">

                                                        <?php
                                                        $d = [
                                                            "awaiting_release",
                                                            "processing",
                                                            "ready",
                                                            "completed",
                                                            "removed"
                                                        ];

                                                        foreach ($d as $e) {

                                                            $f = (
                                                                $c["preorder_status"] === $e ||
                                                                ($c["preorder_status"] === "cancelled" && $e === "removed")
                                                            ) ? "selected" : "";
                                                        ?>

                                                            <option value="<?php echo $e; ?>" <?php echo $f; ?>>
                                                                <?php
                                                                $g = [
                                                                    "awaiting_release" => "WAITING",
                                                                    "processing" => "PROCESSING",
                                                                    "ready" => "READY",
                                                                    "completed" => "COMPLETED",
                                                                    "removed" => "REMOVED"
                                                                ];

                                                                echo $g[$e];
                                                                ?>
                                                            </option>

                                                        <?php } ?>

                                                    </select>

                                                    <button type="submit" class="admin__btn">
                                                        update
                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="7">
                                            No pre-order records found.
                                        </td>
                                    </tr>

                                <?php } ?>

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