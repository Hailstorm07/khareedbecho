/**
 * Signup Form Validation Script for Khareed Becho
 * Modern vanilla JavaScript implementation (no jQuery dependency)
 * Uses ES6+ features like arrow functions, template literals, etc.
 */

document.addEventListener('DOMContentLoaded', () => {
    // Get the signup form
    const signupForm = document.getElementById('signup');
    
    // Only proceed if we're on the signup page
    if (signupForm) {
        // Form fields
        const fields = {
            uname: document.getElementById('uname'),
            user_name: document.getElementById('user_name'),
            user_email: document.getElementById('user_email'),
            user_pass: document.getElementById('user_pass'),
            uphone: document.getElementById('uphone'),
            user_type: document.querySelectorAll('input[name="user_type"]'),
            agree: document.getElementById('agree')
        };
        
        // Add input event listeners to all fields for real-time validation
        fields.uname.addEventListener('input', () => validateName(fields.uname));
        fields.user_name.addEventListener('input', () => validateUsername(fields.user_name));
        fields.user_email.addEventListener('input', () => validateEmail(fields.user_email));
        fields.user_pass.addEventListener('input', () => validatePassword(fields.user_pass));
        fields.uphone.addEventListener('input', () => validatePhone(fields.uphone));
        fields.agree.addEventListener('change', () => validateAgreement(fields.agree));
        
        // Add form submit event listener
        signupForm.addEventListener('submit', (event) => {
            // Prevent form submission to validate first
            event.preventDefault();
            
            // Validate all fields
            const nameValid = validateName(fields.uname);
            const usernameValid = validateUsername(fields.user_name);
            const emailValid = validateEmail(fields.user_email);
            const passwordValid = validatePassword(fields.user_pass);
            const phoneValid = validatePhone(fields.uphone);
            const userTypeValid = validateUserType(fields.user_type);
            const agreementValid = validateAgreement(fields.agree);
            
            // If all validations pass, submit the form
            if (nameValid && usernameValid && emailValid && passwordValid && 
                phoneValid && userTypeValid && agreementValid) {
                signupForm.submit();
            } else {
                // Scroll to the first invalid field
                const firstInvalid = document.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }
            }
        });
    }
});

/**
 * Validate full name
 * @param {HTMLElement} field - The name input field
 * @returns {boolean} - Whether validation passed
 */
