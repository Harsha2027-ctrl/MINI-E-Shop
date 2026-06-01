<?php
session_start();
include 'includes/db.php';

// --- SECURITY GATE: Only admins allowed ---
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Fetch all orders from the database, joining with the users table to see WHO ordered
$query = "SELECT orders.*, users.name as customer_name, users.email 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.order_date DESC";
$all_orders = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Master Order List | Admin</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 40px; }
        .admin-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 1100px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #64748b; font-size: 0.85rem; text-transform: uppercase; }
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .pending { background: #fff7ed; color: #c2410c; }
        .delivered { background: #f0fdf4; color: #15803d; }
        .nav-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="admin-card">
    <div class="nav-header">
        <h2>📦 Global Order Management</h2>
        <div>
            <a href="admin_manage.php" style="margin-right:20px; text-decoration:none; color:var(--primary);">Manage Products</a>
            <a href="index.php" style="text-decoration:none; color:#64748b;">Back to Shop</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_orders as $order): ?>
            <tr>
                <td><b>#ORD-<?php echo str_pad($order['id'], 5, "0", STR_PAD_LEFT); ?></b></td>
                <td>
                    <?php echo htmlspecialchars($order['customer_name']); ?><br>
                    <small style="color: #94a3b8;"><?php echo htmlspecialchars($order['email']); ?></small>
                </td>
                <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                <td>
                    <span class="status-pill <?php echo strtolower($order['status']); ?>">
                        <?php echo $order['status']; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>