<!-- Admin Sidebar Starts -->
<div class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-toggle-btn" id="sidebar-toggle">
        <i class="fas fa-chevron-left"></i>
    </div>
    <div class="sidebar-header">
        <div class="admin-profile">
            <img src="assets/images/khareed-becho-logo-icon.svg" alt="Admin" class="admin-avatar">
            <div class="admin-info">
                <h5 class="admin-name"><?php echo htmlspecialchars(trim(($_SESSION['admin_firstname'] ?? '') . ' ' . ($_SESSION['admin_lastname'] ?? '')) ?: ($_SESSION['username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8'); ?></h5>
                <p class="admin-role">Administrator</p>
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
            <li class="nav-item"><a href="index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle"><i class="fas fa-box"></i><span>Products</span><i class="fas fa-chevron-right dropdown-indicator"></i></a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item"><a href="product.php" class="nav-link"><i class="fas fa-box"></i><span>All Products</span></a></li>
                    <li class="nav-item"><a href="add-product.php" class="nav-link"><i class="fas fa-plus"></i><span>Add Product</span></a></li>
                    <li class="nav-item"><a href="manageCategory.php" class="nav-link"><i class="fas fa-tags"></i><span>Categories</span></a></li>
                    <li class="nav-item"><a href="manageSubcategory.php" class="nav-link"><i class="fas fa-tag"></i><span>Subcategories</span></a></li>
                </ul>
            </li>
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle"><i class="fas fa-map-marker-alt"></i><span>Areas</span><i class="fas fa-chevron-right dropdown-indicator"></i></a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item"><a href="manageArea.php" class="nav-link"><i class="fas fa-map"></i><span>Areas</span></a></li>
                    <li class="nav-item"><a href="manageSubarea.php" class="nav-link"><i class="fas fa-map-pin"></i><span>Subareas</span></a></li>
                </ul>
            </li>
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle"><i class="fas fa-users"></i><span>Users</span><i class="fas fa-chevron-right dropdown-indicator"></i></a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item"><a href="manageUser.php" class="nav-link"><i class="fas fa-users"></i><span>All Users</span></a></li>
                    <li class="nav-item"><a href="add-user.php" class="nav-link"><i class="fas fa-user-plus"></i><span>Add User</span></a></li>
                    <li class="nav-item"><a href="user-verification.php" class="nav-link"><i class="fas fa-user-check"></i><span>Verification</span></a></li>
                    <li class="nav-item"><a href="user-reports.php" class="nav-link"><i class="fas fa-flag"></i><span>User Reports</span></a></li>
                </ul>
            </li>
            <li class="nav-item nav-dropdown">
                <a href="#" class="nav-link nav-dropdown-toggle"><i class="fas fa-user-shield"></i><span>Admins</span><i class="fas fa-chevron-right dropdown-indicator"></i></a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item"><a href="manageAdmin.php" class="nav-link"><i class="fas fa-user-shield"></i><span>All Admins</span></a></li>
                    <li class="nav-item"><a href="create-admin.php" class="nav-link"><i class="fas fa-user-plus"></i><span>Create Admin</span></a></li>
                </ul>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="sidebar-footer-item">
            <a href="../index.php" title="Visit Site"><i class="fas fa-globe"></i></a>
        </div>
        <div class="sidebar-footer-item">
            <a href="../logout.php" title="Logout"><i class="fas fa-power-off"></i></a>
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