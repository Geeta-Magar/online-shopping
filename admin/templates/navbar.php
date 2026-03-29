<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="admin-navbar" style="background:#2c3e50; padding:0.8rem 1.2rem; display:flex; justify-content:space-between; align-items:center; color:#fff;">
    <!-- Brand -->
    <a class="admin-brand" href="admin_dashboard.php" style="color:#fff; text-decoration:none; font-weight:bold; font-size:16px;">
        <i class="fas fa-store"></i> Ecommerce Admin
    </a>

    <!-- Right side -->
    <div class="admin-nav-right">
        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
            <span style="color:rgba(255,255,255,0.7); font-size:13px; margin-right:10px;">
                <?php echo htmlspecialchars($_SESSION["admin_email"] ?? $_SESSION["email"], ENT_QUOTES, "UTF-8"); ?>
            </span>
            <a class="admin-nav-link" href="logout.php" style="color:#fff; text-decoration:none; margin-left:10px;">
                <i class="fas fa-sign-out-alt"></i> Sign out
            </a>
        <?php else: 
            $uriAr = explode("/", $_SERVER["REQUEST_URI"]);
            $page = end($uriAr);
            if ($page !== "login.php"): ?>
                <a class="admin-nav-link" href="login.php" style="color:#fff; text-decoration:none;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            <?php endif; 
        endif; ?>
    </div>
</nav>
