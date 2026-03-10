<?php
$page = 'health';
$page_title = "Health Monitoring System";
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
    
    <style>
        /* ========== MODERNIZED TAB STYLING ========== */

        /* Tab Container */
        .tabs-container {
            display: flex;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-2xl);
            padding-bottom: var(--spacing-lg);
            overflow-x: auto;
            scroll-behavior: smooth;
            flex-wrap: wrap;
        }

        .tabs-container::-webkit-scrollbar {
            height: 6px;
        }

        .tabs-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .tabs-container::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }

        /* Tab Button Styles */
        .tab-btn {
            padding: var(--spacing-lg) var(--spacing-xl);
            background: var(--surface-color);
            border: 2px solid var(--border-color);
            border-radius: var(--radius-lg);
            cursor: pointer;
            font-weight: 700;
            color: var(--text-primary);
            font-size: var(--font-size-base);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-md);
            position: relative;
            box-shadow: var(--shadow-sm);
        }

        /* Tab Button Hover */
        .tab-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--hover-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        /* Tab Button Active */
        .tab-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .tab-btn.active i {
            animation: iconBounce 0.5s ease;
        }

        /* Tab Icon */
        .tab-btn i {
            font-size: var(--font-size-lg);
            transition: all 0.3s ease;
        }

        .tab-btn.active i {
            color: #fff;
        }

        /* Tab Badge */
        .tab-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 var(--spacing-sm);
            background: var(--danger-color);
            color: white;
            border-radius: 14px;
            font-size: var(--font-size-xs);
            font-weight: 700;
            margin-left: auto;
            animation: badgePulse 2s ease infinite;
        }

        .tab-btn.active .tab-badge {
            background: rgba(255, 255, 255, 0.3);
            animation: none;
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeInTab 0.4s ease;
        }

        .tab-content.active {
            display: block;
        }

        /* Animations */
        @keyframes fadeInTab {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes iconBounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
        }

        @keyframes badgePulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .tabs-container {
                gap: var(--spacing-sm);
                padding-bottom: var(--spacing-md);
            }

            .tab-btn {
                padding: var(--spacing-md) var(--spacing-lg);
                font-size: var(--font-size-sm);
            }

            .tab-btn i {
                font-size: var(--font-size-base);
            }
        }

        @media (max-width: 480px) {
            .tabs-container {
                gap: var(--spacing-xs);
            }

            .tab-btn {
                padding: var(--spacing-md);
                font-size: var(--font-size-xs);
                flex: 0 1 auto;
            }

            .tab-btn span {
                display: none;
            }

            .tab-badge {
                min-width: 24px;
                height: 24px;
                font-size: 0.65rem;
                margin-left: 0;
            }
        }

        /* Dark Mode */
        .dark-mode .tab-btn {
            background: var(--surface-color);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .dark-mode .tab-btn:hover {
            border-color: var(--primary-blue);
            background: var(--hover-color);
        }

        .dark-mode .tab-btn.active {
            background: var(--primary-blue);
            color: white;
        }
    </style>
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
        <a href="health_monitoring.php" class="active">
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
        <!-- ===== MODERNIZED NAVIGATION TABS ===== -->
        <div class="tabs-container">
            <button class="tab-btn active" onclick="switchTab(event, 'clinic')">
                <i class="fas fa-stethoscope"></i>
                <span>Clinic Visits</span>
                <span class="tab-badge">2</span>
            </button>
            
            <button class="tab-btn" onclick="switchTab(event, 'maternal')">
                <i class="fas fa-person-pregnant"></i>
                <span>Maternal Care</span>
                <span class="tab-badge">1</span>
            </button>
            
            <button class="tab-btn" onclick="switchTab(event, 'immunization')">
                <i class="fas fa-syringe"></i>
                <span>Immunization</span>
                <span class="tab-badge">5</span>
            </button>
            
            <button class="tab-btn" onclick="switchTab(event, 'nutrition')">
                <i class="fas fa-baby"></i>
                <span>Nutrition & Newborn</span>
                <span class="tab-badge">3</span>
            </button>
        </div>

        <!-- ===== CLINIC VISITS TAB ===== -->
        <div id="clinic" class="tab-content active">
            <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-stethoscope"></i> Clinic Visit Entry</h2>
                    <p>Record clinical examination and health monitoring data</p>
                </div>

                <form action="save_clinic.php" method="POST" id="clinicForm">
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-user"></i> Patient Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="person_id" class="required">Resident Name</label>
                                <select id="person_id" class="search-select" name="person_id" required>
                                    <option value="">Search resident...</option>
                                    <option value="1">JOVEL B. BARRANDA</option>
                                    <option value="2">AILEEN L. ARCEGA</option>
                                    <option value="3">MARIA SANTOS</option>
                                </select>
                                <small class="form-hint">Select the patient being examined</small>
                            </div>

                            <div class="form-group">
                                <label for="visit_date" class="required">Visit Date</label>
                                <input type="date" id="visit_date" name="visit_date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="wt">Weight (kg)</label>
                                <input type="number" step="0.1" id="wt" name="wt" placeholder="0.0">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-heartbeat"></i> Vital Signs & Symptoms
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="vital_signs">Blood Pressure</label>
                                <input type="text" id="vital_signs" name="vital_signs" placeholder="e.g. 120/80 mmHg">
                                <small class="form-hint">Format: Sys/Dia mmHg</small>
                            </div>

                            <div class="form-group">
                                <label for="temperature">Temperature (°C)</label>
                                <input type="number" step="0.1" id="temperature" name="temperature" placeholder="37.0">
                            </div>

                            <div class="form-group">
                                <label for="pulse_rate">Pulse Rate (bpm)</label>
                                <input type="number" id="pulse_rate" name="pulse_rate" placeholder="72">
                            </div>

                            <div class="form-group">
                                <label for="respiratory_rate">Respiratory Rate (breaths/min)</label>
                                <input type="number" id="respiratory_rate" name="respiratory_rate" placeholder="16">
                            </div>
                        </div>

                        <label style="display: block; margin-bottom: var(--spacing-lg); font-weight: 700;">
                            <i class="fas fa-list-check"></i> Symptoms Present
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="diarrhea" name="diarrhea">
                                <label for="diarrhea">Diarrhea</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="ari" name="ari">
                                <label for="ari">Acute Respiratory Infection (ARI)</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="fever" name="fever">
                                <label for="fever">Fever</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="cough" name="cough">
                                <label for="cough">Cough</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="headache" name="headache">
                                <label for="headache">Headache</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="body_pain" name="body_pain">
                                <label for="body_pain">Body Pain</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-pills"></i> Management & Treatment
                        </h3>

                        <div class="form-group">
                            <label for="diagnosis">Diagnosis / Clinical Impression</label>
                            <input type="text" id="diagnosis" name="diagnosis" placeholder="Enter primary diagnosis">
                            <small class="form-hint">Clinical findings and diagnosis</small>
                        </div>

                        <div class="form-group">
                            <label for="management" class="required">Treatment & Management</label>
                            <textarea id="management" name="management" placeholder="Enter prescribed treatment, medicines, and follow-up instructions..." required></textarea>
                            <small class="form-hint">Detailed notes on clinical management</small>
                        </div>

                        <div class="form-group">
                            <label for="medicines_prescribed">Medicines Prescribed</label>
                            <textarea id="medicines_prescribed" name="medicines_prescribed" placeholder="List all medicines, dosage, and duration..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="follow_up">Follow-up Instructions</label>
                            <input type="text" id="follow_up" name="follow_up" placeholder="e.g., Return after 3 days, Rest for 2 days, etc.">
                        </div>
                    </div>

                    <div class="form-actions full-width">
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo"></i> Clear
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Save Clinic Visit
                        </button>
                    </div>
                </form>
            </div>

            <!-- Clinical Records Table -->
            <div class="content-card" style="max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-list"></i> Clinical Visit Records</h2>
                    <p>History of clinic visits and health monitoring</p>
                </div>

                <div style="margin-bottom: var(--spacing-lg);">
                    <input type="text" id="searchClinic" placeholder="🔍 Search patient..." 
                        style="width: 100%; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Date of Visit</th>
                                <th>Weight (kg)</th>
                                <th>BP (Sys/Dia)</th>
                                <th>Diagnosis</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: 700;">AILEEN L. ARCEGA</td>
                                <td>2026-03-10</td>
                                <td>65.5</td>
                                <td>118 / 78 mmHg</td>
                                <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">Hypertension</span></td>
                                <td style="text-align: center;">
                                    <i class="fas fa-eye action-icon edit-icon" title="View record"></i>
                                    <i class="fas fa-print action-icon edit-icon" title="Print record" style="margin-left: var(--spacing-sm);"></i>
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight: 700;">JOVEL B. BARRANDA</td>
                                <td>2026-03-09</td>
                                <td>78.2</td>
                                <td>125 / 82 mmHg</td>
                                <td><span class="status" style="background: rgba(245, 158, 11, 0.15); color: var(--warning-color);">Cough & Colds</span></td>
                                <td style="text-align: center;">
                                    <i class="fas fa-eye action-icon edit-icon" title="View record"></i>
                                    <i class="fas fa-print action-icon edit-icon" title="Print record" style="margin-left: var(--spacing-sm);"></i>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===== MATERNAL CARE TAB ===== -->
        <div id="maternal" class="tab-content">
            <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-person-pregnant"></i> New Pregnant Woman Profile</h2>
                    <p>Register and monitor pregnant women in the barangay</p>
                </div>

                <form action="save_pregnancy.php" method="POST" id="pregnancyForm">
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-user"></i> Patient Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="preg_person_id" class="required">Patient Name</label>
                                <select id="preg_person_id" class="search-select" name="person_id" required>
                                    <option value="">Select resident...</option>
                                    <option value="2">AILEEN L. ARCEGA</option>
                                    <option value="4">ROSA MARTINEZ</option>
                                </select>
                                <small class="form-hint">Select the pregnant woman</small>
                            </div>

                            <div class="form-group">
                                <label for="age_pregnancy">Age</label>
                                <input type="number" id="age_pregnancy" name="age_pregnancy" placeholder="0" readonly>
                            </div>

                            <div class="form-group">
                                <label for="contact_preg">Contact Number</label>
                                <input type="tel" id="contact_preg" name="contact_preg" placeholder="(+63) 9XX XXX XXXX">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-ring"></i> Spouse Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="husband_name" class="required">Husband's Full Name</label>
                                <input type="text" id="husband_name" name="husband_name" placeholder="Enter husband's full name" required>
                            </div>

                            <div class="form-group">
                                <label for="husband_occupation">Husband's Occupation</label>
                                <input type="text" id="husband_occupation" name="husband_occupation" placeholder="Enter occupation">
                            </div>

                            <div class="form-group">
                                <label for="religion">Religion</label>
                                <input type="text" id="religion" name="religion" placeholder="Religion">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-calendar-alt"></i> Pregnancy Details
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="lmp" class="required">LMP (Last Menstrual Period)</label>
                                <input type="date" id="lmp" name="lmp" onchange="calculateEDC()" required>
                                <small class="form-hint">First day of last menstrual period</small>
                            </div>

                            <div class="form-group">
                                <label for="edc" class="required">EDC (Expected Date of Confinement)</label>
                                <input type="date" id="edc" name="edc" readonly required>
                                <small class="form-hint">Auto-calculated (280 days from LMP)</small>
                            </div>

                            <div class="form-group">
                                <label for="weeks_of_pregnancy">Weeks of Pregnancy</label>
                                <input type="number" id="weeks_of_pregnancy" name="weeks_of_pregnancy" placeholder="0" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="gravida" class="required">Gravida (G)</label>
                                <input type="number" id="gravida" name="gravida" placeholder="G" min="1" required>
                                <small class="form-hint">Total number of pregnancies</small>
                            </div>

                            <div class="form-group">
                                <label for="para" class="required">Para (P)</label>
                                <input type="number" id="para" name="para" placeholder="P" min="0" required>
                                <small class="form-hint">Number of previous deliveries</small>
                            </div>

                            <div class="form-group">
                                <label for="abortion">Abortions (A)</label>
                                <input type="number" id="abortion" name="abortion" placeholder="A" min="0">
                                <small class="form-hint">Number of miscarriages/abortions</small>
                            </div>

                            <div class="form-group">
                                <label for="living_children">Living Children (C)</label>
                                <input type="number" id="living_children" name="living_children" placeholder="C" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-id-card"></i> Documentation
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="philhealth_no" class="required">PhilHealth Number</label>
                                <input type="text" id="philhealth_no" name="philhealth_no" placeholder="PHxxx-xxx-xxx" required>
                            </div>

                            <div class="form-group">
                                <label for="birth_certificate_no">Birth Certificate Number</label>
                                <input type="text" id="birth_certificate_no" name="birth_certificate_no" placeholder="Birth cert number">
                            </div>

                            <div class="form-group">
                                <label for="barangay_clearance">Barangay Clearance Date</label>
                                <input type="date" id="barangay_clearance" name="barangay_clearance">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-stethoscope"></i> Medical History
                        </h3>

                        <label style="display: block; margin-bottom: var(--spacing-lg); font-weight: 700;">
                            <i class="fas fa-list-check"></i> Medical Conditions
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="hypertension" name="medical_conditions" value="hypertension">
                                <label for="hypertension">Hypertension</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="diabetes" name="medical_conditions" value="diabetes">
                                <label for="diabetes">Diabetes</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="anemia" name="medical_conditions" value="anemia">
                                <label for="anemia">Anemia</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="thyroid" name="medical_conditions" value="thyroid">
                                <label for="thyroid">Thyroid Disease</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="asthma" name="medical_conditions" value="asthma">
                                <label for="asthma">Asthma</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="heart_disease" name="medical_conditions" value="heart_disease">
                                <label for="heart_disease">Heart Disease</label>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: var(--spacing-lg);">
                            <label for="allergies">Allergies / Medication Allergies</label>
                            <textarea id="allergies" name="allergies" placeholder="List any allergies or medication sensitivities..."></textarea>
                        </div>
                    </div>

                    <div class="form-actions full-width">
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo"></i> Clear
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Save Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Prenatal Visit History -->
            <div class="content-card" style="max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-notes-medical"></i> Prenatal Visit History</h2>
                    <p>Track and monitor prenatal visits</p>
                </div>

                <div style="margin-bottom: var(--spacing-lg);">
                    <label style="display: block; margin-bottom: var(--spacing-sm); font-weight: 700;">Quick Search Patient</label>
                    <select id="maternal_visit_search" class="search-select" style="width: 100%;">
                        <option value="">Search patient name...</option>
                        <option value="2">AILEEN L. ARCEGA</option>
                        <option value="4">ROSA MARTINEZ</option>
                    </select>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 8%;">Visit #</th>
                                <th style="width: 25%;">Patient Name</th>
                                <th>Date of Visit</th>
                                <th>Weight (kg)</th>
                                <th>BP (Sys/Dia)</th>
                                <th>Weeks AOG</th>
                                <th>TT Status</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="maternal_visit_table">
                            <tr>
                                <td colspan="8" style="text-align: center; padding: var(--spacing-2xl); color: var(--text-secondary);">
                                    <i class="fas fa-search" style="font-size: var(--font-size-xl); opacity: 0.5; margin-bottom: var(--spacing-md);"></i><br>
                                    Select a patient above to load visit history.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===== IMMUNIZATION TAB ===== -->
        <div id="immunization" class="tab-content">
            <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-syringe"></i> Vaccination Log Entry</h2>
                    <p>Record immunization and vaccination data for infants and children</p>
                </div>

                <form action="save_vaccination.php" method="POST" id="vaccinationForm">
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-user"></i> Child Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="child_name" class="required">Child Name</label>
                                <select id="child_name" class="search-select" name="child_id" required>
                                    <option value="">Search child...</option>
                                    <option value="1">Child 1</option>
                                    <option value="2">Child 2</option>
                                </select>
                                <small class="form-hint">Select the child to be vaccinated</small>
                            </div>

                            <div class="form-group">
                                <label for="child_age">Age (months)</label>
                                <input type="number" id="child_age" name="child_age" placeholder="0" readonly>
                            </div>

                            <div class="form-group">
                                <label for="birthdate_child">Birthdate</label>
                                <input type="date" id="birthdate_child" name="birthdate_child" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-syringe"></i> Vaccine Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="vaccine_type" class="required">Vaccine Type</label>
                                <select id="vaccine_type" name="vaccine_type" required>
                                    <option value="">Select vaccine...</option>
                                    <option value="bcg">BCG (Birth)</option>
                                    <option value="hepatitis_b">Hepatitis B (Birth)</option>
                                    <option value="pentavalent">Pentavalent (2, 4, 6 months)</option>
                                    <option value="pneumococcal">Pneumococcal (2, 4, 6, 12-15 months)</option>
                                    <option value="rotavirus">Rotavirus (2, 4 months)</option>
                                    <option value="ipv">IPV (2, 4, 6-12, 4-6 years)</option>
                                    <option value="mmr">MMR (12-15 months)</option>
                                    <option value="varicella">Varicella (12-15 months)</option>
                                    <option value="hepatitis_a">Hepatitis A (12-15 months)</option>
                                    <option value="other">Other</option>
                                </select>
                                <small class="form-hint">Select the vaccine to be administered</small>
                            </div>

                            <div class="form-group">
                                <label for="dose_number" class="required">Dose Number</label>
                                <select id="dose_number" name="dose_number" required>
                                    <option value="">Select dose...</option>
                                    <option value="1">1st Dose</option>
                                    <option value="2">2nd Dose</option>
                                    <option value="3">3rd Dose</option>
                                    <option value="4">4th Dose</option>
                                    <option value="5">5th Dose</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="date_given" class="required">Date Given</label>
                                <input type="date" id="date_given" name="date_given" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="vaccine_batch">Vaccine Batch Number</label>
                                <input type="text" id="vaccine_batch" name="vaccine_batch" placeholder="Batch number">
                            </div>

                            <div class="form-group">
                                <label for="expiration_date">Expiration Date</label>
                                <input type="date" id="expiration_date" name="expiration_date">
                            </div>

                            <div class="form-group">
                                <label for="vaccine_site">Site of Administration</label>
                                <select id="vaccine_site" name="vaccine_site">
                                    <option value="">Select site...</option>
                                    <option value="left_arm">Left Arm</option>
                                    <option value="right_arm">Right Arm</option>
                                    <option value="left_leg">Left Leg</option>
                                    <option value="right_leg">Right Leg</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-notes-medical"></i> Additional Information
                        </h3>

                        <div class="form-group">
                            <label for="administered_by">Administered By (Health Worker)</label>
                            <input type="text" id="administered_by" name="administered_by" placeholder="Name of health worker">
                        </div>

                        <label style="display: block; margin-bottom: var(--spacing-lg); font-weight: 700;">
                            <i class="fas fa-list-check"></i> Reactions / Side Effects
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="no_reaction" name="reactions" value="no_reaction">
                                <label for="no_reaction">No Reaction</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="fever" name="reactions" value="fever">
                                <label for="fever">Fever</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="redness" name="reactions" value="redness">
                                <label for="redness">Redness at Site</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="swelling" name="reactions" value="swelling">
                                <label for="swelling">Swelling</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="irritability" name="reactions" value="irritability">
                                <label for="irritability">Irritability</label>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: var(--spacing-lg);">
                            <label for="remarks_vaccine">Remarks / Notes</label>
                            <textarea id="remarks_vaccine" name="remarks_vaccine" placeholder="Any additional notes about the vaccination..."></textarea>
                        </div>
                    </div>

                    <div class="form-actions full-width">
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo"></i> Clear
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Save Vaccination Record
                        </button>
                    </div>
                </form>
            </div>

            <!-- Vaccination Records Table -->
            <div class="content-card" style="max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-list"></i> Vaccination Records</h2>
                    <p>Complete immunization history</p>
                </div>

                <div style="margin-bottom: var(--spacing-lg);">
                    <input type="text" id="searchVaccination" placeholder="�� Search child name..." 
                        style="width: 100%; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Child Name</th>
                                <th>Vaccine</th>
                                <th>Dose #</th>
                                <th>Date Given</th>
                                <th>Age (months)</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: 700;">Sample Child 1</td>
                                <td>BCG</td>
                                <td>1st</td>
                                <td>2026-01-15</td>
                                <td>0</td>
                                <td style="text-align: center;">
                                    <i class="fas fa-eye action-icon edit-icon" title="View record"></i>
                                    <i class="fas fa-trash action-icon delete-icon" title="Delete record"></i>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===== NUTRITION & NEWBORN TAB ===== -->
        <div id="nutrition" class="tab-content">
            <div class="content-card" style="margin-bottom: var(--spacing-2xl); max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-baby"></i> Child Nutrition & Newborn Monitoring</h2>
                    <p>Track nutrition status and newborn development</p>
                </div>

                <form action="save_nutrition.php" method="POST" id="nutritionForm">
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-user"></i> Child Information
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nutrition_child_name" class="required">Child Name</label>
                                <input type="text" id="nutrition_child_name" name="child_name" placeholder="Full name of child" required>
                            </div>

                            <div class="form-group">
                                <label for="nutrition_birthdate" class="required">Birth Date</label>
                                <input type="date" id="nutrition_birthdate" name="birthdate" onchange="calculateNutritionAge()" required>
                            </div>

                            <div class="form-group">
                                <label for="nutrition_age">Age (months)</label>
                                <input type="number" id="nutrition_age" name="age_months" placeholder="0" readonly>
                            </div>

                            <div class="form-group">
                                <label for="nutrition_sex">Sex</label>
                                <select id="nutrition_sex" name="sex" required>
                                    <option value="">Select sex</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-weight"></i> Birth & Growth Measurements
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="birth_weight" class="required">Birth Weight (kg)</label>
                                <input type="number" step="0.01" id="birth_weight" name="birth_weight" placeholder="0.00" required>
                                <small class="form-hint">Weight at birth</small>
                            </div>

                            <div class="form-group">
                                <label for="birth_height">Birth Height (cm)</label>
                                <input type="number" step="0.1" id="birth_height" name="birth_height" placeholder="0.0">
                            </div>

                            <div class="form-group">
                                <label for="birth_head_circumference">Head Circumference at Birth (cm)</label>
                                <input type="number" step="0.1" id="birth_head_circumference" name="birth_head_circumference" placeholder="0.0">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="current_weight">Current Weight (kg)</label>
                                <input type="number" step="0.1" id="current_weight" name="current_weight" placeholder="0.0">
                            </div>

                            <div class="form-group">
                                <label for="current_height">Current Height (cm)</label>
                                <input type="number" step="0.1" id="current_height" name="current_height" placeholder="0.0">
                            </div>

                            <div class="form-group">
                                <label for="current_head_circumference">Head Circumference (cm)</label>
                                <input type="number" step="0.1" id="current_head_circumference" name="current_head_circumference" placeholder="0.0">
                            </div>

                            <div class="form-group">
                                <label for="measurement_date">Date of Measurement</label>
                                <input type="date" id="measurement_date" name="measurement_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-milk-bottle"></i> Feeding & Nutrition
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="feeding_type" class="required">Feeding Type</label>
                                <select id="feeding_type" name="feeding_type" required>
                                    <option value="">Select feeding type...</option>
                                    <option value="exclusive_breastfeeding">Exclusive Breastfeeding</option>
                                    <option value="mixed_feeding">Mixed Feeding (Breast & Formula)</option>
                                    <option value="formula_only">Formula Only</option>
                                    <option value="complementary">Complementary Feeding</option>
                                </select>
                                <small class="form-hint">How is the child being fed?</small>
                            </div>

                            <div class="form-group">
                                <label for="nutrition_status" class="required">Nutrition Status</label>
                                <select id="nutrition_status" name="nutrition_status" required>
                                    <option value="">Select status...</option>
                                    <option value="normal">Normal / Well-nourished</option>
                                    <option value="underweight">Underweight</option>
                                    <option value="overweight">Overweight</option>
                                    <option value="wasted">Wasted (Acute Malnutrition)</option>
                                    <option value="stunted">Stunted (Chronic Malnutrition)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="complementary_foods">Complementary Foods (if applicable)</label>
                                <input type="text" id="complementary_foods" name="complementary_foods" placeholder="List foods being introduced (e.g., rice, fruits, vegetables)">
                            </div>

                            <div class="form-group">
                                <label for="vitamin_supplementation">Vitamin/Mineral Supplementation</label>
                                <input type="text" id="vitamin_supplementation" name="vitamin_supplementation" placeholder="e.g., Vitamin A, Iron, etc.">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-shield"></i> Immunization & Development
                        </h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="epi_status" class="required">EPI (Expanded Program on Immunization) Status</label>
                                <select id="epi_status" name="epi_status" required>
                                    <option value="">Select status...</option>
                                    <option value="complete">Complete</option>
                                    <option value="incomplete">Incomplete</option>
                                </select>
                                <small class="form-hint">Is immunization schedule complete?</small>
                            </div>

                            <div class="form-group">
                                <label for="developmental_milestone">Developmental Milestone</label>
                                <select id="developmental_milestone" name="developmental_milestone">
                                    <option value="">Select milestone...</option>
                                    <option value="smiling">Smiling at people</option>
                                    <option value="head_control">Lifts head</option>
                                    <option value="sitting">Sits with support</option>
                                    <option value="crawling">Crawling</option>
                                    <option value="walking">Walking</option>
                                    <option value="talking">Speaking words</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-notes-medical"></i> Health & Screening
                        </h3>

                        <label style="display: block; margin-bottom: var(--spacing-lg); font-weight: 700;">
                            <i class="fas fa-list-check"></i> Health Screening Status
                        </label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="newborn_screening" name="health_screening" value="newborn_screening">
                                <label for="newborn_screening">Newborn Screening Done</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="hearing_test" name="health_screening" value="hearing_test">
                                <label for="hearing_test">Hearing Test</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="vision_test" name="health_screening" value="vision_test">
                                <label for="vision_test">Vision Test</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="dental_check" name="health_screening" value="dental_check">
                                <label for="dental_check">Dental Check</label>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: var(--spacing-lg);">
                            <label for="health_concerns">Health Concerns / Remarks</label>
                            <textarea id="health_concerns" name="health_concerns" placeholder="Any health concerns, allergies, or additional notes..."></textarea>
                        </div>
                    </div>

                    <div class="form-actions full-width">
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo"></i> Clear
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Save Nutrition Record
                        </button>
                    </div>
                </form>
            </div>

            <!-- Nutrition Records Table -->
            <div class="content-card" style="max-width: 900px;">
                <div class="form-header">
                    <h2><i class="fas fa-list"></i> Child Nutrition Records</h2>
                    <p>Track nutrition and growth status</p>
                </div>

                <div style="margin-bottom: var(--spacing-lg);">
                    <input type="text" id="searchNutrition" placeholder="🔍 Search child name..." 
                        style="width: 100%; padding: var(--spacing-md) var(--spacing-lg); border: 1px solid var(--border-color); border-radius: var(--radius-md); font-size: var(--font-size-base); background: var(--surface-color); color: var(--text-primary);">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Child Name</th>
                                <th>Age (months)</th>
                                <th>Weight (kg)</th>
                                <th>Height (cm)</th>
                                <th>Nutrition Status</th>
                                <th>Feeding Type</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: 700;">Sample Child 1</td>
                                <td>6</td>
                                <td>7.5</td>
                                <td>67.0</td>
                                <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">Normal</span></td>
                                <td>Exclusive Breastfeeding</td>
                                <td style="text-align: center;">
                                    <i class="fas fa-eye action-icon edit-icon" title="View record"></i>
                                    <i class="fas fa-trash action-icon delete-icon" title="Delete record"></i>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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

        // Select2
        $('.search-select').select2({
            placeholder: "Search...",
            allowClear: true,
            width: '100%'
        });

        // Form Submissions
        $('#clinicForm').on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            submitForm(this, 'Clinic visit saved successfully!');
        });

        $('#pregnancyForm').on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            submitForm(this, 'Pregnancy profile saved successfully!');
        });

        $('#vaccinationForm').on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            submitForm(this, 'Vaccination record saved successfully!');
        });

        $('#nutritionForm').on('submit', function(e) {
            e.preventDefault();
            if (this.checkValidity() === false) {
                e.stopPropagation();
                return;
            }
            submitForm(this, 'Nutrition record saved successfully!');
        });

        // Maternal Visit Search
        $('#maternal_visit_search').on('change', function() {
            const patientId = $(this).val();
            if(patientId !== "") {
                $('#maternal_visit_table').html('<tr><td colspan="8" style="text-align:center;"><i class="fas fa-spinner fa-spin"></i> Loading Records...</td></tr>');
                setTimeout(function() {
                    const results = `
                        <tr>
                            <td style="font-weight: 600;">1</td>
                            <td style="font-weight: 700; color: var(--primary-blue);">AILEEN L. ARCEGA</td>
                            <td>2026-03-10</td>
                            <td>65.5</td>
                            <td>118 / 78 mmHg</td>
                            <td>32</td>
                            <td><span class="status" style="background: rgba(16, 185, 129, 0.15); color: var(--success-color);">TT1</span></td>
                            <td style="text-align: center;">
                                <i class="fas fa-edit action-icon edit-icon" style="cursor:pointer; margin-right: var(--spacing-sm);"></i>
                                <i class="fas fa-print action-icon edit-icon" style="cursor:pointer;"></i>
                            </td>
                        </tr>`;
                    $('#maternal_visit_table').html(results);
                }, 600);
            }
        });

        // Search functions
        $('#searchClinic').on('keyup', function() {
            const searchValue = $(this).val().toLowerCase();
            $('#clinic').find('table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(searchValue) > -1);
            });
        });

        $('#searchVaccination').on('keyup', function() {
            const searchValue = $(this).val().toLowerCase();
            $('#immunization').find('table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(searchValue) > -1);
            });
        });

        $('#searchNutrition').on('keyup', function() {
            const searchValue = $(this).val().toLowerCase();
            $('#nutrition').find('table tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(searchValue) > -1);
            });
        });
    });

    // Tab Switching Function
    function switchTab(event, tabId) {
        event.preventDefault();
        
        // Hide all tab contents
        const contents = document.querySelectorAll('.tab-content');
        contents.forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active class from all buttons
        const buttons = document.querySelectorAll('.tab-btn');
        buttons.forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab content
        document.getElementById(tabId).classList.add('active');
        
        // Add active class to clicked button
        event.currentTarget.classList.add('active');
    }

    // EDC Auto-Calculation
    function calculateEDC() {
        const lmpValue = document.getElementById('lmp').value;
        if (lmpValue) {
            let lmpDate = new Date(lmpValue);
            lmpDate.setDate(lmpDate.getDate() + 280); 
            document.getElementById('edc').value = lmpDate.toISOString().split('T')[0];
            
            // Calculate weeks of pregnancy
            const today = new Date();
            const diffMs = today - lmpDate;
            const diffWeeks = Math.floor(diffMs / (7 * 24 * 60 * 60 * 1000)) + 40;
            document.getElementById('weeks_of_pregnancy').value = Math.max(0, diffWeeks);
        }
    }

    // Calculate Nutrition Age
    function calculateNutritionAge() {
        const birthdateInput = document.getElementById('nutrition_birthdate').value;
        const ageBox = document.getElementById('nutrition_age');
        if (birthdateInput) {
            const today = new Date();
            const birthDate = new Date(birthdateInput);
            const ageMs = today - birthDate;
            const ageMonths = Math.floor(ageMs / (30 * 24 * 60 * 60 * 1000));
            ageBox.value = ageMonths;
        }
    }

    // Submit Form Function
    function submitForm(form, successMessage) {
        const submitBtn = form.querySelector('[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            alert(successMessage);
            form.reset();
        }, 1500);
    }
</script>

</body>
</html>