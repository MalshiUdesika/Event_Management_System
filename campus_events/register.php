<?php
/**
 * ========================================
 * FILE: register.php (Student Registration)
 * Location: C:\xampp\htdocs\campus_events\register.php
 * ========================================
 */
?>

<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

init_session();

// Redirect if already logged in
if (is_logged_in()) {
    redirect(is_admin() ? 'admin/index.php' : 'student/index.php');
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    
    $errors = [];
    
    // Validation
    if (!validate_required($name)) {
        $errors[] = 'Name is required';
    }
    
    if (!validate_email($email)) {
        $errors[] = 'Valid email is required';
    } elseif (email_exists($email)) {
        $errors[] = 'Email already exists';
    }
    
    if (!validate_min_length($password, 6)) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($errors)) {
        // Insert user into database
        $hashed_password = hash_password($password);
        $sql = "INSERT INTO users (name, email, password, role, phone, department) 
                VALUES (?, ?, ?, 'student', ?, ?)";
        
        if (db_query($sql, [$name, $email, $hashed_password, $phone, $department])) {
            set_success('Registration successful! Please login with your credentials.');
            redirect('index.php');
        } else {
            set_error('Registration failed. Please try again.');
        }
    } else {
        foreach ($errors as $error) {
            set_error($error);
        }
    }
}

$page_title = 'Student Registration';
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
            background: linear-gradient(135deg, #274C77 0%, #6096BA 40%, #A3CEF1 100%);
            min-height: 100vh;
            padding: 50px 0;
        }

        .register-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 20px;
        }
        .btn-register {
            background: linear-gradient(135deg, #274C77, #6096BA);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: 0.3s ease-in-out;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <h2 class="text-center mb-4"><?php echo $page_title; ?></h2>
            
            <?php echo display_alerts(); ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class=" mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" class="form-control" name="password" minlength="6" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control" name="confirm_password" minlength="6" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" pattern="[0-9]{10}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select class="form-select" name="department">
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Business">Business</option>
                            <option value="Arts">Arts</option>
                            <option value="Science">Science</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-register mt-3">
                    <i class="fas fa-user-plus"></i> Register
                </button>
            </form>
            
            <div class="text-center mt-3">
                <p>Already have an account? <a href="index.php" style="color: #667eea; font-weight: 600;">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>