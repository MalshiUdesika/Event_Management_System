<?php
// Include required files
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Start session
init_session();

// Redirect if already logged in
if (is_logged_in()) {
    if (is_admin()) {
        redirect('admin/index.php');
    } else {
        redirect('student/index.php');
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        set_error('Please enter both email and password');
    } else {
        // Get user from database
        $user = get_user_by_email($email);
        
        if ($user && verify_password($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            set_success('Login successful! Welcome back, ' . $user['name']);
            
            if ($user['role'] === ROLE_ADMIN) {
                redirect('admin/index.php');
            } else {
                redirect('student/index.php');
            }
        } else {
            set_error('Invalid email or password');
        }
    }
}

$page_title = 'Login';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title . ' - ' . SITE_NAME; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #274C77 0%, #6096BA 50%, #A3CEF1 100%);
            min-height: 100vh;
            padding-top: 40px; /* <--- moved card to top */
        }

        .login-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto; /* centered horizontally */
        }

        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .custom-logo {
            width: 180px;
            height: 180px;
            object-fit: contain;
            border-radius: 50%;
            padding: 10px;
            display: block;
            margin: 0 auto 20px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #274C77, #6096BA);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>

</head>
<body>

    <div class="login-container">
        <div class="login-card">

            <div class="logo-section">
                <img src="assets/images/logo2.png" alt="Logo" class="custom-logo">
                <h2><?php echo SITE_NAME; ?></h2>
                <p class="text-muted">Sign in to your account</p>
            </div>

            <?php echo display_alerts(); ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="student@campus.edu" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="text-center mt-3">
                <p>Don't have an account? 
                    <a href="register.php" style="color: #667eea; font-weight: 600;">Register here</a>
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
