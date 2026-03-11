<?php
/**
 * Delete User Page
 * Week 3: Back-End Development - DELETE Operation (Soft Delete)
 */

session_start();
require_once 'config.php';
require_once 'user.php';

requireLogin();

$user_manager = new User($conn);
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = $user_manager->getUserById($user_id);

if (!$user) {
    header("Location: dashbord.php");
    exit();
}

$error = '';
$success = '';

// Handle delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $result = $user_manager->deleteUser($user_id);
    
    if ($result['success']) {
        // Log the deletion
        $action_query = "INSERT INTO audit_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($action_query);
        $admin_id = $_SESSION['user_id'];
        $action = 'delete_user';
        $description = 'Deleted user: ' . $user['username'];
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $stmt->bind_param("isss", $admin_id, $action, $description, $ip_address);
        $stmt->execute();
        $stmt->close();
        
        header("Location: dashbord.php?success=User deleted successfully");
        exit();
    } else {
        $error = 'Could not delete user';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .logout-btn {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 0 20px;
        }
        
        .confirmation-card {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .delete-icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #dc3545;
        }
        
        .confirmation-card h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .confirmation-card p {
            color: #666;
            margin-bottom: 10px;
            font-size: 16px;
            line-height: 1.6;
        }
        
        .user-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }
        
        .user-info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        
        .user-info-item:last-child {
            border-bottom: none;
        }
        
        .user-info-label {
            color: #666;
            font-weight: 600;
        }
        
        .user-info-value {
            color: #333;
        }
        
        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 3px;
            text-align: left;
        }
        
        .warning-box h4 {
            color: #856404;
            margin-bottom: 8px;
        }
        
        .warning-box p {
            color: #856404;
            font-size: 14px;
            margin: 0;
        }
        
        .confirmation-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-primary {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #c82333;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <h1>📊 Admin Panel</h1>
            <div class="navbar-right">
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="confirmation-card">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="delete-icon">⚠️</div>
            
            <h2>Delete User</h2>
            <p>Are you sure you want to delete this user?</p>
            
            <!-- User Information -->
            <div class="user-info">
                <div class="user-info-item">
                    <span class="user-info-label">Username:</span>
                    <span class="user-info-value"><?php echo htmlspecialchars($user['username']); ?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Email:</span>
                    <span class="user-info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Full Name:</span>
                    <span class="user-info-value"><?php echo htmlspecialchars($user['full_name'] ?: '-'); ?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">User Type:</span>
                    <span class="user-info-value"><?php echo ucfirst($user['user_type']); ?></span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Member Since:</span>
                    <span class="user-info-value"><?php echo date('F d, Y', strtotime($user['created_at'])); ?></span>
                </div>
            </div>
            
            <!-- Warning -->
            <div class="warning-box">
                <h4>⚠️ Important Notice</h4>
                <p>This action will mark the user as inactive and they will no longer be able to access the system. This action can be reversed if needed. All user data will be preserved.</p>
            </div>
            
            <!-- Confirmation Form -->
            <form method="POST">
                <div class="confirmation-actions">
                    <a href="dashbord.php" class="btn btn-secondary">No, Cancel</a>
                    <button type="submit" name="confirm_delete" value="1" class="btn btn-primary">Yes, Delete User</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
