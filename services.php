<?php
session_start();
require_once 'config.php';

$pageTitle = "Our Services - Menz Saloon";
$cssFile = "services_style.css";

// Get services from database
$services = $servicesCollection->find()->toArray();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);

// Get customer details for logged in users
$customerName = $isLoggedIn ? ($_SESSION['customer_name'] ?? $_SESSION['name']) : '';
$customerEmail = $isLoggedIn ? ($_SESSION['customer_email'] ?? $_SESSION['email']) : '';

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<!-- Services Hero -->
<section class="services-hero">
    <h1>Our Services</h1>
    <p>Professional grooming services tailored for you</p>
</section>

<!-- Services Grid -->
<section class="services-section">
    <div class="services-grid">
        
        <?php
        // Default services to display if database is empty
        $sampleServices = [
            ['name' => 'Classic Haircut', 'price' => 200, 'description' => 'Professional haircut with styling consultation', 'image' => 'service-haircut.jpg', 'brand' => 'CLASSIC'],
            ['name' => 'Burst Fade', 'price' => 250, 'description' => 'Modern burst fade haircut with precision tapering', 'image' => 'service-fade.jpg', 'brand' => 'TRENDING'],
            ['name' => 'Beard Trim & Styling', 'price' => 100, 'description' => 'Expert beard grooming and shaping', 'image' => 'service-beard.jpg', 'brand' => 'GROOMING'],
            ['name' => 'Traditional Hot Shave', 'price' => 150, 'description' => 'Luxurious hot towel shave experience', 'image' => 'service-shave.jpg', 'brand' => 'PREMIUM'],
            ['name' => 'Hair Coloring', 'price' => 500, 'description' => 'Professional hair coloring service', 'image' => 'service-coloring.jpg', 'brand' => 'STYLING'],
            ['name' => 'Premium Package', 'price' => 400, 'description' => 'Haircut + Hot Shave + Beard Trim combo', 'image' => 'service-package.jpg', 'brand' => 'BEST VALUE']
        ];
        
        $displayServices = empty($services) ? $sampleServices : $services;
        
        foreach ($displayServices as $service):
            $serviceName = htmlspecialchars($service['name']);
            $servicePrice = isset($service['price']) ? $service['price'] : 0;
            $serviceDescription = htmlspecialchars($service['description'] ?? '');
            $serviceImage = $service['image'] ?? 'default-service.jpg';
            $serviceBrand = $service['brand'] ?? 'SERVICE';
        ?>
        
        <div class="card">
            <div class="image-container">
                <img src="assets/image/<?php echo $serviceImage; ?>" alt="<?php echo $serviceName; ?>">
                <div class="price">₱<?php echo number_format($servicePrice, 0); ?></div>
            </div>
            
            <div class="content">
                <div class="brand"><?php echo strtoupper($serviceBrand); ?></div>
                <div class="product-name"><?php echo $serviceName; ?></div>
                <div class="description"><?php echo $serviceDescription; ?></div>
                
                <div class="time-slots">
                    <div class="label">Available Time Slots</div>
                    <div class="slots">
                        <span class="slot">9:00 AM</span>
                        <span class="slot">11:00 AM</span>
                        <span class="slot">1:00 PM</span>
                        <span class="slot">3:00 PM</span>
                        <span class="slot">5:00 PM</span>
                    </div>
                </div>
                
                <div class="rating">
                    <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" fill="#ffc107">
                        <path d="M394 480a16 16 0 01-9.39-3L256 383.76 127.39 477a16 16 0 01-24.55-18.08L153 310.35 23 221.2a16 16 0 019-29.2h160.38l48.4-148.95a16 16 0 0130.44 0l48.4 149H480a16 16 0 019.05 29.2L359 310.35l50.13 148.53A16 16 0 01394 480z"></path>
                    </svg>
                    4.8 (<?php echo rand(500, 3000); ?> reviews)
                </div>
            </div>
            
            <div class="button-container">
                <?php if ($isLoggedIn): ?>
                    <button class="button book-button" 
                            onclick="openBookingModal('<?php echo addslashes($serviceName); ?>', <?php echo $servicePrice; ?>, '<?php echo addslashes($serviceDescription); ?>')">
                        Book Now
                    </button>
                <?php else: ?>
                    <a href="login.php" class="button book-button">Book Now</a>
                <?php endif; ?>
            </div>
        </div>
        
        <?php endforeach; ?>
        
    </div>
</section>

