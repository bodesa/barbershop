<?php
session_start();
require_once 'config.php';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    
    // Form validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format';
    } elseif (strlen($password) < 6) {
        $_SESSION['error'] = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $_SESSION['error'] = 'Passwords do not match';
    } else {
        try {
            $database = $client->selectDatabase('barbershop_db');
            $usersCollection = $database->selectCollection('users');
            
            // Check if email already exists
            $existingUser = $usersCollection->findOne(['email' => $email]);
            
            if ($existingUser) {
                $_SESSION['error'] = 'Email already registered';
            } else {
                // Hash password before storing
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new user
                $result = $usersCollection->insertOne([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $hashedPassword,
                    'role' => 'customer',
                    'status' => 'active',
                    'created_at' => new MongoDB\BSON\UTCDateTime()
                ]);
                
                if ($result->getInsertedCount() > 0) {
                    $_SESSION['success'] = 'Registration successful! Please login.';
                    header('Location: login.php');
                    exit();
                } else {
                    $_SESSION['error'] = 'Registration failed. Please try again.';
                }
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Registration failed. Please try again later.';
            error_log('Registration error: ' . $e->getMessage());
        }
    }
}

$pageTitle = "Sign Up - Menz Saloon Barbershop";
$cssFile = "login_style.css";
include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<section class="login-section">
    <div class="login-container">
        <div class="login-box">
            <h1>Create Account</h1>
            <p class="login-subtitle">Sign up to book appointments</p>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <?php 
                    echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required 
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="juan@example.com" required
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="+63 912 345 6789" required
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Minimum 6 characters" required minlength="6">
                        <span class="toggle-password" onclick="togglePassword('password')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                        <span class="toggle-password" onclick="togglePassword('confirm_password')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                </div>
                
                <input type="hidden" name="register" value="1">
                <button type="submit" class="btn-login-submit">SIGN UP</button>
            </form>
            
            <div class="signup-link">
                <p>Already have an account? <a href="login.php">Sign In</a></p>
            </div>
        </div>
        
        <div class="login-image">
            <div class="image-overlay">
                <h2>MENZ SALOON</h2>
                <p>Join us and experience professional grooming</p>
            </div>
        </div>
    </div>
</section>

<script>
// Toggle password visibility
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleBtn = passwordInput.parentElement.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';
    } else {
        passwordInput.type = 'password';
        toggleBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    }
}

// Client-side validation before form submit
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters!');
        return false;
    }
});
</script>

<?php include 'assets/includes/footer.php'; ?>