<?php
$page = "certs";
$page_title = "Certificate Issuance";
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
        <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="resident_profiling.php"><i class="fas fa-users"></i> Resident Profiling</a>
        <a href="household_management.php"><i class="fas fa-house"></i> Household Management</a>
        <a href="health_monitoring.php"><i class="fas fa-heart-pulse"></i> Health Monitoring</a>
        <a href="certificate_issuance.php" class="active"><i class="fas fa-file-contract"></i> Certificate Issuance</a>
        <a href="evacuee_management.php"><i class="fas fa-person-walking-arrow-right"></i> Evacuee Management</a>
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
                <h2><i class="fas fa-file-circle-plus"></i> Issue New Certificate</h2>
                <p>Generate and issue barangay certificates to residents</p>
            </div>

            <form action="process_certificate.php" method="POST" id="certForm">
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-user"></i> Recipient Information
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="resident_id" class="required">Resident Name</label>
                            <select id="resident_id" class="search-select" name="resident_id" required>
                                <option value="">Select a resident...</option>
                                <option value="1">JOVEL B. BARRANDA</option>
                                <option value="2">AILEEN L. ARCEGA</option>
                                <option value="3">MARIA SANTOS</option>
                            </select>
                            <small class="form-hint">Search for resident by name</small>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-file-contract"></i> Certificate Details
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="cert_type" class="required">Certificate Type</label>
                            <select id="cert_type" name="cert_type" required>
                                <option value="">Select certificate type...</option>
                                <option value="clearance">Barangay Clearance</option>
                                <option value="residency">Certificate of Residency</option>
                                <option value="indigency">Certificate of Indigency</option>
                                <option value="business">Business Clearance</option>
                                <option value="good_moral">Certificate of Good Moral Character</option>
                                <option value="travel">Travel Permit</option>
                            </select>
                            <small class="form-hint">Choose the type of certificate needed</small>
                        </div>

                        <div class="form-group">
                            <label for="issue_date" class="required">Issue Date</label>
                            <input type="date" id="issue_date" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="form-section-title">
                        <i class="fas fa-message"></i> Purpose & Additional Information
                    </h3>

                    <div class="form-group">
                        <label for="purpose" class="required">Purpose</label>
                        <textarea id="purpose" name="purpose" placeholder="Enter the purpose for the certificate (e.g., Employment, School Enrollment, Loan Application)" required></textarea>
                        <small class="form-hint">Briefly describe why the certificate is needed</small>
                    </div>

                    <div class="form-group">
                        <label for="remarks">Additional Remarks</label>
                        <textarea id="remarks" name="remarks" placeholder="Any additional notes or special instructions..."></textarea>
                    </div>
                </div>

                <div class="form-actions full-width">
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Clear Form
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-print"></i> Generate & Issue Certificate
                    </button>
                </div>
            </form>
        </div>

        <!-- Issued Certificates Table -->
        <div class="content-card" style="max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-folder-open"></i> Issued Certificates</h2>
                <p>View and manage all issued certificates</p>
            </div>

            <div style="margin-bottom: var(--spacing-lg); display: flex; gap: var(--spacing-lg);">
                <input type="text" id="searchCert" placeholder="🔍 Search certificates..." 
                    style="flex: 1; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
                <select id="filterType" style="padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--surface-color); color: var(--text-primary); min-width: 200px;">
                    <option value="">All Types</option>
                    <option value="clearance">Barangay Clearance</option>
                    <option value="residency">Certificate of Residency</option>
                    <option value="indigency">Certificate of Indigency</option>
                </select>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Resident</th>
                            <th>Certificate Type</th>
                            <th>Date Issued</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight: 700;">Juan Dela Cruz</td>
                            <td><span class="status" style="background: rgba(59, 130, 246, 0.15); color: var(--secondary-blue);">Barangay Clearance</span></td>
                            <td>March 10, 2026</td>
                            <td style="text-align: center;">
                                <button class="btn-view" title="View certificate" style="border: none; background: none; color: var(--secondary-blue); cursor: pointer;">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn-print" title="Print certificate" style="border: none; background: none; color: var(--success-color); cursor: pointer; margin-left: var(--spacing-sm);">
                                    <i class="fas fa-print"></i> Print
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">Maria Santos</td>
                            <td><span class="status" style="background: rgba(139, 92, 246, 0.15); color: #8b5cf6;">Certificate of Residency</span></td>
                            <td>March 9, 2026</td>
                            <td style="text-align: center;">
                                <button class="btn-view" title="View certificate" style="border: none; background: none; color: var(--secondary-blue); cursor: pointer;">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn-print" title="Print certificate" style="border: none; background: none; color: var(--success-color); cursor: pointer; margin-left: var(--spacing-sm);">
                                    <i class="fas fa-print"></i> Print
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">AILEEN L. ARCEGA</td>
                            <td><span class="status" style="background: rgba(245, 158, 11, 0.15); color: var(--warning-color);">Certificate of Indigency</span></td>
                            <td>March 8, 2026</td>
                            <td style="text-align: center;">
                                <button class="btn-view" title="View certificate" style="border: none; background: none; color: var(--secondary-blue); cursor: pointer;">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn-print" title="Print certificate" style="border: none; background: none; color: var(--success-color); cursor: pointer; margin-left: var(--spacing-sm);">
                                    <i class="fas fa-print"></i> Print
                                </button>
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
            placeholder: "Search resident...",
            allowClear: true,
            width: '100%'
        });

        const certForm = document.getElementById('certForm');
        certForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (certForm.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            const submitBtn = certForm.querySelector('[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                alert('Certificate generated successfully!');
                certForm.reset();
            }, 2000);
        });
    });
</script>

</body>
</html>