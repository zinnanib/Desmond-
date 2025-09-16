<?php
require_once 'config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user appointments
$user_appointments = [];
$stmt = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $user_appointments[] = $row;
}

// Get user profile
$user_profile = [];
$stmt = $conn->prepare("SELECT up.*, u.email FROM user_profiles up JOIN users u ON up.user_id = u.id WHERE up.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_profile = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $date_of_birth = sanitize($_POST['date_of_birth']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $emergency_phone = sanitize($_POST['emergency_phone']);
    $preferences = sanitize($_POST['preferences']);
    
    if ($user_profile) {
        // Update existing profile
        $stmt = $conn->prepare("UPDATE user_profiles SET full_name = ?, phone = ?, date_of_birth = ?, emergency_contact = ?, emergency_phone = ?, preferences = ? WHERE user_id = ?");
        $stmt->bind_param("ssssssi", $full_name, $phone, $date_of_birth, $emergency_contact, $emergency_phone, $preferences, $user_id);
    } else {
        // Create new profile
        $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, full_name, phone, date_of_birth, emergency_contact, emergency_phone, preferences) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $user_id, $full_name, $phone, $date_of_birth, $emergency_contact, $emergency_phone, $preferences);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        redirect('dashboard.php');
    } else {
        $_SESSION['error'] = "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Mindful Guidance</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .dashboard-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
            margin-top: 80px;
        }
        
        .dashboard-sidebar {
            background-color: var(--secondary-color);
            color: white;
            padding: 2rem 1rem;
        }
        
        .dashboard-sidebar h3 {
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 1rem;
        }
        
        .sidebar-menu a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 0.8rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .dashboard-content {
            padding: 2rem;
            background-color: #f8f9fa;
        }
        
        .dashboard-section {
            background-color: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
        }
        
        .appointment-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .appointment-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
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
        
        .profile-form .form-group {
            margin-bottom: 1.5rem;
        }
        
        .profile-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .profile-form input, .profile-form textarea, .profile-form select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .profile-form textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--box-shadow);
        }
        
        .stat-card i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }
        
        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .resource-card {
            background-color: var(--light-color);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .resource-card h3 {
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .dashboard-sidebar {
                order: 2;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <h1><a href="index.php">Mindful<span>Guidance</span></a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="resources.php">Resources</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="logout.php">Logout (<?= htmlspecialchars($username) ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar">
            <h3>User Dashboard</h3>
            <ul class="sidebar-menu">
                <li><a href="#overview" class="active">Overview</a></li>
                <li><a href="#appointments">My Appointments</a></li>
                <li><a href="#profile">My Profile</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="appointment.php">Book Appointment</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-content">
            <!-- Overview Section -->
            <section id="overview" class="dashboard-section">
                <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
                <p>Here's an overview of your account and upcoming appointments.</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-calendar-check"></i>
                        <h3><?= count($user_appointments) ?></h3>
                        <p>Total Appointments</p>
                    </div>
                    
                    <div class="stat-card">
                        <i class="fas fa-clock"></i>
                        <h3><?= count(array_filter($user_appointments, function($a) { return $a['status'] == 'pending'; })) ?></h3>
                        <p>Pending Appointments</p>
                    </div>
                    
                    <div class="stat-card">
                        <i class="fas fa-check-circle"></i>
                        <h3><?= count(array_filter($user_appointments, function($a) { return $a['status'] == 'confirmed'; })) ?></h3>
                        <p>Confirmed Appointments</p>
                    </div>
                </div>
                
                <h3>Upcoming Appointments</h3>
                <?php 
                $upcoming_appointments = array_filter($user_appointments, function($a) { 
                    return strtotime($a['date']) >= strtotime('today') && $a['status'] != 'cancelled'; 
                });
                usort($upcoming_appointments, function($a, $b) {
                    return strtotime($a['date'] . ' ' . $a['time']) - strtotime($b['date'] . ' ' . $b['time']);
                });
                $upcoming_appointments = array_slice($upcoming_appointments, 0, 3);
                ?>
                
                <?php if (count($upcoming_appointments) > 0): ?>
                    <?php foreach ($upcoming_appointments as $appointment): ?>
                        <div class="appointment-card">
                            <h4><?= htmlspecialchars($appointment['service']) ?></h4>
                            <p><strong>Date:</strong> <?= date('F j, Y', strtotime($appointment['date'])) ?></p>
                            <p><strong>Time:</strong> <?= date('g:i a', strtotime($appointment['time'])) ?></p>
                            <p><strong>Status:</strong> <span class="appointment-status status-<?= $appointment['status'] ?>"><?= ucfirst($appointment['status']) ?></span></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>You don't have any upcoming appointments. <a href="appointment.php">Schedule one now</a>.</p>
                <?php endif; ?>
            </section>

            <!-- Appointments Section -->
            <section id="appointments" class="dashboard-section" style="display: none;">
                <h2>My Appointments</h2>
                
                <?php if (count($user_appointments) > 0): ?>
                    <?php foreach ($user_appointments as $appointment): ?>
                        <div class="appointment-card">
                            <h4><?= htmlspecialchars($appointment['service']) ?></h4>
                            <p><strong>Date:</strong> <?= date('F j, Y', strtotime($appointment['date'])) ?></p>
                            <p><strong>Time:</strong> <?= date('g:i a', strtotime($appointment['time'])) ?></p>
                            <p><strong>Status:</strong> <span class="appointment-status status-<?= $appointment['status'] ?>"><?= ucfirst($appointment['status']) ?></span></p>
                            <?php if (!empty($appointment['message'])): ?>
                                <p><strong>Notes:</strong> <?= htmlspecialchars($appointment['message']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>You haven't scheduled any appointments yet. <a href="appointment.php">Schedule your first appointment</a>.</p>
                <?php endif; ?>
            </section>

            <!-- Profile Section -->
            <section id="profile" class="dashboard-section" style="display: none;">
                <h2>My Profile</h2>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error"><?= $_SESSION['error'] ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <form class="profile-form" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?= htmlspecialchars($username) ?>" disabled>
                        <small>Username cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?= htmlspecialchars($user_profile['email'] ?? '') ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user_profile['full_name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user_profile['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" value="<?= htmlspecialchars($user_profile['date_of_birth'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="emergency_contact">Emergency Contact Name</label>
                        <input type="text" id="emergency_contact" name="emergency_contact" value="<?= htmlspecialchars($user_profile['emergency_contact'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="emergency_phone">Emergency Contact Phone</label>
                        <input type="tel" id="emergency_phone" name="emergency_phone" value="<?= htmlspecialchars($user_profile['emergency_phone'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="preferences">Preferences or Notes</label>
                        <textarea id="preferences" name="preferences"><?= htmlspecialchars($user_profile['preferences'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn">Update Profile</button>
                </form>
            </section>

            <!-- Resources Section -->
            <section id="resources" class="dashboard-section" style="display: none;">
                <h2>Helpful Resources</h2>
                <p>Here are some resources that might be helpful for you:</p>
                
                <div class="resources-grid">
                    <div class="resource-card">
                        <h3><i class="fas fa-book"></i> Self-Help Articles</h3>
                        <p>Access our library of articles on mental health and wellness.</p>
                        <a href="resources.php#articles" class="btn btn-outline">View Articles</a>
                    </div>
                    
                    <div class="resource-card">
                        <h3><i class="fas fa-headphones"></i> Relaxation Tools</h3>
                        <p>Guided meditations and relaxation exercises.</p>
                        <a href="resources.php#media" class="btn btn-outline">Access Tools</a>
                    </div>
                    
                    <div class="resource-card">
                        <h3><i class="fas fa-file-pdf"></i> Worksheets</h3>
                        <p>Download helpful worksheets and exercises.</p>
                        <a href="resources.php#tools" class="btn btn-outline">Download Worksheets</a>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Simple tab navigation
        document.addEventListener('DOMContentLoaded', function() {
            const menuLinks = document.querySelectorAll('.sidebar-menu a');
            const sections = document.querySelectorAll('.dashboard-section');
            
            menuLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    menuLinks.forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all sections
                    sections.forEach(section => section.style.display = 'none');
                    
                    // Show the target section
                    const targetId = this.getAttribute('href').substring(1);
                    document.getElementById(targetId).style.display = 'block';
                });
            });
            
            // Show the first section by default
            if (sections.length > 0) {
                sections[0].style.display = 'block';
            }
        });
    </script>
</body>
</html>