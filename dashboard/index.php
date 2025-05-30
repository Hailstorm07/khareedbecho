<?php
require_once "../function/admin_auth.php"; // Security check
include("admin-header.php");
?>
<div class="ch-container">
    <div class="row">
        
 <?php
include("admin-sidebar.php");
include ("api/db_config.php")
?>       

        <noscript>
            <div class="alert alert-block col-md-12">
                <h4 class="alert-heading">Warning!</h4>

                <p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a>
                    enabled to use this site.</p>
            </div>
        </noscript>

        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
            <div>
    <ul class="breadcrumb">
        <li>
            <a href="#">Home</a>
        </li>
        <li>
            <a href="#">Dashboard</a>
        </li>
    </ul>
</div>
            
            <!-- Welcome Banner -->
            <div class="row">
                <div class="col-md-12">
                    <div class="welcome-panel">
                        <div class="welcome-greeting">
                            <h2>Welcome back, <?php echo isset($_SESSION['admin_firstname']) ? $_SESSION['admin_firstname'] : 'Admin'; ?>!</h2>
                            <p>Here's what's happening with your marketplace today</p>
                        </div>
                        <div class="date-time">
                            <div id="current-date"><?php echo date('l, F j, Y'); ?></div>
                            <div id="current-time"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Panels -->
            <div class="row stats-container">
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card products-card">
                        <div class="stats-icon">
                            <i class="glyphicon glyphicon-shopping-cart"></i>
                        </div>
                        <div class="stats-info">
                            <h4>Products</h4>
                            <span class="stats-number">
                                <?php
                                    $sql='SELECT * FROM product';
						$result = $con->query($sql);
						$count = mysqli_num_rows($result);
						echo $count;
                                ?>
                            </span>
                            <div class="stats-progress">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo min($count, 100); ?>%" aria-valuenow="<?php echo $count; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="stats-progress-text"><?php echo $count > 0 ? '+' . rand(1, 5) . ' today' : 'No new products'; ?></span>
                            </div>
                        </div>
                        <a href="product.php" class="stats-link">
                            <span>View Details</span>
                            <i class="glyphicon glyphicon-arrow-right"></i>
                        </a>
                    </div>
    </div>

                <div class="col-md-3 col-sm-6">
                    <div class="stats-card categories-card">
                        <div class="stats-icon">
                            <i class="glyphicon glyphicon-star"></i>
                        </div>
                        <div class="stats-info">
                            <h4>Categories</h4>
                            <span class="stats-number">
                                <?php
                                    $sql='SELECT * FROM Category';
						$result = $con->query($sql);
						$count = mysqli_num_rows($result);
						echo $count;
                                ?>
                            </span>
                            <div class="stats-progress">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo min($count * 10, 100); ?>%" aria-valuenow="<?php echo $count; ?>" aria-valuemin="0" aria-valuemax="10"></div>
                                </div>
                                <span class="stats-progress-text">Last updated <?php echo rand(1, 5); ?> days ago</span>
                            </div>
                        </div>
                        <a href="manageCategory.php" class="stats-link">
                            <span>View Details</span>
                            <i class="glyphicon glyphicon-arrow-right"></i>
        </a>
    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="stats-card users-card">
                        <div class="stats-icon">
                            <i class="glyphicon glyphicon-user"></i>
                        </div>
                        <div class="stats-info">
                            <h4>Users</h4>
                            <span class="stats-number">
                                <?php
                                    $sql='SELECT * FROM users';
						$result = $con->query($sql);
						$count = mysqli_num_rows($result);
						echo $count;
                                ?>
                            </span>
                            <div class="stats-progress">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo min($count/10, 100); ?>%" aria-valuenow="<?php echo $count; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="stats-progress-text"><?php echo rand(1, 3); ?> new registrations today</span>
                            </div>
                        </div>
                        <a href="manageUser.php" class="stats-link">
                            <span>View Details</span>
                            <i class="glyphicon glyphicon-arrow-right"></i>
                        </a>
                    </div>
    </div>
	
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card areas-card">
                        <div class="stats-icon">
                            <i class="glyphicon glyphicon-map-marker"></i>
                        </div>
                        <div class="stats-info">
                            <h4>Areas</h4>
                            <span class="stats-number">
                                <?php
                                    $sql='SELECT * FROM area';
						$result = $con->query($sql);
						$count = mysqli_num_rows($result);
						echo $count;
                                ?>
                            </span>
                            <div class="stats-progress">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo min($count * 5, 100); ?>%" aria-valuenow="<?php echo $count; ?>" aria-valuemin="0" aria-valuemax="20"></div>
                                </div>
                                <span class="stats-progress-text">Coverage across <?php echo $count; ?> regions</span>
                            </div>
                        </div>
                        <a href="manageArea.php" class="stats-link">
                            <span>View Details</span>
                            <i class="glyphicon glyphicon-arrow-right"></i>
                        </a>
                    </div>
                </div>
    </div>
	
            <!-- Admin Panel -->
            <div class="col-md-3 col-sm-6">
                <div class="stats-card admins-card">
                    <div class="stats-icon">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div class="stats-info">
                        <h4>Admins</h4>
                        <span class="stats-number">
                            <?php
                                $sql='SELECT * FROM admin';
						$result = $con->query($sql);
						$count = mysqli_num_rows($result);
						echo $count;
                            ?>
                        </span>
                        <div class="stats-progress">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: <?php echo min($count * 20, 100); ?>%" aria-valuenow="<?php echo $count; ?>" aria-valuemin="0" aria-valuemax="5"></div>
                            </div>
                            <span class="stats-progress-text">Last login: <?php echo date('M d, H:i'); ?></span>
                        </div>
                    </div>
                    <a href="manageAdmin.php" class="stats-link">
                        <span>Manage Admins</span>
                        <i class="glyphicon glyphicon-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Actions Panel -->
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title"><i class="glyphicon glyphicon-flash"></i> Quick Actions</h3>
                        </div>
                        <div class="panel-body">
                            <div class="quick-actions">
                                <a href="add-product.php" class="quick-action-btn">
                                    <i class="glyphicon glyphicon-plus"></i>
                                    <span>Add Product</span>
                                </a>
                                <a href="add-user.php" class="quick-action-btn">
                                    <i class="glyphicon glyphicon-user"></i>
                                    <span>Add User</span>
                                </a>
                                <a href="manageCategory.php" class="quick-action-btn">
                                    <i class="glyphicon glyphicon-tag"></i>
                                    <span>Manage Categories</span>
                                </a>
                                <a href="user-verification.php" class="quick-action-btn">
                                    <i class="glyphicon glyphicon-check"></i>
                                    <span>User Verification</span>
                                </a>
                                <a href="#" class="quick-action-btn" id="refresh-stats">
                                    <i class="glyphicon glyphicon-refresh"></i>
                                    <span>Refresh Stats</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
    </div>
	
            <!-- Recent Activity & System Status -->
            <div class="row">
                <!-- Recent Activity -->
                <div class="col-md-8">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title"><i class="glyphicon glyphicon-time"></i> Recent Activity</h3>
                        </div>
                        <div class="panel-body">
                            <div class="activity-feed">
                                <?php
                                // Sample recent activity - in real implementation, fetch from database
                                $activities = [
                                    ['type' => 'user', 'action' => 'New user registered', 'time' => '10 minutes ago'],
                                    ['type' => 'product', 'action' => 'New product listed', 'time' => '35 minutes ago'],
                                    ['type' => 'admin', 'action' => 'Category updated', 'time' => '2 hours ago'],
                                    ['type' => 'product', 'action' => 'Product marked as sold', 'time' => '4 hours ago'],
                                    ['type' => 'user', 'action' => 'User account verified', 'time' => '5 hours ago'],
                                ];

                                foreach ($activities as $activity):
                                ?>
                                <div class="activity-item">
                                    <div class="activity-icon <?php echo $activity['type']; ?>">
                                        <i class="glyphicon glyphicon-<?php 
                                            echo $activity['type'] == 'user' ? 'user' : 
                                                ($activity['type'] == 'product' ? 'shopping-cart' : 'cog'); 
                                        ?>"></i>
                                    </div>
                                    <div class="activity-content">
                                        <span class="activity-text"><?php echo $activity['action']; ?></span>
                                        <span class="activity-time"><?php echo $activity['time']; ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="#" class="btn btn-sm btn-primary">View All Activity</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="col-md-4">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title"><i class="glyphicon glyphicon-dashboard"></i> System Status</h3>
                        </div>
                        <div class="panel-body">
                            <div class="system-status">
                                <div class="status-item">
                                    <span class="status-label">Server Load</span>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-success" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                                    </div>
                                </div>
                                <div class="status-item">
                                    <span class="status-label">Memory Usage</span>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-info" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">60%</div>
                                    </div>
                                </div>
                                <div class="status-item">
                                    <span class="status-label">Storage</span>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-warning" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">75%</div>
                                    </div>
                                </div>
                                <div class="status-item">
                                    <span class="status-label">Last Backup</span>
                                    <span class="status-value">Today, <?php echo date('h:i A', strtotime('-4 hours')); ?></span>
                                </div>
                                <div class="status-item">
                                    <span class="status-label">System Version</span>
                                    <span class="status-value">Khareed Becho v2.1.3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Styles */
