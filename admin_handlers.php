<?php
session_start();
require "config.php";

// Check if user is admin OR barber - FIX: Dating check admin lang
if (!isset($_SESSION['email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'barber')) {
    header("HTTP/1.1 403 Forbidden");
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add_barber':
        addBarber();
        break;
    case 'get_barber':
        getBarber();
        break;
    case 'update_barber':
        updateBarber();
        break;
    case 'delete_barber':
        deleteBarber();
        break;
    case 'update_service':
        updateService();
        break;
    case 'update_service_image':
        updateServiceImage();
        break;
    case 'update_appointment_status':
        updateAppointmentStatus();
        break;
    default:
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            addBarber();
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
        break;
}

function updateAppointmentStatus() {
    global $dbconn;
    
    $appointment_id = $_POST['appointment_id'] ?? 0;
    $status = $_POST['status'] ?? '';
    
    if (!$appointment_id || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Missing appointment ID or status']);
        return;
    }
    
    try {
        $update_status = "UPDATE appointments SET status = ? WHERE id = ?";
        $stmt = $dbconn->prepare($update_status);
        $stmt->bind_param("si", $status, $appointment_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Appointment status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function addBarber() {
    global $dbconn;
    
    // FIX: Only admin can add barbers
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can add barbers']);
        return;
    }
    
    $name = trim($_POST['barber_name'] ?? '');
    $email = trim($_POST['barber_email'] ?? '');
    $password = $_POST['barber_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        return;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        return;
    }
    
    try {
        // Check if email exists
        $check_email = "SELECT email FROM customer WHERE email = ?";
        $stmt_check = $dbconn->prepare($check_email);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        
        if ($stmt_check->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }
        
        // Insert barber
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $insert_barber = "INSERT INTO customer (full_name, email, password_hash, role, created_at) VALUES (?, ?, ?, 'barber', NOW())";
        $stmt = $dbconn->prepare($insert_barber);
        $stmt->bind_param("sss", $name, $email, $password_hash);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Barber added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add barber']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function getBarber() {
    global $dbconn;
    
    // FIX: Only admin can get barber details
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can access barber details']);
        return;
    }
    
    $barber_id = $_GET['id'] ?? 0;
    
    if (!$barber_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid barber ID']);
        return;
    }
    
    try {
        $get_barber = "SELECT id, full_name, email FROM customer WHERE id = ? AND role = 'barber'";
        $stmt = $dbconn->prepare($get_barber);
        $stmt->bind_param("i", $barber_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($barber = $result->fetch_assoc()) {
            echo json_encode(['success' => true, 'barber' => $barber]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Barber not found']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function updateBarber() {
    global $dbconn;
    
    // FIX: Only admin can update barbers
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can update barbers']);
        return;
    }
    
    $barber_id = $_POST['barber_id'] ?? 0;
    $name = trim($_POST['barber_name'] ?? '');
    $email = trim($_POST['barber_email'] ?? '');
    $password = $_POST['barber_password'] ?? '';
    
    if (!$barber_id || empty($name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Required fields missing']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        return;
    }
    
    try {
        // Check if email exists for other users
        $check_email = "SELECT email FROM customer WHERE email = ? AND id != ?";
        $stmt_check = $dbconn->prepare($check_email);
        $stmt_check->bind_param("si", $email, $barber_id);
        $stmt_check->execute();
        
        if ($stmt_check->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }
        
        // Update barber
        if (!empty($password)) {
            if (strlen($password) < 6) {
                echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
                return;
            }
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $update_barber = "UPDATE customer SET full_name = ?, email = ?, password_hash = ? WHERE id = ? AND role = 'barber'";
            $stmt = $dbconn->prepare($update_barber);
            $stmt->bind_param("sssi", $name, $email, $password_hash, $barber_id);
        } else {
            $update_barber = "UPDATE customer SET full_name = ?, email = ? WHERE id = ? AND role = 'barber'";
            $stmt = $dbconn->prepare($update_barber);
            $stmt->bind_param("ssi", $name, $email, $barber_id);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Barber updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update barber']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function deleteBarber() {
    global $dbconn;
    
    // FIX: Only admin can delete barbers
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can delete barbers']);
        return;
    }
    
    $barber_id = $_POST['barber_id'] ?? 0;
    
    if (!$barber_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid barber ID']);
        return;
    }
    
    try {
        $delete_barber = "DELETE FROM customer WHERE id = ? AND role = 'barber'";
        $stmt = $dbconn->prepare($delete_barber);
        $stmt->bind_param("i", $barber_id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Barber deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Barber not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete barber']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function updateService() {
    global $dbconn;
    
    // FIX: Both admin and barber can update services
    $service_id = $_POST['service_id'] ?? 0;
    $service_name = trim($_POST['service_name'] ?? '');
    $service_price = $_POST['service_price'] ?? 0;
    $service_category = $_POST['service_category'] ?? '';
    
    if (!$service_id || empty($service_name) || $service_price <= 0 || empty($service_category)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    try {
        $update_service = "UPDATE services SET name = ?, price = ?, category = ? WHERE id = ?";
        $stmt = $dbconn->prepare($update_service);
        $stmt->bind_param("sdsi", $service_name, $service_price, $service_category, $service_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Service updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update service']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
}

function updateServiceImage() {
    global $dbconn;
    
    // FIX: Only admin can update service images
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can update service images']);
        return;
    }
    
    $service_id = $_POST['service_id'] ?? 0;
    
    if (!$service_id || !isset($_FILES['service_image'])) {
        echo json_encode(['success' => false, 'message' => 'Service ID and image are required']);
        return;
    }
    
    $file = $_FILES['service_image'];
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF allowed']);
        return;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB
        echo json_encode(['success' => false, 'message' => 'File size too large. Maximum 5MB allowed']);
        return;
    }
    
    // Create uploads directory if it doesn't exist
    $upload_dir = 'uploads/services/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'service_' . $service_id . '_' . time() . '.' . $extension;
    $file_path = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        try {
            // Update database
            $update_image = "UPDATE services SET image = ? WHERE id = ?";
            $stmt = $dbconn->prepare($update_image);
            $stmt->bind_param("si", $file_path, $service_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Image updated successfully', 'image_url' => $file_path]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update database']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Database error occurred']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload file']);
    }
}
?>