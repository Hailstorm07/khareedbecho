/**
 * Real-time Form Validation Script
 * Provides instant feedback as users type in form fields
 * Enhanced for WCAG 2.1 compliance with improved screen reader support
 */

document.addEventListener('DOMContentLoaded', () => {
    // Get form element
    const form = document.querySelector('form.needs-validation');
    if (!form) return;

    // Get all form inputs that need validation
    const inputs = form.querySelectorAll('input, select, textarea');
    
    // Get the feedback container
    const formFeedback = document.getElementById('formFeedback');
    
    // Password toggle functionality
    const togglePassword = document.getElementById('togglePassword');
    if (togglePassword) {
        const passwordInput = document.getElementById('user_pass');
        togglePassword.addEventListener('click', () => {
            // Toggle the type attribute
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle the icon and update the accessible label
            const icon = togglePassword.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            
            // Update the accessible label for screen readers
            togglePassword.setAttribute('aria-label', 
                type === 'text' ? 'Hide password' : 'Show password');
            
            // Announce the change to screen readers
            const announcement = document.createElement('div');
            announcement.setAttribute('aria-live', 'polite');
            announcement.setAttribute('class', 'sr-only');
            announcement.textContent = `Password ${type === 'text' ? 'visible' : 'hidden'}`;
            document.body.appendChild(announcement);
            
            // Remove the announcement after it's been read
            setTimeout(() => {
                document.body.removeChild(announcement);
            }, 1000);
        });
        
        // Initialize the aria-label
        togglePassword.setAttribute('aria-label', 'Show password');
    }

    // Helper function to validate name
    const validateName = (value) => {
        if (value.length < 3) {
            return 'Name must be at least 3 characters long';
        }
        if (value.length > 50) {
            return 'Name must be less than 50 characters';
        }
        if (!/^[A-Za-z\s]+$/.test(value)) {
            return 'Name can only contain letters and spaces';
        }
        return '';
    };

    // Helper function to validate username
    const validateUsername = (value) => {
        if (value.length < 3) {
            return 'Username must be at least 3 characters long';
        }
        if (value.length > 30) {
            return 'Username must be less than 30 characters';
        }
        if (!/^[a-zA-Z0-9_]+$/.test(value)) {
            return 'Username can only contain letters, numbers, and underscores';
        }
        return '';
    };

    // Helper function to validate email
    const validateEmail = (value) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            return 'Please enter a valid email address';
        }
        return '';
    };

    // Helper function to validate password
    const validatePassword = (value) => {
        // Create an array to collect all error messages
        const errors = [];
        
        // Check for minimum length
        if (value.length < 6) {
            errors.push('Password must be at least 6 characters long');
        }
        
        // Check for letter requirement
        if (!/[A-Za-z]/.test(value)) {
            errors.push('Password must include at least one letter');
        }
        
        // Check for number requirement
        if (!/[0-9]/.test(value)) {
            errors.push('Password must include at least one number');
        }
        
        // Return the first error or empty string if valid
        return errors.length > 0 ? errors[0] : '';
    };

    // Helper function to validate phone
    const validatePhone = (value) => {
        if (!/^[0-9]{10,15}$/.test(value)) {
            return 'Phone number must be 10-15 digits';
        }
        return '';
    };

    // Function to show validation feedback with enhanced accessibility
    const showValidationFeedback = (input, message, isValid) => {
        // Find or create the feedback element
        const feedbackId = input.getAttribute('aria-describedby')?.split(' ')
            .find(id => id.toLowerCase().includes('error'));
        
        let feedbackElement = feedbackId ? document.getElementById(feedbackId) : null;
        
        // If no feedback element exists, create one
        if (!feedbackElement) {
            feedbackElement = document.createElement('div');
            feedbackElement.id = `${input.id}Error`;
            feedbackElement.className = 'invalid-feedback';
            feedbackElement.setAttribute('aria-live', 'assertive'); // Make screen readers announce changes immediately
            feedbackElement.setAttribute('role', 'alert'); // Ensure screen readers treat this as an alert
            input.parentNode.appendChild(feedbackElement);
            
            // Update aria-describedby
            const currentDescribedBy = input.getAttribute('aria-describedby') || '';
            input.setAttribute('aria-describedby', `${currentDescribedBy} ${feedbackElement.id}`.trim());
        }
        
        // Clear any existing error messages first
        feedbackElement.textContent = '';
        
        // Update feedback content and visibility
        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            input.setAttribute('aria-invalid', 'false');
            feedbackElement.style.display = 'none';
            
            // Remove all error messages for this input
            const allFeedbacks = input.parentNode.querySelectorAll('.invalid-feedback');
            allFeedbacks.forEach(el => {
                if (el.id !== feedbackElement.id) {
                    el.remove();
                }
            });
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            input.setAttribute('aria-invalid', 'true');
            feedbackElement.textContent = message;
            feedbackElement.style.display = 'block';
            
            // Remove any duplicate error messages with the same content
            const allFeedbacks = input.parentNode.querySelectorAll('.invalid-feedback');
            if (allFeedbacks.length > 1) {
                Array.from(allFeedbacks).forEach((el, index) => {
                    if (index > 0 && el.textContent === message) {
                        el.remove();
                    }
                });
            }
        }
    };

    // Add input event listeners to all inputs
    inputs.forEach(input => {
        if (input.type === 'radio' || input.type === 'checkbox') {
            input.addEventListener('change', validateInput);
            
            // Add keyboard support for radio and checkbox inputs
            input.addEventListener('keydown', (e) => {
                // Space key to toggle
                if (e.key === ' ' || e.keyCode === 32) {
                    e.preventDefault();
                    input.checked = !input.checked;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        } else {
            input.addEventListener('input', validateInput);
            input.addEventListener('blur', validateInput);
        }
    });

    // Function to validate a specific input
    function validateInput(event) {
        const input = event.target;
        const value = input.value.trim();
        let errorMessage = '';
        let isValid = true;
    
        // Skip validation if empty and not required
        if (value === '' && !input.hasAttribute('required')) {
            input.classList.remove('is-invalid', 'is-valid');
            input.removeAttribute('aria-invalid');
            return;
        }
    
        // Validate based on input type and id
        switch (input.id) {
            case 'uname':
                errorMessage = validateName(value);
                break;
            case 'user_name':
                errorMessage = validateUsername(value);
                break;
            case 'user_email':
                errorMessage = validateEmail(value);
                break;
            case 'user_pass':
                errorMessage = validatePassword(value);
                break;
            case 'uphone':
                errorMessage = validatePhone(value);
                break;
            case 'agree':
                isValid = input.checked;
                errorMessage = isValid ? '' : 'You must agree to the terms and conditions';
                break;
            default:
                // For radio buttons (user_type)
                if (input.type === 'radio' && input.name === 'user_type') {
                    const radioGroup = document.getElementsByName('user_type');
                    isValid = Array.from(radioGroup).some(radio => radio.checked);
                    errorMessage = isValid ? '' : 'Please select a user type';
                } else if (input.hasAttribute('required') && value === '') {
                    errorMessage = 'This field is required';
                }
        }
    
        isValid = errorMessage === '';
        showValidationFeedback(input, errorMessage, isValid);
    }

    // Form submission handler with enhanced accessibility
    form.addEventListener('submit', function(event) {
        // Prevent form submission if validation fails
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            
            // Show feedback for all inputs
            inputs.forEach(input => {
                const event = new Event('blur', { bubbles: true });
                input.dispatchEvent(event);
            });
            
            // Find all invalid inputs
            const invalidInputs = form.querySelectorAll('.is-invalid');
            
            // Scroll to and focus the first invalid input
            if (invalidInputs.length > 0) {
                const firstInvalid = invalidInputs[0];
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Announce to screen readers that there are errors
                const errorCount = invalidInputs.length;
                const announcement = document.createElement('div');
                announcement.setAttribute('aria-live', 'assertive');
                announcement.setAttribute('role', 'alert');
                announcement.setAttribute('class', 'sr-only');
                announcement.textContent = `Form has ${errorCount} ${errorCount === 1 ? 'error' : 'errors'}. Please correct ${errorCount === 1 ? 'it' : 'them'} before submitting.`;
                document.body.appendChild(announcement);
                
                // Remove the announcement after it's been read
                setTimeout(() => {
                    document.body.removeChild(announcement);
                }, 3000);
            }
            
            // Show overall form feedback
            if (formFeedback) {
                formFeedback.textContent = 'Please correct the errors in the form before submitting.';
                formFeedback.classList.remove('d-none', 'alert-success');
                formFeedback.classList.add('alert-danger');
                formFeedback.setAttribute('role', 'alert');
                formFeedback.setAttribute('aria-live', 'assertive');
            }
        } else if (formFeedback) {
            // Clear any previous error messages
            formFeedback.classList.remove('d-none', 'alert-danger');
            formFeedback.classList.add('alert-success');
            formFeedback.textContent = 'Form is valid! Submitting...';
            formFeedback.setAttribute('role', 'status');
            formFeedback.setAttribute('aria-live', 'polite');
        }
    });
    
    // Add a class to style focus states for better visibility
    document.head.insertAdjacentHTML('beforeend', `
        <style>
            /* Enhanced focus styles for accessibility */
            input:focus, select:focus, textarea:focus, button:focus, a:focus {
                outline: 3px solid #4d90fe !important;
                outline-offset: 2px !important;
                box-shadow: 0 0 0 2px rgba(77, 144, 254, 0.5) !important;
            }
            
            /* Style for screen-reader-only content */
            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }
        </style>
    `);
});