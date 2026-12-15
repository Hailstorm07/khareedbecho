<!-- Admin Footer Starts -->
<footer class="admin-footer mt-4">
    <div class="container-fluid">
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Khareed Becho. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-0">
                        <a href="index.php">Dashboard</a> |
                        <a href="../index.php">Visit Site</a> |
                        <a href="../logout.php">Logout</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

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

<!-- Bootstrap 5.3 bundle (CDN). Legacy bower/Charisma plugin scripts were
     removed: the files are gone and charisma.js called missing plugins
     (chosen/colorbox/uploadify/fullCalendar) unguarded. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Real header counts from the admin API (totals only, no fake numbers).
    $(function () {
        function setCount(url, selector) {
            $.getJSON(url, {page: 1, limit: 1}).done(function (data) {
                if (data && typeof data.total !== 'undefined') { $(selector).text(data.total); }
            });
        }
        setCount('api/getUser.php', '#active-users');
        setCount('api/getProduct.php', '#total-products');
        $.getJSON('api/getUserReports.php', {page: 1, limit: 1}).done(function (data) {
            if (data && data.stats) { $('#daily-sales').text(data.stats.pending); }
        });
    });
</script>
</body>
</html>
