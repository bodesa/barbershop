<?php
session_start();
require_once 'config.php';

// ==================== HANDLE LOGIN FORM SUBMISSION ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format';
    } else {
        try {
            $database = $client->selectDatabase('barbershop_db');
            $usersCollection = $database->selectCollection('users');
            
            // Find user
            $user = $usersCollection->findOne(['email' => $email]);
            
            if (!$user) {
                $_SESSION['error'] = 'Invalid email or password';
                error_log("Login failed: User not found - " . $email);
            } elseif (!password_verify($password, $user['password'])) {
                $_SESSION['error'] = 'Invalid email or password';
                error_log("Login failed: Wrong password - " . $email);
            } elseif (isset($user['status']) && $user['status'] !== 'active') {
                $_SESSION['error'] = 'Your account has been deactivated';
                error_log("Login failed: Account deactivated - " . $email);
            } else {
                // Login successful
                $_SESSION['user_id'] = (string)$user['_id'];
                $_SESSION['customer_id'] = (string)$user['_id']; // For compatibility
                $_SESSION['name'] = $user['name'];
                $_SESSION['customer_name'] = $user['name']; // For compatibility
                $_SESSION['email'] = $user['email'];
                $_SESSION['customer_email'] = $user['email']; // For compatibility
                $_SESSION['role'] = $user['role'] ?? 'customer';
                
                error_log("Login successful: " . $email . " | Role: " . $_SESSION['role']);
                
                // ✅ UPDATED REDIRECT - Use personal_home.php instead of customer_dashboard.php
                if ($_SESSION['role'] === 'admin') {
                    header('Location: admin_dashboard.php');
                } else {
                    // Redirect to personal_home.php (Smart Home)
                    header('Location: personal_home.php');
                }
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Login failed. Please try again later.';
            error_log('Login error: ' . $e->getMessage());
        }
    }
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        // ✅ UPDATED REDIRECT
        header('Location: personal_home.php');
    }
    exit();
}

$pageTitle = "Login - Menz Saloon Barbershop";
$cssFile = "login_style.css";
include 'assets/includes/header.php';
include 'assets/includes/navbar.php';
?>

<section class="login-section">
    <div class="login-container">
        <div class="login-box">
            <h1>Welcome Back</h1>
            <p class="login-subtitle">Login to book your appointment</p>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <?php 
                    echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <?php 
                    echo htmlspecialchars($_SESSION['success']);
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>
            
            <form id="loginForm" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <span class="toggle-password" onclick="togglePassword()">👁️</span>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
                
                <input type="hidden" name="login" value="1">
                <button type="submit" class="btn-login-submit">SIGN IN</button>
            </form>
            
            <div class="signup-link">
                <p>Don't have an account? <a href="register.php">Sign Up</a></p>
            </div>
        </div>
        
        <div class="login-image">
            <div class="image-overlay">
                <h2>MENZ SALOON</h2>
                <p>Your trusted barbershop for professional grooming</p>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}
</script>
