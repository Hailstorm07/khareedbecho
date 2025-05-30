<?php
session_start();
require "function/connection.php";
require "function/library.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$formErrors = [];
$successMessage = "";

// Handle profile picture upload
if (isset($_POST['update_profile_picture'])) {
    // Check if file was uploaded without errors
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_picture']['name'];
        $filesize = $_FILES['profile_picture']['size'];
        $filetype = $_FILES['profile_picture']['type'];
        
        // Get file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        // Verify file extension
        if (!in_array(strtolower($ext), $allowed)) {
            $formErrors['profile_picture'] = "Error: Please select a valid file format (JPG, JPEG, PNG, GIF).";
        }
        
        // Verify file size - 5MB maximum
        if ($filesize > 5 * 1024 * 1024) {
            $formErrors['profile_picture'] = "Error: File size must be less than 5MB.";
        }
        
        // If no errors, proceed with upload
        if (empty($formErrors['profile_picture'])) {
            // Create uploads directory if it doesn't exist
            $upload_dir = 'uploads/profile_pictures/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Create unique filename
            $new_filename = 'profile_' . $userId . '_' . time() . '.' . $ext;
            $upload_path = $upload_dir . $new_filename;
            
            // Move the file
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                // Update database with new profile picture path
                $stmt = $con->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->bind_param("si", $upload_path, $userId);
                $result = $stmt->execute();
                
                if ($result) {
                    $successMessage = "Profile picture updated successfully!";
                    
                    // Refresh user data
                    $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();
                } else {
                    $formErrors['profile_picture'] = "Error updating profile picture in database: " . $con->error;
                }
            } else {
                $formErrors['profile_picture'] = "Error uploading file. Please try again.";
            }
        }
    } else {
        $formErrors['profile_picture'] = "Error: Please select a file to upload.";
    }
}

if (isset($_POST['update_profile'])) {
    // Get form data
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($fullname)) {
        $formErrors['fullname'] = "Full name is required";
    }
    
    if (empty($email)) {
        $formErrors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formErrors['email'] = "Invalid email format";
    } else if ($email !== $user['email']) {
        // Check if email already exists for another user
        $stmt = $con->prepare("SELECT * FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $formErrors['email'] = "Email already exists";
        }
    }
    if (empty($phone)) {
        $formErrors['phone'] = "Phone number is required";
    }
    
    // Password change validation (only if user is trying to change password)
    if (!empty($newPassword) || !empty($confirmPassword) || !empty($currentPassword)) {
        if (empty($currentPassword)) {
            $formErrors['current_password'] = "Current password is required to change password";
        } else if (!password_verify($currentPassword, $user['password'])) {
            $formErrors['current_password'] = "Current password is incorrect";
        }
        
        if (empty($newPassword)) {
            $formErrors['new_password'] = "New password is required";
        } elseif (strlen($newPassword) < 6) {
            $formErrors['new_password'] = "Password must be at least 6 characters";
        }
        
        if ($newPassword !== $confirmPassword) {
            $formErrors['confirm_password'] = "Passwords do not match";
        }
    }
    
    // Update profile if no errors
    if (empty($formErrors)) {
        // Start with basic profile update
        $updateQuery = "UPDATE users SET name = ?, email = ?, phone = ?";
        $params = [$fullname, $email, $phone];
        $types = "sss";
        
        // Add password update if needed
        if (!empty($newPassword)) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateQuery .= ", password = ?";
            $params[] = $hashedPassword;
            $types .= "s";
        }
        
        // Complete the query
        $updateQuery .= " WHERE id = ?";
        $params[] = $userId;
        $types .= "i";
        
        // Execute the update
        $stmt = $con->prepare($updateQuery);
        $stmt->bind_param($types, ...$params);
        $result = $stmt->execute();
        
        if ($result) {
            $successMessage = "Profile updated successfully!";
            
            // Refresh user data
            $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
        } else {
            $formErrors['general'] = "Error updating profile: " . $con->error;
        }
    }
}

