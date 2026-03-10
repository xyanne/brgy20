<?php
$page = 'dashboard';
$page_title = "Administrative Dashboard";

// Sample data
$total_residents = 1248;
$household_units = 312;
$health_records = 85;
$pending_certs = 12;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRGY 20 - <?php echo $page_title; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <a href="index.php" class="active">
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
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-xl); margin-bottom: var(--spacing-2xl);">
            <div class="card-stat">
                <label>
                    <i class="fas fa-users" style="margin-right: var(--spacing-sm); color: var(--primary-blue);"></i>
                    Total Residents
                </label>
                <div class="value"><?php echo number_format($total_residents); ?></div>
                <a href="resident_profiling.php" class="btn-primary" style="margin-top: var(--spacing-lg); font-size: var(--font-size-sm); padding: var(--spacing-md) var(--spacing-lg);">
                    <i class="fas fa-arrow-right"></i> View All
                </a>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-home" style="margin-right: var(--spacing-sm); color: var(--primary-blue);"></i>
                    Household Units
                </label>
                <div class="value"><?php echo $household_units; ?></div>
                <a href="household_management.php" class="btn-primary" style="margin-top: var(--spacing-lg); font-size: var(--font-size-sm); padding: var(--spacing-md) var(--spacing-lg);">
                    <i class="fas fa-arrow-right"></i> Manage
                </a>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-heartbeat" style="margin-right: var(--spacing-sm); color: var(--primary-blue);"></i>
                    Active Health Records
                </label>
                <div class="value"><?php echo $health_records; ?></div>
                <a href="health_monitoring.php" class="btn-primary" style="margin-top: var(--spacing-lg); font-size: var(--font-size-sm); padding: var(--spacing-md) var(--spacing-lg);">
                    <i class="fas fa-arrow-right"></i> Monitor
                </a>
            </div>

            <div class="card-stat">
                <label>
                    <i class="fas fa-file-contract" style="margin-right: var(--spacing-sm); color: var(--warning-color);"></i>
                    Pending Certificates
                </label>
                <div class="value" style="color: var(--warning-color);"><?php echo $pending_certs; ?></div>
                <a href="certificate_issuance.php" class="btn-primary" style="margin-top: var(--spacing-lg); font-size: var(--font-size-sm); padding: var(--spacing-md) var(--spacing-lg); background: var(--warning-color);">
                    <i class="fas fa-arrow-right"></i> Process
                </a>
            </div>
        </div>

        <div class="analytics-container">
            <div class="chart-header">
                <h2><i class="fas fa-chart-bar"></i> Data Overview</h2>
                <p>Real-time barangay statistics and metrics</p>
            </div>
            <div class="chart-wrapper">
                <canvas id="brgyAnalyticsChart"></canvas>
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

        const ctx = document.getElementById('brgyAnalyticsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Residents', 'Households', 'Health Records', 'Pending Certs'],
                datasets: [{
                    label: 'Count',
                    data: [<?php echo "$total_residents, $household_units, $health_records, $pending_certs"; ?>],
                    backgroundColor: ['#1e3a8a', '#3b82f6', '#8b5cf6', '#f59e0b'],
                    borderRadius: 8,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(200, 200, 200, 0.2)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>

</body>
</html>