/**
 * Form Validation and Multi-Step Form Functionality
 * For Khareed Becho Ad Posting Form
 */

document.addEventListener('DOMContentLoaded', function() {
    // Get form elements
    const form = document.getElementById('adPostForm');
    const formSections = document.querySelectorAll('.form-section');
    const progressSteps = document.querySelectorAll('.progress-step');
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');
    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');

    // Form validation functions
    function validateRequired(field) {
        if (!field.value.trim()) {
            showError(field, 'This field is required');
            return false;
        }
        clearError(field);
        return true;
    }

    function validateEmail(field) {
        const value = field.value.trim();
        if (!value) {
            showError(field, 'Email is required');
            return false;
        }
        
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(value)) {
            showError(field, 'Please enter a valid email address');
            return false;
        }
        
        clearError(field);
        return true;
    }

    function validatePhone(field) {
        const value = field.value.trim();
        if (!value) {
            showError(field, 'Phone number is required');
            return false;
        }
        
        // Basic phone validation - can be customized for specific formats
        const phonePattern = /^[0-9\+\-\s]{10,15}$/;
        if (!phonePattern.test(value)) {
            showError(field, 'Please enter a valid phone number');
            return false;
        }
        
        clearError(field);
        return true;
    }

    function validatePrice(field) {
        const value = field.value.trim();
        if (!value) {
            showError(field, 'Price is required');
            return false;
        }
        
        if (isNaN(value) || parseFloat(value) <= 0) {
            showError(field, 'Please enter a valid price');
            return false;
        }
        
        clearError(field);
        return true;
    }

    function showError(field, message) {
        // Remove any existing error message
        clearError(field);
        
        // Add error class to the field
        field.classList.add('is-invalid');
        
        // Create and append error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    function clearError(field) {
        field.classList.remove('is-invalid');
        const errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    // Validate current section before proceeding to next
    function validateSection(sectionIndex) {
        const currentSection = formSections[sectionIndex - 1];
        let isValid = true;
        
        // Get all required fields in current section
        const requiredFields = currentSection.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (field.type === 'email') {
                isValid = validateEmail(field) && isValid;
            } else if (field.id === 'phone') {
                isValid = validatePhone(field) && isValid;
            } else if (field.id === 'price') {
                isValid = validatePrice(field) && isValid;
            } else {
                isValid = validateRequired(field) && isValid;
            }
        });
        
        return isValid;
    }

    // Load subcategories based on selected category
    function loadSubcategories() {
        const categoryId = categorySelect.value;
        
        if (categoryId) {
            // Clear current options
            subcategorySelect.innerHTML = '<option value="">Loading subcategories...</option>';
            
            // Fetch subcategories via AJAX
            fetch('get_subcategories.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'category_id=' + encodeURIComponent(categoryId)
            })
            .then(response => response.text())
            .then(data => {
                subcategorySelect.innerHTML = data;
            })
            .catch(error => {
                console.error('Error loading subcategories:', error);
                subcategorySelect.innerHTML = '<option value="">Error loading subcategories</option>';
            });
        } else {
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        }
    }

    // Event listeners
    if (categorySelect) {
        categorySelect.addEventListener('change', loadSubcategories);
    }

    // Initialize form validation on submit
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validate all sections before submitting
            let isValid = true;
            
            for (let i = 1; i <= formSections.length; i++) {
                if (!validateSection(i)) {
                    isValid = false;
                    
                    // Show the section with errors
                    formSections.forEach(section => section.classList.remove('active'));
                    formSections[i-1].classList.add('active');
                    
                    // Update progress indicator
                    progressSteps.forEach(step => step.classList.remove('active'));
                    progressSteps[i-1].classList.add('active');
                    
                    break;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});