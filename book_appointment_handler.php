<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    $_SESSION['error'] = 'Please login to book an appointment';
    header('Location: login.php?redirect=services.php');
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: services.php');
    exit();
}

try {
    // Get customer ID from session
    $customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'];
    
    // Validate required fields
    if (empty($_POST['customer_phone']) || empty($_POST['appointment_date']) || empty($_POST['service_name'])) {
        throw new Exception('Please fill in all required fields');
    }
    
    // Combine date and time for MongoDB
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'] ?? '09:00'; // Default if not set
    $appointmentDateTime = new DateTime($appointmentDate . ' ' . $appointmentTime);
    
    // Prepare booking data
    $bookingData = [
        'customer_id' => $customerId, // Store as string (compatible with your existing code)
        'customer_name' => $_POST['customer_name'],
        'customer_email' => $_POST['customer_email'],
        'customer_phone' => $_POST['customer_phone'],
        'service' => $_POST['service_name'], // Changed to 'service' to match my_appointments display
        'service_name' => $_POST['service_name'],
        'service_price' => (int)$_POST['service_price'],
        'appointment_date' => new MongoDB\BSON\UTCDateTime($appointmentDateTime),
        'barber' => $_POST['barber'] ?? 'Any Available',
        'location_type' => $_POST['location_type'],
        'location' => $_POST['location_type'] === 'in-shop' ? 'In-shop' : 'Home Service',
        'notes' => $_POST['notes'] ?? '',
        'status' => 'pending',
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    // Add home service specific data
    if ($_POST['location_type'] === 'home-service') {
        $bookingData['home_address'] = $_POST['home_address'] ?? null;
        $bookingData['latitude'] = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
        $bookingData['longitude'] = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;
    }
    
    // Calculate total price (add home service fee if applicable)
    $totalPrice = (int)$_POST['service_price'];
    if ($_POST['location_type'] === 'home-service') {
        $totalPrice += 100; // Add ₱100 for home service
    }
    $bookingData['total_price'] = $totalPrice;
    
    // Insert booking into database
    $result = $appointmentsCollection->insertOne($bookingData);
    
    if ($result->getInsertedCount() > 0) {
        $_SESSION['success'] = 'Appointment booked successfully!';
        header('Location: my_appointments.php');
    } else {
        throw new Exception('Failed to create appointment');
    }
    
} catch (Exception $e) {
    error_log('Booking error: ' . $e->getMessage());
    $_SESSION['error'] = 'Error booking appointment: ' . $e->getMessage();
    header('Location: services.php');
    exit();
}
?>