const validateName = (field) => {
    const value = field.value.trim();
    const minLength = 3;
    const maxLength = 50;
    
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if empty
    if (value === '') {
        showError(field, 'Name is required');
        return false;
    }
    
    // Check length
    if (value.length < minLength || value.length > maxLength) {
        showError(field, `Name must be between ${minLength} and ${maxLength} characters`);
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Validate username
 * @param {HTMLElement} field - The username input field
 * @returns {boolean} - Whether validation passed
 */
const validateUsername = (field) => {
    const value = field.value.trim();
    const minLength = 3;
    const maxLength = 30;
    const pattern = /^[a-zA-Z0-9_]+$/; // Alphanumeric and underscore only
    
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if empty
    if (value === '') {
        showError(field, 'Username is required');
        return false;
    }
    
    // Check length
    if (value.length < minLength || value.length > maxLength) {
        showError(field, `Username must be between ${minLength} and ${maxLength} characters`);
        return false;
    }
    
    // Check pattern
    if (!pattern.test(value)) {
        showError(field, 'Username can only contain letters, numbers, and underscores');
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Validate email
 * @param {HTMLElement} field - The email input field
 * @returns {boolean} - Whether validation passed
 */
const validateEmail = (field) => {
    const value = field.value.trim();
    const pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if empty
    if (value === '') {
        showError(field, 'Email is required');
        return false;
    }
    
    // Check pattern
    if (!pattern.test(value)) {
        showError(field, 'Please enter a valid email address');
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Validate password
 * @param {HTMLElement} field - The password input field
 * @returns {boolean} - Whether validation passed
 */
const validatePassword = (field) => {
    const value = field.value;
    const minLength = 6;
    const hasLetter = /[a-zA-Z]/.test(value);
    const hasNumber = /\d/.test(value);
    
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if empty
    if (value === '') {
        showError(field, 'Password is required');
        return false;
    }
    
    // Check length
    if (value.length < minLength) {
        showError(field, `Password must be at least ${minLength} characters`);
        return false;
    }
    
    // Check for letter and number
    if (!hasLetter || !hasNumber) {
        showError(field, 'Password must include at least one letter and one number');
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Validate phone number
 * @param {HTMLElement} field - The phone input field
 * @returns {boolean} - Whether validation passed
 */
const validatePhone = (field) => {
    const value = field.value.trim();
    const numericValue = value.replace(/[^0-9]/g, '');
    
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if empty
    if (value === '') {
        showError(field, 'Phone number is required');
        return false;
    }
    
    // Check length (adjust for your country's phone format)
    if (numericValue.length < 10 || numericValue.length > 15) {
        showError(field, 'Please enter a valid phone number');
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Validate user type selection
 * @param {NodeList} radioButtons - The user type radio buttons
 * @returns {boolean} - Whether validation passed
 */
const validateUserType = (radioButtons) => {
    let isSelected = false;
    let container = null;
    
    // Check if any radio button is selected
    radioButtons.forEach(radio => {
        if (radio.checked) {
            isSelected = true;
        }
        // Get the container for feedback
        if (!container) {
            container = radio.closest('.mb-3');
        }
    });
    
    // If container found, handle validation feedback
    if (container) {
        const feedbackElement = container.querySelector('.invalid-feedback');
        
        if (!isSelected) {
            // Add error class to container
            container.classList.add('has-validation-error');
            
            // Create feedback element if it doesn't exist
            if (!feedbackElement) {
                const newFeedback = document.createElement('div');
                newFeedback.className = 'invalid-feedback d-block';
                newFeedback.textContent = 'Please select a user type';
                container.appendChild(newFeedback);
            } else {
                feedbackElement.textContent = 'Please select a user type';
                feedbackElement.style.display = 'block';
            }
        } else {
            // Remove error class from container
            container.classList.remove('has-validation-error');
            
            // Hide feedback element if it exists
            if (feedbackElement) {
                feedbackElement.style.display = 'none';
            }
        }
    }
    
    return isSelected;
};

/**
 * Validate agreement checkbox
 * @param {HTMLElement} field - The agreement checkbox
 * @returns {boolean} - Whether validation passed
 */
const validateAgreement = (field) => {
    // Remove any existing validation classes and feedback
    resetValidation(field);
    
    // Check if checked
    if (!field.checked) {
        showError(field, 'You must agree to the terms and conditions');
        return false;
    }
    
    // Validation passed
    showSuccess(field);
    return true;
};

/**
 * Reset validation state for a field
 * @param {HTMLElement} field - The field to reset
 */
const resetValidation = (field) => {
    // Remove validation classes
    field.classList.remove('is-invalid', 'is-valid');
    
    // Find parent container
    const container = field.closest('.mb-3') || field.parentElement;
    
    // Remove existing feedback elements
    const existingFeedback = container.querySelector('.invalid-feedback');
    if (existingFeedback) {
        existingFeedback.style.display = 'none';
    }
};

/**
 * Show error message for a field
 * @param {HTMLElement} field - The field with error
 * @param {string} message - The error message
 */
const showError = (field, message) => {
    // Add invalid class
    field.classList.add('is-invalid');
    
    // Find parent container
    const container = field.closest('.mb-3') || field.parentElement;
    
    // Find or create feedback element
    let feedbackElement = container.querySelector('.invalid-feedback');
    
    if (!feedbackElement) {
        feedbackElement = document.createElement('div');
        feedbackElement.className = 'invalid-feedback d-block';
        container.appendChild(feedbackElement);
    } else {
        feedbackElement.style.display = 'block';
    }
    
    // Set error message
    feedbackElement.textContent = message;
};

/**
 * Show success state for a field
 * @param {HTMLElement} field - The validated field
 */
const showSuccess = (field) => {
    // Add valid class
    field.classList.add('is-valid');
};