<?php
include '../includes/db.php';
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "Username already taken.";
        } else {
            // Insert new admin (Pending status)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'event_admin'; // Default role
            $status = 'pending';
            
            $stmt = $conn->prepare("INSERT INTO admin (username, password, role, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $hashed_password, $role, $status);
            
            if ($stmt->execute()) {
                $success = "Registration successful! Your account is pending approval.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - CompSem'26</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1e2a3a 0%, #0f172a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: 'Inter', sans-serif;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h3 {
            font-weight: 700;
            background: linear-gradient(135deg, #ffd700, #ffa500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px 15px;
            padding-left: 45px;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffa500;
            box-shadow: 0 0 0 0.25rem rgba(255, 165, 0, 0.25);
            color: white;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .input-group-text {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.5);
            position: absolute;
            z-index: 10;
            left: 5px;
            top: 2px;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffd700, #ffa500);
            border: none;
            color: #0f172a;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 165, 0, 0.4);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff8b94;
        }

        .alert-success {
            background: rgba(25, 135, 84, 0.2);
            border: 1px solid rgba(25, 135, 84, 0.5);
            color: #75b798;
        }
        
        a {
            color: #ffd700;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        a:hover {
            color: #ffa500;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h3>CompSem'26</h3>
            <p class="text-white-50">Admin Registration</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 text-center small"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success py-2 text-center small">
                <?php echo $success; ?>
                <div class="mt-2">
                    <a href="login.php" class="fw-bold">Go to Login</a>
                </div>
            </div>
        <?php else: ?>

        <form action="" method="POST">
            <div class="mb-3 position-relative">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
            </div>
            
            <div class="mb-3 position-relative">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Create password" required>
            </div>

            <div class="mb-4 position-relative">
                <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
            </div>
            
            <button type="submit" class="btn btn-warning">Register Request</button>
            
            <div class="text-center mt-4">
                <span class="text-white-50 small">Already have an account?</span>
                <a href="login.php" class="ms-1 small">Login</a>
            </div>
        </form>
        <?php endif; ?>
    </div>

</body>
</html>
