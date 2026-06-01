<?php
session_start();
include 'includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Fetch current user data
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_name = $_POST['name'];
    $new_pass = $_POST['password'];

    try {
        if (!empty($new_pass)) {
            // Update Name AND Password
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET name = ?, password = ? WHERE id = ?");
            $update->execute([$new_name, $hashed_pass, $user_id]);
        } else {
            // Update Name only
            $update = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $update->execute([$new_name, $user_id]);
        }
        
        $_SESSION['user_name'] = $new_name; // Update session name
        $success_msg = "Profile updated successfully!";
        // Refresh local user data
        $user['name'] = $new_name;
    } catch (Exception $e) {
        $error_msg = "Update failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | Mini E-Shop</title>
    <style>
        :root { --primary: #4f46e5; --bg: #f8fafc; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; padding: 40px 20px; }
        .profile-card { 
            max-width: 450px; margin: 0 auto; background: white; 
            padding: 40px; border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        }
        h2 { margin-top: 0; color: #1e293b; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #64748b; font-weight: 500; font-size: 0.9rem; }
        input { 
            width: 100%; padding: 12px; border-radius: 10px; 
            border: 1px solid #e2e8f0; box-sizing: border-box; outline: none;
        }
        input:focus { border-color: var(--primary); }
        input[readonly] { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
        .btn-save { 
            width: 100%; padding: 14px; background: var(--primary); 
            color: white; border: none; border-radius: 12px; 
            font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .btn-save:hover { background: #4338ca; }
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
        .success { background: #d1fae5; color: #065f46; }
        .error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <div class="profile-card">
        <h2>Account Settings</h2>
        <p style="color: #64748b; margin-bottom: 30px;">Update your personal information below.</p>

        <?php if($success_msg): ?> <div class="msg success"><?php echo $success_msg; ?></div> <?php endif; ?>
        <?php if($error_msg): ?> <div class="msg error"><?php echo $error_msg; ?></div> <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address (Cannot be changed)</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>New Password (Leave blank to keep current)</label>
                <input type="password" name="password" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-save">Save Changes</button>
        </form>

        <a href="index.php" style="display:block; text-align:center; margin-top:25px; color:#64748b; text-decoration:none; font-size:0.9rem;">← Back to Store</a>
    </div>

</body>
</html>