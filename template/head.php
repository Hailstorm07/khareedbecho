<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Khareed Becho - Buy and sell used items with ease">
<meta name="author" content="Khareed Becho Team">

<!-- Favicon -->
<link rel="icon" href="assets/images/khareed-becho-logo-icon.svg">
<link rel="apple-touch-icon" href="assets/images/khareed-becho-logo-icon.svg">

<!-- Bootstrap CSS -->
<link href="css/bootstrap5.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Custom styles -->
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive-components.css" rel="stylesheet">
<link href="css/debug-styles.css" rel="stylesheet">
<link href="css/modern.css" rel="stylesheet">
<link href="css/header-custom.css" rel="stylesheet">
<link href="assets/css/profile-button.css" rel="stylesheet">
<link href="assets/css/logo.css" rel="stylesheet">
<link href="assets/css/spinner.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Image Optimization Styles -->
<link rel="stylesheet" type="text/css" href="css/image-optimization.css">

<!-- Custom CSS -->
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Additional CSS can be added in specific pages after including this template -->

<!-- PWA Meta Tags -->
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#4A6FFF">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Khareed Becho">
<link rel="apple-touch-icon" href="assets/images/khareed-becho-logo-icon.svg">
<!-- Fallback icons for browsers that don't support SVG -->
<link rel="icon" type="image/png" sizes="192x192" href="assets/images/khareed-becho-logo-icon.svg">

<!-- Debug Tools (Development Only) -->
<script src="js/debug-tools.js"></script>

<!-- Page Loader -->
<script src="assets/js/loader.js"></script>

<!-- Service Worker Registration -->
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('service-worker.js')
        .then(function(registration) {
          console.log('ServiceWorker registration successful with scope: ', registration.scope);
        })
        .catch(function(error) {
          console.log('ServiceWorker registration failed: ', error);
        });
    });
  }
</script>