<?php include_once __DIR__ . "/admin_helpers.php"; $admin_notice = admin_take_flash(); ?>
<header class="admin__topbar">
    <div class="left">
        <button type="button" class="menu__toggle" id="sidebar-toggle" aria-label="Toggle menu">
            <i class="ri-menu-line"></i>
        </button>
        <h1 class="page__title">CONTROL PANEL</h1>
    </div>
    <div class="right">
        <div class="user__chip">
            <span class="avatar"><i class="ri-user-line"></i></span>
            <span><?php echo htmlspecialchars($_SESSION["username"] ?? "Administrator", ENT_QUOTES, "UTF-8"); ?></span>
        </div>
    </div>
</header>
<?php if ($admin_notice): ?><div class="admin__notice" role="status" style="margin:1rem 2rem;padding:1rem 1.4rem;border:1px solid #526b50;border-radius:.8rem;color:#a4c18f;background:#141a16;"><?= admin_e($admin_notice["message"]) ?></div><?php endif; ?>