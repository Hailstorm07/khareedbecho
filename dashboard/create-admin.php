<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../admin/index.php");
    exit;
}

require('admin-header.php');
require_once '../function/admin.php';

$success_message = '';
$error_message = '';

// Process form submission
if (isset($_POST['create_admin'])) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $group = $_POST['group'];
    
    // Validate inputs
    if (empty($firstname) || empty($lastname) || empty($username) || empty($email) || empty($password) || empty($group)) {
        $error_message = "All fields are required";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format";
    } else {
        // Check if username or email already exists
        $db = getDB();
        $check_sql = "SELECT COUNT(*) as count FROM admin WHERE username = ? OR email = ?";
        $stmt = $db->executeQuery($check_sql, "ss", [$username, $email]);
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            $error_message = "Username or email already exists";
        } else {
            // Create new admin
            $admin_id = createAdmin($firstname, $lastname, $username, $email, $password, $group);
            
            if ($admin_id) {
                $success_message = "Admin user created successfully";
                // Clear form data
                $firstname = $lastname = $username = $email = $password = $confirm_password = '';
            } else {
                $error_message = "Failed to create admin user";
            }
        }
    }
}

// Admin groups/roles
$admin_groups = [
    '1' => 'Super Admin',
    '2' => 'Content Manager',
    '3' => 'User Manager',
    '4' => 'Reports Viewer'
];
?>

<div class="ch-container">
    <div class="row">
        
        <?php include("admin-sidebar.php"); ?>

        <div id="content" class="col-lg-10 col-sm-10">
            <div class="row">
                <div class="box col-md-12">
                    <div class="box-inner">
                        <div class="box-header well" data-original-title="">
                            <h2><i class="glyphicon glyphicon-user"></i> Create Admin User</h2>
                        </div>
                        <div class="box-content">
                            <?php if (!empty($success_message)): ?>
                                <div class="alert alert-success">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <?php echo $success_message; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <?php echo $error_message; ?>
                                </div>
                            <?php endif; ?>
                            
                            <form class="form-horizontal" method="post">
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="firstname">First Name:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo isset($firstname) ? htmlspecialchars($firstname) : ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="lastname">Last Name:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo isset($lastname) ? htmlspecialchars($lastname) : ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="username">Username:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="username" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="email">Email:</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="password">Password:</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="confirm_password">Confirm Password:</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-sm-2" for="group">Admin Group:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="group" name="group" required>
                                            <option value="">Select Group</option>
                                            <?php foreach ($admin_groups as $id => $name): ?>
                                                <option value="<?php echo $id; ?>" <?php echo (isset($group) && $group == $id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-sm-offset-2 col-sm-10">
                                        <button type="submit" name="create_admin" class="btn btn-primary">Create Admin</button>
                                        <a href="manageAdmin.php" class="btn btn-default">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('admin-footer.php'); ?>