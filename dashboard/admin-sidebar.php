<!-- Admin Sidebar Starts -->
<div class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-toggle-btn" id="sidebar-toggle">
        <i class="fas fa-chevron-left"></i>
    </div>
    <div class="sidebar-header">
        <div class="admin-profile">
            <img src="img/admin-avatar.png" alt="Admin" class="admin-avatar">
            <div class="admin-info">
                <h5 class="admin-name">Admin User</h5>
                <p class="admin-role">Super Administrator</p>
            </div>
        </div>
    </div>
    
    <div class="sidebar-search">
        <div class="input-group">
            <span class="input-group-prepend">
                <span class="input-group-text bg-transparent border-right-0">
                    <i class="fas fa-search"></i>
                </span>
            </span>
            <input type="text" class="form-control border-left-0 pl-0" placeholder="Search menu..." id="sidebar-search-input">
        </div>
    </div>
    
    <div class="sidebar-menu">
        <ul class="nav nav-pills nav-sidebar flex-column" id="admin-sidebar-menu">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="index.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Products Management -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="product.php" class="nav-link">
                            <i class="fas fa-list"></i>
                            <span>All Products</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="add-product.php" class="nav-link">
                            <i class="fas fa-plus"></i>
                            <span>Add New Product</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="manageCategory.php" class="nav-link">
                            <i class="fas fa-tags"></i>
                            <span>Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="manageSubcategory.php" class="nav-link">
                            <i class="fas fa-tag"></i>
                            <span>Sub-Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="product-reviews.php" class="nav-link">
                            <i class="fas fa-star"></i>
                            <span>Product Reviews</span>
                            <span class="badge badge-warning ml-auto">12</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="product-reports.php" class="nav-link">
                            <i class="fas fa-flag"></i>
                            <span>Reported Products</span>
                            <span class="badge badge-danger ml-auto">5</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Location Management -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Locations</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="manageArea.php" class="nav-link">
                            <i class="fas fa-map"></i>
                            <span>Areas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="manageSubarea.php" class="nav-link">
                            <i class="fas fa-map-signs"></i>
                            <span>Sub Areas</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- User Management -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="manageUser.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>All Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="add-user.php" class="nav-link">
                            <i class="fas fa-user-plus"></i>
                            <span>Add New User</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="user-verification.php" class="nav-link">
                            <i class="fas fa-user-check"></i>
                            <span>Verification Requests</span>
                            <span class="badge badge-info ml-auto">8</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="user-reports.php" class="nav-link">
                            <i class="fas fa-user-shield"></i>
                            <span>Reported Users</span>
                            <span class="badge badge-danger ml-auto">3</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Admin Management -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-user-tie"></i>
                    <span>Admins</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="manageAdmin.php" class="nav-link">
                            <i class="fas fa-users-cog"></i>
                            <span>All Admins</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="add-admin.php" class="nav-link">
                            <i class="fas fa-user-plus"></i>
                            <span>Add New Admin</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin-roles.php" class="nav-link">
                            <i class="fas fa-user-tag"></i>
                            <span>Roles & Permissions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin-activity.php" class="nav-link">
                            <i class="fas fa-history"></i>
                            <span>Activity Log</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Reports & Analytics -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="sales-report.php" class="nav-link">
                            <i class="fas fa-chart-line"></i>
                            <span>Sales Analytics</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="user-report.php" class="nav-link">
                            <i class="fas fa-user-chart"></i>
                            <span>User Analytics</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="product-report.php" class="nav-link">
                            <i class="fas fa-box-open"></i>
                            <span>Product Analytics</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="custom-report.php" class="nav-link">
                            <i class="fas fa-file-alt"></i>
                            <span>Custom Reports</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="export-data.php" class="nav-link">
                            <i class="fas fa-file-export"></i>
                            <span>Export Data</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Communications -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-comments"></i>
                    <span>Communications</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="messages.php" class="nav-link">
                            <i class="fas fa-envelope"></i>
                            <span>Messages</span>
                            <span class="badge badge-primary ml-auto">15</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="email-campaigns.php" class="nav-link">
                            <i class="fas fa-mail-bulk"></i>
                            <span>Email Campaigns</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="feedback.php" class="nav-link">
                            <i class="fas fa-comment-alt"></i>
                            <span>User Feedback</span>
                            <span class="badge badge-warning ml-auto">7</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Content Management -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-file-alt"></i>
                    <span>Content</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="pages.php" class="nav-link">
                            <i class="fas fa-file"></i>
                            <span>Pages</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="banners.php" class="nav-link">
                            <i class="fas fa-image"></i>
                            <span>Banners</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="announcements.php" class="nav-link">
                            <i class="fas fa-bullhorn"></i>
                            <span>Announcements</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="faq.php" class="nav-link">
                            <i class="fas fa-question-circle"></i>
                            <span>FAQ</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- System Settings -->
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle">
                    <i class="fas fa-cogs"></i>
                    <span>Settings</span>
                    <i class="fas fa-chevron-right dropdown-indicator"></i>
                </a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a href="general-settings.php" class="nav-link">
                            <i class="fas fa-sliders-h"></i>
                            <span>General Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="appearance.php" class="nav-link">
                            <i class="fas fa-paint-brush"></i>
                            <span>Appearance</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="security.php" class="nav-link">
                            <i class="fas fa-shield-alt"></i>
                            <span>Security</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="backup.php" class="nav-link">
                            <i class="fas fa-database"></i>
                            <span>Backup & Restore</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="system-logs.php" class="nav-link">
                            <i class="fas fa-clipboard-list"></i>
                            <span>System Logs</span>
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- Help & Support -->
            <li class="nav-item">
                <a href="help.php" class="nav-link">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="sidebar-footer-item">
            <a href="admin-profile.php" data-toggle="tooltip" title="Profile">
                <i class="fas fa-user"></i>
            </a>
        </div>
        <div class="sidebar-footer-item">
            <a href="admin-settings.php" data-toggle="tooltip" title="Settings">
                <i class="fas fa-cog"></i>
            </a>
        </div>
        <div class="sidebar-footer-item">
            <a href="../admin/index.php" data-toggle="tooltip" title="Logout">
                <i class="fas fa-power-off"></i>
            </a>
        </div>
    </div>
