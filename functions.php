<?php
// Function for Resident Identity & Household (D1, D2)
function renderProfilingForm() {
    return "
    <div class='content-card shadow-sm'>
        <h3><i class='fas fa-users'></i> Resident Registration</h3>
        <form action='save_resident.php' method='POST'>
            <div class='form-row'>
                <input type='text' name='last_name' placeholder='Last Name' required>
                <input type='text' name='first_name' placeholder='First Name' required>
            </div>
            <div class='form-row'>
                <input type='text' name='street' placeholder='Street/Sitio'>
                <input type='text' name='house_no' placeholder='House No.'>
            </div>
            <button type='submit' class='btn-main'>Register Individual</button>
        </form>
    </div>";
}

// Function for Health Monitoring (D7-D12)
function renderHealthMonitor() {
    return "
    <div class='content-card shadow-sm border-left-danger'>
        <h3><i class='fas fa-heartbeat'></i> Clinical Entry</h3>
        <div class='health-grid'>
            <div class='health-item'>
                <label>Vaccine Type (D9)</label>
                <select name='vax_type'><option>BCG</option><option>HepB</option></select>
            </div>
            <div class='health-item'>
                <label>Birth Weight (D12)</label>
                <input type='number' step='0.01' name='weight'>
            </div>
        </div>
    </div>";
}
?>