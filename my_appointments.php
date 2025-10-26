<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    header('Location: login.php');
    exit();
}

$pageTitle = "My Appointments - Menz Saloon";
$cssFile = "appointment_style.css";

// Get customer ID from session
$customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'];

// Fetch all appointments for this customer
try {
    $appointments = $appointmentsCollection->find(
        ['customer_id' => new MongoDB\BSON\ObjectId($customerId)],
        ['sort' => ['created_at' => -1]]
    )->toArray();
} catch (Exception $e) {
    $appointments = [];
    $error = "Error fetching appointments: " . $e->getMessage();
}

// Separate appointments by status
$upcomingAppointments = [];
$completedAppointments = [];
$cancelledAppointments = [];

foreach ($appointments as $appointment) {
    $status = $appointment['status'] ?? 'pending';
    if ($status === 'pending' || $status === 'confirmed') {
        $upcomingAppointments[] = $appointment;
    } elseif ($status === 'completed') {
        $completedAppointments[] = $appointment;
    } elseif ($status === 'cancelled') {
        $cancelledAppointments[] = $appointment;
    }
}

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <h1>My Appointments</h1>
    <p>Manage your booking history and upcoming appointments</p>
</section>

<!-- Appointments Section -->
<section class="appointments-section">
    <div class="container">
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Upcoming -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($upcomingAppointments); ?></h3>
                    <p>Upcoming</p>
                </div>
            </div>
            
            <!-- Completed -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($completedAppointments); ?></h3>
                    <p>Completed</p>
                </div>
            </div>
            
            <!-- Cancelled -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($cancelledAppointments); ?></h3>
                    <p>Cancelled</p>
                </div>
            </div>
            
            <!-- Book New -->
            <div class="stat-card cta">
                <a href="services.php" class="btn-book-new">
                    <span class="plus-icon">+</span>
                    <span>Book New Appointment</span>
                </a>
            </div>
        </div>
        
        <!-- Tabs Navigation -->
        <div class="tabs-nav">
            <button class="tab-btn active" onclick="openTab(event, 'upcoming')">
                Upcoming (<?php echo count($upcomingAppointments); ?>)
            </button>
            <button class="tab-btn" onclick="openTab(event, 'completed')">
                Completed (<?php echo count($completedAppointments); ?>)
            </button>
            <button class="tab-btn" onclick="openTab(event, 'cancelled')">
                Cancelled (<?php echo count($cancelledAppointments); ?>)
            </button>
        </div>
        
        <!-- Upcoming Tab -->
        <div id="upcoming" class="tab-content active">
            <?php if (empty($upcomingAppointments)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <h3>No Upcoming Appointments</h3>
                    <p>You don't have any scheduled appointments yet.</p>
                    <a href="services.php" class="btn-primary">Book an Appointment</a>
                </div>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($upcomingAppointments as $apt): ?>
                    <?php
                        $date = new DateTime($apt['appointment_date']);
                        $day = $date->format('d');
                        $month = $date->format('M');
                    ?>
                    <div class="appointment-item">
                        <!-- Date Badge -->
                        <div class="apt-date-badge">
                            <span class="day"><?php echo $day; ?></span>
                            <span class="month"><?php echo $month; ?></span>
                        </div>
                        
                        <!-- Details -->
                        <div class="apt-details">
                            <h4><?php echo htmlspecialchars($apt['service_name']); ?></h4>
                            <div class="apt-meta">
                                <span><strong>Time:</strong> <?php echo $apt['appointment_time']; ?></span>
                                <span><strong>Barber:</strong> <?php echo htmlspecialchars($apt['barber']); ?></span>
                                <span><strong>Location:</strong> <?php echo ucfirst(str_replace('-', ' ', $apt['location_type'])); ?></span>
                                <span><strong>Price:</strong> ₱<?php echo number_format($apt['total_price']); ?></span>
                            </div>
                            <span class="status-badge pending"><?php echo ucfirst($apt['status']); ?></span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="apt-actions">
                            <button class="btn-view" onclick="viewAppointment('<?php echo $apt['_id']; ?>')">View Details</button>
                            <button class="btn-cancel" onclick="cancelAppointment('<?php echo $apt['_id']; ?>')">Cancel</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Completed Tab -->
        <div id="completed" class="tab-content">
            <?php if (empty($completedAppointments)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h3>No Completed Appointments</h3>
                    <p>Your completed appointments will appear here.</p>
                </div>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($completedAppointments as $apt): ?>
                    <?php
                        $date = new DateTime($apt['appointment_date']);
                        $day = $date->format('d');
                        $month = $date->format('M');
                    ?>
                    <div class="appointment-item">
                        <div class="apt-date-badge">
                            <span class="day"><?php echo $day; ?></span>
                            <span class="month"><?php echo $month; ?></span>
                        </div>
                        
                        <div class="apt-details">
                            <h4><?php echo htmlspecialchars($apt['service_name']); ?></h4>
                            <div class="apt-meta">
                                <span><strong>Time:</strong> <?php echo $apt['appointment_time']; ?></span>
                                <span><strong>Barber:</strong> <?php echo htmlspecialchars($apt['barber']); ?></span>
                                <span><strong>Price:</strong> ₱<?php echo number_format($apt['total_price']); ?></span>
                            </div>
                            <span class="status-badge pending">Completed</span>
                        </div>
                        
                        <div class="apt-actions">
                            <button class="btn-rebook" onclick="window.location.href='services.php'">Book Again</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Cancelled Tab -->
        <div id="cancelled" class="tab-content">
            <?php if (empty($cancelledAppointments)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <h3>No Cancelled Appointments</h3>
                    <p>Your cancelled appointments will appear here.</p>
                </div>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($cancelledAppointments as $apt): ?>
                    <?php
                        $date = new DateTime($apt['appointment_date']);
                        $day = $date->format('d');
                        $month = $date->format('M');
                    ?>
                    <div class="appointment-item">
                        <div class="apt-date-badge">
                            <span class="day"><?php echo $day; ?></span>
                            <span class="month"><?php echo $month; ?></span>
                        </div>
                        
                        <div class="apt-details">
                            <h4><?php echo htmlspecialchars($apt['service_name']); ?></h4>
                            <div class="apt-meta">
                                <span><strong>Time:</strong> <?php echo $apt['appointment_time']; ?></span>
                                <span><strong>Barber:</strong> <?php echo htmlspecialchars($apt['barber']); ?></span>
                                <span><strong>Price:</strong> ₱<?php echo number_format($apt['total_price']); ?></span>
                            </div>
                            <span class="status-badge pending">Cancelled</span>
                        </div>
                        
                        <div class="apt-actions">
                            <button class="btn-rebook" onclick="window.location.href='services.php'">Book Again</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</section>

<script>
// Tab switching function
function openTab(evt, tabName) {
    // Hide all tab contents
    const tabContents = document.getElementsByClassName('tab-content');
    for (let i = 0; i < tabContents.length; i++) {
        tabContents[i].classList.remove('active');
    }
    
    // Remove active class from all buttons
    const tabButtons = document.getElementsByClassName('tab-btn');
    for (let i = 0; i < tabButtons.length; i++) {
        tabButtons[i].classList.remove('active');
    }
    
    // Show current tab and mark button as active
    document.getElementById(tabName).classList.add('active');
    evt.currentTarget.classList.add('active');
}

// View appointment details
function viewAppointment(appointmentId) {
    alert('View details for appointment: ' + appointmentId);
    // TODO: Implement modal or details page
}

// Cancel appointment with confirmation
function cancelAppointment(appointmentId) {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        // Send request to cancel
        fetch('cancel_appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ appointment_id: appointmentId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Appointment cancelled successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error cancelling appointment');
            console.error('Error:', error);
        });
    }
}
</script>
<?php
include 'assets/includes/footer.php';
?>