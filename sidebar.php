<aside class="sidebar">
    <div class="sidebar-header">
        <img src="logo.jpg" alt="Logo" class="brgy-logo">
        <h3>BRGY 20</h3>
        <p class="location-sub">Cabagñan East, Legazpi City</p>
    </div>
    
    <nav class="nav-links">
        <a href="index.php" class="<?= ($page == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="resident_profiling.php" class="<?= ($page == 'profiling') ? 'active' : '' ?>"><i class="fas fa-users"></i> Resident Profiling</a>
        <a href="household_management.php" class="<?= ($page == 'household') ? 'active' : '' ?>"><i class="fas fa-house"></i> Household Management</a>
        <a href="health_monitoring.php" class="<?= ($page == 'health') ? 'active' : '' ?>"><i class="fas fa-heart-pulse"></i> Health Monitoring</a>
        <a href="certificate_issuance.php" class="<?= ($page == 'certs') ? 'active' : '' ?>"><i class="fas fa-file-contract"></i> Certificate Issuance</a>
        <a href="evacuee_management.php" class="<?= ($page == 'evacuee') ? 'active' : '' ?>"><i class="fas fa-person-walking-arrow-right"></i> Evacuee Management</a>
    </nav>
</aside>