</div>

<!-- Admin Sidebar Styles -->
<style>
    .admin-sidebar {
        background-color: #2c3e50;
        color: #ecf0f1;
        width: 260px;
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 1030;
        transition: all var(--transition-normal);
        box-shadow: var(--shadow-md);
        display: flex;
        flex-direction: column;
    }
    
    /* Collapsed Sidebar Styles */
    .admin-sidebar.collapsed {
        width: 60px;
    }
    
    .admin-sidebar.collapsed .sidebar-header,
    .admin-sidebar.collapsed .sidebar-search,
    .admin-sidebar.collapsed .sidebar-footer {
        padding: 0.5rem;
    }
    
    .admin-sidebar.collapsed .admin-profile,
    .admin-sidebar.collapsed .admin-info,
    .admin-sidebar.collapsed .sidebar-search .input-group,
    .admin-sidebar.collapsed .nav-link span,
    .admin-sidebar.collapsed .dropdown-indicator {
        display: none;
    }
    
    .admin-sidebar.collapsed .nav-link {
        padding: 0.75rem;
        justify-content: center;
    }
    
    .admin-sidebar.collapsed .nav-link i {
        margin-right: 0;
        font-size: 1.2rem;
    }
    
    .admin-sidebar.collapsed .nav-dropdown-items {
        position: absolute;
        left: 60px;
        top: 0;
        width: 200px;
        background-color: #2c3e50;
        border-radius: 0 var(--border-radius-sm) var(--border-radius-sm) 0;
        box-shadow: var(--shadow-md);
        display: none;
    }
    
    .admin-sidebar.collapsed .nav-dropdown:hover .nav-dropdown-items {
        display: block;
    }
    
    /* Toggle Button */
    .sidebar-toggle-btn {
        position: absolute;
        top: 70px;
        right: -15px;
        width: 30px;
        height: 30px;
        background-color: #2c3e50;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        box-shadow: var(--shadow-sm);
        z-index: 1031;
        transition: all var(--transition-normal);
    }
    
    .admin-sidebar.collapsed .sidebar-toggle-btn i {
        transform: rotate(180deg);
    }
    
    /* Adjust content when sidebar is collapsed */
    body.sidebar-collapsed #content,
    body.sidebar-collapsed .container-fluid {
        margin-left: 60px;
        width: calc(100% - 60px);
    }
    
    /* Sidebar Header */
    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .admin-profile {
        display: flex;
        align-items: center;
    }
    
    .admin-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        margin-right: 1rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }
    
    .admin-name {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: white;
    }
    
    .admin-role {
        font-size: 0.8rem;
        margin-bottom: 0;
        color: rgba(255, 255, 255, 0.7);
    }
    
    /* Sidebar Search */
    .sidebar-search {
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-search .input-group-text,
    .sidebar-search .form-control {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    .sidebar-search .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }
    
    .sidebar-search .form-control:focus {
        box-shadow: none;
        background-color: rgba(255, 255, 255, 0.15);
    }
    
    /* Sidebar Menu */
    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 1rem 0;
    }
    
    .sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }
    
    .sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }
    
    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }
    
    .sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }
    
    .nav-sidebar {
        flex-direction: column;
    }
    
    .nav-sidebar .nav-item {
        margin-bottom: 0.25rem;
    }
    
    .nav-sidebar .nav-link {
        color: rgba(255, 255, 255, 0.7);
        padding: 0.75rem 1.5rem;
        display: flex;
        align-items: center;
        transition: all var(--transition-fast);
        border-left: 3px solid transparent;
    }
    
    .nav-sidebar .nav-link:hover {
        color: white;
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .nav-sidebar .nav-link.active {
        color: white;
        background-color: var(--primary);
        border-left-color: var(--primary-light);
    }
    
    .nav-sidebar .nav-link i {
        margin-right: 0.75rem;
        width: 20px;
        text-align: center;
        font-size: 1rem;
    }
    
    /* Dropdown Menus */
    .nav-dropdown-toggle {
        position: relative;
    }
    
    .dropdown-indicator {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        transition: transform var(--transition-fast);
        font-size: 0.7rem;
    }
    
    .nav-dropdown.open .dropdown-indicator {
        transform: translateY(-50%) rotate(90deg);
    }
    
    .nav-dropdown-items {
        padding-left: 2.5rem;
        max-height: 0;
        overflow: hidden;
        transition: max-height var(--transition-normal);
    }
    
    .nav-dropdown.open .nav-dropdown-items {
        max-height: 1000px;
    }
    
    .nav-dropdown-items .nav-link {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    
    /* Badges */
    .nav-link .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
        margin-left: 0.5rem;
    }
    
    /* Sidebar Footer */
    .sidebar-footer {
        display: flex;
        justify-content: space-around;
        padding: 1rem;
        background-color: rgba(0, 0, 0, 0.2);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-footer-item {
        flex: 1;
        text-align: center;
    }
    
    .sidebar-footer-item a {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.2rem;
        padding: 0.5rem;
        display: block;
        transition: all var(--transition-fast);
    }
    
    .sidebar-footer-item a:hover {
        color: white;
    }
</style>

<script>
    $(document).ready(function() {
        // Toggle dropdown menus
        $('.nav-dropdown-toggle').on('click', function(e) {
            e.preventDefault();
            $(this).parent('.nav-dropdown').toggleClass('open');
        });
        
        // Set active menu item based on current page
        var currentUrl = window.location.pathname.split('/').pop();
        $('.nav-sidebar .nav-link').each(function() {
            var linkUrl = $(this).attr('href');
            if (linkUrl === currentUrl) {
                $(this).addClass('active');
                $(this).parents('.nav-dropdown').addClass('open');
            }
        });
        
        // Sidebar search functionality
        $('#sidebar-search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#admin-sidebar-menu .nav-item').filter(function() {
                var text = $(this).text().toLowerCase();
                var match = text.indexOf(value) > -1;
                $(this).toggle(match);
            });
        });
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Sidebar toggle functionality
        $('#sidebar-toggle').on('click', function() {
            $('#admin-sidebar').toggleClass('collapsed');
            $('body').toggleClass('sidebar-collapsed');
            
            // Save sidebar state to localStorage
            var isCollapsed = $('#admin-sidebar').hasClass('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });
        
        // Check if sidebar was collapsed previously
        var sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            $('#admin-sidebar').addClass('collapsed');
            $('body').addClass('sidebar-collapsed');
        }
    });
</script>