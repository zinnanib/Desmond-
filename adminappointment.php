<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('admin login.php');
}

$status = isset($_GET['status']) ? $_GET['status'] : null;
$appointments = getAppointments($status);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Add the same styles from index.php plus these additional ones */
        
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .content-header h1 {
            color: var(--secondary-color);
        }
        .status-filter {
            display: flex;
            gap: 1rem;
        }
        .status-filter a {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            color: var(--text-color);
            background-color: var(--light-color);
        }
        .status-filter a.active {
            background-color: var(--primary-color);
            color: var(--white);
        }
        .table-container {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: var(--light-color);
            font-weight: 600;
        }
        tr:hover {
            background-color: rgba(74, 111, 165, 0.05);
        }
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .btn-sm {
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
        }
        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        .btn-success {
            background-color: #28a745;
            color: var(--white);
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .btn-danger {
            background-color: #dc3545;
            color: var(--white);
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .no-data {
            padding: 2rem;
            text-align: center;
            color: var(--text-light);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar (same as index.php) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><?= SITE_NAME ?></h2>
                <p>Admin Dashboard</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="appointments.php" class="active"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="resources.php"><i class="fas fa-book"></i> Resources</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1>Manage Appointments</h1>
                <div class="status-filter">
                    <a href="appointments.php" class="<?= !$status ? 'active' : '' ?>">All</a>
                    <a href="appointments.php?status=pending" class="<?= $status == 'pending' ? 'active' : '' ?>">Pending</a>
                    <a href="appointments.php?status=confirmed" class="<?= $status == 'confirmed' ? 'active' : '' ?>">Confirmed</a>
                    <a href="appointments.php?status=cancelled" class="<?= $status == 'cancelled' ? 'active' : '' ?>">Cancelled</a>
                </div>
            </div>
            
            <div class="table-container">
                <?php if (count($appointments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Service</th>
                            <th>Date & Time</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?= $appointment['name'] ?></td>
                            <td><?= $appointment['service'] ?></td>
                            <td>
                                <?= date('M j, Y', strtotime($appointment['date'])) ?><br>
                                <?= date('g:i a', strtotime($appointment['time'])) ?>
                            </td>
                            <td>
                                <?= $appointment['email'] ?><br>
                                <?= $appointment['phone'] ?>
                            </td>
                            <td>
                                <?php 
                                $statusClass = 'status-' . $appointment['status'];
                                echo '<span class="status-badge ' . $statusClass . '">' . ucfirst($appointment['status']) . '</span>';
                                ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($appointment['status'] != 'confirmed'): ?>
                                    <a href="update-appointment.php?id=<?= $appointment['id'] ?>&status=confirmed" class="btn btn-success btn-sm">Confirm</a>
                                    <?php endif; ?>
                                    <?php if ($appointment['status'] != 'cancelled'): ?>
                                    <a href="update-appointment.php?id=<?= $appointment['id'] ?>&status=cancelled" class="btn btn-danger btn-sm">Cancel</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-data">
                    <p>No appointments found.</p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>