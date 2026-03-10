<?php
$page = 'household';
$page_title = "Household Management";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGY 20 - <?php echo $page_title; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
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
        <a href="household_management.php" class="active">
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
                <h2><i class="fas fa-user-plus"></i> Assign Family Member</h2>
                <p>Add family members to an existing household</p>
            </div>

            <form action="save_household.php" method="POST" id="householdForm">
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-home"></i> Household Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="head_id" class="required">Family Head</label>
                            <select id="head_id" class="search-select" name="head_id" required>
                                <option value="">Select family head...</option>
                                <option value="1">JOVEL B. BARRANDA</option>
                                <option value="2">MARIA SANTOS</option>
                                <option value="3">JUAN DELA CRUZ</option>
                            </select>
                            <small class="form-hint">Search for existing family head</small>
                        </div>

                        <div class="form-group">
                            <label for="relationship" class="required">Relationship to Head</label>
                            <select id="relationship" name="relationship" required>
                                <option value="">Select relationship</option>
                                <option value="Wife">Wife</option>
                                <option value="Husband">Husband</option>
                                <option value="Son">Son</option>
                                <option value="Daughter">Daughter</option>
                                <option value="Parent">Parent</option>
                                <option value="Sibling">Sibling</option>
                                <option value="Grandchild">Grandchild</option>
                                <option value="Dependent">Dependent</option>
                                <option value="Other">Other</option>
                            </select>
                            <small class="form-hint">What is their relationship?</small>
                        </div>

                        <div class="form-group">
                            <label for="member_id" class="required">Family Member</label>
                            <select id="member_id" class="search-select" name="member_id" required>
                                <option value="">Select family member...</option>
                                <option value="2">AILEEN L. ARCEGA</option>
                                <option value="3">JANE A. BARRANDA</option>
                                <option value="4">JUAN SANTOS</option>
                            </select>
                            <small class="form-hint">Select the member to add</small>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-info-circle"></i> Additional Notes
                    </h3>

                    <div class="form-group">
                        <label for="notes">Notes / Remarks</label>
                        <textarea id="notes" name="notes" placeholder="Any additional information..."></textarea>
                    </div>
                </div>

                <div class="form-actions full-width">
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Clear
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Add to Household
                    </button>
                </div>
            </form>
        </div>

        <!-- Household Records Table -->
        <div class="content-card" style="max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-home"></i> Household Records</h2>
                <p>View and manage all household data</p>
            </div>

            <div style="margin-bottom: var(--spacing-lg);">
                <input type="text" id="searchHousehold" placeholder="🔍 Search family head..." 
                    style="width: 100%; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Family Head</th>
                            <th>Members</th>
                            <th>Relationship</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight: 700;">JOVEL B. BARRANDA</td>
                            <td>
                                <small>AILEEN L. ARCEGA</small><br>
                                <small>JANE A. BARRANDA</small>
                            </td>
                            <td>
                                <small>Wife</small><br>
                                <small>Daughter</small>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit household"></i>
                                <i class="fas fa-trash action-icon delete-icon" title="Delete household"></i>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">MARIA SANTOS</td>
                            <td>
                                <small>JUAN SANTOS</small><br>
                                <small>ROSA SANTOS</small>
                            </td>
                            <td>
                                <small>Husband</small><br>
                                <small>Son</small>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" title="Edit household"></i>
                                <i class="fas fa-trash action-icon delete-icon" title="Delete household"></i>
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

        $('.search-select').select2({
            placeholder: "Search...",
            allowClear: true,
            width: '100%'
        });

        const householdForm = document.getElementById('householdForm');
        householdForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (householdForm.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            const submitBtn = householdForm.querySelector('[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Add to Household';
                alert('Family member added successfully!');
                householdForm.reset();
            }, 1500);
        });
    });
</script>

</body>
</html>