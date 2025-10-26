<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    // Save redirect location
    $_SESSION['redirect_after_login'] = 'book_appointment.php';
    header('Location: login.php?message=Please login to book an appointment');
    exit();
}

$pageTitle = "Book Appointment - Menz Saloon";
$cssFile = "booking_style.css";

// Get customer info
$customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'];
$customerName = $_SESSION['customer_name'] ?? $_SESSION['name'];
$customerEmail = $_SESSION['customer_email'] ?? $_SESSION['email'];

// Fetch available services
$services = $servicesCollection->find()->toArray();

// Check if booking_style.css exists
$cssPath = 'assets/css/booking_style.css';
$useInlineStyles = !file_exists($cssPath);

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';

// Add inline styles as fallback
if ($useInlineStyles): ?>
<style>
.booking-section {
    min-height: 100vh;
    padding: 100px 0 80px;
    background: #0a0a0a;
}

.booking-header {
    text-align: center;
    margin-bottom: 60px;
}

.booking-header h1 {
    font-size: 3rem;
    color: #ffffff;
    margin-bottom: 15px;
}

.booking-header p {
    font-size: 1.2rem;
    color: #aaa;
}

.booking-container {
    max-width: 900px;
    margin: 0 auto;
}

.booking-form {
    background: #1a1a1a;
    border-radius: 20px;
    padding: 40px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 40px;
    border-bottom: 1px solid #333;
}

.form-section h3 {
    font-size: 1.5rem;
    color: #ff6b00;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    color: #ffffff;
    font-weight: 600;
    margin-bottom: 10px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    background: #0a0a0a;
    border: 2px solid #333;
    color: #ffffff;
    border-radius: 10px;
    font-size: 1rem;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #ff6b00;
}

