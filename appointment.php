<?php
require_once 'config.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prepare appointment data
    $appointmentData = $_POST;
    
    // Add user_id if logged in
    if (isLoggedIn()) {
        $appointmentData['user_id'] = $_SESSION['user_id'];
    }
    
    if (addAppointment($appointmentData)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule an Appointment - Mindful Guidance</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header/Navigation -->
    <header>
        <div class="container">
            <div class="logo">
                <img src=" logo.jpg" alt="Description of the image" width="30" height="20" >
                <h1><a href="index.php">Mindful<span>Guidance and counseling</span></a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="resources.php">Resources</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="user_dashboard.php">Dashboard</a></li>
                        <li><a href="adminlogout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="admin login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Appointment Banner -->
    <section class="page-banner">
        <div class="container">
            <h2>Schedule an Appointment</h2>
            <p>Book a session with one of our professional counselors</p>
        </div>
    </section>
    
    <!-- Appointment Content -->
    <section class="appointment-content">
        <div class="container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <p>Your appointment request has been submitted successfully. We will contact you shortly to confirm.</p>
                    <?php if (isLoggedIn()): ?>
                        <p><a href="dashboard.php">View your appointments in the dashboard</a></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="appointment-grid">
                <div class="appointment-info">
                    <h3>Appointment Information</h3>
                    <p>Please fill out the form to request an appointment. We offer various counseling services to meet your needs.</p>
                    
                    <div class="info-box">
                        <i class="fas fa-clock"></i>
                        <h4>Session Duration</h4>
                        <p>Individual sessions typically last 50 minutes. Couples and family sessions may be longer.</p>
                    </div>
                    
                    <div class="info-box">
                        <i class="fas fa-calendar-alt"></i>
                        <h4>Availability</h4>
                        <p>Monday-Friday: 9am - 7pm<br>
                        Saturday: 10am - 3pm</p>
                    </div>
                    
                    <div class="info-box">
                        <i class="fas fa-money-bill-wave"></i>
                        <h4>Fees & Insurance</h4>
                        <p>We accept most major insurance plans. Self-pay rates and sliding scale options available.</p>
                    </div>
                    
                    <?php if (!isLoggedIn()): ?>
                        <div class="info-box">
                            <i class="fas fa-user-plus"></i>
                            <h4>Create an Account</h4>
                            <p>Want to manage your appointments online? <a href="register.php">Create an account</a> to view your appointment history and update your preferences.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="appointment-form">
                    <h3>Appointment Request</h3>
                    
                    <?php if (isLoggedIn()): ?>
                        <div class="user-welcome">
                            <p>You're logged in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>. 
                            This appointment will be linked to your account.</p>
                        </div>
                    <?php endif; ?>
                    
                    <form action="" method="POST">
                        <?php if (!isLoggedIn()): ?>
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        <?php else: 
                            // Pre-fill with user data if logged in
                            $user_profile = [];
                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $stmt = $conn->prepare("SELECT up.*, u.email FROM user_profiles up JOIN users u ON up.user_id = u.id WHERE up.user_id = ?");
                                $stmt->bind_param("i", $user_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $user_profile = $result->fetch_assoc();
                            }
                        ?>
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user_profile['full_name'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_profile['email'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user_profile['phone'] ?? ''); ?>" required>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="service">Service Requested *</label>
                            <select id="service" name="service" required>
                                <option value="">Select a service</option>
                                <option value="Individual Therapy">Individual Therapy</option>
                                <option value="Couples Counseling">Couples Counseling</option>
                                <option value="Family Therapy">Family Therapy</option>
                                <option value="Group Therapy">Group Therapy</option>
                                <option value="Career Counseling">Career Counseling</option>
                                <option value="Teen Counseling">Teen Counseling</option>
                                <option value="Trauma Therapy">Trauma Therapy</option>
                                <option value="Anxiety Treatment">Anxiety Treatment</option>
                                <option value="Depression Treatment">Depression Treatment</option>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date">Preferred Date *</label>
                                <input type="date" id="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="time">Preferred Time *</label>
                                <select id="time" name="time" required>
                                    <option value="">Select a time</option>
                                    <option value="09:00">9:00 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="12:00">12:00 PM</option>
                                    <option value="13:00">1:00 PM</option>
                                    <option value="14:00">2:00 PM</option>
                                    <option value="15:00">3:00 PM</option>
                                    <option value="16:00">4:00 PM</option>
                                    <option value="17:00">5:00 PM</option>
                                    <option value="18:00">6:00 PM</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="urgency">Urgency Level</label>
                            <select id="urgency" name="urgency">
                                <option value="Routine">Routine (1-2 weeks)</option>
                                <option value="Soon">Soon (3-7 days)</option>
                                <option value="Urgent">Urgent (Within 48 hours)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="preferred_therapist">Preferred Therapist (Optional)</label>
                            <input type="text" id="preferred_therapist" name="preferred_therapist" placeholder="Any specific therapist preference?">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Additional Information</label>
                            <textarea id="message" name="message" rows="4" placeholder="Please share any specific concerns, goals, or preferences for your session..."></textarea>
                        </div>
                        
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="agree_terms" name="agree_terms" required>
                            <label for="agree_terms">I understand that this is a request for an appointment and not a confirmed booking. I agree to the <a href="privacy.php" target="_blank">privacy policy</a> and <a href="terms.php" target="_blank">terms of service</a>.</label>
                        </div>
                        
                        <button type="submit" class="btn">Request Appointment</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-about">
                    <h3>Mindful Guidance</h3>
                    <p>Providing professional counseling services to help individuals, families, and groups achieve mental wellness and personal growth.</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="resources.php">Resources</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Wellness Ave, Suite 456<br>City, State 12345</p>
                    <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                    <p><i class="fas fa-envelope"></i> info@mindfulguidance.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Mindful Guidance Counseling Services. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="js/script.js"></script>
    <script>
        // Set minimum date to today
        document.getElementById('date').min = new Date().toISOString().split('T')[0];
        
        // Add time slot availability based on day of week
        document.getElementById('date').addEventListener('change', function() {
            const day = new Date(this.value).getDay(); // 0 = Sunday, 6 = Saturday
            const timeSelect = document.getElementById('time');
            
            // Clear previous options
            timeSelect.innerHTML = '<option value="">Select a time</option>';
            
            // Define available times based on day
            let times = [];
            if (day === 0) { // Sunday - closed
                times = [];
            } else if (day === 6) { // Saturday - limited hours
                times = ['10:00', '11:00', '12:00', '13:00', '14:00'];
            } else { // Weekdays - full hours
                times = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
            }
            
            // Add available times to select
            times.forEach(time => {
                const option = document.createElement('option');
                option.value = time;
                option.textContent = formatTime(time);
                timeSelect.appendChild(option);
            });
            
            function formatTime(time) {
                const [hours, minutes] = time.split(':');
                const h = parseInt(hours);
                return h > 12 ? `${h - 12}:${minutes} PM` : `${h}:${minutes} AM`;
            }
        });
    </script>
</body>
</html>