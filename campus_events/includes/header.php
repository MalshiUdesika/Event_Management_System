<?php
/**
 * Campus Event Management System
 * Common Header File
 * File: includes/header.php
 */

// Start session if not started
init_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #274C77;     
            --secondary-color: #6096BA;    
            --success-color: #8B8C89;      
            --danger-color: #E7ECEF;       
            --warning-color: #A3CEF1;     
            --info-color: #6096BA;        
            --dark-color: #274C77;         
            --light-color: #E7ECEF;   
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #274C77 0%, #6096BA 50%, #A3CEF1 100%);
            min-height: 100vh;
            padding-bottom: 60px;
        }
        
        .navbar-brand img {
            height: 45px;          /* Adjust logo height */
            width: auto;           /* Maintain aspect ratio */
            margin-right: 10px;    /* Space between logo and site name */
            display: inline-block; /* Keep inline with text */
            vertical-align: middle;
            transition: transform 0.3s; /* Optional: smooth hover effect */
        }

        .navbar-brand img:hover {
            transform: scale(1.05); /* Slight zoom effect on hover */
        }


        .navbar-brand span {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color);
        }


        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        .navbar-brand i {
            margin-right: 8px;
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link.active {
            color: var(--primary-color) !important;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
        }

        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 500;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            background: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .event-card {
            border-left: 4px solid var(--primary-color);
        }

        .badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }

        .container-main {
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .page-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-header h1 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 700;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .stat-card p {
            margin: 0;
            opacity: 0.9;
        }

        .event-detail {
            display: flex;
            align-items: center;
            margin: 10px 0;
            color: #64748b;
        }

        .event-detail i {
            margin-right: 10px;
            color: var(--primary-color);
            width: 20px;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background: var(--primary-color);
            color: white;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 12px 20px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        footer {
            background: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .dropdown-menu {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .dropdown-item:hover {
            background: var(--light-color);
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.5rem;
            }
            .stat-card h3 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<?php if (is_logged_in()): ?>
<!-- Navigation Bar for Logged In Users -->
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        
     <a class="navbar-brand" href="<?php echo is_admin() ? base_url('admin/index.php') : base_url('student/index.php'); ?>">
            <img src="<?php echo base_url('assets/images/logo2.PNG'); ?>" alt="Logo">
            <span><?php echo SITE_NAME; ?></span>
    </a>



        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (is_admin()): ?>
                    <!-- Admin Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('admin/index.php'); ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('admin/events.php'); ?>">
                            <i class="fas fa-calendar"></i> Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('admin/users.php'); ?>">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Student Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('student/index.php'); ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('student/events.php'); ?>">
                            <i class="fas fa-calendar"></i> Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('student/my_registrations.php'); ?>">
                            <i class="fas fa-check-circle"></i> My Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('student/profile.php'); ?>">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo get_user_name(); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo base_url((is_admin() ? 'admin' : 'student') . '/logout.php'); ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<!-- Main Content Container -->
<div class="container container-main">
    <?php echo display_alerts(); ?>