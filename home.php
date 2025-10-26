<?php
session_start();
require_once 'config.php';

$pageTitle = "Home - Menz Saloon Barbershop";
$cssFile = "home_style.css";

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']);
$customerName = $isLoggedIn ? $_SESSION['customer_name'] : '';

// If logged in, fetch upcoming appointments
$upcomingAppointments = [];
if ($isLoggedIn) {
    try {
        $upcomingAppointments = $appointmentsCollection->find([
            'customer_id' => $_SESSION['customer_id'],
            'appointment_date' => ['$gte' => new MongoDB\BSON\UTCDateTime()],
            'status' => ['$ne' => 'cancelled']
        ])->toArray();
    } catch (Exception $e) {
        $upcomingAppointments = [];
    }
}

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<style>
/* Override any center alignment from other CSS files */
.hero {
    text-align: left !important;
    justify-content: flex-start !important;
}
.hero-content,
.hero-subtitle,
.hero-title {
    text-align: left !important;
}
</style>

<?php if ($isLoggedIn): ?>
    <!-- LOGGED IN USER VIEW -->
    
    <!-- Welcome Banner -->
    <section class="welcome-banner">
        <div class="container">
            <div class="welcome-content">
                <h1>Welcome back, <span class="customer-name"><?php echo htmlspecialchars($customerName); ?>!</span></h1>
                <p class="welcome-subtitle">Ready for your next grooming session?</p>
            </div>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="quick-actions">
        <div class="container">
            <div class="actions-grid">
                <a href="services.php" class="action-card primary">
                    <div class="action-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <h3>Book Appointment</h3>
                    <p>Schedule your next visit</p>
                </a>
                
                <a href="my_appointments.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>My Appointments</h3>
                    <p>View booking history</p>
                </a>
                
                <a href="profile.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3>My Profile</h3>
                    <p>Update your info</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Upcoming Appointments -->
    <?php if (count($upcomingAppointments) > 0): ?>
    <section class="upcoming-appointments">
        <div class="container">
            <h2>Your Upcoming Appointments</h2>
            <div class="appointments-list">
                <?php foreach ($upcomingAppointments as $appointment): ?>
                <div class="appointment-card">
                    <div class="appointment-date">
                        <span class="day"><?php echo date('d', $appointment['appointment_date']->toDateTime()->getTimestamp()); ?></span>
                        <span class="month"><?php echo date('M', $appointment['appointment_date']->toDateTime()->getTimestamp()); ?></span>
                    </div>
                    <div class="appointment-info">
                        <h4><?php echo htmlspecialchars($appointment['service_name']); ?></h4>
                        <p><strong>Barber:</strong> <?php echo htmlspecialchars($appointment['barber']); ?></p>
                        <p><strong>Time:</strong> <?php echo date('h:i A', $appointment['appointment_date']->toDateTime()->getTimestamp()); ?></p>
                        <span class="status-badge"><?php echo ucfirst($appointment['status']); ?></span>
                    </div>
                    <div class="appointment-actions">
                        <a href="view_appointment.php?id=<?php echo $appointment['_id']; ?>" class="btn-view">View</a>
                        <a href="cancel_appointment.php?id=<?php echo $appointment['_id']; ?>" class="btn-cancel">Cancel</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

<?php else: ?>
    <!-- GUEST USER VIEW -->
    
    <!-- Hero Section -->
    <section class="hero" style="display: flex; justify-content: flex-start; align-items: center; text-align: left;">
        <div class="hero-overlay"></div>
        <div class="hero-content" style="margin-left: 10%; text-align: left; max-width: 700px;">
            <p class="hero-subtitle" style="text-align: left;">WE KNOW WHAT HAIRCUT SUITS YOU</p>
            <h1 class="hero-title" style="text-align: left;">
                MAKING YOUR LOOK<br>
                <span class="hero-highlight">AWESOME & MANLY</span>
            </h1>
            <a href="login.php" class="btn-primary" style="border-radius: 0;">BOOK NOW</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-cut"></i>
                </div>
                <h3>Professional Barbers</h3>
                <p>Experienced and skilled barbers ready to serve you</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Quality Service</h3>
                <p>Top-notch grooming experience guaranteed</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>Home Service Available</h3>
                <p>Enjoy professional grooming at your convenience</p>
            </div>
        </div>
    </section>

