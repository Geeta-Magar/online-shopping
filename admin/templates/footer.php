<?php
$current_year = date("Y");
?>
<footer style="border-top: 1px solid #e0e0e0; padding: 1.5rem; margin-top: 2rem; background: #f9f9f9;">
  <div style="max-width: 1100px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
    <!-- Left: Copyright -->
    <p style="font-size: 14px; color: #555; margin: 0;">
      &copy; <?php echo $current_year; ?> Royal Butterfly. All rights reserved.
    </p>

    <!-- Right: Navigation -->
    <nav style="font-size: 14px;">
      <a href="../pages/home.php" style="color:#1565c0; text-decoration:none; margin:0 8px;">Home</a>
      <a href="../pages/shop.php" style="color:#1565c0; text-decoration:none; margin:0 8px;">Shop</a>
      <a href="../pages/contact.php" style="color:#1565c0; text-decoration:none; margin:0 8px;">Contact</a>
      <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
        <a href="../admin/admin_dashboard.php" style="color:#d32f2f; text-decoration:none; margin:0 8px;">Admin</a>
      <?php endif; ?>
    </nav>
  </div>
</footer>
