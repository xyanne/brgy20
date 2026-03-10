<?php
// Handle theme switching
if (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
    if (in_array($mode, ['light', 'dark'])) {
        setcookie('theme_mode', $mode, time() + (86400 * 365), '/');
        echo json_encode(['success' => true, 'mode' => $mode]);
    }
}
?>