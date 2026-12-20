<?php
include_once "components/auth.php";
include_once "components/admin_helpers.php";
$stats = [];
foreach ([["inventory", "ri-shopping-bag-3-line", "products"], ["registered users", "ri-user-3-line", "users"], ["blog archives", "ri-article-line", "blogs"], ["personnel", "ri-team-line", "team"], ["messages", "ri-mail-line", "contacts"], ["subscribers", "ri-mail-add-line", "subscribers"], ["orders", "ri-file-list-3-line", "orders"]] as $b) {
    $q = $connection->query("SELECT COUNT(*) AS total FROM `" . $b[2] . "`");
    $c = $q ? $q->fetch_assoc() : ["total" => 0];
    $stats[] = [$b[0], $b[1], $c["total"] ?? 0];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | BodyVault</title>
    <link rel="icon" href="../images/bb-jolly-roger.gif"><?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell"><?php include "components/sidebar.php"; ?><div class="admin__main"><?php include "components/topbar.php"; ?><main class="admin__content">
                <div class="dashboard__heading"><span>BODYVAULT // SYSTEM OVERVIEW</span>
                    <h2>Control Center</h2>
                </div>
                <div class="stats__grid"><?php foreach ($stats as $b): ?><div class="stat__card">
                            <div class="icon"><i class="<?= admin_e($b[1]) ?>"></i></div>
                            <div class="meta"><span><?= admin_e($b[0]) ?></span><strong><?= (int)$b[2] ?></strong></div>
                        </div><?php endforeach; ?></div>
            </main><?php include "components/footer.php"; ?></div>
    </div><?php include "components/js.php"; ?>
</body>

</html>