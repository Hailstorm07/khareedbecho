/**
 * Floating Profile Button Script
 * Adds a floating profile button that appears when scrolling down
 */
document.addEventListener('DOMContentLoaded', function() {
    // Only create the button if user is logged in
    if (document.querySelector('.user-welcome')) {
        // Create the floating button element
        const floatingBtn = document.createElement('a');
        floatingBtn.className = 'floating-profile-btn';
        floatingBtn.href = 'profile.php';
        floatingBtn.innerHTML = '<i class="fas fa-user-circle"></i>';
        floatingBtn.title = 'My Profile';
        
        // Add the button to the body
        document.body.appendChild(floatingBtn);
        
        // Show/hide the button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                floatingBtn.classList.add('visible');
            } else {
                floatingBtn.classList.remove('visible');
            }
        });
        
        // Add pulse animation on hover
        floatingBtn.addEventListener('mouseenter', function() {
            this.classList.add('pulse');
        });
        
        floatingBtn.addEventListener('mouseleave', function() {
            this.classList.remove('pulse');
        });
    }
});