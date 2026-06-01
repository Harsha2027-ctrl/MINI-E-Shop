<?php
session_start();
include 'includes/db.php';

// 1. Logic for Searching
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini E-Shop | Home</title>
    <style>
        :root { --primary: #4f46e5; --primary-hover: #4338ca; --text: #1e293b; --bg: #f8fafc; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; color: var(--text); line-height: 1.5; }
        
        /* Modern Navigation */
        nav { 
            background: white; padding: 15px 5%; display: flex; 
            justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 100;
        }

        .logo { font-size: 1.5rem; font-weight: 800; text-decoration: none; color: var(--text); }
        .logo span { color: var(--primary); }

        .search-container { display: flex; gap: 10px; flex-grow: 0.4; }
        .search-input { 
            width: 100%; padding: 10px 15px; border-radius: 12px; 
            border: 1px solid #e2e8f0; outline: none; transition: 0.3s; font-size: 0.9rem;
        }
        .search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

        .btn-search { 
            background: var(--primary); color: white; border: none; 
            padding: 10px 18px; border-radius: 12px; cursor: pointer; font-weight: 600;
        }

        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text); font-weight: 600; font-size: 0.95rem; transition: 0.2s; }
        .nav-links a:hover { color: var(--primary); }

        /* Product Grid */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .product-grid { 
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 30px; 
        }

        .product-card { 
            background: white; border-radius: 20px; overflow: hidden; 
            transition: 0.3s; border: 1px solid #f1f5f9;
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .product-card img { width: 100%; height: 220px; object-fit: cover; }
        .product-info { padding: 20px; }
        .price { font-size: 1.3rem; font-weight: 800; color: var(--primary); margin: 10px 0; }

        .add-btn { 
            display: block; width: 100%; padding: 12px; background: var(--primary); 
            color: white; text-align: center; text-decoration: none; border-radius: 12px; 
            font-weight: 600; transition: 0.3s;
        }
        .add-btn:hover { background: var(--primary-hover); }

        .no-results { text-align: center; padding: 100px 20px; grid-column: 1/-1; color: #64748b; }
    </style>
</head>
<body>
<nav>
    <a href="index.php" class="logo">MINI<span>ESHOP</span></a>
    
    <form action="index.php" method="GET" class="search-container">
        <input type="text" name="search" class="search-input" placeholder="Search for gadgets, watches..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn-search">Search</button>
    </form>

    <div class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            
            <!-- ONLY SHOW MANAGE IF USER IS AN ADMIN -->
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="admin_manage.php" style="color: var(--primary);">Manage</a>
            <?php endif; ?>

            <a href="my_orders.php">Orders</a>
            <a href="profile.php">Profile</a>
            <a href="cart.php">🛒</a>
            <a href="logout.php" style="color: #ef4444;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <?php if(!empty($search)): ?>
        <p style="margin-bottom: 20px; color: #64748b;">Results for: <b>"<?php echo htmlspecialchars($search); ?>"</b></p>
    <?php endif; ?>

    <div class="product-grid">
        <?php if (empty($products)): ?>
            <div class="no-results">
                <div style="font-size: 3rem; margin-bottom: 20px;">🕵️‍♂️</div>
                <h2>We couldn't find that.</h2>
                <p>Try searching for a different keyword or check your spelling.</p>
                <a href="index.php" style="color: var(--primary); font-weight: 700;">View All Products</a>
            </div>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                    <div class="product-info">
                        <h3 style="margin:0; font-size: 1.1rem;"><?php echo htmlspecialchars($p['name']); ?></h3>
                        <div class="price">₹<?php echo number_format($p['price'], 2); ?></div>
                        <p style="color:#64748b; font-size: 0.85rem; margin-bottom: 20px; height: 40px; overflow: hidden;">
                            <?php echo htmlspecialchars(substr($p['description'], 0, 75)) . '...'; ?>
                        </p>
                        <a href="cart.php?add=<?php echo $p['id']; ?>" class="add-btn">Add to Cart</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>