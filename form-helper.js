/**
 * Form Helper Functions
 * Provides form validation, submission handling, and UI enhancements
 */

class FormHelper {
    constructor(formSelector) {
        this.form = document.querySelector(formSelector);
        if (!this.form) return;
        
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Real-time validation
        const inputs = this.form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('change', () => this.validateField(input));
            input.addEventListener('blur', () => this.validateField(input));
        });

        // Form submission
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    validateField(field) {
        const isValid = field.checkValidity();
        
        if (isValid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            this.removeFieldError(field);
        } else {
            field.classList.remove('is-valid');
            field.classList.add('is-invalid');
            this.showFieldError(field);
        }
        
        return isValid;
    }

    validateForm() {
        let isValid = true;
        const inputs = this.form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    showFieldError(field) {
        const fieldGroup = field.closest('.form-group');
        if (!fieldGroup) return;

        let errorMsg = fieldGroup.querySelector('.form-error');
        if (!errorMsg) {
            errorMsg = document.createElement('small');
            errorMsg.className = 'form-error';
            fieldGroup.appendChild(errorMsg);
        }

        if (field.validity.valueMissing) {
            errorMsg.textContent = 'This field is required';
        } else if (field.validity.typeMismatch) {
            errorMsg.textContent = `Please enter a valid ${field.type}`;
        } else if (field.validity.tooShort) {
            errorMsg.textContent = `Minimum ${field.minLength} characters required`;
        } else if (field.validity.tooLong) {
            errorMsg.textContent = `Maximum ${field.maxLength} characters allowed`;
        } else {
            errorMsg.textContent = 'Please check this field';
        }
    }

    removeFieldError(field) {
        const fieldGroup = field.closest('.form-group');
        if (!fieldGroup) return;

        const errorMsg = fieldGroup.querySelector('.form-error');
        if (errorMsg) {
            errorMsg.remove();
        }
    }

    handleSubmit(e) {
        e.preventDefault();

        if (!this.validateForm()) {
            this.showValidationSummary();
            return;
        }

        this.showLoadingState();
        
        // Simulate API call
        setTimeout(() => {
            this.hideLoadingState();
            this.showSuccessMessage();
            this.form.reset();
        }, 2000);
    }

    showLoadingState() {
        const submitBtn = this.form.querySelector('[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
        }
    }

    hideLoadingState() {
        const submitBtn = this.form.querySelector('[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
        }
    }

    showValidationSummary() {
        let summary = this.form.querySelector('.validation-summary');
        if (!summary) {
            summary = document.createElement('div');
            summary.className = 'validation-summary';
            this.form.insertBefore(summary, this.form.firstChild);
        }

        summary.classList.add('show');
        summary.innerHTML = `
            <h4><i class="fas fa-exclamation-circle"></i> Please correct the following errors:</h4>
            <ul>
                <li>Please fill in all required fields</li>
            </ul>
        `;
    }

    showSuccessMessage() {
        let message = this.form.querySelector('.success-message');
        if (!message) {
            message = document.createElement('div');
            message.className = 'success-message';
            this.form.insertBefore(message, this.form.firstChild);
        }

        message.classList.add('show');
        message.innerHTML = `
            <h4><i class="fas fa-check-circle"></i> Success!</h4>
            <p>Your information has been saved successfully.</p>
        `;

        setTimeout(() => {
            message.classList.remove('show');
        }, 4000);
    }

    clearForm() {
        this.form.reset();
        this.form.querySelectorAll('input, select, textarea').forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
            this.removeFieldError(field);
        });
    }
}

// Usage:
// new FormHelper('#certForm');
// new FormHelper('#evacueeForm');