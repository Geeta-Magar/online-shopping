<?php
require "../pages/connect.php";
session_start();

include "./templates/top.php";
include "./templates/navbar.php";
include "./templates/sidebar.php";

// Ensure only admins can access
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

$orders = [];
$pageError = null;

// Database check
if (!$conn) {
    $pageError = "Database connection is unavailable.";
} else {
    $stmt = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC, order_id DESC");
    if ($stmt && $stmt->execute()) {
        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        $stmt->close();
    } else {
        $pageError = "Unable to load customer orders.";
    }
}
?>

<div class="admin-main">
    <div class="admin-page-header">
        <h1 class="admin-page-title">Customer Orders</h1>
    </div>

    <?php if ($pageError !== null): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($pageError, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Name</th>
                        <th>User ID</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No orders found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo (int)$order["order_id"]; ?></td>
                                <td><?php echo htmlspecialchars($order["name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int)$order["uid"]; ?></td>
                                <td><?php echo htmlspecialchars($order["u_phone"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($order["user_address"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($order["order_date"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $order["order_status"] === "delivered" ? "success" : "warning"; ?>">
                                        <?php echo htmlspecialchars($order["order_status"], ENT_QUOTES, "UTF-8"); ?>
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="order_details.php?order_id=<?php echo (int)$order["order_id"]; ?>">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include "./templates/footer.php"; ?>
