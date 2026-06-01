<?php
session_start();
include 'includes/db.php';

// --- SECURITY GATE: Only admins allowed ---
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Logic to Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product) {
        if (file_exists("uploads/" . $product['image'])) {
            unlink("uploads/" . $product['image']);
        }
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: admin_manage.php?msg=Product Deleted");
        exit;
    }
}

$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inventory | Admin</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 40px; margin: 0; }
        .admin-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); max-width: 1000px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .btn-edit { color: #4f46e5; text-decoration: none; font-weight: 600; margin-right: 15px; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 600; }
        
        /* Button Styles */
        .add-link { background: #4f46e5; color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; display: inline-block; font-weight: 600; }
        .order-link { color: #4f46e5; text-decoration: none; font-weight: 600; margin-right: 20px; border: 1px solid #4f46e5; padding: 10px 20px; border-radius: 10px; transition: 0.3s; }
        .order-link:hover { background: #4f46e5; color: white; }
        
        .msg { padding: 10px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
    </style>
</head>
<body>

<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="color: #1e293b; margin: 0;">Product Management</h2>
        <div>
            <!-- NEW LINK TO GLOBAL ORDERS -->
            <a href="admin_orders.php" class="order-link">📋 View Customer Orders</a>
            <a href="admin_add_product.php" class="add-link">+ Add New Product</a>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 25px 0;">

    <?php if(isset($_GET['msg'])): ?>
        <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:#94a3b8; padding: 40px;">No products found in inventory.</td>
                </tr>
            <?php else: ?>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><img src="uploads/<?php echo $p['image']; ?>" width="60" height="60" style="border-radius:8px; object-fit: cover;"></td>
                    <td><b style="color: #334155;"><?php echo htmlspecialchars($p['name']); ?></b></td>
                    <td style="color: #475569;">₹<?php echo number_format($p['price'], 2); ?></td>
                    <td>
                        <a href="admin_edit_product.php?id=<?php echo $p['id']; ?>" class="btn-edit">Edit</a>
                        <a href="admin_manage.php?delete=<?php echo $p['id']; ?>" class="btn-delete" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">
        <a href="index.php" style="color:#64748b; text-decoration:none;">← Back to Shop Home</a>
    </div>
</div>

</body>
</html>