<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="utf-8">
    <title>Khareed Becho</title>
    <?php if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['admin_csrf_token'])) { $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32)); } ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['admin_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Khareed Becho, a platform for buying and selling items.">

    <!-- The styles -->
    

    <!-- Bootstrap 5.3 + jQuery from CDN; local theme CSS that exists on disk.
         (The old bower_components/* and css/bootstrap*.min.css files are gone.) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/charisma-app.css" rel="stylesheet">
    <link href="css/modern-admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="css/jquery.noty.css" rel="stylesheet">
    <link href="css/noty_theme_default.css" rel="stylesheet">
    <link href="css/elfinder.theme.css" rel="stylesheet">
    <link href="css/jquery.iphone.toggle.css" rel="stylesheet">
    <link href="css/adminstyle.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>$.ajaxSetup({headers:{'X-CSRF-Token':document.querySelector('meta[name="csrf-token"]').content}});</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twbs-pagination/1.4.2/jquery.twbsPagination.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        // Bootstrap 5 has no jQuery modal plugin; small helpers for page scripts.
        window.kbShowModal = function (selector) {
            var el = document.querySelector(selector);
            if (el && window.bootstrap) { bootstrap.Modal.getOrCreateInstance(el).show(); }
        };
        window.kbHideModals = function () {
            document.querySelectorAll('.modal.show').forEach(function (el) {
                var m = window.bootstrap && bootstrap.Modal.getInstance(el);
                if (m) { m.hide(); }
            });
        };
        window.kbEsc = function (value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        };
    </script>

</head>

<body>
    <!-- topbar starts -->
    <div class="navbar navbar-default" role="navigation">

        <div class="navbar-inner">
            <button type="button" class="navbar-toggle pull-left animated flip">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">Khareed Becho</a>

            <!-- user dropdown starts -->
            <div class="btn-group pull-right">
                <button class="btn btn-default dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="glyphicon glyphicon-user"></i><span class="hidden-sm hidden-xs"> admin</span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </div>
            <!-- user dropdown ends -->


            <ul class="collapse navbar-collapse nav navbar-nav top-menu">
                <li><a href="../index.php"><i class="glyphicon glyphicon-globe"></i> Visit Site</a></li>
               
            </ul>

        </div>
    </div>
    <!-- topbar ends -->