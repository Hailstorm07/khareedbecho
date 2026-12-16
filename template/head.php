<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="KhareedBecho - Buy and sell used items with ease">
<meta name="author" content="KhareedBecho Team">
<link rel="canonical" href="https://khareedbecho.infinityfreeapp.com/">
<meta property="og:type" content="website">
<meta property="og:title" content="KhareedBecho — IGNTU Student Marketplace">
<meta property="og:description" content="Buy and sell used items with ease. The marketplace exclusively for IGNTU students.">
<meta property="og:url" content="https://khareedbecho.infinityfreeapp.com/">
<meta property="og:image" content="https://khareedbecho.infinityfreeapp.com/assets/images/khareed-becho-logo.svg">
<meta name="twitter:card" content="summary">

<!-- Favicon -->
<link rel="icon" href="assets/images/khareed-becho-logo-icon.svg">
<link rel="apple-touch-icon" href="assets/images/khareed-becho-logo-icon.svg">

<!-- Bootstrap 5.3 CSS from CDN (no local Bootstrap 5 stylesheet exists) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome 6.4 (single copy) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom styles (all verified to exist locally) -->
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive-components.css" rel="stylesheet">
<link href="css/modern.css?v=2" rel="stylesheet">
<link href="css/header-custom.css" rel="stylesheet">
<link href="css/image-optimization.css" rel="stylesheet">
<link href="assets/css/profile-button.css" rel="stylesheet">
<link href="assets/css/logo.css" rel="stylesheet">
<link href="assets/css/spinner.css" rel="stylesheet">

<!-- PWA Meta Tags -->
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#5000c9">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="KhareedBecho">

<!-- Page Loader -->
<script src="assets/js/loader.js"></script>

<!-- Service Worker Registration -->
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('service-worker.js')
        .catch(function(error) {
          console.log('ServiceWorker registration failed: ', error);
        });
    });
  }
</script>
