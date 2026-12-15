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
