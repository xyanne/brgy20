<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modernized Forms - BRGY 20</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="forms.css">
</head>
<body id="appBody">

<div style="padding: var(--spacing-2xl); max-width: 800px; margin: 0 auto;">
    <h1 style="color: var(--text-primary); margin-bottom: var(--spacing-2xl);">
        <i class="fas fa-file-contract"></i> Form Components Demo
    </h1>

    <div class="form-wrapper">
        <div class="form-header">
            <h2><i class="fas fa-pen-to-square"></i> Complete Form Example</h2>
            <p>Demonstrating all modernized form components and styles</p>
        </div>

        <form id="demoForm">
            <!-- Section 1: Personal Information -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-user"></i> Personal Information
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName" class="required">First Name</label>
                        <input type="text" id="firstName" name="firstName" 
                            placeholder="Enter first name" required>
                        <small class="form-hint">Your legal first name</small>
                    </div>

                    <div class="form-group">
                        <label for="lastName" class="required">Last Name</label>
                        <input type="text" id="lastName" name="lastName" 
                            placeholder="Enter last name" required>
                    </div>

                    <div class="form-group">
                        <label for="birthdate" class="required">Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                            placeholder="your.email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                            placeholder="(+63) 9XX XXX XXXX">
                    </div>
                </div>
            </div>

            <!-- Section 2: Address Information -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-map-location-dot"></i> Address Information
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="street" class="required">Street Address</label>
                        <input type="text" id="street" name="street" 
                            placeholder="House no. and street" required>
                    </div>

                    <div class="form-group">
                        <label for="barangay" class="required">Barangay</label>
                        <select id="barangay" name="barangay" required>
                            <option value="">Select barangay...</option>
                            <option value="brgy20">Barangay 20</option>
                            <option value="brgy21">Barangay 21</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="city" class="required">City</label>
                        <input type="text" id="city" name="city" 
                            value="Legazpi City" readonly>
                    </div>
                </div>
            </div>

            <!-- Section 3: Checkboxes & Radio -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-list-check"></i> Preferences
                </h3>

                <label style="display: block; margin-bottom: var(--spacing-md); font-weight: 700;">
                    Health Services Interested
                </label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" id="health1" name="health_services" 
                            value="immunization">
                        <label for="health1">Immunization Programs</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="health2" name="health_services" 
                            value="maternal">
                        <label for="health2">Maternal Care</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="health3" name="health_services" 
                            value="nutrition">
                        <label for="health3">Nutrition Program</label>
                    </div>
                </div>

                <label style="display: block; margin: var(--spacing-lg) 0 var(--spacing-md); font-weight: 700;">
                    Civil Status
                </label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" id="single" name="civil_status" 
                            value="single" checked>
                        <label for="single">Single</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="married" name="civil_status" 
                            value="married">
                        <label for="married">Married</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="widowed" name="civil_status" 
                            value="widowed">
                        <label for="widowed">Widowed</label>
                    </div>
                </div>
            </div>

            <!-- Section 4: Additional Information -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-message"></i> Additional Information
                </h3>

                <div class="form-group">
                    <label for="remarks">Remarks / Comments</label>
                    <textarea id="remarks" name="remarks" 
                        placeholder="Add any additional comments or notes..."></textarea>
                    <small class="form-hint">Optional - up to 500 characters</small>
                </div>

                <div class="field-group">
                    <label style="display: flex; align-items: center; margin: 0; font-weight: normal;">
                        <input type="checkbox" id="consent" name="consent" required 
                            style="margin-right: var(--spacing-md);">
                        <span>I agree to the terms and conditions
                            <span class="form-tooltip">
                                <i class="fas fa-info-circle"></i>
                                <span class="tooltip-text">You must agree to proceed with the form submission</span>
                            </span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions full-width">
                <button type="reset" class="btn-reset">
                    <i class="fas fa-undo"></i> Reset Form
                </button>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-check"></i> Submit
                </button>
            </div>
        </form>
    </div>
</div>

<script src="form-helper.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize form helper
        new FormHelper('#demoForm');

        // Theme toggle demo
        const toggleBtn = document.createElement('button');
        toggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
        toggleBtn.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-blue);
            color: white;
            border: none;
            cursor: pointer;
            font-size: 1.2em;
            z-index: 1000;
        `;

        document.body.appendChild(toggleBtn);

        toggleBtn.addEventListener('click', function() {
            document.getElementById('appBody').classList.toggle('dark-mode');
            const isDark = document.getElementById('appBody').classList.contains('dark-mode');
            toggleBtn.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });

        // Initialize theme
        if (localStorage.getItem('theme') === 'dark') {
            document.getElementById('appBody').classList.add('dark-mode');
            toggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
        }
    });
</script>

</body>
</html>     