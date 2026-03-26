<?php include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user statistics
$booking_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id"))['count'];
$total_spent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_cost) as total FROM bookings WHERE user_id = $user_id AND status = 'completed'"))['total'];
$active_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id AND status = 'confirmed'"))['count'];

// Get user's recent bookings
$bookings_query = "SELECT b.*, s.station_name FROM bookings b 
                   JOIN ev_stations s ON b.station_id = s.id 
                   WHERE b.user_id = $user_id 
                   ORDER BY b.created_at DESC LIMIT 5";
$bookings_result = mysqli_query($conn, $bookings_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">⚡ EV Locator</a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="dashboard-header">
            <h1>Welcome back, <?php echo $_SESSION['user_name']; ?>!</h1>
            <p>Here's your EV charging activity summary</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $booking_count; ?></div>
                <h3>Total Bookings</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $active_bookings; ?></div>
                <h3>Active Bookings</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($total_spent ?: 0, 2); ?></div>
                <h3>Total Spent</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <h3>CO2 Saved (kg)</h3>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>🔍 Find Stations</h3>
                <p>Search for nearby charging stations</p>
                <a href="services.php" class="btn btn-primary" style="margin-top: 1rem;">Find Now</a>
            </div>
            <div class="stat-card">
                <h3>📅 My Bookings</h3>
                <p>View and manage your bookings</p>
                <button class="btn btn-primary" style="margin-top: 1rem;" onclick="showBookings()">View All</button>
            </div>
            <div class="stat-card">
                <h3>⭐ Rate Stations</h3>
                <p>Share your charging experience</p>
                <a href="services.php" class="btn btn-primary" style="margin-top: 1rem;">Rate Now</a>
            </div>
        </div>

        <!-- Recent Bookings Section -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Recent Bookings</h2>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--primary-green); color: white;">
                            <th style="padding: 1rem; text-align: left;">Station</th>
                            <th style="padding: 1rem; text-align: left;">Date</th>
                            <th style="padding: 1rem; text-align: left;">Time</th>
                            <th style="padding: 1rem; text-align: left;">Duration</th>
                            <th style="padding: 1rem; text-align: left;">Total Cost</th>
                            <th style="padding: 1rem; text-align: left;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = mysqli_fetch_assoc($bookings_result)): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 1rem;"><?php echo $booking['station_name']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['booking_date']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['booking_time']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['duration']; ?> hours</td>
                            <td style="padding: 1rem;">$<?php echo $booking['total_cost']; ?></td>
                            <td style="padding: 1rem;">
                                <span class="availability <?php echo $booking['status'] == 'confirmed' ? 'available' : 'unavailable'; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Favorite Stations -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Your Favorite Stations</h2>
            <div class="stations-grid">
                <?php
                $fav_query = "SELECT DISTINCT s.* FROM ev_stations s 
                              JOIN bookings b ON s.id = b.station_id 
                              WHERE b.user_id = $user_id 
                              LIMIT 3";
                $fav_result = mysqli_query($conn, $fav_query);
                while($station = mysqli_fetch_assoc($fav_result)):
                ?>
                <div class="station-card">
                    <h3><?php echo $station['station_name']; ?></h3>
                    <p><?php echo substr($station['address'], 0, 80); ?>...</p>
                    <a href="services.php?search=<?php echo $station['station_name']; ?>" class="btn btn-primary" style="margin-top: 1rem;">Book Again</a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Charging History Chart -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Charging History</h2>
            <div style="height: 300px; background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                <p>Monthly charging statistics chart will appear here</p>
            </div>
        </div>

        <!-- Profile Settings -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Profile Settings</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>Personal Information</h3>
                    <p>Update your personal details</p>
                    <button class="btn btn-primary" onclick="editProfile()">Edit Profile</button>
                </div>
                <div class="feature-card">
                    <h3>Payment Methods</h3>
                    <p>Manage your payment options</p>
                    <button class="btn btn-primary">Manage Cards</button>
                </div>
                <div class="feature-card">
                    <h3>Notification Settings</h3>
                    <p>Configure your alerts</p>
                    <button class="btn btn-primary">Settings</button>
                </div>
                <div class="feature-card">
                    <h3>Change Password</h3>
                    <p>Update your password</p>
                    <button class="btn btn-primary">Change</button>
                </div>
            </div>
        </div>

        <!-- Support Section -->
        <div style="background: linear-gradient(135deg, var(--primary-green), var(--dark-green)); padding: 2rem; border-radius: 10px; margin-top: 2rem; color: white; text-align: center;">
            <h2>Need Help?</h2>
            <p>Our support team is available 24/7 to assist you</p>
            <a href="contact.php" class="btn btn-primary" style="background: white; color: var(--primary-green); margin-top: 1rem;">Contact Support</a>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div>
                <h3>EV Locator</h3>
                <p>Your trusted partner for EV charging solutions</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <p><a href="about.php" style="color:white;">About Us</a></p>
                <p><a href="services.php" style="color:white;">Services</a></p>
                <p><a href="contact.php" style="color:white;">Contact</a></p>
            </div>
            <div>
                <h4>Contact Info</h4>
                <p>Email: info@evlocator.com</p>
                <p>Phone: (555) 123-4567</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function showBookings() {
            document.querySelector('[style*="Recent Bookings"]').scrollIntoView({ behavior: 'smooth' });
        }
        
        function editProfile() {
            alert("Profile editing feature coming soon!");
        }
    </script>
</body>
</html>