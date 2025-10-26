<?php
session_start();
require_once 'config.php';

$pageTitle = "Home - Menz Saloon Barbershop";
$cssFile = "home_style.css";
$jsFile = "home_script.js";

// Check if user is logged in (supports both session variable formats)
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);
$customerName = $isLoggedIn ? ($_SESSION['customer_name'] ?? $_SESSION['name'] ?? '') : '';

// Get customer ID for queries
$customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'] ?? null;

// If logged in, fetch upcoming appointments
$upcomingAppointments = [];
if ($isLoggedIn && $customerId) {
    $upcomingAppointments = $appointmentsCollection->find([
        'customer_id' => $customerId,
        'appointment_date' => ['$gte' => new MongoDB\BSON\UTCDateTime()],
        'status' => ['$ne' => 'cancelled']
    ])->toArray();
}

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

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
                <a href="book_appointment.php" class="action-card primary">
                    <div class="action-icon">📅</div>
                    <h3>Book Appointment</h3>
                    <p>Schedule your next visit</p>
                </a>
                
                <a href="my_appointments.php" class="action-card">
                    <div class="action-icon">📋</div>
                    <h3>My Appointments</h3>
                    <p>View booking history</p>
                </a>
                
                <a href="my_profile.php" class="action-card">
                    <div class="action-icon">👤</div>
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
                        <h4><?php echo htmlspecialchars($appointment['service']); ?></h4>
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
    <!-- GUEST USER VIEW (Original Hero) -->
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-subtitle">WE KNOW WHAT HAIRCUT SUITS YOU</p>
            <h1 class="hero-title">
                MAKING YOUR LOOK<br>
                <span class="hero-highlight">AWESOME & MANLY</span>
            </h1>
            <a href="login.php" class="btn-primary">BOOK NOW</a>
        </div>

        <div class="hero-arrows">
            <span class="arrow-left">‹</span>
            <span class="arrow-right">›</span>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="feature-box">
                <div class="feature-icon">✂️</div>
                <h3>Professional Barbers</h3>
                <p>Experienced and skilled barbers ready to serve you</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">⭐</div>
                <h3>Quality Service</h3>
                <p>Top-notch grooming experience guaranteed</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">🏠</div>
                <h3>Home Service Available</h3>
                <p>Enjoy professional grooming at your convenience</p>
            </div>
        </div>
    </section>

<?php endif; ?>

<!-- COMMON SECTIONS (Both Guest & Logged In) -->

<!-- Service Preview Section -->
<section class="services-preview">
    <div class="container">
        <div class="section-header">
            <h2>Our Featured Services</h2>
            <p>Explore our most popular grooming services</p>
        </div>

        <div class="services-preview-grid">
            <!-- Service 1 -->
            <div class="service-preview-card">
                <div class="service-preview-icon">✂️</div>
                <h3>Classic Haircut</h3>
                <p>Professional haircut with styling consultation</p>
                <div class="service-price">₱200</div>
                <a href="services.php" class="btn-outline">View Details</a>
            </div>

            <!-- Service 2 -->
            <div class="service-preview-card">
                <div class="service-preview-icon">💈</div>
                <h3>Beard Trim & Styling</h3>
                <p>Expert beard grooming and shaping</p>
                <div class="service-price">₱100</div>
                <a href="services.php" class="btn-outline">View Details</a>
            </div>

            <!-- Service 3 -->
            <div class="service-preview-card featured">
                <div class="featured-badge">⭐ POPULAR</div>
                <div class="service-preview-icon">⭐</div>
                <h3>Premium Package</h3>
                <p>Haircut + Shave + Beard Trim combo</p>
                <div class="service-price">₱400</div>
                <a href="services.php" class="btn-outline">View Details</a>
            </div>
        </div>

        <div class="view-all-services">
            <a href="services.php" class="btn-primary">View All Services</a>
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
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                </div>
                <p class="testimonial-text">"Best barbershop in town! The barbers are very skilled and professional. I always leave satisfied with my haircut."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">JD</div>
                    <div class="author-info">
                        <h4>Juan Dela Cruz</h4>
                        <p>Regular Customer</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <div class="rating">
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                </div>
                <p class="testimonial-text">"Love their home service! Very convenient and the quality is just as good as in-shop. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">MS</div>
                    <div class="author-info">
                        <h4>Mark Santos</h4>
                        <p>Home Service Client</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <div class="rating">
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                </div>
                <p class="testimonial-text">"Professional service at affordable prices. The barbers really know their craft. Been coming here for 2 years now!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">PR</div>
                    <div class="author-info">
                        <h4>Pedro Reyes</h4>
                        <p>Loyal Customer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'assets/includes/footer.php'; ?>