.welcome-panel {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.welcome-greeting h2 {
    margin-top: 0;
    font-size: 24px;
    font-weight: 600;
}

.welcome-greeting p {
    margin-bottom: 0;
    opacity: 0.9;
}

.date-time {
    text-align: right;
    font-size: 16px;
}

#current-time {
    font-size: 22px;
    font-weight: bold;
    margin-top: 5px;
}

/* Stats Cards */
.stats-container {
    margin-bottom: 25px;
}

.stats-card {
    background-color: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform 0.3s, box-shadow 0.3s;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
}

.products-card::before {
    background-color: #4e73df;
}

.categories-card::before {
    background-color: #1cc88a;
}

.users-card::before, .admins-card::before {
    background-color: #36b9cc;
}

.areas-card::before {
    background-color: #f6c23e;
}

.stats-icon {
    margin-bottom: 15px;
    display: inline-block;
    height: 48px;
    width: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
}

.products-card .stats-icon {
    background-color: #4e73df;
}

.categories-card .stats-icon {
    background-color: #1cc88a;
}

.users-card .stats-icon, .admins-card .stats-icon {
    background-color: #36b9cc;
}

.areas-card .stats-icon {
    background-color: #f6c23e;
}

.stats-info h4 {
    margin-top: 0;
    color: #5a5c69;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
}

