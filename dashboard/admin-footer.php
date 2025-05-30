<!-- Admin Footer Starts -->
<footer class="admin-footer mt-4">
    <div class="container-fluid">
        <!-- Admin Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-stat-card bg-primary">
                    <div class="quick-stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4 class="quick-stat-number" id="footer-total-products">1,453</h4>
                        <p class="quick-stat-title">Total Products</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-stat-card bg-success">
                    <div class="quick-stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4 class="quick-stat-number" id="footer-total-users">8,549</h4>
                        <p class="quick-stat-title">Registered Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-stat-card bg-warning">
                    <div class="quick-stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4 class="quick-stat-number" id="footer-monthly-sales">245</h4>
                        <p class="quick-stat-title">Monthly Sales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-stat-card bg-danger">
                    <div class="quick-stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4 class="quick-stat-number" id="footer-pending-reports">12</h4>
                        <p class="quick-stat-title">Pending Reports</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Admin Tools & Info -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="admin-tools-card">
                    <h5 class="admin-tools-title">Admin Quick Tools</h5>
                    <div class="admin-tools-grid">
                        <a href="system-backup.php" class="admin-tool-item">
                            <i class="fas fa-database"></i>
                            <span>Backup System</span>
                        </a>
                        <a href="cache-clear.php" class="admin-tool-item">
                            <i class="fas fa-broom"></i>
                            <span>Clear Cache</span>
                        </a>
                        <a href="system-logs.php" class="admin-tool-item">
                            <i class="fas fa-clipboard-list"></i>
                            <span>System Logs</span>
                        </a>
                        <a href="user-activity.php" class="admin-tool-item">
                            <i class="fas fa-user-clock"></i>
                            <span>User Activity</span>
                        </a>
                        <a href="email-templates.php" class="admin-tool-item">
                            <i class="fas fa-envelope"></i>
                            <span>Email Templates</span>
                        </a>
                        <a href="site-settings.php" class="admin-tool-item">
                            <i class="fas fa-cogs"></i>
                            <span>Site Settings</span>
                        </a>
                        <a href="api-settings.php" class="admin-tool-item">
                            <i class="fas fa-plug"></i>
                            <span>API Settings</span>
                        </a>
                        <a href="security-settings.php" class="admin-tool-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Security</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="system-info-card">
                    <h5 class="system-info-title">System Information</h5>
                    <div class="system-info-item">
                        <span class="system-info-label">PHP Version:</span>
                        <span class="system-info-value"><?php echo phpversion(); ?></span>
                    </div>
                    <div class="system-info-item">
                        <span class="system-info-label">MySQL Version:</span>
                        <span class="system-info-value" id="mysql-version">5.7.36</span>
                    </div>
                    <div class="system-info-item">
                        <span class="system-info-label">Server:</span>
                        <span class="system-info-value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
                    </div>
                    <div class="system-info-item">
                        <span class="system-info-label">Last Backup:</span>
                        <span class="system-info-value" id="last-backup">2023-05-15 14:30</span>
                    </div>
                    <div class="system-info-item">
                        <span class="system-info-label">System Status:</span>
                        <span class="system-info-value text-success">Operational</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Khareed Becho. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-0">Admin Panel v2.0 | <a href="#" data-toggle="modal" data-target="#supportModal">Support</a> | <a href="#" data-toggle="modal" data-target="#changelogModal">Changelog</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Support Modal -->
<div class="modal fade" id="supportModal" tabindex="-1" role="dialog" aria-labelledby="supportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="supportModalLabel">Admin Support</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>If you need assistance with the admin panel, please contact our support team:</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-envelope mr-2"></i> admin-support@khareedbecho.com</li>
                    <li><i class="fas fa-phone mr-2"></i> +92 300 1234567</li>
                    <li><i class="fas fa-comment mr-2"></i> Live chat available 9am-5pm (Mon-Fri)</li>
                </ul>
                <hr>
                <h6>Quick Support Form</h6>
                <form id="quick-support-form">
                    <div class="form-group">
                        <label for="supportIssue">Issue Type</label>
                        <select class="form-control" id="supportIssue">
                            <option>Technical Problem</option>
                            <option>Account Access</option>
                            <option>Feature Request</option>
                            <option>Data Management</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="supportMessage">Message</label>
                        <textarea class="form-control" id="supportMessage" rows="3" placeholder="Describe your issue..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Submit Request</button>
            </div>
        </div>
    </div>
</div>

<!-- Changelog Modal -->
<div class="modal fade" id="changelogModal" tabindex="-1" role="dialog" aria-labelledby="changelogModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changelogModalLabel">Admin Panel Changelog</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="changelog-item">
                    <h6>Version 2.0 <small class="text-muted">- May 15, 2023</small></h6>
                    <ul>
                        <li>Completely redesigned admin interface</li>
                        <li>Added real-time statistics dashboard</li>
                        <li>Improved product management system</li>
                        <li>Enhanced user management capabilities</li>
                        <li>Added advanced reporting features</li>
                        <li>Implemented system backup and restore functionality</li>
                    </ul>
                </div>
                <div class="changelog-item">
                    <h6>Version 1.5 <small class="text-muted">- January 10, 2023</small></h6>
                    <ul>
                        <li>Added user activity tracking</li>
                        <li>Improved security features</li>
                        <li>Bug fixes and performance improvements</li>
                    </ul>
                </div>
                <div class="changelog-item">
                    <h6>Version 1.0 <small class="text-muted">- October 5, 2022</small></h6>
                    <ul>
                        <li>Initial release of admin panel</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Footer Styles -->