<!-- Booking Modal -->
<?php if ($isLoggedIn): ?>
<div class="booking-modal" id="bookingModal" onclick="closeModalOnOutside(event)">
    <div class="modal-content">
        <!-- Modal Header -->
        <div class="close-modal">
            <h3>Book Appointment</h3>
            <button onclick="closeBookingModal()">&times;</button>
        </div>
        
        <div class="modal-header">
            <h2 id="modalServiceName">Service Name</h2>
            <div class="service-info">
                <span class="service-name" id="modalServiceDesc">Description</span>
                <span class="service-price" id="modalServicePrice">₱0</span>
            </div>
        </div>
        
        <!-- Booking Form -->
        <div class="modal-body">
            <form id="bookingForm" method="POST" action="book_appointment_handler.php">
                <input type="hidden" name="service_name" id="hiddenServiceName">
                <input type="hidden" name="service_price" id="hiddenServicePrice">
                <input type="hidden" name="latitude" id="hiddenLatitude">
                <input type="hidden" name="longitude" id="hiddenLongitude">
                <input type="hidden" name="appointment_time" id="hiddenTime">
                
                <!-- Customer Information -->
                <div class="form-section">
                    <h3>Your Information</h3>
                    
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="customer_name" value="<?php echo htmlspecialchars($customerName); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="customer_email" value="<?php echo htmlspecialchars($customerEmail); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="customer_phone" placeholder="+63 912 345 6789" required>
                    </div>
                </div>
                
                <!-- Appointment Date -->
                <div class="form-section">
                    <h3>Choose Date</h3>
                    
                    <div class="form-group">
                        <label>Appointment Date *</label>
                        <input type="date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                
                <!-- Time Selection -->
                <div class="form-section">
                    <h3>Choose Time</h3>
                    
                    <div class="time-slots-grid">
                        <?php
                        $timeSlots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
                        foreach ($timeSlots as $time):
                            $displayTime = date('h:i A', strtotime($time));
                        ?>
                        <label class="time-slot-btn">
                            <input type="radio" name="time_slot" value="<?php echo $time; ?>" onclick="selectTime('<?php echo $time; ?>', this)">
                            <?php echo $displayTime; ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Barber Selection -->
                <div class="form-section">
                    <h3>Preferred Barber (Optional)</h3>
                    
                    <div class="form-group">
                        <select name="barber">
                            <option value="">Any Available Barber</option>
                            <option value="Juan Dela Cruz">Juan Dela Cruz</option>
                            <option value="Mark Santos">Mark Santos</option>
                            <option value="Pedro Reyes">Pedro Reyes</option>
                            <option value="Rico Garcia">Rico Garcia</option>
                        </select>
                    </div>
                </div>
                
                <!-- Location Options -->
                <div class="form-section">
                    <h3>Service Location</h3>
                    
                    <div class="location-options">
                        <label class="location-card">
                            <input type="radio" name="location_type" value="in-shop" id="inShop" checked onchange="toggleLocationSection()">
                            <div class="location-icon">🏪</div>
                            <div class="location-content">
                                <h4>In-Shop</h4>
                                <p>Visit our barbershop</p>
                            </div>
                        </label>
                        
                        <label class="location-card">
                            <input type="radio" name="location_type" value="home-service" id="homeService" onchange="toggleLocationSection()">
                            <div class="location-icon">🏠</div>
                            <div class="location-content">
                                <h4>Home Service</h4>
                                <p>We come to you (+₱100)</p>
                            </div>
                        </label>
                    </div>
                    
                    <!-- Home Service Section (hidden by default) -->
                    <div id="homeServiceSection" style="display: none;">
                        <button type="button" class="btn-get-location" onclick="getLocation()" id="locationBtn">
                            Use My Current Location
                        </button>
                        
                        <!-- Location detection status -->
                        <div id="locationStatus" style="margin-top: 15px; padding: 12px; border-radius: 8px; display: none;"></div>
                        
                        <!-- Map preview after location detected -->
                        <div id="mapPreview" style="display: none; margin-top: 15px;">
                            <iframe id="googleMap" width="100%" height="250" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                        
                        <div class="form-group" style="margin-top: 15px;">
                            <label>Complete Home Address *</label>
                            <textarea name="home_address" id="homeAddress" rows="3" placeholder="Enter your complete address (Street, Barangay, City)"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Notes -->
                <div class="form-section">
                    <h3>Additional Notes (Optional)</h3>
                    
                    <div class="form-group">
                        <textarea name="notes" rows="3" placeholder="Any special requests or notes..."></textarea>
                    </div>
                </div>
                
            </form>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer">
            <div class="modal-actions">
                <button type="submit" form="bookingForm" class="btn-submit" id="submitBtn">
                    Confirm Booking
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Open booking modal with service details
function openBookingModal(serviceName, servicePrice, serviceDesc) {
    document.getElementById('modalServiceName').textContent = serviceName;
    document.getElementById('modalServiceDesc').textContent = serviceDesc;
    document.getElementById('modalServicePrice').textContent = '₱' + servicePrice;
    document.getElementById('hiddenServiceName').value = serviceName;
    document.getElementById('hiddenServicePrice').value = servicePrice;
    document.getElementById('bookingModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Close modal and reset form
function closeBookingModal() {
    document.getElementById('bookingModal').classList.remove('show');
    document.body.style.overflow = 'auto';
    document.getElementById('bookingForm').reset();
    resetTimeSlots();
    resetLocation();
}

// Close modal when clicking outside
function closeModalOnOutside(event) {
    if (event.target.id === 'bookingModal') {
        closeBookingModal();
    }
}

// Handle time slot selection
function selectTime(time, element) {
    // Remove selected class from all slots
    document.querySelectorAll('.time-slot-btn').forEach(btn => {
        btn.classList.remove('selected');
    });
    // Add selected class to clicked slot
    element.closest('.time-slot-btn').classList.add('selected');
    document.getElementById('hiddenTime').value = time;
}

// Reset time slot selection
function resetTimeSlots() {
    document.querySelectorAll('.time-slot-btn').forEach(btn => {
        btn.classList.remove('selected');
    });
    document.getElementById('hiddenTime').value = '';
}

// Show/hide home service section
function toggleLocationSection() {
    const homeService = document.getElementById('homeService').checked;
    const section = document.getElementById('homeServiceSection');
    const address = document.getElementById('homeAddress');
    
    if (homeService) {
        section.style.display = 'block';
        address.required = true;
    } else {
        section.style.display = 'none';
        address.required = false;
        resetLocation();
    }
}

// Get user's current location using geolocation API
function getLocation() {
    const btn = document.getElementById('locationBtn');
    const statusDiv = document.getElementById('locationStatus');
    const mapPreview = document.getElementById('mapPreview');
    
    // Check if browser supports geolocation
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }
    
    // Show loading state
    btn.disabled = true;
    btn.textContent = 'Getting location...';
    statusDiv.style.display = 'block';
    statusDiv.innerHTML = '<p style="color: #ffc107; background: rgba(255, 193, 7, 0.2); padding: 10px; border-radius: 8px; border: 1px solid #ffc107; font-size: 0.9rem; margin: 0;">Searching for your location...</p>';
    
    // Request user location
    navigator.geolocation.getCurrentPosition(
        function(position) {
            // Success callback
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            // Store coordinates in hidden fields
            document.getElementById('hiddenLatitude').value = lat;
            document.getElementById('hiddenLongitude').value = lng;
            
            // Display success message
            statusDiv.innerHTML = `
                <div style="color: #4caf50; background: rgba(76, 175, 80, 0.2); padding: 15px; border-radius: 8px; border: 1px solid #4caf50;">
                    <strong>Location Detected Successfully!</strong><br>
                    <small style="color: #ddd;">Latitude: ${lat.toFixed(6)}</small><br>
                    <small style="color: #ddd;">Longitude: ${lng.toFixed(6)}</small><br>
                    <a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank" style="color: #4caf50; text-decoration: underline;">View on Google Maps</a>
                </div>
            `;
            
            // Show map preview
            mapPreview.style.display = 'block';
            document.getElementById('googleMap').src = `https://www.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
            
            // Update button state
            btn.disabled = false;
            btn.textContent = 'Location Detected!';
            btn.style.background = 'rgba(76, 175, 80, 0.3)';
            btn.style.borderColor = '#4caf50';
            btn.style.color = '#4caf50';
            
            // Pre-fill address field with GPS coordinates
            const addressField = document.getElementById('homeAddress');
            if (!addressField.value.trim()) {
                addressField.value = `GPS Location: ${lat.toFixed(6)}, ${lng.toFixed(6)}\n\nPlease add your complete address:\n(Street, Barangay, City, Province)`;
            }
        },
        function(error) {
            // Error callback
            let errorMsg = '';
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg = 'You denied location access. Please allow location permission in your browser settings.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg = 'Location information is unavailable. Please check your device settings.';
                    break;
                case error.TIMEOUT:
                    errorMsg = 'Location request timed out. Please try again.';
                    break;
                default:
                    errorMsg = 'An unknown error occurred.';
                    break;
            }
            
            statusDiv.innerHTML = `<p style="color: #f44336; background: rgba(244, 67, 54, 0.2); padding: 10px; border-radius: 8px; border: 1px solid #f44336; font-size: 0.9rem; margin: 0;">${errorMsg}</p>`;
            
            // Reset button state
            btn.disabled = false;
            btn.textContent = 'Use My Current Location';
            btn.style.background = 'rgba(255, 107, 0, 0.2)';
            btn.style.borderColor = '#ff6b00';
            btn.style.color = '#ff6b00';
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}

// Reset location fields and UI
function resetLocation() {
    document.getElementById('hiddenLatitude').value = '';
    document.getElementById('hiddenLongitude').value = '';
    document.getElementById('homeAddress').value = '';
    
    const statusDiv = document.getElementById('locationStatus');
    const mapPreview = document.getElementById('mapPreview');
    statusDiv.style.display = 'none';
    statusDiv.innerHTML = '';
    mapPreview.style.display = 'none';
    
    const btn = document.getElementById('locationBtn');
    btn.disabled = false;
    btn.textContent = 'Use My Current Location';
    btn.style.background = 'rgba(255, 107, 0, 0.2)';
    btn.style.borderColor = '#ff6b00';
    btn.style.color = '#ff6b00';
}

// Allow closing modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeBookingModal();
    }
});
</script>

<?php
include 'assets/includes/footer.php';
?>