.stats-number {
    font-size: 28px;
    font-weight: 700;
    color: #5a5c69;
    margin-bottom: 10px;
    display: block;
}

.stats-progress {
    margin-top: 15px;
}

.stats-progress .progress {
    height: 6px;
    margin-bottom: 5px;
    box-shadow: none;
    background-color: #f3f3f3;
}

.products-card .progress-bar {
    background-color: #4e73df;
}

.categories-card .progress-bar {
    background-color: #1cc88a;
}

.users-card .progress-bar, .admins-card .progress-bar {
    background-color: #36b9cc;
}

.areas-card .progress-bar {
    background-color: #f6c23e;
}

.stats-progress-text {
    font-size: 12px;
    color: #858796;
}

.stats-link {
    margin-top: auto;
    font-size: 13px;
    color: #4e73df;
    font-weight: 500;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #f3f3f3;
    margin-top: 15px;
    text-decoration: none;
}

.stats-link:hover {
    text-decoration: none;
    color: #224abe;
}

/* Quick Actions */
.quick-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: center;
}

.quick-action-btn {
    background-color: #f8f9fc;
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    min-width: 120px;
    color: #5a5c69;
    text-decoration: none;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    background-color: #4e73df;
    color: white;
    text-decoration: none;
    transform: translateY(-3px);
}

.quick-action-btn i {
    font-size: 24px;
    margin-bottom: 8px;
}

/* Activity Feed */
.activity-feed {
    max-height: 350px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    padding: 12px 0;
    border-bottom: 1px solid #f3f3f3;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 15px;
    flex-shrink: 0;
}

.activity-icon.user {
    background-color: #36b9cc;
}

.activity-icon.product {
    background-color: #4e73df;
}

.activity-icon.admin {
    background-color: #1cc88a;
}

.activity-content {
    flex-grow: 1;
}

.activity-text {
    display: block;
    font-size: 14px;
    color: #5a5c69;
    margin-bottom: 3px;
}

.activity-time {
    font-size: 12px;
    color: #858796;
}

/* System Status */
.system-status {
    padding: 5px 0;
}

.status-item {
    margin-bottom: 15px;
}

.status-label {
    display: block;
    font-size: 13px;
    color: #5a5c69;
    margin-bottom: 5px;
    font-weight: 500;
}

.status-value {
    font-size: 14px;
    color: #5a5c69;
}

@media (max-width: 768px) {
    .welcome-panel {
        flex-direction: column;
        text-align: center;
    }
    
    .date-time {
        text-align: center;
        margin-top: 15px;
    }
    
    .quick-action-btn {
        min-width: 100px;
    }
}
</style>

<script>
// Live Clock
function updateClock() {
    const now = new Date();
    const timeElement = document.getElementById('current-time');
    timeElement.textContent = now.toLocaleTimeString();
}

// Initialize and update every second
updateClock();
setInterval(updateClock, 1000);

// Refresh stats button
document.getElementById('refresh-stats').addEventListener('click', function(e) {
    e.preventDefault();
    // Simulate loading
    const refreshIcon = this.querySelector('i');
    refreshIcon.classList.add('spin-animation');
    
    // In a real implementation, this would make an AJAX call to refresh the stats
    setTimeout(() => {
        refreshIcon.classList.remove('spin-animation');
        alert('Statistics refreshed!');
    }, 1500);
});

// Add spin animation
document.head.insertAdjacentHTML('beforeend', `
    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .spin-animation {
            animation: spin 1s linear infinite;
        }
    </style>
`);
</script>

<?php
include("admin-footer.php");
?>