<style>
    .admin-footer {
        background-color: white;
        padding: 2rem 0 1rem;
        border-top: 1px solid var(--border);
    }
    
    /* Quick Stats Cards */
    .quick-stat-card {
        border-radius: var(--border-radius-md);
        padding: 1.25rem;
        color: white;
        display: flex;
        align-items: center;
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition-fast), box-shadow var(--transition-fast);
    }
    
    .quick-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }
    
    .quick-stat-icon {
        font-size: 2.5rem;
        margin-right: 1rem;
        opacity: 0.8;
    }
    
    .quick-stat-content {
        flex: 1;
    }
    
    .quick-stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        font-family: 'Poppins', sans-serif;
    }
    
    .quick-stat-title {
        font-size: 0.9rem;
        margin-bottom: 0;
        opacity: 0.9;
    }
    
    /* Admin Tools Card */
    .admin-tools-card {
        background-color: white;
        border-radius: var(--border-radius-md);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        height: 100%;
    }
    
    .admin-tools-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        margin-bottom: 1.25rem;
        color: var(--text-primary);
        font-size: 1.1rem;
    }
    
    .admin-tools-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    
    .admin-tool-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem 0.5rem;
        background-color: var(--gray-100);
        border-radius: var(--border-radius-sm);
        color: var(--text-primary);
        transition: all var(--transition-fast);
    }
    
    .admin-tool-item:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-3px);
        text-decoration: none;
    }
    
    .admin-tool-item i {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }
    
    .admin-tool-item span {
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    /* System Info Card */
    .system-info-card {
        background-color: white;
        border-radius: var(--border-radius-md);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        height: 100%;
    }
    
    .system-info-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        margin-bottom: 1.25rem;
        color: var(--text-primary);
        font-size: 1.1rem;
    }
    
    .system-info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--gray-200);
    }
    
    .system-info-item:last-child {
        border-bottom: none;
    }
    
    .system-info-label {
        font-weight: 500;
        color: var(--text-secondary);
    }
    
    .system-info-value {
        font-weight: 600;
        color: var(--text-primary);
    }
    
    /* Footer Bottom */
    .footer-bottom {
        padding-top: 1.5rem;
        border-top: 1px solid var(--gray-200);
        font-size: 0.9rem;
        color: var(--text-secondary);
    }
    
    .footer-bottom a {
        color: var(--primary);
        transition: color var(--transition-fast);
    }
    
    .footer-bottom a:hover {
        color: var(--primary-dark);
        text-decoration: none;
    }
    
    /* Changelog Styles */
    .changelog-item {
        margin-bottom: 1.5rem;
    }
    
    .changelog-item:last-child {
        margin-bottom: 0;
    }
    
    .changelog-item h6 {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .changelog-item ul {
        padding-left: 1.25rem;
        margin-bottom: 0;
    }
    
    .changelog-item li {
        margin-bottom: 0.25rem;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 767.98px) {
        .admin-tools-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .quick-stat-card {
            margin-bottom: 1rem;
        }
        
        .footer-bottom [class*="text-md-"] {
            text-align: left !important;
            margin-top: 0.5rem;
        }
    }
</style>

<!-- Core JavaScript -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src='bower_components/moment/min/moment.min.js'></script>
<script src='bower_components/fullcalendar/dist/fullcalendar.min.js'></script>
<script src='js/jquery.dataTables.min.js'></script>
<script src="bower_components/chosen/chosen.jquery.min.js"></script>
<script src="bower_components/colorbox/jquery.colorbox-min.js"></script>
<script src="js/jquery.noty.js"></script>
<script src="bower_components/responsive-tables/responsive-tables.js"></script>
<script src="bower_components/bootstrap-tour/build/js/bootstrap-tour.min.js"></script>
<script src="js/jquery.raty.min.js"></script>
<script src="js/jquery.iphone.toggle.js"></script>
<script src="js/jquery.autogrow-textarea.js"></script>
<script src="js/jquery.uploadify-3.1.min.js"></script>
<script src="js/jquery.history.js"></script>
<script src="js/charisma.js"></script>

<!-- Admin Dashboard Scripts -->
<script>
    // Example script to update stats dynamically
    $(document).ready(function() {
        // Simulate real-time data updates
        function updateStats() {
            // Random fluctuations for demo purposes
            var activeUsers = 120 + Math.floor(Math.random() * 20);
            var totalProducts = 1450 + Math.floor(Math.random() * 10);
            var dailySales = 20 + Math.floor(Math.random() * 10);
            
            // Update header stats
            $('#active-users').text(activeUsers);
            $('#total-products').text(totalProducts);
            $('#daily-sales').text(dailySales);
            
            // Update footer stats
            $('#footer-total-products').text(totalProducts);
            $('#footer-total-users').text(8540 + Math.floor(Math.random() * 20));
            $('#footer-monthly-sales').text(240 + Math.floor(Math.random() * 10));
            $('#footer-pending-reports').text(10 + Math.floor(Math.random() * 5));
            
            // Schedule next update
            setTimeout(updateStats, 30000); // Update every 30 seconds
        }
        
        // Initial call
        updateStats();
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

</body>
</html>