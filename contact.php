<?php
$pageTitle = "Contact Us - BARBERSOP";
$cssFile = "contact_style.css";
include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<!-- Contact Hero -->
<section class="contact-hero">
    <div class="container">
        <h1>Get In Touch</h1>
        <p>We'd love to hear from you. Send us a message!</p>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            
            <!-- Contact Information -->
            <div class="contact-info-section">
                <h2>Contact Information</h2>
                <p class="contact-subtitle">Feel free to reach out to us through any of these channels</p>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-details">
                        <h3>Phone Number</h3>
                        <p>+1334-4879-9015</p>
                        <small>Available Mon-Sat, 9AM-8PM</small>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-details">
                        <h3>Email Address</h3>
                        <p>info@menzsaloon.com</p>
                        <small>We'll respond within 24 hours</small>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-details">
                        <h3>Location</h3>
                        <p>123 Main Street, City</p>
                        <small>Near City Hall</small>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-details">
                        <h3>Business Hours</h3>
                        <p><strong>Monday - Saturday:</strong> 9:00 AM - 8:00 PM</p>
                        <p><strong>Sunday:</strong> Closed</p>
                    </div>
                </div>

                <div class="social-links">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-section">
                <h2>Send Us a Message</h2>
                <p class="form-subtitle">Have questions? Fill out the form below and we'll get back to you soon.</p>

                <form class="contact-form" action="contact_handler.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="juan@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="+63 912 345 6789">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="booking">Booking Question</option>
                            <option value="service">Service Information</option>
                            <option value="feedback">Feedback</option>
                            <option value="complaint">Complaint</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" placeholder="Type your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'assets/includes/footer.php'; ?>