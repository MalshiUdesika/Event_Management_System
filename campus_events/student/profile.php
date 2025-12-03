<?php
/**
 * ========================================
 * FILE: student/profile.php (User Profile)
 * ========================================
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_login();

$user_id = get_user_id();
$user = get_user_by_id($user_id);

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');

    $sql = "UPDATE users SET name = ?, phone = ?, department = ? WHERE user_id = ?";

    if (db_query($sql, [$name, $phone, $department, $user_id])) {

        $_SESSION['user_name'] = $name;
        set_success('Profile updated successfully!');
        redirect('profile.php');

    } else {
        set_error('Failed to update profile');
    }
}

$page_title = 'My Profile';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-user"></i> My Profile</h1>
</div>

<div class="row">

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">

                <h5 class="card-title mb-4">Update Profile Information</h5>

                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name"
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="phone"
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="department">
                                <option value="">Select Department</option>

                                <option value="Computer Science" <?php echo ($user['department']=='Computer Science')?'selected':''; ?>>Computer Science</option>
                                <option value="Engineering" <?php echo ($user['department']=='Engineering')?'selected':''; ?>>Engineering</option>
                                <option value="Business" <?php echo ($user['department']=='Business')?'selected':''; ?>>Business</option>
                                <option value="Arts" <?php echo ($user['department']=='Arts')?'selected':''; ?>>Arts</option>
                                <option value="Science" <?php echo ($user['department']=='Science')?'selected':''; ?>>Science</option>

                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                    </button>

                </form>

            </div>
        </div>
    </div>

    <div class="col-lg-4">

        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Account Information</h5>

                <p><strong>Role:</strong> Student</p>
                <p><strong>Member Since:</strong> <?php echo format_date($user['created_at']); ?></p>

            </div>
        </div>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
