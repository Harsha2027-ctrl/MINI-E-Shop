<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- NEW: Logic to Update Status to Received ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_received'])) {
    $order_id = $_POST['order_id'];
    
    // Update the status to 'Delivered' (or 'Received'), 
    // ensuring it only updates for the logged-in user's order.
    $updateStmt = $pdo->prepare("UPDATE orders SET status = 'Delivered' WHERE id = ? AND user_id = ?");
    $updateStmt->execute([$order_id, $user_id]);
    
    // Refresh the page to show the updated status
    header("Location: my_orders.php");
    exit;
}

// Fetch all orders for this user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders | Mini E-Shop</title>
    <style>
        :root { 
            --primary: #4f46e5; 
            --text: #1e293b; 
            --bg: #f8fafc; 
            --pending: #f59e0b;
            --success: #10b981;
        }

        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background-color: var(--bg); 
            margin: 0; 
            color: var(--text);
        }

        nav { 
            background: white; padding: 15px 5%; display: flex; 
            justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: var(--text); }
        .logo span { color: var(--primary); }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 { margin-bottom: 30px; font-weight: 800; }

        .order-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            border: 1px solid #f1f5f9;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .order-id {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        /* Style for Pending Status */
        .status-pending { background: #fffbeb; color: var(--pending); }
        /* Style for Delivered Status */
        .status-success { background: #ecfdf5; color: var(--success); }

        .item-list { margin-bottom: 15px; }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.95rem;
            color: #64748b;
        }

        .total-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 1.2rem;
            border-top: 2px dashed #f1f5f9;
            padding-top: 15px;
            margin-top: 10px;
        }

        .btn-confirm {
            background: var(--success);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.85rem;
        }

        .btn-confirm:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .back-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">MINI<span>ESHOP</span></a>
    <div>
        <a href="index.php" style="text-decoration:none; color:var(--text); font-weight:600;">Back to Shop</a>
    </div>
</nav>

<div class="container">
    <h2>Your Orders</h2>

    <?php if (!$orders): ?>
        <div class="order-card" style="text-align:center; padding: 60px;">
            <div style="font-size: 3rem; margin-bottom: 15px;">📦</div>
            <p style="color:#64748b;">No orders found. Time to go shopping!</p>
            <a href="index.php" class="back-link">Start Browsing →</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php 
                $currentStatus = strtolower($order['status']);
                $statusClass = ($currentStatus == 'pending') ? 'status-pending' : 'status-success';
            ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">#ORD-<?php echo str_pad($order['id'], 5, "0", STR_PAD_LEFT); ?></div>
                        <small style="color:#94a3b8;"><?php echo date('F j, Y • g:i A', strtotime($order['order_date'])); ?></small>
                    </div>
                    <div class="status-badge <?php echo $statusClass; ?>">
                        ● <?php echo htmlspecialchars($order['status']); ?>
                    </div>
                </div>

                <div class="item-list">
                    <?php
                    $itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $itemStmt->execute([$order['id']]);
                    $items = $itemStmt->fetchAll();
                    foreach ($items as $item): ?>
                        <div class="item">
                            <span><b><?php echo htmlspecialchars($item['product_name']); ?></b> (x<?php echo $item['quantity']; ?>)</span>
                            <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="total-section">
                    <div>
                        <span style="font-size: 0.9rem; color:#94a3b8; font-weight: 500;">Total Paid: </span>
                        <span>₹<?php echo number_format($order['total_price'], 2); ?></span>
                    </div>

                    <!-- --- NEW: Show button ONLY if status is Pending --- -->
                    <?php if ($currentStatus == 'pending'): ?>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <button type="submit" name="confirm_received" class="btn-confirm" onclick="return confirm('Mark this order as received?')">
                                Confirm Received
                            </button>
                        </form>
                    <?php else: ?>
                        <span style="color: var(--success); font-size: 0.9rem;">✅ Completed</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p style="text-align: center;">
        <a href="index.php" class="back-link">← Continue Shopping</a>
    </p>
</div>

</body>
</html>