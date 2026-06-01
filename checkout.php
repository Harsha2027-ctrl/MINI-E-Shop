<?php
session_start();

// 1. SECURITY CHECK: Is the user logged in?
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. CART CHECK: Is there actually anything to buy?
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Checkout | Mini E-Shop</title>
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #6366f1;
            --success: #10b981;
            --bg: #f8fafc;
            --text: #1e293b;
        }

        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background-color: var(--bg); 
            margin: 0; 
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text);
        }

        .checkout-card { 
            background: white; 
            width: 100%;
            max-width: 500px;
            padding: 40px; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; font-size: 1.8rem; letter-spacing: -0.5px; }
        .header p { color: #64748b; margin-top: 8px; font-size: 0.95rem; }

        .order-box {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .order-item { 
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 0.95rem;
        }
        .order-item:last-child { border-bottom: none; }

        .total-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
        }

        .total-label { font-weight: 600; color: #64748b; }
        .total-amount { font-size: 1.5rem; font-weight: 800; color: var(--text); }

        .payment-badge {
            display: inline-block;
            background: #d1fae5;
            color: #065f46;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .place-order-btn { 
            width: 100%;
            padding: 18px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            cursor: pointer; 
            font-weight: 700; 
            font-size: 1.1rem;
            border-radius: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .place-order-btn:hover { 
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4);
        }

        .place-order-btn:active { transform: translateY(0); }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary); }
    </style>
</head>
<body>

    <div class="checkout-card">
        <div class="header">
            <div class="payment-badge">Cash on Delivery</div>
            <h2>Final Review</h2>
            <p>Please check your order details before confirming.</p>
        </div>

        <div class="order-box">
            <?php 
            $total = 0;
            foreach($_SESSION['cart'] as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                echo "<div class='order-item'>";
                echo "<span><b style='color:#1e293b'>{$item['name']}</b> <small style='color:#64748b'>x{$item['quantity']}</small></span>";
                echo "<span>₹" . number_format($subtotal, 2) . "</span>";
                echo "</div>";
            }
            ?>

            <div class="total-section">
                <span class="total-label">Grand Total</span>
                <span class="total-amount">₹<?php echo number_format($total, 2); ?></span>
            </div>
        </div>

        <form action="confirm.php" method="POST">
            <button type="submit" class="place-order-btn">Confirm & Place Order</button>
        </form>

        <a href="cart.php" class="back-link">← Return to Cart</a>
    </div>

</body>
</html>