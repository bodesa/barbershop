<?php
session_start();
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$pageTitle = "Admin Dashboard - Menz Saloon";
$cssFile = "admin_style.css";
$jsFile = "admin_dashboard_script.js";
include 'includes/header.php';
include 'includes/navbar.php';

$adminName = $_SESSION['name'] ?? 'Admin';
?>

<section class="admin-dashboard">
    <div class="dashboard-container">
        
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($adminName, 0, 1)); ?>
                </div>
                <h3><?php echo htmlspecialchars($adminName); ?></h3>
                <p class="admin-role">Administrator</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="#dashboard" class="nav-item active">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="#appointments" class="nav-item">
                    <span class="icon">📅</span>
                    <span>Appointments</span>
                </a>
                <a href="#customers" class="nav-item">
                    <span class="icon">👥</span>
                    <span>Customers</span>
                </a>
                <a href="#services" class="nav-item">
                    <span class="icon">✂️</span>
                    <span>Services</span>
                </a>
                <a href="#barbers" class="nav-item">
                    <span class="icon">💈</span>
                    <span>Barbers</span>
                </a>
                <a href="#settings" class="nav-item">
                    <span class="icon">⚙️</span>
                    <span>Settings</span>
                </a>
                <a href="logout.php" class="nav-item logout">
                    <span class="icon">🚪</span>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <div class="header-actions">
                    <button class="btn-notification">🔔 <span class="badge">3</span></button>
                    <input type="text" id="searchInput" placeholder="Search..." class="search-input">
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">📅</div>
                    <div class="stat-info">
                        <h3>48</h3>
                        <p>Total Appointments</p>
                        <span class="stat-change positive">+12% this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">👥</div>
                    <div class="stat-info">
                        <h3>152</h3>
                        <p>Total Customers</p>
                        <span class="stat-change positive">+8% this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">⏳</div>
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Pending Appointments</p>
                        <span class="stat-change">Today</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon gold">💰</div>
                    <div class="stat-info">
                        <h3>₱24,500</h3>
                        <p>Revenue This Month</p>
                        <span class="stat-change positive">+15%</span>
                    </div>
                </div>
            </div>
            
            <!-- Recent Appointments -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>Recent Appointments</h2>
                    <a href="#appointments" class="btn-view-all">View All</a>
                </div>
                
                <div class="table-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Barber</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Sample data - Replace with actual database query
                            $appointments = [
                                [
                                    'id' => '001',
                                    'customer' => 'Juan Dela Cruz',
                                    'service' => 'Classic Haircut',
                                    'date' => '2025-10-20',
                                    'time' => '10:00 AM',
                                    'barber' => 'John Doe',
                                    'status' => 'Pending'
                                ],
                                [
                                    'id' => '002',
                                    'customer' => 'Pedro Santos',
                                    'service' => 'Beard Trim',
                                    'date' => '2025-10-20',
                                    'time' => '11:00 AM',
                                    'barber' => 'Mike Smith',
                                    'status' => 'Confirmed'
                                ],
                                [
                                    'id' => '003',
                                    'customer' => 'Jose Rizal',
                                    'service' => 'Premium Package',
                                    'date' => '2025-10-19',
                                    'time' => '2:00 PM',
                                    'barber' => 'John Doe',
                                    'status' => 'Completed'
                                ]
                            ];
                            
                            foreach ($appointments as $appointment): ?>
                                <tr class="data-row">
                                    <td>#<?php echo $appointment['id']; ?></td>
                                    <td><?php echo $appointment['customer']; ?></td>
                                    <td><?php echo $appointment['service']; ?></td>
                                    <td><?php echo $appointment['date']; ?></td>
                                    <td><?php echo $appointment['time']; ?></td>
                                    <td><?php echo $appointment['barber']; ?></td>
                                    <td>
                                        <select class="status-select" data-appointment-id="<?php echo $appointment['id']; ?>">
                                            <option value="Pending" <?php echo $appointment['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Confirmed" <?php echo $appointment['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="Completed" <?php echo $appointment['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?php echo $appointment['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button class="btn-action btn-view">👁️</button>
                                        <button class="btn-action btn-delete">🗑️</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</section>

<?php include 'includes/footer.php'; ?>