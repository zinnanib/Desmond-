<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pendingAppointments = count(getAppointments('pending'));
$unreadMessages = count(getContactMessages(true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3a1;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --text-color: #333;
            --text-light: #6c757d;
            --white: #fff;
            --black: #000;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: var(--text-color);
        }
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        /* Sidebar styles */
        .sidebar {
            background-color: var(--dark-color);
            color: var(--white);
            padding: 1.5rem 0;
        }
        .sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header h2 {
            font-size: 1.5rem;
        }
        .sidebar-header p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        .sidebar-menu {
            padding: 1.5rem 0;
        }
        .sidebar-menu ul li {
            margin-bottom: 0.5rem;
        }
        .sidebar-menu a {
            display: block;
            padding: 0.8rem 1.5rem;
            color: var(--text-light);
            transition: var(--transition);
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: var(--white);
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar-menu a i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        /* Main content styles */
        .main-content {
            padding: 2rem;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .header h1 {
            color: var(--secondary-color);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            background-color: var(--primary-color);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            transition: var(--transition);
        }
        .logout-btn:hover {
            background-color: var(--secondary-color);
        }
        .logout-btn i {
            margin-right: 5px;
        }
        /* Dashboard cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .card-header h3 {
            font-size: 1.2rem;
        }
        .card-header i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        .card-body {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        .card-footer {
            margin-top: 1rem;
            text-align: right;
        }
        .card-footer a {
            color: var(--primary-color);
            font-size: 0.9rem;
            text-decoration: none;
        }
        .card-footer a:hover {
            text-decoration: underline;
        }
        /* Recent activity */
        .recent-activity {
            background-color: var(--white);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
        }
        .recent-activity h2 {
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
        }
        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(74, 111, 165, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary-color);
        }
        .activity-content h4 {
            margin-bottom: 0.3rem;
        }
        .activity-content p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><?= SITE_NAME ?></h2>
                <p>Admin Dashboard</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="resources.php"><i class="fas fa-book"></i> Resources</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
            
            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <h3>Pending Appointments</h3>
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-body"><?= $pendingAppointments ?></div>
                    <div class="card-footer">
                        <a href="appointments.php?status=pending">View all</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3>Unread Messages</h3>
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="card-body"><?= $unreadMessages ?></div>
                    <div class="card-footer">
                        <a href="messages.php?unread=true">View all</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3>Total Resources</h3>
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="card-body"><?= count(getResources()) ?></div>
                    <div class="card-footer">
                        <a href="resources.php">Manage resources</a>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2>Recent Activity</h2>
                
                <?php
                $recentAppointments = array_slice(getAppointments(), 0, 3);
                $recentMessages = array_slice(getContactMessages(), 0, 3);
                ?>
                
                <?php foreach ($recentAppointments as $appointment): ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="activity-content">
                        <h4>New Appointment</h4>
                        <p><?= $appointment['name'] ?> - <?= $appointment['service'] ?> on <?= date('M j, Y', strtotime($appointment['date'])) ?> at <?= date('g:i a', strtotime($appointment['time'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php foreach ($recentMessages as $message): ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="activity-content">
                        <h4>New Message</h4>
                        <p><?= $message['name'] ?> - <?= $message['subject'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>