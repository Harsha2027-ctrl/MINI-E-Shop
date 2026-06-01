<?php
session_start();
include 'includes/db.php';

// 1. SAFETY CHECK: Ensure user is logged in and cart isn't empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// 2. CALCULATE TOTAL
$grand_total = 0;
foreach ($cart as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

try {
    // 3. START DATABASE TRANSACTION
    // This ensures that if the server crashes halfway, no partial data is saved.
    $pdo->beginTransaction();

    // 4. INSERT INTO 'orders' TABLE
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
    $stmt->execute([$user_id, $grand_total]);
    
    // Get the ID of the order we just created
    $order_id = $pdo->lastInsertId();

    // 5. INSERT EACH ITEM INTO 'order_items' TABLE
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
    foreach ($cart as $item) {
        $stmtItem->execute([
            $order_id, 
            $item['name'], 
            $item['price'], 
            $item['quantity']
        ]);
    }

    // 6. COMMIT CHANGES
    $pdo->commit();
    
    // 7. CLEAR THE SESSION CART
    unset($_SESSION['cart']);

} catch (Exception $e) {
    // If anything fails, undo all database changes
    $pdo->rollBack();
    die("Fatal Error: Could not save order. " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed | Mini E-Shop</title>
    <style>
        :root {
            --success: #10b981;
            --primary: #4f46e5;
            --text: #1e293b;
            --bg: #f8fafc;
        }

        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background-color: var(--bg); 
            margin: 0; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text);
        }

        .success-card {
            background: white;
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 450px;
            width: 90%;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .checkmark-circle {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 25px;
        }

        .checkmark {
            color: var(--success);
            font-size: 40px;
            font-weight: bold;
        }

        h1 { 
            margin: 0 0 15px; 
            font-size: 1.8rem; 
            color: #111827;
            letter-spacing: -0.5px;
        }

        p { 
            color: #64748b; 
            line-height: 1.6; 
            margin-bottom: 30px;
            font-size: 1.05rem;
        }

        .order-id-box {
            display: inline-block;
            background: #f1f5f9;
            padding: 12px 24px;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .btn-home { 
            display: inline-block;
            padding: 14px 30px; 
            background: var(--primary); 
            color: white; 
            text-decoration: none; 
            border-radius: 12px; 
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-home:hover { 
            background: #4338ca; 
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="success-card">
        <div class="checkmark-circle">
            <div class="checkmark">✓</div>
        </div>
        
        <h1>Order Confirmed!</h1>
        
        <p>
            Thank you, <b><?php echo htmlspecialchars($_SESSION['user_name']); ?></b>! Your order has been successfully recorded in our system.
        </p>

        <div class="order-id-box">
            ORDER ID: #<?php echo $order_id; ?>
        </div>

        <div style="margin-bottom: 30px; color: #64748b; font-size: 0.9rem;">
            Payment Mode: <b>Cash on Delivery</b>
        </div>

        <div style="display: flex; gap: 10px; justify-content: center;">
            <a href="my_orders.php" class="btn-home" style="background: #64748b;">View My Orders</a>
            <a href="index.php" class="btn-home">Back to Store</a>
        </div>
    </div>

</body>
</html>