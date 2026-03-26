<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .hero h1 { font-size: 2rem; }
            .search-container { flex-direction: column; }
            .section-title { font-size: 2rem; }
            .stations-grid { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav style="background: linear-gradient(135deg, #0066cc, #00a1b0); padding: 1rem 2rem; position: fixed; width: 100%; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" style="color: #ffffff; font-size: 1.5rem; font-weight: bold; text-decoration: none;">EV Locator</a>
            <ul style="display: flex; list-style: none; gap: 2rem;">
                <li><a href="index.php" style="color: #ffffff; text-decoration: none;">Home</a></li>
                <li><a href="about.php" style="color: #ffffff; text-decoration: none;">About Us</a></li>
                <li><a href="services.php" style="color: #ffffff; text-decoration: none;">Services</a></li>
                <li><a href="contact.php" style="color: #ffffff; text-decoration: none;">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php" style="color: #ffffff; text-decoration: none;">Dashboard</a></li>
                    <li><a href="logout.php" style="color: #ffffff; text-decoration: none;">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" style="color: #ffffff; text-decoration: none;">Login</a></li>
                    <li><a href="signup.php" style="color: #ffffff; text-decoration: none;">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section style="background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; padding: 8rem 2rem 4rem; text-align: center; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;">
            <img src="https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=1920&h=600&fit=crop" 
                 alt="EV Charging Station" 
                 style="width: 100%; height: 100%; object-fit: cover; opacity: 0.15;">
        </div>
        <div style="position: relative; z-index: 1;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Our Services</h1>
            <p style="font-size: 1.2rem;">Comprehensive EV charging solutions for everyone</p>
        </div>
    </section>

    <!-- Services Overview -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">What We Provide</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=60&h=60&fit=crop" alt="Locator" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Station Locator</h3>
                    <p>Find nearest charging stations with real-time availability</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=60&h=60&fit=crop" alt="Booking" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Smart Booking</h3>
                    <p>Reserve your charging slot in advance</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1554224154-26032ffc0a07?w=60&h=60&fit=crop" alt="Payments" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Digital Payments</h3>
                    <p>Secure online payments for charging sessions</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=60&h=60&fit=crop" alt="Reviews" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Reviews & Ratings</h3>
                    <p>Read and share experiences with stations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Search & Filter -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Find Charging Stations</h2>
            <div style="max-width: 800px; margin: 0 auto 2rem auto; display: flex; gap: 1rem;">
                <input type="text" id="searchInput" placeholder="Search by location, station name..." style="flex: 1; padding: 1rem; border: 2px solid #e0e0e0; border-radius: 50px; font-size: 1rem;">
                <select id="filterType" style="padding: 1rem; border: 2px solid #e0e0e0; border-radius: 50px; font-size: 1rem; background: white;">
                    <option value="">All Connectors</option>
                    <option value="CCS">CCS</option>
                    <option value="CHAdeMO">CHAdeMO</option>
                    <option value="NACS">NACS</option>
                </select>
                <button onclick="filterStations()" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #0066cc; color: #ffffff;">Search</button>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;" id="stationsGrid">
                <?php
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $where = "";
                if($search) {
                    $where = "WHERE station_name LIKE '%$search%' OR address LIKE '%$search%'";
                }
                $query = "SELECT * FROM ev_stations $where ORDER BY id DESC";
                $result = mysqli_query($conn, $query);
                while($station = mysqli_fetch_assoc($result)):
                ?>
                <div style="background: #ffffff; border-radius: 15px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: all 0.3s; border-top: 3px solid #00a1b0;" data-type="<?php echo $station['connector_type']; ?>">
                    <h3 style="color: #0066cc; margin-bottom: 1rem;"><?php echo $station['station_name']; ?></h3>
                    <p><strong>Address:</strong> <?php echo $station['address']; ?></p>
                    <p style="margin-top: 0.5rem;"><strong>Connectors:</strong> <?php echo $station['connector_type']; ?></p>
                    <p><strong>Speed:</strong> <?php echo $station['charging_speed']; ?></p>
                    <p><strong>Price:</strong> $<?php echo $station['price_per_kwh']; ?>/kWh</p>
                    <p><strong>Hours:</strong> <?php echo $station['operating_hours']; ?></p>
                    <p><strong>Slots:</strong> <?php echo $station['available_slots']; ?>/<?php echo $station['total_slots']; ?> available</p>
                    <p><strong>Amenities:</strong> <?php echo $station['amenities']; ?></p>
                    <span style="display: inline-block; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem; margin-top: 1rem; background-color: <?php echo $station['available_slots'] > 0 ? '#00a1b0' : '#dc3545'; ?>; color: white;">
                        <?php echo $station['available_slots'] > 0 ? 'Available Now' : 'Fully Booked'; ?>
                    </span>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button onclick="bookStation(<?php echo $station['id']; ?>)" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #0066cc; color: #ffffff; margin-top: 1rem; width: 100%;">Book Now</button>
                    <?php else: ?>
                        <a href="login.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #0066cc; color: #ffffff; margin-top: 1rem; width: 100%; text-align: center;">Login to Book</a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Charging Plans -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Charging Plans</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #f8f9fa, #ffffff); border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 2rem; font-weight: bold; color: #0066cc; margin-bottom: 1rem;">Pay Per Use</div>
                    <div style="font-size: 2.5rem; font-weight: bold; color: #00a1b0; margin-bottom: 1rem;">$0.30<span style="font-size: 1rem;">/kWh</span></div>
                    <p>No commitment, pay only for what you use</p>
                    <button style="margin-top: 1.5rem; display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: #0066cc; color: white; border: none; cursor: pointer;">Select Plan</button>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; transition: all 0.3s; color: white; transform: scale(1.02); box-shadow: 0 10px 30px rgba(0,102,204,0.2);">
                    <div style="font-size: 2rem; font-weight: bold; margin-bottom: 1rem;">Monthly Pass</div>
                    <div style="font-size: 2.5rem; font-weight: bold; margin-bottom: 1rem;">$29.99<span style="font-size: 1rem;">/month</span></div>
                    <p>Unlimited charging at selected stations</p>
                    <button style="margin-top: 1.5rem; display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: white; color: #0066cc; border: none; cursor: pointer; font-weight: bold;">Select Plan</button>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #f8f9fa, #ffffff); border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 2rem; font-weight: bold; color: #0066cc; margin-bottom: 1rem;">Annual Plan</div>
                    <div style="font-size: 2.5rem; font-weight: bold; color: #00a1b0; margin-bottom: 1rem;">$299<span style="font-size: 1rem;">/year</span></div>
                    <p>Best value for frequent users</p>
                    <button style="margin-top: 1.5rem; display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: #0066cc; color: white; border: none; cursor: pointer;">Select Plan</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobile App -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff); text-align: center;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 1rem;">Mobile App Coming Soon</h2>
            <p style="margin-bottom: 2rem;">Get EV Locator on your phone for easy access anywhere</p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <span style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: #0066cc; color: white; cursor: pointer;">App Store</span>
                <span style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: #0066cc; color: white; cursor: pointer;">Google Play</span>
            </div>
            <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=300&h=200&fit=crop" alt="Mobile App" style="margin-top: 2rem; border-radius: 20px; max-width: 300px;">
        </div>
    </section>

    <!-- FAQ -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Frequently Asked Questions</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
                <div style="padding: 1.5rem; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #00a1b0;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">How do I book a charging station?</h3>
                    <p>Simply sign up, search for stations, and click "Book Now" to reserve your slot.</p>
                </div>
                <div style="padding: 1.5rem; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #00a1b0;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">What payment methods are accepted?</h3>
                    <p>We accept credit/debit cards, PayPal, and digital wallets.</p>
                </div>
                <div style="padding: 1.5rem; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #00a1b0;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Can I cancel my booking?</h3>
                    <p>Yes, cancellations are free up to 2 hours before your booking time.</p>
                </div>
                <div style="padding: 1.5rem; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #00a1b0;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Is there a membership fee?</h3>
                    <p>Basic membership is free. Premium features are available with our plans.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #004d99, #00a1b0); color: #ffffff; padding: 3rem 2rem 1rem; margin-top: 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="margin-bottom: 1rem;">EV Locator</h3>
                <p>Your trusted partner for EV charging solutions</p>
                <img src="https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=50&h=50&fit=crop" alt="EV" style="width: 40px; margin-top: 1rem; border-radius: 10px;">
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Quick Links</h4>
                <p><a href="about.php" style="color: white; text-decoration: none;">About Us</a></p>
                <p><a href="services.php" style="color: white; text-decoration: none;">Services</a></p>
                <p><a href="contact.php" style="color: white; text-decoration: none;">Contact</a></p>
                <p><a href="privacy.php" style="color: white; text-decoration: none;">Privacy Policy</a></p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Contact Info</h4>
                <p>Email: info@evlocator.com</p>
                <p>Phone: (555) 123-4567</p>
                <p>Address: 123 EV Avenue, CA 94025</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Follow Us</h4>
                <p>Facebook | Twitter | Instagram</p>
                <img src="https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?w=30&h=30&fit=crop" alt="Social" style="width: 30px; margin-top: 0.5rem; border-radius: 50%;">
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function filterStations() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const filterType = document.getElementById('filterType').value;
            const stations = document.querySelectorAll('[data-type]');
            
            stations.forEach(station => {
                const text = station.innerText.toLowerCase();
                const type = station.getAttribute('data-type');
                let show = true;
                
                if(searchTerm && !text.includes(searchTerm)) show = false;
                if(filterType && type && !type.includes(filterType)) show = false;
                
                station.style.display = show ? 'block' : 'none';
            });
        }
        
        function bookStation(stationId) {
            window.location.href = 'dashboard.php?book=' + stationId;
        }
    </script>
</body>
</html>