<?php endif; ?>

<!-- COMMON SECTIONS (Both Guest & Logged In) -->

<!-- Service Categories Section -->
<section class="services-preview">
    <div class="container">
        <div class="section-header">
            <h2>Service Categories</h2>
            <p>Choose your grooming style</p>
        </div>

        <div class="services-preview-grid">
            <!-- Category 1: Haircuts -->
            <div class="service-preview-card">
                <div class="service-preview-icon">
                    <i class="fas fa-cut"></i>
                </div>
                <h3>Haircuts</h3>
                <ul class="service-list">
                    <li>Taper Fade</li>
                    <li>Mullet Cut</li>
                    <li>Undercut</li>
                    <li>Buzz Cut</li>
                </ul>
                <div class="service-price">₱150 - ₱300</div>
                <a href="services.php" class="btn-outline">See Options</a>
            </div>

            <!-- Category 2: Hair Color -->
            <div class="service-preview-card">
                <div class="service-preview-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>Hair Coloring</h3>
                <ul class="service-list">
                    <li>Full Color</li>
                    <li>Highlights</li>
                    <li>Balayage</li>
                    <li>Bleaching</li>
                </ul>
                <div class="service-price">₱500 - ₱2000</div>
                <a href="services.php" class="btn-outline">See Options</a>
            </div>

            <!-- Category 3: Grooming -->
            <div class="service-preview-card featured">
                <div class="featured-badge">PREMIUM</div>
                <div class="service-preview-icon">
                    <i class="fas fa-scissors"></i>
                </div>
                <h3>Premium Grooming</h3>
                <ul class="service-list">
                    <li>Hot Towel Shave</li>
                    <li>Beard Styling</li>
                    <li>Facial Massage</li>
                    <li>Hair Treatment</li>
                </ul>
                <div class="service-price">₱200 - ₱600</div>
                <a href="services.php" class="btn-outline">See Options</a>
            </div>
        </div>

        <div class="view-all-services">
            <a href="services.php" class="btn-primary">View Full Menu</a>
        </div>
    </div>
</section>

<!-- About Summary Section -->
<section class="about-summary">
    <div class="container">
        <div class="about-summary-wrapper">
            <!-- Left Side: Text Content -->
            <div class="about-summary-text">
                <h2 class="about-summary-title">About Us</h2>
                <p class="about-summary-description">
                    ....
                </p>
                <p class="about-summary-description">
                    ....
                <p class="about-summary-description">
                    ....
                </p>
                <a href="about.php" class="btn-learn-more-summary">Learn More</a>
            </div>

            <!-- Right Side: Images with Badges -->
            <div class="about-summary-images">
                <div class="about-img-wrapper img-top">
                    <img src="assets/image/about-one.jpg" alt="Expert Barbers">
                </div>
                <div class="img-badge badge-top">
                    <i class="fas fa-star"></i>
                    <span>Experience and Refreshment</span>
                </div>
                
                <div class="about-img-wrapper img-bottom">
                    <img src="assets/image/about-two.jpg" alt="Over 1000 Clients">
                </div>
                <div class="img-badge badge-bottom">
                    <i class="fas fa-clock"></i>
                    <span>Over 1000+ Clients</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>What Our Clients Say</h2>
            <p>Real feedback from satisfied customers</p>
        </div>

        <div class="testimonials-grid">
            <!-- Testimonial 1 -->
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"Best barbershop in town! The barbers are very skilled and professional. I always leave satisfied with my haircut."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">VA</div>
                    <div class="author-info">
                        <h4>Vivien Agustin</h4>
                        <p>Regular Customer</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"Love their home service! Very convenient and the quality is just as good as in-shop. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">JE</div>
                    <div class="author-info">
                        <h4>Jam Estrella</h4>
                        <p>Home Service Client</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"Professional service at affordable prices. The barbers really know their craft. Been coming here for 2 years now!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">EE</div>
                    <div class="author-info">
                        <h4>Erwin Edualino</h4>
                        <p>Loyal Customer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'assets/includes/footer.php'; ?>