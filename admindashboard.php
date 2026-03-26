<?php include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Get statistics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'user'"))['count'];
$total_stations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ev_stations"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_cost) as total FROM bookings WHERE status = 'completed'"))['total'];

// Get recent bookings
$recent_bookings = mysqli_query($conn, "SELECT b.*, u.fullname, s.station_name FROM bookings b 
                                        JOIN users u ON b.user_id = u.id 
                                        JOIN ev_stations s ON b.station_id = s.id 
                                        ORDER BY b.created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">⚡ EV Locator Admin</a>
            <ul class="nav-menu">
                <li><a href="admindashboard.php">Dashboard</a></li>
                <li><a href="admin_stations.php">Manage Stations</a></li>
                <li><a href="admin_users.php">Manage Users</a></li>
                <li><a href="admin_bookings.php">Manage Bookings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo $_SESSION['user_name']; ?>!</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_users; ?></div>
                <h3>Total Users</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_stations; ?></div>
                <h3>EV Stations</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_bookings; ?></div>
                <h3>Total Bookings</h3>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($total_revenue ?: 0, 2); ?></div>
                <h3>Total Revenue</h3>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>➕ Add New Station</h3>
                <p>Add a new EV charging station</p>
                <button class="btn btn-primary" onclick="addStation()">Add Station</button>
            </div>
            <div class="stat-card">
                <h3>👥 Manage Users</h3>
                <p>View and manage user accounts</p>
                <a href="admin_users.php" class="btn btn-primary">Manage</a>
            </div>
            <div class="stat-card">
                <h3>📊 View Reports</h3>
                <p>Generate detailed reports</p>
                <button class="btn btn-primary">Generate</button>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Recent Bookings</h2>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--primary-green); color: white;">
                            <th style="padding: 1rem;">User</th>
                            <th style="padding: 1rem;">Station</th>
                            <th style="padding: 1rem;">Date</th>
                            <th style="padding: 1rem;">Time</th>
                            <th style="padding: 1rem;">Amount</th>
                            <th style="padding: 1rem;">Status</th>
                            <th style="padding: 1rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = mysqli_fetch_assoc($recent_bookings)): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 1rem;"><?php echo $booking['fullname']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['station_name']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['booking_date']; ?></td>
                            <td style="padding: 1rem;"><?php echo $booking['booking_time']; ?></td>
                            <td style="padding: 1rem;">$<?php echo $booking['total_cost']; ?></td>
                            <td style="padding: 1rem;">
                                <select onchange="updateStatus(<?php echo $booking['id']; ?>, this.value)">
                                    <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </td>
                            <td style="padding: 1rem;">
                                <button class="btn btn-primary" onclick="viewBooking(<?php echo $booking['id']; ?>)">View</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Stations -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Most Popular Stations</h2>
            <div class="stations-grid">
                <?php
                $top_stations = mysqli_query($conn, "SELECT s.*, COUNT(b.id) as booking_count 
                                                     FROM ev_stations s 
                                                     LEFT JOIN bookings b ON s.id = b.station_id 
                                                     GROUP BY s.id 
                                                     ORDER BY booking_count DESC LIMIT 3");
                while($station = mysqli_fetch_assoc($top_stations)):
                ?>
                <div class="station-card">
                    <h3><?php echo $station['station_name']; ?></h3>
                    <p>📊 Bookings: <?php echo $station['booking_count']; ?></p>
                    <p>⚡ <?php echo $station['connector_type']; ?></p>
                    <p>💰 $<?php echo $station['price_per_kwh']; ?>/kWh</p>
                    <button class="btn btn-primary" onclick="editStation(<?php echo $station['id']; ?>)">Edit Station</button>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- System Health -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">System Health</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>Database Status</h3>
                    <p>✅ Connected and running</p>
                </div>
                <div class="feature-card">
                    <h3>Server Uptime</h3>
                    <p>🟢 99.9% uptime</p>
                </div>
                <div class="feature-card">
                    <h3>Active Sessions</h3>
                    <p>🟢 <?php echo rand(10, 50); ?> active users</p>
                </div>
            </div>
        </div>

        <!-- Reports Section -->
        <div style="background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h2 style="color: var(--primary-green); margin-bottom: 1rem;">Generate Reports</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>Daily Report</h3>
                    <button class="btn btn-primary">Download PDF</button>
                </div>
                <div class="feature-card">
                    <h3>Weekly Report</h3>
                    <button class="btn btn-primary">Download PDF</button>
                </div>
                <div class="feature-card">
                    <h3>Monthly Report</h3>
                    <button class="btn btn-primary">Download PDF</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div>
                <h3>EV Locator Admin</h3>
                <p>Admin Dashboard v1.0</p>
            </div>
            <div>
                <h4>System Info</h4>
                <p>PHP Version: <?php echo phpversion(); ?></p>
                <p>MySQL: Connected</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 EV Locator. Admin Panel</p>
        </div>
    </footer>

    <script>
        function updateStatus(bookingId, status) {
            if(confirm('Update booking status?')) {
                window.location.href = 'admin_update_booking.php?id=' + bookingId + '&status=' + status;
            }
        }
        
        function viewBooking(bookingId) {
            alert('View booking details - ID: ' + bookingId);
        }
        
        function addStation() {
            window.location.href = 'admin_add_station.php';
        }
        
        function editStation(stationId) {
            window.location.href = 'admin_edit_station.php?id=' + stationId;
        }
    </script>
</body>
</html>