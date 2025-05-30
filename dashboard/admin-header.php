<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Khareed Becho Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Khareed Becho Admin Dashboard - Powerful management tools for your marketplace">

    <!-- Favicon -->
    <link rel="icon" href="assets/images/khareed-becho-logo-icon.svg">
    <link rel="apple-touch-icon" href="assets/images/khareed-becho-logo-icon.svg">

    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link id="bs-css" href="css/bootstrap-cerulean.min.css" rel="stylesheet">
    <link href="css/charisma-app.css" rel="stylesheet">
    <link href="css/modern-admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href='bower_components/fullcalendar/dist/fullcalendar.css' rel='stylesheet'>
    <link href='bower_components/fullcalendar/dist/fullcalendar.print.css' rel='stylesheet' media='print'>
    <link href='bower_components/chosen/chosen.min.css' rel='stylesheet'>
    <link href='bower_components/colorbox/example3/colorbox.css' rel='stylesheet'>
    <link href='bower_components/responsive-tables/responsive-tables.css' rel='stylesheet'>
    <link href='bower_components/bootstrap-tour/build/css/bootstrap-tour.min.css' rel='stylesheet'>
    <link href='css/jquery.noty.css' rel='stylesheet'>
    <link href='css/noty_theme_default.css' rel='stylesheet'>
    <link href='css/elfinder.min.css' rel='stylesheet'>
    <link href='css/elfinder.theme.css' rel='stylesheet'>
    <link href='css/jquery.iphone.toggle.css' rel='stylesheet'>
    <link href='css/uploadify.css' rel='stylesheet'>
    <link href='css/animate.min.css' rel='stylesheet'>
    <link href='css/adminstyle.css' rel='stylesheet'>
    <link href="css/toastr.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="bower_components/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript" src="js/jquery.twbsPagination.min.js"></script>
    <script src="js/validator.min.js"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="js/item-ajax.js"></script>

    <!-- HTML5 shim for IE6-8 support -->
    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->

    <!-- Custom Admin Header Styles -->
    <style>
        /* Enhanced Header Styling with improved visual hierarchy */
        .admin-header {
            background: linear-gradient(135deg, #3a4cb1 0%, #2b3990 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1000;
        }
        
        /* Grid layout for better organization */
        .admin-header .container-fluid {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            grid-template-areas: "brand stats actions";
        }
        
        @media (max-width: 992px) {
            .admin-header .container-fluid {
                grid-template-columns: 1fr;
                grid-template-areas: 
                    "brand"
                    "stats"
                    "actions";
                gap: 1rem;
            }
        }
        
        /* Modern statistic cards with icons */
        .admin-stats-container {
            grid-area: stats;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            margin: 0 1rem;
        }
        
        @media (max-width: 992px) {
            .admin-stats-container {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem;
            }
        }
        
        .admin-stats {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .admin-stats:hover {
            background-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .admin-stats.highlight {
            background-color: rgba(255, 255, 255, 0.25);
            border-left: 4px solid #ffcc00;
        }
        
        .admin-stats i {
            margin-right: 0.75rem;
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.95);
        }
        
        .admin-stats span {
            font-weight: 700;
            margin-right: 0.25rem;
            font-size: 1.25rem;
            color: white;
        }
        
        .admin-stats .label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
        }
        
        /* Loading skeleton animation */
        .stats-loading {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 25%, rgba(255,255,255,0.2) 50%, rgba(255,255,255,0.1) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            display: none;
        }
        
        .loading .stats-loading {
            display: block;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Minimalist search bar */
        .admin-search {
            position: relative;
            margin-right: 1.5rem;
        }
        
        .admin-search input {
            background-color: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 1rem 0.75rem 3rem;
            color: white;
            width: 250px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-size: 1rem;
        }
        
        .admin-search input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .admin-search input:focus {
            background-color: rgba(255, 255, 255, 0.25);
            width: 300px;
            outline: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .admin-search i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .admin-search input:focus + i {
            color: white;
        }
        
        /* Consistent action buttons */
        .actions-container {
            grid-area: actions;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
        }
        
        .quick-action-btn {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 1.25rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-weight: 500;
        }
        
        .quick-action-btn:hover {
            background-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .quick-action-btn:active {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .quick-action-btn i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }
        
        /* Enhanced user profile section */
        .user-profile {
            display: flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 50px;
            padding: 0.35rem 0.5rem 0.35rem 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        
        .user-profile:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }
        
        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .user-profile:hover .user-avatar {
            border-color: white;
            transform: scale(1.05);
        }
        
        .user-info {
            margin: 0 0.75rem;
        }
        
        .user-role {
            font-size: 0.8rem;
            opacity: 0.9;
            display: block;
            margin-top: -5px;
        }
        
        /* Improved notification visibility */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff3860;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            border: 2px solid #3a4cb1;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Dark mode styles */
        .dark-mode .admin-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }
        
        .dark-mode .admin-stats {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .dark-mode .admin-stats:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }
        
        .dark-mode .admin-search input {
            background-color: rgba(0, 0, 0, 0.3);
        }
        
        .dark-mode .admin-search input:focus {
            background-color: rgba(0, 0, 0, 0.4);
        }
        
        .dark-mode .quick-action-btn {
            background-color: rgba(0, 0, 0, 0.3);
        }
        
        .dark-mode .quick-action-btn:hover {
            background-color: rgba(0, 0, 0, 0.4);
        }
        
        .dark-mode .user-profile {
            background-color: rgba(0, 0, 0, 0.3);
        }
        
        .dark-mode .user-profile:hover {
            background-color: rgba(0, 0, 0, 0.4);
        }
        
        /* Brand styling */
        .brand-container {
            grid-area: brand;
            display: flex;
            align-items: center;
        }
        
        .admin-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            color: white !important;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
        }
        
        .admin-brand i {
            font-size: 2rem;
            margin-right: 0.75rem;
            background: rgba(255,255,255,0.2);
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        /* Toggle dark mode button */
        .dark-mode-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.25rem;
            cursor: pointer;
            margin-left: 1rem;
            opacity: 0.8;
            transition: all 0.3s ease;
        }
        
        .dark-mode-toggle:hover {
            opacity: 1;
            transform: rotate(30deg);
        }
        
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .admin-stats span {
                font-size: 1.1rem;
            }
            
            .admin-search input {
                width: 200px;
            }
            
            .admin-search input:focus {
                width: 250px;
            }
        }
        
        @media (max-width: 992px) {
            .admin-header .container-fluid {
                padding: 1rem;
            }
            
            .actions-container {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .quick-action-btn {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            
            .user-avatar {
                width: 38px;
                height: 38px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-stats .label {
                display: none;
            }
            
            .admin-stats {
                padding: 0.6rem 1rem;
                justify-content: center;
            }
            
            .admin-stats i {
                margin-right: 0.5rem;
            }
            
            .admin-search {
                margin-right: 0.5rem;
            }
            
            .admin-search input {
                width: 40px;
                height: 40px;
                padding: 0;
                border-radius: 50%;
                background-color: rgba(255, 255, 255, 0.15);
            }
            
            .admin-search input::placeholder {
                opacity: 0;
            }
            
            .admin-search i {
                left: 50%;
                transform: translate(-50%, -50%);
            }
            
            .admin-search input:focus {
                width: 200px;
                padding: 0.75rem 1rem 0.75rem 3rem;
                border-radius: 50px;
            }
            
            .admin-search input:focus::placeholder {
                opacity: 1;
            }
            
            .admin-search input:focus + i {
                left: 1.25rem;
                transform: translateY(-50%);
            }
            
            .quick-action-btn span {
                display: none;
            }
            
            .quick-action-btn i {
                margin-right: 0;
            }
            
            .quick-action-btn {
                width: 40px;
                height: 40px;
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
            }
            
            .user-info {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Admin Header Starts -->
    <header class="admin-header">
        <div class="container-fluid">
            <div class="brand-container">
                <button type="button" class="navbar-toggle pull-left animated flip" id="sidebarToggle">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar bg-white"></span>
                    <span class="icon-bar bg-white"></span>
                    <span class="icon-bar bg-white"></span>
                </button>
                <a class="admin-brand" href="index.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Khareed Becho</span>
                </a>
                <button class="dark-mode-toggle" id="darkModeToggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
            
            <div class="admin-stats-container">
                <a href="manageUser.php" class="admin-stats">
                    <i class="fas fa-users"></i>
                    <div>
                        <span id="active-users">138</span>
                        <span class="label">Users</span>
                    </div>
                    <div class="stats-loading"></div>
                </a>
                <a href="product.php" class="admin-stats">
                    <i class="fas fa-box"></i>
                    <div>
                        <span id="total-products">1,455</span>
                        <span class="label">Products</span>
                    </div>
                    <div class="stats-loading"></div>
                </a>
                <a href="reports.php" class="admin-stats highlight">
                    <i class="fas fa-chart-line"></i>
                    <div>
                        <span id="daily-sales">28</span>
                        <span class="label">New today</span>
                    </div>
                    <div class="stats-loading"></div>
                </a>
            </div>
            
            <div class="actions-container">
                <!-- Search -->
                <div class="admin-search">
                    <input type="text" placeholder="Search users, products..." class="form-control" autofocus>
                    <i class="fas fa-search"></i>
                </div>
                
                <!-- Quick Actions -->
                <button class="quick-action-btn" data-toggle="modal" data-target="#addProductModal">
                    <i class="fas fa-plus"></i>
                    <span>Add product</span>
                </button>
                <button class="quick-action-btn" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus"></i>
                    <span>Add user</span>
                </button>
                
                <!-- Notifications -->
                <div class="position-relative">
                    <a href="#" class="nav-link" data-toggle="dropdown">
                        <i class="fas fa-bell text-white"></i>
                        <span class="notification-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#">New user registration</a>
                        <a class="dropdown-item" href="#">New product added</a>
                        <a class="dropdown-item" href="#">System update available</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="notifications.php">View all notifications</a>
                    </div>
                </div>
                
                <!-- User Profile -->
                <div class="user-profile dropdown">
                    <img src="img/avatar.jpg" alt="User Avatar" class="user-avatar">
                    <div class="user-info">
                        <span class="user-role">Logged in as</span>
                        <span class="user-name">Admin User</span>
                    </div>
                    <i class="fas fa-chevron-down ml-2 text-white-50"></i>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="profile.php"><i class="fas fa-user mr-2"></i> My Profile</a>
                        <a class="dropdown-item" href="settings.php"><i class="fas fa-cog mr-2"></i> Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Secondary Navigation -->
    <div class="secondary-nav d-none d-md-block">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="product.php"><i class="fas fa-box"></i> Products</a>
                    <a href="manageUser.php"><i class="fas fa-users"></i> Users</a>
                    <a href="manageCategory.php"><i class="fas fa-tags"></i> Categories</a>
                    <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
                </div>
                <a href="../index.php" class="visit-site" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Visit Site
                </a>
            </div>
        </div>
    </div>
    
    <!-- Dark Mode Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const body = document.body;
            
            // Check for saved dark mode preference
            if(localStorage.getItem('darkMode') === 'enabled') {
                body.classList.add('dark-mode');
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            }
            
            // Toggle dark mode
            darkModeToggle.addEventListener('click', function() {
                if(body.classList.contains('dark-mode')) {
                    body.classList.remove('dark-mode');
                    localStorage.setItem('darkMode', 'disabled');
                    darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                } else {
                    body.classList.add('dark-mode');
                    localStorage.setItem('darkMode', 'enabled');
                    darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                }
            });
            
            // Simulate loading state for stats
            const statsElements = document.querySelectorAll('.admin-stats');
            statsElements.forEach(stat => {
                stat.classList.add('loading');
                setTimeout(() => {
                    stat.classList.remove('loading');
                }, 1500);
            });
        });
    </script>