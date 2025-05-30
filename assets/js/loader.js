/**
 * KhareedBecho Page Loader
 */

// Create the loader element when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
  // Create loader container
  const loaderContainer = document.createElement('div');
  loaderContainer.className = 'kb-page-loading';
  
  // Create logo element
  const logoElement = document.createElement('img');
  logoElement.src = './assets/images/khareed-becho-logo-animated.svg';
  logoElement.alt = 'KhareedBecho Loading';
  logoElement.className = 'kb-spinner-logo';
  
  // Create spinner element
  const spinnerElement = document.createElement('div');
  spinnerElement.className = 'kb-spinner';
  
  // Create loading text
  const loadingText = document.createElement('div');
  loadingText.className = 'kb-loading-text';
  loadingText.textContent = 'Loading...';
  
  // Append elements to container
  loaderContainer.appendChild(logoElement);
  loaderContainer.appendChild(spinnerElement);
  loaderContainer.appendChild(loadingText);
  
  // Append to body
  document.body.appendChild(loaderContainer);
  
  // Remove loader when page is fully loaded
  window.addEventListener('load', function() {
    // Add 'loaded' class to fade out
    loaderContainer.classList.add('loaded');
    
    // Remove from DOM after animation completes
    setTimeout(function() {
      if (document.body.contains(loaderContainer)) {
        document.body.removeChild(loaderContainer);
      }
    }, 300);
  });
}); 