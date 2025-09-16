<?php
require_once 'config.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (addContactMessage($_POST)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Mindful Guidance</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>



 <!-- Header/Navigation -->
 <header>
        <div class="container">
            <div class="logo">
                <h1><a href="index.html">Mindful<span>Guidance</span></a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="health.html" class="active">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="resources.php">Resources</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="appointment.PHP">appointment</a></li>
                </ul>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>
    <!-- Same header as before -->
    
    <!-- Contact Banner -->
    <section class="page-banner">
        <div class="container">
            <h2>Contact Us</h2>
            <p>Reach out to schedule an appointment or ask questions</p>
        </div>
    </section>
    
    <!-- Contact Content -->
    <section class="contact-content">
        <div class="container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <p>Thank you for your message! We will get back to you soon.</p>
                </div>
            <?php endif; ?>
            
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <p>We're here to help you take the first step toward better mental health. Contact us to schedule an appointment or learn more about our services.</p>
                    
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Address</h4>
                            <p>123 Wellness Ave, Suite 456<br>City, State 12345</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Phone</h4>
                            <p>(123) 456-7890</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>info@mindfulguidance.com</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Hours</h4>
                            <p>Monday-Friday: 9am - 7pm<br>
                            Saturday: 10am - 3pm<br>
                            Sunday: Closed</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone (optional)</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
            
            <div class="map-section">
                <h3>Our Location</h3>
                <div class="map-container">
                    <!-- Embed Google Map -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215256836334!2d-73.98784492416407!3d40.74844097138992!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1629999999999!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Same footer as before -->
    
    <script src="js/script.js"></script>
</body>
</html>