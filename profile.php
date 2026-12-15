<?php
session_start();
require "function/connection.php";
require "function/library.php";
require "function/security.php";
require_once "function/profile_upload.php";

/**
 * Resolve a stored image value to a displayable path.
 * Handles full URLs, paths like images/x.jpg or uploads/profiles/x.jpg,
 * and bare filenames (prefixed with $bareDir).
 */
function kb_resolve_image_url($value, $fallback, $bareDir = 'images/') {
    $value = is_string($value) ? trim($value) : '';
    if ($value === '') {
        return $fallback;
    }
    if (basename($value) === 'default-avatar.svg') {
        return 'images/default-avatar.png';
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    $value = ltrim(str_replace('\\', '/', $value), '/');
    if (strpos($value, './') === 0) {
        $value = substr($value, 2);
    }
    if (strpos($value, '/') !== false) {
        return $value;
    }
    return $bareDir . $value;
}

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
$stmt->close();

if (!$user) {
    unset($_SESSION['user_id']);
    header("Location: login.php");
    exit();
}

$formErrors = [];
$successMessage = "";

// CSRF: every state-changing form on this page carries the same
// 'profile_form' token (generated below, after POST handling, so the
// token submitted from the previous render is the one checked here).
$profileCsrfOk = true;
if (isset($_POST['update_profile_picture']) || isset($_POST['update_profile'])) {
    $profileCsrfOk = check_csrf_token('profile_form');
    if (!$profileCsrfOk) {
        $formErrors['general'] = "Invalid form submission. Please try again.";
    }
}

// Handle profile picture upload (finfo MIME + getimagesize validation,
// random filename, extension from validated MIME, 5MB limit).
if ($profileCsrfOk && isset($_POST['update_profile_picture'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleProfilePictureUpload($_FILES['profile_picture'], 5 * 1024 * 1024);
        if (!$uploadResult['success']) {
            $formErrors['profile_picture'] = $uploadResult['error'];
        } else {
            $oldPicture = $user['profile_picture'] ?? '';
            $stmt = $con->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
            $stmt->bind_param("si", $uploadResult['path'], $userId);
            if ($stmt->execute()) {
                $successMessage = "Profile picture updated successfully!";
                if ($oldPicture !== $uploadResult['path']) {
                    deleteProfilePicture($oldPicture);
                }
                $stmt->close();
                $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            } else {
                error_log("Profile picture DB update failed: " . $stmt->error);
                deleteProfilePicture($uploadResult['path']);
                $formErrors['profile_picture'] = "Error updating profile picture. Please try again.";
                $stmt->close();
            }
        }
    } else {
        $formErrors['profile_picture'] = "Error: Please select a file to upload.";
    }
}

if ($profileCsrfOk && isset($_POST['update_profile'])) {
    // Get form data
    $fullname = is_string($_POST['fullname'] ?? null) ? trim($_POST['fullname']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
    $currentPassword = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    
    // Validate inputs
    if (empty($fullname)) {
        $formErrors['fullname'] = "Full name is required";
    } elseif (mb_strlen($fullname) > 40) {
        $formErrors['fullname'] = "Full name must be 40 characters or fewer";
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
        if (count($myAds) > 0) {
            $formErrors['email'] = "Email already exists";
        }
    }
    if (empty($phone)) {
        $formErrors['phone'] = "Phone number is required";
    } elseif (mb_strlen($phone) > 15 || !preg_match('/^[0-9+\-\s()]+$/', $phone)) {
        $formErrors['phone'] = "Please enter a valid phone number";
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
            } elseif (strlen($newPassword) < 8) {
                $formErrors['new_password'] = "Password must be at least 8 characters";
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
            error_log("Profile update failed: " . $stmt->error);
            $formErrors['general'] = "Error updating profile. Please try again.";
        }
    }
}

// Fresh tokens for the forms rendered below. One shared token per form
// name: csrf_token_field() would regenerate (and invalidate) on each call,
// so the same value is embedded in every profile / mark-as-sold form.
$activeTab = $_GET['tab'] ?? 'profile-info';
if ($activeTab === 'my-ads') { $activeTab = 'my-listings'; }
if (!in_array($activeTab, ['profile-info','security','my-listings'], true)) { $activeTab = 'profile-info'; }
$profileCsrfToken = generate_csrf_token('profile_form');
$markSoldCsrfToken = generate_csrf_token('mark_sold');

// Prefetch this user's ads before rendering, so a query problem
// shows an honest message instead of a blank pane.
$myAds = [];
$myAdsError = '';
try {
    $adsStmt = $con->prepare("SELECT * FROM product WHERE user_id = ? ORDER BY adddate DESC");
    $adsStmt->bind_param("i", $userId);
    $adsStmt->execute();
    $adsResult = $adsStmt->get_result();
    while ($adRow = $adsResult->fetch_assoc()) { $myAds[] = $adRow; }
    $adsStmt->close();
} catch (Throwable $e) {
    $myAdsError = $e->getMessage();
    error_log('My Advertisements query failed: ' . $myAdsError);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile - KhareedBecho</title>
    <?php include("template/head.php"); ?>
    <link rel="stylesheet" href="assets/css/profile.css">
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
            background: #5000c9;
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
            background: #3d009e;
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
            background-color: #5000c9;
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
                            <img src="<?php echo htmlspecialchars(kb_resolve_image_url($user['profile_picture'] ?? '', 'images/default-avatar.png', 'uploads/profiles/'), ENT_QUOTES, 'UTF-8'); ?>" 
                                alt="Profile Picture" class="profile-avatar mb-3" id="profile-preview">
                            <label for="profile-picture-upload" class="profile-picture-edit" title="Change profile picture">
                                <i class="fas fa-camera"></i>
                            </label>
                        </div>
                        
                        <!-- Hidden form for profile picture upload -->
                        <form method="post" action="" enctype="multipart/form-data" id="profile-picture-form">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($profileCsrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="file" name="profile_picture" id="profile-picture-upload" accept="image/jpeg,image/png,image/gif,image/webp">
                            <input type="hidden" name="update_profile_picture" value="1">
                            <button type="submit" id="submit-profile-picture" class="btn btn-primary btn-sm mt-2" style="display: none;">
                                <i class="fas fa-save me-1"></i> Save Profile Picture
                            </button>
                        </form>
                        
                        <h4 class="profile-name"><?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="profile-member-since">Member since: <?php echo !empty($user['registrationdate']) && strtotime($user['registrationdate']) ? date('M Y', strtotime($user['registrationdate'])) : ''; ?></p>
                    </div>
                    
                    <!-- Nav pills -->
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link<?php echo $activeTab === 'profile-info' ? ' active' : ''; ?>" id="v-pills-profile-tab" href="profile.php?tab=profile-info" data-tab-target="#profile-info" role="tab" aria-controls="profile-info" aria-selected="<?php echo $activeTab === 'profile-info' ? 'true' : 'false'; ?>">
                            <i class="fas fa-user me-2"></i> Profile Information
                        </a>
                        <a class="nav-link<?php echo $activeTab === 'security' ? ' active' : ''; ?>" id="v-pills-security-tab" href="profile.php?tab=security" data-tab-target="#security" role="tab" aria-controls="security" aria-selected="<?php echo $activeTab === 'security' ? 'true' : 'false'; ?>">
                            <i class="fas fa-lock me-2"></i> Security
                        </a>
                        <a class="nav-link<?php echo $activeTab === 'my-listings' ? ' active' : ''; ?>" id="v-pills-listings-tab" href="profile.php?tab=my-listings" data-tab-target="#my-listings" role="tab" aria-controls="my-listings" aria-selected="<?php echo $activeTab === 'my-listings' ? 'true' : 'false'; ?>">
                            <i class="fas fa-list me-2"></i> My Advertisements
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Profile Content -->
            <div class="col-lg-9">
                <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_message']); endif; ?>
                
                <?php if (!empty($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($_SESSION['error_message'], ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_message']); endif; ?>
                
                <?php if (!empty($formErrors['general'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($formErrors['general'], ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($formErrors['profile_picture'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($formErrors['profile_picture'], ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <div class="tab-content" id="v-pills-tabContent">
                    <!-- Profile Information Tab -->
                    <div class="tab-pane<?php echo $activeTab === 'profile-info' ? ' show active' : ''; ?>" id="profile-info" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i> Profile Information</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($profileCsrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="fullname" class="form-label">Full Name</label>
                                            <input type="text" class="form-control <?php echo isset($formErrors['fullname']) ? 'is-invalid' : ''; ?>" 
                                                id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php if (isset($formErrors['fullname'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($formErrors['fullname'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            <small class="text-muted">Username cannot be changed</small>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control <?php echo isset($formErrors['email']) ? 'is-invalid' : ''; ?>" 
                                                id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php if (isset($formErrors['email'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($formErrors['email'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control <?php echo isset($formErrors['phone']) ? 'is-invalid' : ''; ?>" 
                                                id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php if (isset($formErrors['phone'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($formErrors['phone'], ENT_QUOTES, 'UTF-8'); ?>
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
                    <div class="tab-pane<?php echo $activeTab === 'security' ? ' show active' : ''; ?>" id="security" role="tabpanel" aria-labelledby="v-pills-security-tab">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-lock me-2"></i> Change Password</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($profileCsrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                    <!-- Hidden fields to maintain other profile data -->
                                    <input type="hidden" name="fullname" value="<?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['current_password']) ? 'is-invalid' : ''; ?>" 
                                            id="current_password" name="current_password">
                                        <?php if (isset($formErrors['current_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo htmlspecialchars($formErrors['current_password'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['new_password']) ? 'is-invalid' : ''; ?>" 
                                            id="new_password" name="new_password">
                                        <?php if (isset($formErrors['new_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo htmlspecialchars($formErrors['new_password'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <?php endif; ?>
                                        <small class="text-muted">Password must be at least 8 characters</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control <?php echo isset($formErrors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                            id="confirm_password" name="confirm_password">
                                        <?php if (isset($formErrors['confirm_password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo htmlspecialchars($formErrors['confirm_password'], ENT_QUOTES, 'UTF-8'); ?>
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
                    <div class="tab-pane<?php echo $activeTab === 'my-listings' ? ' show active' : ''; ?>" id="my-listings" role="tabpanel" aria-labelledby="v-pills-listings-tab">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i> My Advertisements</h5>
                                <a href="adspost.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle me-1"></i> Post New Ad
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if ($myAdsError !== ''): ?>
                                    <div class="alert alert-warning">We could not load your advertisements right now. Please try again later.</div>
                                <?php endif; ?>
                                <?php
                                if (count($myAds) > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-hover">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo '<th>Image</th>';
                                    echo '<th>Title</th>';
                                    echo '<th>Price</th>';
                                    echo '<th>Status</th>';
                                    echo '<th>Date</th>';
                                    echo '<th>Actions</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    
                                    foreach ($myAds as $ad) {
                                        echo '<tr>';
                                        $adImage = kb_resolve_image_url($ad['image'] ?? '', 'images/placeholder.svg', 'images/');
                                        echo '<td><img src="' . htmlspecialchars($adImage, ENT_QUOTES, 'UTF-8') . '" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null;this.src=\'images/placeholder.svg\';"></td>';
                                        echo '<td>' . htmlspecialchars($ad['title'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                                        echo '<td>' . htmlspecialchars($ad['price'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                                        
                                        // Check if product has a status field, otherwise default to active
                                        $status = isset($ad['status']) ? $ad['status'] : (isset($ad['sold']) ? $ad['sold'] : '');
                                        $isSold = ($status == 'sold' || $status == 'Y');
                                        
                                        echo '<td>' . ($isSold ? '<span class="badge bg-success">Sold</span>' : '<span class="badge bg-primary">Active</span>') . '</td>';
                                        echo '<td>' . (!empty($ad['adddate']) && strtotime($ad['adddate']) ? date('d M Y', strtotime($ad['adddate'])) : '') . '</td>';
                                        echo '<td>';
                                        echo '<a href="itemDetails.php?details=' . (int)$ad['id'] . '" class="btn btn-sm btn-info me-1" title="View"><i class="fas fa-eye"></i></a>';
                                        
                                        // Only show mark as sold button if product is not already sold.
                                        // State change: POST form with CSRF token, never a GET link.
                                        if (!$isSold) {
                                            echo '<form method="post" action="mark-as-sold.php" class="d-inline" onsubmit="return confirm(\'Mark this ad as sold?\');">';
                                            echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($markSoldCsrfToken, ENT_QUOTES, 'UTF-8') . '">';
                                            echo '<input type="hidden" name="product_id" value="' . (int)$ad['id'] . '">';
                                            echo '<button type="submit" class="btn btn-sm btn-success me-1" title="Mark as sold"><i class="fas fa-check"></i></button>';
                                            echo '</form>';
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
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                
                if (file.size > 5 * 1024 * 1024) {
                    alert('File is too large. Maximum size is 5MB.');
                    this.value = '';
                    submitButton.style.display = 'none';
                    return;
                }
                
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type. Please select a JPG, PNG, GIF, or WebP image.');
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

    <script>
    // Manual tab activation — Bootstrap pill JS was leaving panes blank
    // (button selected, pane never shown), so always drive it ourselves.
    document.addEventListener('DOMContentLoaded', function() {
        function activate(btn) {
            document.querySelectorAll('#v-pills-tab .nav-link').forEach(function(b){ b.classList.remove('active'); b.setAttribute('aria-selected','false'); });
            document.querySelectorAll('.tab-pane').forEach(function(p){ p.classList.remove('show','active'); });
            btn.classList.add('active'); btn.setAttribute('aria-selected','true');
            var pane = document.querySelector(btn.getAttribute('data-tab-target'));
            if (pane) pane.classList.add('show','active');
        }
        document.querySelectorAll('#v-pills-tab [data-tab-target]').forEach(function(btn) {
            btn.addEventListener('click', function(e) { e.preventDefault(); activate(btn); history.replaceState(null,'',btn.getAttribute('href')); });
        });
        var hashBtn = document.querySelector('#v-pills-tab [data-tab-target="' + window.location.hash + '"]');
        if (hashBtn) activate(hashBtn);
    });
    </script>
</body>
</html>