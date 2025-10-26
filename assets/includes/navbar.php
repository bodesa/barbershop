<style>
/* Navbar Styles */
<?php if (!isset($_SESSION)) { session_start(); } ?>

.navbar {
    background: linear-gradient(135deg, #0e0e0eff 0%, #210b00ff 100%);
    padding: 30px 0; /*  mas malaki para mas mataas ang bar */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-logo {
    text-decoration: none;
}

.logo-text {
    font-size: 1.9rem;
    font-weight: bold;
    color: white;
    text-transform: uppercase;
    letter-spacing: 3px;
    background: linear-gradient(135deg, #ffffffff 0%, #bc4500ff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-menu {
    display: flex;
    list-style: none;
    gap: 5px;
    align-items: center;
    margin: 0;
    padding: 0;
}

.nav-link {
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
    transition: all 0.4s ease;
    font-weight: 500;
    font-size: 1.25rem;
    font-weight: bold;
    font-weight: 700;
}

.nav-link:hover {
    background: rgba(255, 107, 0, 0.1);
    color: #ff6b00;
}

.nav-book {
    background: linear-gradient(135deg, #ff6b00 0%, #ff8c00 100%);
    color: white !important;
    margin-left: 10px;
}

.nav-book:hover {
    background: linear-gradient(135deg, #ff8c00 0%, #ffa500 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
}

.nav-login {
    border: 2px solid #ff6b00;
    color: #ff6b00;
    margin-left: 40px;
}

.nav-login:hover {
    background: #ff6b00 !important;
    color: white !important;
}

.nav-logout {
    border: 2px solid #e74c3c;
    color: #e74c3c;
}

.nav-logout:hover {
    background: #e74c3c !important;
    color: white !important;
}

.nav-toggle {
    display: none;
    flex-direction: column;
    cursor: pointer;
}

.nav-toggle span {
    width: 25px;
    height: 3px;
    background: white;
    margin: 3px 0;
    border-radius: 2px;
    transition: all 0.3s ease;
}

@media (max-width: 968px) {
    .nav-menu {
        position: fixed;
        left: -100%;
        top: 80px; /* 🔹 adjusted dahil lumaki ang navbar */
        flex-direction: column;
        background: #0d0d0d; /* 🔹 mas dark din sa mobile */
        width: 100%;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 10px 27px rgba(0, 0, 0, 0.6);
        padding: 25px 0;
    }

    .nav-menu.active {
        left: 0;
    }

    .nav-link {
        margin: 10px 0;
        display: block;
    }

    .nav-toggle {
        display: flex;
    }
}
</style>

<!-- Navigation Bar -->
<?php 
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="/barbershop/home.php" class="nav-logo">
            <span class="logo-text">BARBERSHOP</span>
        </a>
        
        <!-- Desktop Menu -->
        <ul class="nav-menu">
            <li><a href="/barbershop/home.php" class="nav-link">Home</a></li>
            <li><a href="/barbershop/about.php" class="nav-link">About</a></li>
            <li><a href="/barbershop/services.php" class="nav-link">Services</a></li>
            <li><a href="/barbershop/contact.php" class="nav-link">Contact</a></li>
            
            <?php 
            // Check if user is logged in
            $isLoggedIn = isset($_SESSION['customer_id']) || isset($_SESSION['user_id']);
            
            if($isLoggedIn): 
            ?>
                <!-- Logged In - Show My Appointments & Logout -->
                <li><a href="/barbershop/my_appointments.php" class="nav-link nav-appointments">My Appointments</a></li>
                <li><a href="/barbershop/logout.php" class="nav-link nav-logout">Logout</a></li>
            <?php else: ?>
                <!-- Not Logged In - Show Login -->
                <li><a href="/barbershop/login.php" class="nav-link nav-login">Login</a></li>
            <?php endif; ?>
        </ul>
        
        <!-- Mobile Menu Toggle -->
        <div class="nav-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<script>
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
});
</script>
