<?php
$page = 'resident';
$page_title = "Resident Profiling";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGY 20 - <?php echo $page_title; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="forms.css">
</head>
<body id="appBody">

<aside class="sidebar">
    <div class="sidebar-header">
        <img src="logo.jpg" alt="BRGY 20 Logo" class="brgy-logo">
        <h3>BRGY 20</h3>
        <p class="location-sub">Cabagñan East, Legazpi City</p>
    </div>
    
    <nav class="nav-links">
        <a href="index.php">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
        <a href="resident_profiling.php" class="active">
            <i class="fas fa-users"></i>
            <span>Resident Profiling</span>
        </a>
        <a href="household_management.php">
            <i class="fas fa-house"></i>
            <span>Household Management</span>
        </a>
        <a href="health_monitoring.php">
            <i class="fas fa-heart-pulse"></i>
            <span>Health Monitoring</span>
        </a>
        <a href="certificate_issuance.php">
            <i class="fas fa-file-contract"></i>
            <span>Certificate Issuance</span>
        </a>
        <a href="evacuee_management.php">
            <i class="fas fa-person-walking-arrow-right"></i>
            <span>Evacuee Management</span>
        </a>
    </nav>

    <div class="theme-toggle" id="themeToggleContainer">
        <i class="fas fa-moon"></i>
        <div class="toggle-switch" id="themeToggle"></div>
    </div>
</aside>

<main class="main-content">
    <header class="header-bar">
        <h1><?php echo $page_title; ?></h1>
        <div class="admin-profile">
            <i class="fas fa-user-circle"></i>
            <span>Admin User</span>
        </div>
    </header>

    <div style="padding: var(--spacing-2xl); flex: 1; overflow-y: auto;">
        <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-user-plus"></i> New Resident Entry</h2>
                <p>Register a new resident in the barangay system</p>
            </div>

            <form action="save_resident.php" method="POST" id="residentForm">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-user"></i> Personal Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="fname" class="required">First Name</label>
                            <input type="text" id="fname" name="fname" placeholder="Enter first name" required>
                            <small class="form-hint">Your legal first name</small>
                        </div>
                        <div class="form-group">
                            <label for="mi">M.I.</label>
                            <input type="text" id="mi" name="mi" placeholder="M" maxlength="2">
                            <small class="form-hint">Middle initial</small>
                        </div>
                        <div class="form-group">
                            <label for="lname" class="required">Last Name</label>
                            <input type="text" id="lname" name="lname" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sex" class="required">Sex</label>
                            <select id="sex" name="sex" required>
                                <option value="">Select sex</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="birthdate" class="required">Birthdate</label>
                            <input type="date" id="birthdate" name="birthdate" onchange="calculateAge()" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age" placeholder="0" readonly>
                        </div>
                        <div class="form-group">
                            <label for="status" class="required">Civil Status</label>
                            <select id="status" name="status" required>
                                <option value="">Select status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Divorced">Divorced</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-map-location-dot"></i> Address Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="street">Street/Sitio</label>
                            <input type="text" id="street" name="street" placeholder="Enter street or sitio">
                        </div>
                        <div class="form-group">
                            <label for="house_no">House No.</label>
                            <input type="text" id="house_no" name="house_no" placeholder="Enter house number">
                        </div>
                    </div>
                </div>

                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-phone"></i> Contact Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your.email@example.com">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="(+63) 9XX XXX XXXX">
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions full-width">
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Clear Form
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Save Resident Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Resident Records Table -->
        <div class="content-card" style="max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-list"></i> Resident Records</h2>
                <p>View and manage all registered residents</p>
            </div>

            <div style="margin-bottom: var(--spacing-lg);">
                <input type="text" id="searchResident" placeholder="🔍 Search resident by name..." 
                    style="width: 100%; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Sex</th>
                            <th>Age</th>
                            <th>Birthdate</th>
                            <th>Status</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight: 700;">JOVEL B. BARRANDA</td>
                            <td>Male</td>
                            <td>41</td>
                            <td>1985-01-30</td>
                            <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">Married</span></td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit resident"></i>
                                <i class="fas fa-trash-alt action-icon delete-icon" title="Delete resident"></i>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">AILEEN L. ARCEGA</td>
                            <td>Female</td>
                            <td>38</td>
                            <td>1988-05-15</td>
                            <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">Married</span></td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit resident"></i>
                                <i class="fas fa-trash-alt action-icon delete-icon" title="Delete resident"></i>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">MARIA SANTOS</td>
                            <td>Female</td>
                            <td>45</td>
                            <td>1981-03-22</td>
                            <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">Married</span></td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit resident"></i>
                                <i class="fas fa-trash-alt action-icon delete-icon" title="Delete resident"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleSwitch = document.getElementById('themeToggle');
        const appBody = document.getElementById('appBody');
        const currentTheme = localStorage.getItem('theme') || 'light';
        
        if (currentTheme === 'dark') {
            appBody.classList.add('dark-mode');
            toggleSwitch.classList.add('active');
        }
        
        toggleSwitch.addEventListener('click', function() {
            appBody.classList.toggle('dark-mode');
            toggleSwitch.classList.toggle('active');
            const newTheme = appBody.classList.contains('dark-mode') ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme);
        });

        const residentForm = document.getElementById('residentForm');
        residentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (residentForm.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            const submitBtn = residentForm.querySelector('[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Resident Profile';
                alert('Resident profile saved successfully!');
                residentForm.reset();
            }, 1500);
        });
    });

    function calculateAge() {
        const bdayInput = document.getElementById('birthdate').value;
        const ageBox = document.getElementById('age');
        if (bdayInput) {
            const today = new Date();
            const birthDate = new Date(bdayInput);
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
            ageBox.value = age;
        }
    }
</script>

</body>
</html>