.form-group input[readonly] {
    background: #222;
    opacity: 0.7;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.service-card {
    position: relative;
    background: #0a0a0a;
    border: 2px solid #333;
    border-radius: 15px;
    padding: 25px;
    cursor: pointer;
    transition: all 0.3s;
}

.service-card:hover {
    border-color: #ff6b00;
    transform: translateY(-5px);
}

.service-card input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.service-card.selected {
    border-color: #ff6b00;
    background: rgba(255, 107, 0, 0.1);
}

.service-content h4 {
    color: #ffffff;
    font-size: 1.3rem;
    margin-bottom: 10px;
}

.service-content p {
    color: #aaa;
    font-size: 0.9rem;
    margin-bottom: 15px;
}

.service-price {
    display: block;
    font-size: 1.8rem;
    color: #ff6b00;
    font-weight: bold;
}

.location-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.location-card {
    background: #0a0a0a;
    border: 2px solid #333;
    border-radius: 15px;
    padding: 30px;
    cursor: pointer;
    text-align: center;
}

.location-card:hover {
    border-color: #ff6b00;
}

.location-card input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.location-card.selected {
    border-color: #ff6b00;
    background: rgba(255, 107, 0, 0.1);
}

.location-icon {
    font-size: 3rem;
    display: block;
    margin-bottom: 15px;
}

.location-content h4 {
    color: #ffffff;
    font-size: 1.2rem;
    margin-bottom: 8px;
}

.location-content p {
    color: #aaa;
}

.form-actions {
    display: flex;
    gap: 20px;
    margin-top: 40px;
}

.btn-submit,
.btn-cancel {
    flex: 1;
    padding: 15px 30px;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    border: none;
}

.btn-submit {
    background: linear-gradient(135deg, #ff6b00 0%, #ff8c00 100%);
    color: white;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #ff8c00 0%, #ffa500 100%);
}

.btn-cancel {
    background: #333;
    color: #ffffff;
}

.btn-cancel:hover {
    background: #444;
}

@media (max-width: 768px) {
    .form-row,
    .location-options {
        grid-template-columns: 1fr;
    }
    
    .service-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?php endif; ?>

<!-- Booking Section -->
<section class="booking-section">
    <div class="container">
        <div class="booking-header">
            <h1>Book Your Appointment</h1>
            <p>Choose your service and preferred time</p>
        </div>
        
        <div class="booking-container">
            <form method="POST" action="book_appointment_handler.php" class="booking-form">
                
                <!-- Customer Info (Auto-filled) -->
                <div class="form-section">
                    <h3>Your Information</h3>
                    
                    <div class="form-group">
                        <label for="customer_name">Full Name</label>
                        <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($customerName); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_email">Email</label>
                        <input type="email" id="customer_email" name="customer_email" value="<?php echo htmlspecialchars($customerEmail); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_phone">Phone Number</label>
                        <input type="tel" id="customer_phone" name="customer_phone" placeholder="+63 912 345 6789" required>
                    </div>
                </div>
                
                <!-- Service Selection -->
                <div class="form-section">
                    <h3>Select Service</h3>
                    
                    <div class="service-grid">
                        <?php if (empty($services)): ?>
                            <!-- Sample Services if DB is empty -->
                            <label class="service-card">
                                <input type="radio" name="service" value="Classic Haircut" required>
                                <div class="service-content">
                                    <h4>Classic Haircut</h4>
                                    <p>Professional haircut with styling</p>
                                    <span class="service-price">₱200</span>
                                </div>
                            </label>
                            
                            <label class="service-card">
                                <input type="radio" name="service" value="Burst Fade" required>
                                <div class="service-content">
                                    <h4>Burst Fade</h4>
                                    <p>Modern fade haircut</p>
                                    <span class="service-price">₱250</span>
                                </div>
                            </label>
                            
                            <label class="service-card">
                                <input type="radio" name="service" value="Beard Trim" required>
                                <div class="service-content">
                                    <h4>Beard Trim & Styling</h4>
                                    <p>Expert beard grooming</p>
                                    <span class="service-price">₱100</span>
                                </div>
                            </label>
                        <?php else: ?>
                            <!-- Dynamic services from database -->
                            <?php foreach ($services as $service): ?>
                            <label class="service-card">
                                <input type="radio" name="service" value="<?php echo htmlspecialchars($service['name']); ?>" required>
                                <div class="service-content">
                                    <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                                    <p><?php echo htmlspecialchars($service['description'] ?? ''); ?></p>
                                    <span class="service-price">₱<?php echo number_format($service['price'], 2); ?></span>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Date & Time Selection -->
                <div class="form-section">
                    <h3>Choose Date & Time</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Appointment Date</label>
                            <input type="date" id="appointment_date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="appointment_time">Appointment Time</label>
                            <select id="appointment_time" name="appointment_time" required>
                                <option value="">Select time</option>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="13:00">01:00 PM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                                <option value="17:00">05:00 PM</option>
                                <option value="18:00">06:00 PM</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Barber Selection -->
                <div class="form-section">
                    <h3>Preferred Barber (Optional)</h3>
                    
                    <div class="form-group">
                        <select id="barber" name="barber">
                            <option value="">Any Available Barber</option>
                            <option value="Juan Dela Cruz">Juan Dela Cruz</option>
                            <option value="Mark Santos">Mark Santos</option>
                            <option value="Pedro Reyes">Pedro Reyes</option>
                            <option value="Rico Garcia">Rico Garcia</option>
                        </select>
                    </div>
                </div>
                
                <!-- Location Type -->
                <div class="form-section">
                    <h3>Service Location</h3>
                    
                    <div class="location-options">
                        <label class="location-card">
                            <input type="radio" name="location_type" value="in-shop" checked required>
                            <div class="location-content">
                                <span class="location-icon">🏪</span>
                                <h4>In-Shop</h4>
                                <p>Visit our barbershop</p>
                            </div>
                        </label>
                        
                        <label class="location-card">
                            <input type="radio" name="location_type" value="home-service" required>
                            <div class="location-content">
                                <span class="location-icon">🏠</span>
                                <h4>Home Service</h4>
                                <p>We come to you (+₱100)</p>
                            </div>
                        </label>
                    </div>
                    
                    <div class="form-group" id="home_address_field" style="display: none;">
                        <label for="home_address">Home Address</label>
                        <textarea id="home_address" name="home_address" rows="3" placeholder="Enter your complete address"></textarea>
                    </div>
                </div>
                
                <!-- Notes -->
                <div class="form-section">
                    <h3>Additional Notes (Optional)</h3>
                    <div class="form-group">
                        <textarea id="notes" name="notes" rows="4" placeholder="Any special requests or notes..."></textarea>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Confirm Booking</button>
                    <a href="personal_home.php" class="btn-cancel">Cancel</a>
                </div>
                
            </form>
        </div>
    </div>
</section>

<script>
// Show/hide home address field
document.querySelectorAll('input[name="location_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const homeAddressField = document.getElementById('home_address_field');
        if (this.value === 'home-service') {
            homeAddressField.style.display = 'block';
            document.getElementById('home_address').required = true;
        } else {
            homeAddressField.style.display = 'none';
            document.getElementById('home_address').required = false;
        }
    });
});

// Highlight selected service
document.querySelectorAll('.service-card input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.service-card').forEach(card => {
            card.classList.remove('selected');
        });
        if (this.checked) {
            this.closest('.service-card').classList.add('selected');
        }
    });
});

// Highlight selected location
document.querySelectorAll('.location-card input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.location-card').forEach(card => {
            card.classList.remove('selected');
        });
        if (this.checked) {
            this.closest('.location-card').classList.add('selected');
        }
    });
});
</script>

<?php include 'assets/includes/footer.php'; ?>