<?php
$page = "evacuee";
$page_title = "Evacuee Management";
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
        <a href="resident_profiling.php">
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
        <a href="evacuee_management.php" class="active">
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
        <!-- Statistics Overview -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-xl); margin-bottom: var(--spacing-2xl);">
            <div class="card-stat">
                <label>
                    <i class="fas fa-person-walking-arrow-right" style="margin-right: var(--spacing-sm); color: var(--primary-blue);"></i>
                    Total Evacuees
                </label>
                <div class="value" id="totalEvacuees">2</div>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-check-circle" style="margin-right: var(--spacing-sm); color: var(--success-color);"></i>
                    Returned Home
                </label>
                <div class="value" style="color: var(--success-color);" id="returnedCount">1</div>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-exclamation-circle" style="margin-right: var(--spacing-sm); color: var(--warning-color);"></i>
                    Still Evacuated
                </label>
                <div class="value" style="color: var(--warning-color);" id="evacuatedCount">1</div>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-people-group" style="margin-right: var(--spacing-sm); color: var(--primary-blue);"></i>
                    Total Family Members
                </label>
                <div class="value" id="totalMembers">7</div>
            </div>
        </div>

        <!-- Evacuee Registration Form -->
        <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-person-circle-plus"></i> Register New Evacuee</h2>
                <p>Record evacuee information during emergency situations</p>
            </div>

            <form action="save_evacuee.php" method="POST" id="evacueeForm">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-user"></i> Evacuee Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="evacuee_name" class="required">Full Name</label>
                            <input type="text" id="evacuee_name" name="evacuee_name" 
                                placeholder="Enter full name (First Name, M.I., Last Name)" required>
                            <small class="form-hint">Complete legal name of the evacuee</small>
                        </div>

                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age" 
                                placeholder="0" min="0" max="120">
                            <small class="form-hint">Age of the evacuee</small>
                        </div>

                        <div class="form-group">
                            <label for="sex">Sex</label>
                            <select id="sex" name="sex">
                                <option value="">Select sex</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_number">Contact Number</label>
                            <input type="tel" id="contact_number" name="contact_number" 
                                placeholder="(+63) 9XX XXX XXXX">
                            <small class="form-hint">Mobile phone number for contact</small>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                placeholder="your.email@example.com">
                        </div>
                    </div>
                </div>

                <!-- Family Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-people-group"></i> Family Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="family_members" class="required">Number of Family Members</label>
                            <input type="number" id="family_members" name="family_members" 
                                placeholder="0" min="1" max="99" required>
                            <small class="form-hint">Including the evacuee</small>
                        </div>

                        <div class="form-group">
                            <label for="children_count">Number of Children (Below 18)</label>
                            <input type="number" id="children_count" name="children_count" 
                                placeholder="0" min="0" max="99">
                        </div>

                        <div class="form-group">
                            <label for="elderly_count">Number of Elderly (Above 60)</label>
                            <input type="number" id="elderly_count" name="elderly_count" 
                                placeholder="0" min="0" max="99">
                        </div>

                        <div class="form-group">
                            <label for="persons_with_disability">Persons with Disability</label>
                            <input type="number" id="persons_with_disability" name="persons_with_disability" 
                                placeholder="0" min="0" max="99">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="family_head_name">Family Head Name</label>
                        <input type="text" id="family_head_name" name="family_head_name" 
                            placeholder="Name of family head (if different from evacuee)">
                    </div>
                </div>

                <!-- Evacuation Details Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-map-location-dot"></i> Evacuation Details
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="home_address" class="required">Home Address</label>
                            <input type="text" id="home_address" name="home_address" 
                                placeholder="Street address, Barangay" required>
                            <small class="form-hint">Original residential address</small>
                        </div>

                        <div class="form-group">
                            <label for="evacuation_center" class="required">Evacuation Center</label>
                            <select id="evacuation_center" name="evacuation_center" required>
                                <option value="">Select evacuation center...</option>
                                <option value="barangay_hall">Barangay Hall</option>
                                <option value="community_gym">Community Gym</option>
                                <option value="school_primary">Primary School</option>
                                <option value="school_secondary">Secondary School</option>
                                <option value="chapel">Barangay Chapel</option>
                                <option value="community_center">Community Center</option>
                                <option value="other">Other Facility</option>
                            </select>
                            <small class="form-hint">Where are they taking shelter?</small>
                        </div>

                        <div class="form-group">
                            <label for="other_center_name">Other Center Name</label>
                            <input type="text" id="other_center_name" name="other_center_name" 
                                placeholder="Specify if other is selected">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_evacuated" class="required">Date Evacuated</label>
                            <input type="date" id="date_evacuated" name="date_evacuated" 
                                value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="evacuation_reason" class="required">Reason for Evacuation</label>
                            <select id="evacuation_reason" name="evacuation_reason" required>
                                <option value="">Select reason...</option>
                                <option value="typhoon">Typhoon / Strong Winds</option>
                                <option value="flooding">Flooding</option>
                                <option value="landslide">Landslide</option>
                                <option value="earthquake">Earthquake</option>
                                <option value="volcanic">Volcanic Activity</option>
                                <option value="fire">Fire</option>
                                <option value="civil_unrest">Civil Unrest</option>
                                <option value="other">Other Disaster</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Status & Health Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-stethoscope"></i> Status & Health Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_status" class="required">Current Status</label>
                            <select id="current_status" name="current_status" required>
                                <option value="">Select status...</option>
                                <option value="evacuated">Currently Evacuated</option>
                                <option value="returned_home">Returned Home</option>
                                <option value="temporary_shelter">In Temporary Shelter</option>
                                <option value="transitional_site">In Transitional Site</option>
                            </select>
                            <small class="form-hint">What is their current situation?</small>
                        </div>

                        <div class="form-group">
                            <label for="date_returned">Date Returned Home</label>
                            <input type="date" id="date_returned" name="date_returned">
                            <small class="form-hint">Leave blank if still evacuated</small>
                        </div>
                    </div>

                    <label style="display: block; margin-bottom: var(--spacing-lg); font-weight: 700;">
                        <i class="fas fa-list-check"></i> Special Needs / Vulnerabilities
                    </label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="pregnant" name="special_needs" value="pregnant">
                            <label for="pregnant">Pregnant Woman</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="lactating" name="special_needs" value="lactating">
                            <label for="lactating">Lactating Mother</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="pwd" name="special_needs" value="pwd">
                            <label for="pwd">Person with Disability</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="sick" name="special_needs" value="sick">
                            <label for="sick">Sick / Injured</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="elderly" name="special_needs" value="elderly">
                            <label for="elderly">Elderly Person</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="covid_positive" name="special_needs" value="covid_positive">
                            <label for="covid_positive">COVID-19 Positive</label>
                        </div>
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-message"></i> Additional Information
                    </h3>

                    <div class="form-group">
                        <label for="remarks">Remarks / Notes</label>
                        <textarea id="remarks" name="remarks" 
                            placeholder="Any special needs, medical conditions, or additional notes..."></textarea>
                        <small class="form-hint">Important information about the evacuee or family</small>
                    </div>

                    <div class="form-group">
                        <label for="relief_assistance">Relief Assistance Provided</label>
                        <input type="text" id="relief_assistance" name="relief_assistance" 
                            placeholder="List of relief items provided (food, water, blankets, etc.)">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions full-width">
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Clear Form
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Save Evacuee Record
                    </button>
                </div>
            </form>
        </div>

        <!-- Evacuee Records Table -->
        <div class="content-card" style="max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-list"></i> Evacuee Records</h2>
                <p>Current evacuees and their status information</p>
            </div>

            <!-- Search and Filter Section -->
            <div style="margin-bottom: var(--spacing-lg); display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-lg);">
                <input type="text" id="searchEvacuee" placeholder="🔍 Search by name..." 
                    style="padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
                
                <select id="filterStatus" style="padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--surface-color); color: var(--text-primary);">
                    <option value="">All Status</option>
                    <option value="evacuated">Currently Evacuated</option>
                    <option value="returned_home">Returned Home</option>
                    <option value="temporary_shelter">Temporary Shelter</option>
                </select>

                <select id="filterCenter" style="padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--surface-color); color: var(--text-primary);">
                    <option value="">All Centers</option>
                    <option value="barangay_hall">Barangay Hall</option>
                    <option value="community_gym">Community Gym</option>
                    <option value="school_primary">Primary School</option>
                </select>
            </div>

            <!-- Records Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Family Members</th>
                            <th>Evacuation Center</th>
                            <th>Date Evacuated</th>
                            <th>Status</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight: 700;">Maria Santos</td>
                            <td>
                                <strong>4</strong>
                                <small style="display: block; color: var(--text-secondary);">1 child, 0 elderly</small>
                            </td>
                            <td>Barangay Hall</td>
                            <td>March 5, 2026</td>
                            <td>
                                <span class="status status-evacuated">Evacuated</span>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit record" style="cursor: pointer;"></i>
                                <i class="fas fa-trash action-icon delete-icon" title="Delete record" style="cursor: pointer;"></i>
                                <i class="fas fa-print action-icon edit-icon" title="Print record" style="cursor: pointer; margin-left: var(--spacing-sm);"></i>
                            </td>
                        </tr>

                        <tr>
                            <td style="font-weight: 700;">Juan Dela Cruz</td>
                            <td>
                                <strong>3</strong>
                                <small style="display: block; color: var(--text-secondary);">0 children, 1 elderly</small>
                            </td>
                            <td>Community Gym</td>
                            <td>March 3, 2026</td>
                            <td>
                                <span class="status status-returned">Returned Home</span>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit record" style="cursor: pointer;"></i>
                                <i class="fas fa-trash action-icon delete-icon" title="Delete record" style="cursor: pointer;"></i>
                                <i class="fas fa-print action-icon edit-icon" title="Print record" style="cursor: pointer; margin-left: var(--spacing-sm);"></i>
                            </td>
                        </tr>

                        <tr>
                            <td style="font-weight: 700;">Rosa Martinez</td>
                            <td>
                                <strong>2</strong>
                                <small style="display: block; color: var(--text-secondary);">0 children, 0 elderly</small>
                            </td>
                            <td>Primary School</td>
                            <td>March 4, 2026</td>
                            <td>
                                <span class="status status-evacuated">Evacuated</span>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit record" style="cursor: pointer;"></i>
                                <i class="fas fa-trash action-icon delete-icon" title="Delete record" style="cursor: pointer;"></i>
                                <i class="fas fa-print action-icon edit-icon" title="Print record" style="cursor: pointer; margin-left: var(--spacing-sm);"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        // Theme Toggle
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

        // Form Submission
        const evacueeForm = document.getElementById('evacueeForm');
        evacueeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (evacueeForm.checkValidity() === false) {
                e.stopPropagation();
                return;
            }

            const submitBtn = evacueeForm.querySelector('[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

            // Simulate processing
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.classList.remove('loading');
                submitBtn.innerHTML = originalText;
                alert('Evacuee record saved successfully!');
                evacueeForm.reset();
                updateStatistics();
            }, 1500);
        });

        // Search Functionality
        $('#searchEvacuee').on('keyup', function() {
            const searchValue = $(this).val().toLowerCase();
            $('tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(searchValue) > -1);
            });
        });

        // Filter by Status
        $('#filterStatus').on('change', function() {
            const filterValue = $(this).val();
            $('tbody tr').filter(function() {
                if (filterValue === '') {
                    $(this).show();
                } else {
                    $(this).toggle($(this).text().indexOf(filterValue) > -1);
                }
            });
        });

        // Filter by Center
        $('#filterCenter').on('change', function() {
            const filterValue = $(this).val();
            $('tbody tr').filter(function() {
                if (filterValue === '') {
                    $(this).show();
                } else {
                    $(this).toggle($(this).text().indexOf(filterValue) > -1);
                }
            });
        });

        // Update evacuation center label when "Other" is selected
        $('#evacuation_center').on('change', function() {
            if ($(this).val() === 'other') {
                $('#other_center_name').closest('.form-group').show();
                $('#other_center_name').prop('required', true);
            } else {
                $('#other_center_name').closest('.form-group').hide();
                $('#other_center_name').prop('required', false);
            }
        });

        // Make date returned required when status is "returned_home"
        $('#current_status').on('change', function() {
            if ($(this).val() === 'returned_home') {
                $('#date_returned').prop('required', true);
                $('#date_returned').closest('.form-group').find('label').addClass('required');
            } else {
                $('#date_returned').prop('required', false);
                $('#date_returned').closest('.form-group').find('label').removeClass('required');
            }
        });

        // Print Record Function
        $('.fa-print').on('click', function() {
            alert('Print functionality - sending to printer...');
        });

        // Edit Record Function
        $('.fa-edit').on('click', function() {
            alert('Edit functionality - loading record for editing...');
        });

        // Delete Record Function
        $('.fa-trash').on('click', function() {
            if (confirm('Are you sure you want to delete this evacuee record?')) {
                $(this).closest('tr').fadeOut(300, function() {
                    $(this).remove();
                    updateStatistics();
                });
                alert('Record deleted successfully!');
            }
        });
    });

    // Update Statistics
    function updateStatistics() {
        const totalRows = $('tbody tr').length;
        const evacuatedRows = $('tbody tr:has(.status-evacuated)').length;
        const returnedRows = $('tbody tr:has(.status-returned)').length;
        let totalMembers = 0;

        $('tbody tr').each(function() {
            const membersText = $(this).find('td:eq(1)').text();
            const match = membersText.match(/\d+/);
            if (match) {
                totalMembers += parseInt(match[0]);
            }
        });

        document.getElementById('totalEvacuees').textContent = totalRows;
        document.getElementById('returnedCount').textContent = returnedRows;
        document.getElementById('evacuatedCount').textContent = evacuatedRows;
        document.getElementById('totalMembers').textContent = totalMembers;
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateStatistics();
        $('#other_center_name').closest('.form-group').hide();
    });
</script>

</body>
</html>