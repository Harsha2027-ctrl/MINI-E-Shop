<?php
session_start();
include 'includes/db.php';

// 1. Logic to Add Items to Cart
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => 1,
                'image' => $product['image']
            ];
        }
    }
    header("Location: cart.php"); 
    exit;
}

// 2. Logic to Remove Items
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Shopping Cart | Mini E-Shop</title>
    <style>
        :root {
            --primary: #4f46e5;
            --danger: #ef4444;
            --bg: #f1f5f9;
            --text: #1e293b;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg); 
            margin: 0; 
            color: var(--text);
        }

        nav { 
            background: #ffffff; 
            padding: 1rem 5%; 
            display: flex; 
            justify-content: space-between; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        nav a { text-decoration: none; color: var(--primary); font-weight: 600; }

        .container { 
            max-width: 1000px; 
            margin: 40px auto; 
            padding: 20px;
        }

        .cart-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 30px;
        }

        h2 { margin-top: 0; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        
        th { 
            text-align: left; 
            color: #64748b; 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            padding: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }

        .item-name { font-weight: 600; color: var(--text); }
        .item-price { color: #64748b; }

        /* Remove Button Styling */
        .remove-link {
            color: var(--danger);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .remove-link:hover { background: #fee2e2; }

        .grand-total-row { background: #f8fafc; font-size: 1.2rem; }

        /* Modern Interactive Buttons */
        .button-group { 
            margin-top: 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }

        .checkout-btn { 
            background: var(--primary); 
            color: white; 
            padding: 14px 28px; 
            text-decoration: none; 
            border-radius: 10px; 
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        }

        .continue-btn { 
            color: #64748b; 
            text-decoration: none; 
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: color 0.3s;
        }

        .checkout-btn:hover { background: #4338ca; transform: translateY(-2px); }
        .continue-btn:hover { color: var(--primary); }

        /* Empty State */
        .empty-cart { text-align: center; padding: 60px 20px; }
        .empty-cart-icon { font-size: 4rem; margin-bottom: 20px; display: block; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight: 800; letter-spacing: -1px; font-size: 1.2rem;">MINI<span style="color:var(--text)">ESHOP</span></div>
    <a href="index.php">← Back to Shop</a>
</nav>

<div class="container">
    <div class="cart-wrapper">
        <h2>Your Bag</h2>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <span class="empty-cart-icon">🛒</span>
                <p style="color:#64748b; font-size: 1.1rem;">Your cart is feeling a bit light.</p>
                <a href="index.php" class="checkout-btn" style="display:inline-block; margin-top:10px;">Start Shopping</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    foreach ($_SESSION['cart'] as $id => $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $grand_total += $subtotal;
                    ?>
                    <tr>
                        <td class="item-name"><?php echo htmlspecialchars($item['name']); ?></td>
                        <td class="item-price">₹<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <span style="background:#f1f5f9; padding: 4px 10px; border-radius: 4px; font-weight: bold;">
                                <?php echo $item['quantity']; ?>
                            </span>
                        </td>
                        <td style="font-weight: 600;">₹<?php echo number_format($subtotal, 2); ?></td>
                        <td align="right">
                            <a href="cart.php?remove=<?php echo $id; ?>" class="remove-link">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="grand-total-row">
                        <td colspan="3" align="right" style="padding-right: 30px;"><strong>Total Amount</strong></td>
                        <td colspan="2"><strong>₹<?php echo number_format($grand_total, 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="button-group">
                <a href="index.php" class="continue-btn">← Continue Shopping</a>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout →</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>