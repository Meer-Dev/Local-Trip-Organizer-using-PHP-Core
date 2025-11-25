<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Admin Password - Local Trip Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fix-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
        }
        .result-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            font-family: monospace;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="fix-card p-5">
            <div class="text-center mb-4">
                <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                <h2 class="fw-bold">Fix Admin Password</h2>
                <p class="text-muted">Update admin credentials for Local Trip Organizer</p>
            </div>

            <?php
            require_once __DIR__ . '/config/config.php';
            require_once __DIR__ . '/classes/Database.php';

            $message = '';
            $messageType = '';
            $passwordHash = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fix_password'])) {
                try {
                    $db = Database::getInstance()->getConnection();
                    
                    // Generate the correct password hash for "admin123"
                    $correct_password = 'admin123';
                    $correct_hash = password_hash($correct_password, PASSWORD_DEFAULT);
                    $passwordHash = $correct_hash;
                    
                    // Check if admin user exists
                    $check_query = "SELECT id, email FROM users WHERE email = ?";
                    $check_stmt = $db->prepare($check_query);
                    $check_stmt->execute(['admin@triporganizer.com']);
                    $admin = $check_stmt->fetch();
                    
                    if ($admin) {
                        // Update the password
                        $update_query = "UPDATE users SET password = ? WHERE email = ?";
                        $update_stmt = $db->prepare($update_query);
                        
                        if ($update_stmt->execute([$correct_hash, 'admin@triporganizer.com'])) {
                            $message = "✓ Admin password successfully updated!<br><br>
                                       <strong>Login Credentials:</strong><br>
                                       Email: admin@triporganizer.com<br>
                                       Password: admin123";
                            $messageType = 'success';
                        } else {
                            $message = "✗ Failed to update admin password";
                            $messageType = 'error';
                        }
                    } else {
                        // Create admin user
                        $insert_query = "INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, ?)";
                        $insert_stmt = $db->prepare($insert_query);
                        
                        if ($insert_stmt->execute(['Admin', 'admin@triporganizer.com', $correct_hash, 1])) {
                            $message = "✓ Admin user created successfully!<br><br>
                                       <strong>Login Credentials:</strong><br>
                                       Email: admin@triporganizer.com<br>
                                       Password: admin123";
                            $messageType = 'success';
                        } else {
                            $message = "✗ Failed to create admin user";
                            $messageType = 'error';
                        }
                    }
                    
                } catch (Exception $e) {
                    $message = "Error: " . $e->getMessage();
                    $messageType = 'error';
                }
            }
            ?>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> mb-4">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($passwordHash): ?>
                <div class="result-box">
                    <strong>Generated Password Hash:</strong><br>
                    <small><?php echo $passwordHash; ?></small>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This will update the admin password to: <strong>admin123</strong>
                </div>

                <button type="submit" name="fix_password" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="fas fa-wrench me-2"></i> Fix Admin Password
                </button>
            </form>

            <?php if ($messageType === 'success'): ?>
                <div class="text-center mt-4">
                    <a href="index.php?page=login" class="btn btn-success">
                        <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                    </a>
                </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="index.php" class="text-muted text-decoration-none">
                    <i class="fas fa-home me-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
