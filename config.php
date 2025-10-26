<?php
require 'vendor/autoload.php';

try {
    // LOCAL MongoDB Connection
    $client = new MongoDB\Client("mongodb://localhost:27017");
    
    // Select database
    $db = $client->barbershop;
    
    // Define collections (OLD FORMAT - for backward compatibility)
    $collection_users = $db->users;
    $collection_services = $db->services;
    $collection_appointments = $db->appointments;
    
    // Define collections (NEW FORMAT - for new pages)
    $usersCollection = $db->users;
    $customersCollection = $db->users; // Same as users
    $servicesCollection = $db->services;
    $appointmentsCollection = $db->appointments;
    
    // Test connection
    $db->command(['ping' => 1]);
    
} catch (Exception $e) {
    die("MongoDB connection failed: " . $e->getMessage());
}

// Helper functions
function toObjectId($id) {
    try {
        return new MongoDB\BSON\ObjectId($id);
    } catch (Exception $e) {
        return null;
    }
}

function generateId() {
    return new MongoDB\BSON\ObjectId();
}

function dateNow() {
    return new MongoDB\BSON\UTCDateTime();
}
?>