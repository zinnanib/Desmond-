<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    if (updateAppointmentStatus($id, $status)) {
        $_SESSION['success'] = 'Appointment status updated successfully';
    } else {
        $_SESSION['error'] = 'Failed to update appointment status';
    }
}

redirect('appointments.php');