// Verification request code removed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <link rel="stylesheet" href="assets/css/profile.css">
    <!-- Ensure Bootstrap JS is available -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <style>
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8f9fa;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }
        .profile-picture-container {
            position: relative;
            display: inline-block;
            margin-bottom: 15px;
            width: 150px;
            height: 150px;
        }
        .profile-picture-edit {
            position: absolute;
            right: 10px;
            bottom: 5px;
            background: #007bff;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 3;
        }
        .profile-picture-edit:hover {
            background: #0069d9;
            transform: scale(1.1);
        }
        #profile-picture-upload {
            display: none;
        }
        #profile-preview {
            transition: opacity 0.3s ease;
        }
        
        /* Custom styling for nav pills to look more like list group */
        .nav-pills .nav-link {
            border-radius: 0;
            text-align: left;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid rgba(0,0,0,.125);
            margin-bottom: 0;
        }
        
        .nav-pills .nav-link:last-child {
            border-bottom: none;
        }
        
        .nav-pills .nav-link.active {
            background-color: #007bff;
        }
    </style>
</head>
<body>
    <?php include("include/header.php"); ?>
    
    <div class="container py-5">
        <div class="row">
            <!-- Profile Sidebar -->
            <div class="col-lg-3">
                <div class="card profile-sidebar mb-4">
                    <div class="card-body text-center">
                        <div class="profile-picture-container">
                            <img src="<?php echo !empty($user['profile_picture']) ? htmlspecialchars($user['profile_picture']) : 'images/default-avatar.png'; ?>" 
                                alt="Profile Picture" class="profile-avatar mb-3" id="profile-preview">
                            <label for="profile-picture-upload" class="profile-picture-edit" title="Change profile picture">
                                <i class="fas fa-camera"></i>
                            </label>
                        </div>
                        
                        <!-- Hidden form for profile picture upload -->
                        <form method="post" action="" enctype="multipart/form-data" id="profile-picture-form">
                            <input type="file" name="profile_picture" id="profile-picture-upload" accept="image/*">
                            <input type="hidden" name="update_profile_picture" value="1">
                            <button type="submit" id="submit-profile-picture" class="btn btn-primary btn-sm mt-2" style="display: none;">
                                <i class="fas fa-save me-1"></i> Save Profile Picture
                            </button>
                        </form>
                        
                        <h4 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($user['username']); ?></p>
                        <p class="profile-member-since">Member since: <?php echo date('M Y', strtotime($user['registrationdate'])); ?></p>
                    </div>
                    
                    <!-- Nav pills -->
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#profile-info" type="button" role="tab" aria-controls="profile-info" aria-selected="true">
                            <i class="fas fa-user me-2"></i> Profile Information
                        </button>
                        <button class="nav-link" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                            <i class="fas fa-lock me-2"></i> Security
                        </button>
                        <button class="nav-link" id="v-pills-ads-tab" data-bs-toggle="pill" data-bs-target="#my-ads" type="button" role="tab" aria-controls="my-ads" aria-selected="false">
                            <i class="fas fa-ad me-2"></i> My Advertisements
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Profile Content -->
            <div class="col-lg-9">
                <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $successMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_message']); endif; ?>
                
                <?php if (!empty($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_message']); endif; ?>
                
                <?php if (!empty($formErrors['general'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $formErrors['general']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($formErrors['profile_picture'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $formErrors['profile_picture']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <div class="tab-content" id="v-pills-tabContent">
                    <!-- Profile Information Tab -->
                    <div class="tab-pane fade show active" id="profile-info" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i> Profile Information</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="fullname" class="form-label">Full Name</label>
                                            <input type="text" class="form-control <?php echo isset($formErrors['fullname']) ? 'is-invalid' : ''; ?>" 
                                                id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['name']); ?>">
                                            <?php if (isset($formErrors['fullname'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo $formErrors['fullname']; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                            <small class="text-muted">Username cannot be changed</small>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control <?php echo isset($formErrors['email']) ? 'is-invalid' : ''; ?>" 
                                                id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                            <?php if (isset($formErrors['email'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo $formErrors['email']; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control <?php echo isset($formErrors['phone']) ? 'is-invalid' : ''; ?>" 
                                                id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                                            <?php if (isset($formErrors['phone'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo $formErrors['phone']; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="submit" name="update_profile" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="v-pills-security-tab">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-lock me-2"></i> Change Password</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation">
                                    <!-- Hidden fields to maintain other profile data -->
                                    <input type="hidden" name="fullname" value="<?php echo htmlspecialchars($user['name']); ?>">
                                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                    <input type="hidden" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                                    
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['current_password']) ? 'is-invalid' : ''; ?>" 
                                            id="current_password" name="current_password">
                                        <?php if (isset($formErrors['current_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $formErrors['current_password']; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['new_password']) ? 'is-invalid' : ''; ?>" 
                                            id="new_password" name="new_password">
                                        <?php if (isset($formErrors['new_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $formErrors['new_password']; ?>
                                        </div>
                                        <?php endif; ?>
                                        <small class="text-muted">Password must be at least 6 characters</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                            id="confirm_password" name="confirm_password">
                                        <?php if (isset($formErrors['confirm_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $formErrors['confirm_password']; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="submit" name="update_profile" class="btn btn-primary">
                                            <i class="fas fa-key me-2"></i> Change Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- My Advertisements Tab -->
                    <div class="tab-pane fade" id="my-ads" role="tabpanel" aria-labelledby="v-pills-ads-tab">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-ad me-2"></i> My Advertisements</h5>
                                <a href="adspost.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle me-1"></i> Post New Ad
                                </a>
                            </div>
                            <div class="card-body">
                                <?php
                                // Get user's ads
                                $stmt = $con->prepare("SELECT * FROM product WHERE user_id = ? ORDER BY adddate DESC");
                                $stmt->bind_param("i", $userId);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-hover">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo '<th>Title</th>';
                                    echo '<th>Price</th>';
                                    echo '<th>Status</th>';
                                    echo '<th>Date</th>';
                                    echo '<th>Actions</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    
                                    while ($ad = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($ad['title']) . '</td>';
                                        echo '<td>' . htmlspecialchars($ad['price']) . '</td>';
                                        
                                        // Check if product has a status field, otherwise default to active
                                        $status = isset($ad['status']) ? $ad['status'] : (isset($ad['sold']) ? $ad['sold'] : '');
                                        $isSold = ($status == 'sold' || $status == 'Y');
                                        
                                        echo '<td>' . ($isSold ? '<span class="badge bg-success">Sold</span>' : '<span class="badge bg-primary">Active</span>') . '</td>';
                                        echo '<td>' . date('d M Y', strtotime($ad['adddate'])) . '</td>';
                                        echo '<td>';
                                        echo '<a href="itemDetails.php?details=' . $ad['id'] . '" class="btn btn-sm btn-info me-1"><i class="fas fa-eye"></i></a>';
                                        
                                        // Only show mark as sold button if product is not already sold
                                        if (!$isSold) {
                                            echo '<a href="mark-as-sold.php?id=' . $ad['id'] . '" class="btn btn-sm btn-success me-1"><i class="fas fa-check"></i></a>';
                                        }
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="alert alert-info">';
                                    echo '<i class="fas fa-info-circle me-2"></i> You haven\'t posted any advertisements yet.';
                                    echo '</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("template/scripts.php"); ?>
    
    <script>
    // Profile picture preview functionality
    document.addEventListener('DOMContentLoaded', function() {
        const profileInput = document.getElementById('profile-picture-upload');
        const profilePreview = document.getElementById('profile-preview');
        const submitButton = document.getElementById('submit-profile-picture');
        
        // Store the original image
        const originalSrc = profilePreview.src;
        
        // Use the simpler change event with minimal processing
        profileInput.addEventListener('change', function() {
            // Clear previous event handlers to prevent memory leaks
            profilePreview.onload = null;
            profilePreview.onerror = null;
            
            // Process new image if one is selected
            if (this.files && this.files[0]) {
                // Basic validation
                const file = this.files[0];
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                
                if (file.size > 5 * 1024 * 1024) {
                    alert('File is too large. Maximum size is 5MB.');
                    this.value = '';
                    submitButton.style.display = 'none';
                    return;
                }
                
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type. Please select a JPG, PNG, or GIF image.');
                    this.value = '';
                    submitButton.style.display = 'none';
                    return;
                }
                
                // Simple object URL approach - much more efficient than FileReader for preview
                const objectUrl = URL.createObjectURL(file);
                
                // Set up handlers before changing src
                profilePreview.onload = function() {
                    // Release the object URL when no longer needed to free memory
                    URL.revokeObjectURL(objectUrl);
                    // Show the submit button after successful preview
                    submitButton.style.display = 'inline-block';
                };
                
                profilePreview.onerror = function() {
                    profilePreview.src = originalSrc;
                    URL.revokeObjectURL(objectUrl);
                    alert('Error loading image. Please try another file.');
                    profileInput.value = '';
                    submitButton.style.display = 'none';
                };
                
                // Set the source to the object URL
                profilePreview.src = objectUrl;
            } else {
                // No file selected, reset to original
                profilePreview.src = originalSrc;
                submitButton.style.display = 'none';
            }
        });
    });
    </script>
</body>
</html>