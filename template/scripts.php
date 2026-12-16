<?php
// Shared scripts. jQuery is loaded from CDN because js/main.js
// (bootstrap-imageupload) throws if jQuery is undefined; there is no
// local jQuery or Bootstrap bundle files in the repo.
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/modern.js"></script>
<script src="js/image-optimization.js?v=2"></script>
<script src="js/main.js"></script>
<script src="js/profile-button.js"></script>
<?php include("include/footer.php"); ?>
