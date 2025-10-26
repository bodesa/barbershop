<?php
session_start();
require_once 'config.php';

// Set header for JSON response
header('Content-Type: application/json');

// Check if user is logged in
$isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to cancel appointment'
    ]);
    exit();
}

// Get customer ID from session
$customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'];

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['appointment_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Appointment ID is required'
    ]);
    exit();
}

$appointmentId = $input['appointment_id'];

try {
    // Find the appointment first to verify ownership
    $appointment = $appointmentsCollection->findOne([
        '_id' => new MongoDB\BSON\ObjectId($appointmentId),
        'customer_id' => new MongoDB\BSON\ObjectId($customerId)
    ]);
    
    if (!$appointment) {
        echo json_encode([
            'success' => false,
            'message' => 'Appointment not found or you do not have permission to cancel it'
        ]);
        exit();
    }
    
    // Check if appointment is already cancelled
    if ($appointment['status'] === 'cancelled') {
        echo json_encode([
            'success' => false,
            'message' => 'Appointment is already cancelled'
        ]);
        exit();
    }
    
    // Update appointment status to cancelled
    $result = $appointmentsCollection->updateOne(
        [
            '_id' => new MongoDB\BSON\ObjectId($appointmentId),
            'customer_id' => new MongoDB\BSON\ObjectId($customerId)
        ],
        [
            '$set' => [
                'status' => 'cancelled',
                'cancelled_at' => new MongoDB\BSON\UTCDateTime(),
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]
        ]
    );
    
    if ($result->getModifiedCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Appointment cancelled successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to cancel appointment'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>