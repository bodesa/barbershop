<?php
session_start();
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php?message=Please login to view profile');
    exit();
}

$pageTitle = "My Profile - Menz Saloon";
$cssFile = "profile_style.css";

// Fetch customer data
$customer = $customersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($_SESSION['customer_id'])]);

// Handle form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Handle Profile Picture Upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $fileType = $_FILES['profile_picture']['type'];
        $fileSize = $_FILES['profile_picture']['size'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($fileType, $allowedTypes)) {
            $errorMessage = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
        } elseif ($fileSize > $maxSize) {
            $errorMessage = 'File too large. Maximum size is 5MB.';
        } else {
            // Create uploads directory if not exists
            $uploadDir = 'assets/uploads/profiles/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $newFilename = $_SESSION['customer_id'] . '_' . time() . '.' . $extension;
            $uploadPath = $uploadDir . $newFilename;
            
            // Delete old profile picture if exists
            if (isset($customer['profile_picture']) && file_exists($customer['profile_picture'])) {
                unlink($customer['profile_picture']);
            }
            
            // Move uploaded file
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
                // Update database with new profile picture path
                $customersCollection->updateOne(
                    ['_id' => new MongoDB\BSON\ObjectId($_SESSION['customer_id'])],
                    ['$set' => ['profile_picture' => $uploadPath]]
                );
                $successMessage = 'Profile picture updated successfully!';
            } else {
                $errorMessage = 'Failed to upload profile picture.';
            }
        }
    }
    
    // Handle Profile Information Update
    if (isset($_POST['update_info'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        
        // Update customer data
        $result = $customersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($_SESSION['customer_id'])],
            ['$set' => [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ]]
        );
        
        if ($result->getModifiedCount() > 0) {
            $_SESSION['customer_name'] = $name;
            $successMessage = 'Profile updated successfully!';
        } else {
            $errorMessage = 'No changes made or update failed.';
        }
    }
    
    // Refresh customer data
    $customer = $customersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($_SESSION['customer_id'])]);
}

include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>My Profile</h1>
        <p>Manage your account information</p>
    </div>
</section>

<!-- Profile Section -->
<section class="profile-section">
    <div class="container">
        <div class="profile-grid">
            
            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <!-- Profile Picture -->
                    <div class="avatar-wrapper">
                        <?php if (isset($customer['profile_picture']) && file_exists($customer['profile_picture'])): ?>
                            <img src="/barbershop/<?php echo $customer['profile_picture']; ?>" alt="Profile Picture" class="avatar-image">
                        <?php else: ?>
                            <div class="avatar-circle">
                                <?php echo strtoupper(substr($customer['name'], 0, 2)); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Upload Button Overlay -->
                        <label for="profile_picture_input" class="avatar-upload-btn">
                            <span class="camera-icon">📷</span>
                        </label>
                    </div>
                    
                    <!-- Hidden File Input -->
                    <form method="POST" enctype="multipart/form-data" id="upload_form" style="display: none;">
                        <input type="file" name="profile_picture" id="profile_picture_input" accept="image/*" onchange="document.getElementById('upload_form').submit();">
                    </form>
                    
                    <h3><?php echo htmlspecialchars($customer['name']); ?></h3>
                    <p class="member-since">Member since <?php echo $customer['created_at']->toDateTime()->format('F Y'); ?></p>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php 
                            $totalAppointments = $appointmentsCollection->countDocuments(['customer_id' => $_SESSION['customer_id']]);
                            echo $totalAppointments;
                        ?></span>
                        <span class="stat-label">Total Appointments</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php 
                            $completedAppointments = $appointmentsCollection->countDocuments([
                                'customer_id' => $_SESSION['customer_id'],
                                'status' => 'completed'
                            ]);
                            echo $completedAppointments;
                        ?></span>
                        <span class="stat-label">Completed</span>
                    </div>
                </div>
            </div>
            
            <!-- Profile Form -->
            <div class="profile-form-container">
                <h2>Personal Information</h2>
                
                <?php if ($successMessage): ?>
                    <div class="alert alert-success">
                        ✓ <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <div class="alert alert-error">
                        ✗ <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="profile-form">
                    <input type="hidden" name="update_info" value="1">
                    
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-save">Save Changes</button>
                        <a href="home.php" class="btn-cancel">Cancel</a>
                    </div>
                </form>
                
                <!-- Change Password Section -->
                <div class="password-section">
                    <h3>Change Password</h3>
                    <p>Want to change your password? <a href="change_password.php">Click here</a></p>
                </div>
                
                <!-- Danger Zone -->
                <div class="danger-zone">
                    <h3>Danger Zone</h3>
                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                    <button class="btn-delete" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone!');">Delete Account</button>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php include 'assets/includes/footer.php'; ?>