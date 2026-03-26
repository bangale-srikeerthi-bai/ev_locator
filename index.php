<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Find EV Charging Stations Near You</title>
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
        
        /* Map styles */
        #home-map {
            height: 500px;
            width: 100%;
            border-radius: 15px;
        }
        
        .map-section {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #e6f3ff, #ffffff);
        }
        
        .map-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .current-location-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 10;
            background: white;
            border: none;
            padding: 12px 18px;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            font-size: 1rem;
            font-weight: bold;
            color: #0066cc;
            transition: all 0.3s;
        }
        
        .current-location-btn:hover {
            background: #0066cc;
            color: white;
            transform: scale(1.05);
        }
        
        .map-legend {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }
        
        .legend-color.green { background-color: #4caf50; }
        .legend-color.red { background-color: #f44336; }
        .legend-color.blue { background-color: #4285f4; }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .hero h1 { font-size: 2rem; }
            .search-container { flex-direction: column; }
            .section-title { font-size: 2rem; }
            #home-map { height: 350px; }
            .map-legend { gap: 1rem; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav style="background: linear-gradient(135deg, #0066cc, #00a1b0); padding: 1rem 2rem; position: fixed; width: 100%; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" style="color: #ffffff; font-size: 1.5rem; font-weight: bold; text-decoration: none;">⚡ EV Locator</a>
            <ul style="display: flex; list-style: none; gap: 2rem;">
                <li><a href="index.php" style="color: #ffffff; text-decoration: none;">Home</a></li>
                <li><a href="about.php" style="color: #ffffff; text-decoration: none;">About Us</a></li>
                <li><a href="services.php" style="color: #ffffff; text-decoration: none;">Services</a></li>
                <li><a href="contact.php" style="color: #ffffff; text-decoration: none;">Contact</a></li>
                                <li><a href="map.php" style="color: #ffffff; text-decoration: none;">Map</a></li>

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
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Find EV Charging Stations Anywhere</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Locate, Charge, and Go - The Smart Way to Power Your Electric Vehicle</p>
            <a href="signup.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #ffffff; color: #0066cc; margin-right: 1rem;">Get Started</a>
            <a href="services.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: transparent; border: 2px solid #ffffff; color: #ffffff;">Learn More</a>
        </div>
    </section>

    <!-- Search Section -->
    <section style="padding: 3rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; display: flex; gap: 1rem;">
                <input type="text" placeholder="Enter location, city, or zip code..." id="searchLocation" style="flex: 1; padding: 1rem; border: 2px solid #e0e0e0; border-radius: 50px; font-size: 1rem;">
                <button onclick="searchStations()" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #0066cc; color: #ffffff;">Find Stations</button>
            </div>
        </div>
    </section>

    <!-- Interactive Map Section -->
    <section class="map-section">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 1rem;">📍 Find Charging Stations Near You</h2>
            <p style="text-align: center; margin-bottom: 2rem; color: #2c3e50;">Interactive map showing EV charging stations in your area - Click on markers for details</p>
            
            <div class="map-container">
                <div id="home-map"></div>
                <button class="current-location-btn" onclick="getUserLocation()">
                    📍 My Location
                </button>
            </div>
            
            <div class="map-legend">
                <div class="legend-item">
                    <div class="legend-color green"></div>
                    <span>Available Stations</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color red"></div>
                    <span>Full / Busy Stations</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color blue"></div>
                    <span>Your Location</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem;">Why Choose EV Locator?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
                    <h3 style="color: #0066cc;">Real-time Availability</h3>
                    <p>Check live status of charging stations near you</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">⚡</div>
                    <h3 style="color: #0066cc;">Multiple Connector Types</h3>
                    <p>CCS, CHAdeMO, NACS - All supported</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                    <h3 style="color: #0066cc;">Transparent Pricing</h3>
                    <p>Compare prices across different stations</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                    <h3 style="color: #0066cc;">Easy Booking</h3>
                    <p>Reserve your charging slot in advance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Stations -->
    <section style="padding: 4rem 2rem; background: #e6f3ff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem;">Popular Charging Stations</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <?php
                $query = "SELECT * FROM ev_stations LIMIT 3";
                $result = mysqli_query($conn, $query);
                $station_images = [
                    'https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=400&h=300&fit=crop',
                    'https://images.unsplash.com/photo-1620401537469-5b6a6c1b3b8c?w=400&h=300&fit=crop',
                    'https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=400&h=300&fit=crop'
                ];
                $counter = 0;
                while($station = mysqli_fetch_assoc($result)):
                ?>
                <div style="background: #ffffff; border-radius: 15px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-top: 3px solid #00a1b0;">
                    <img src="<?php echo $station_images[$counter]; ?>" alt="<?php echo $station['station_name']; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 1rem;">
                    <h3 style="color: #0066cc;"><?php echo $station['station_name']; ?></h3>
                    <p><?php echo substr($station['address'], 0, 100); ?>...</p>
                    <p>Connector: <?php echo $station['connector_type']; ?></p>
                    <p>Price: $<?php echo $station['price_per_kwh']; ?>/kWh</p>
                    <span style="display: inline-block; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem; margin-top: 1rem; background-color: <?php echo $station['available_slots'] > 0 ? '#00a1b0' : '#dc3545'; ?>; color: white;">
                        <?php echo $station['available_slots']; ?> slots available
                    </span>
                </div>
                <?php 
                $counter++;
                endwhile; 
                ?>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem;">How It Works</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">1️⃣</div>
                    <h3 style="color: #0066cc;">Search Location</h3>
                    <p>Enter your location or use GPS to find nearby stations</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">2️⃣</div>
                    <h3 style="color: #0066cc;">Choose Station</h3>
                    <p>Select from nearby charging stations based on your needs</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">3️⃣</div>
                    <h3 style="color: #0066cc;">Book Slot</h3>
                    <p>Reserve your charging time and pay securely online</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">4️⃣</div>
                    <h3 style="color: #0066cc;">Start Charging</h3>
                    <p>Arrive at the station and start charging your vehicle</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section style="background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; padding: 4rem 2rem; text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Go Electric?</h2>
        <p style="margin-bottom: 2rem;">Join thousands of EV owners using EV Locator</p>
        <a href="signup.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; background-color: #ffffff; color: #0066cc; text-decoration: none; font-weight: 600;">Sign Up Now</a>
    </section>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #004d99, #00a1b0); color: #ffffff; padding: 3rem 2rem 1rem;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3>⚡ EV Locator</h3>
                <p>Your trusted partner for EV charging solutions</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <p><a href="about.php" style="color: white; text-decoration: none;">About Us</a></p>
                <p><a href="services.php" style="color: white; text-decoration: none;">Services</a></p>
                <p><a href="contact.php" style="color: white; text-decoration: none;">Contact</a></p>
            </div>
            <div>
                <h4>Contact Info</h4>
                <p>Email: info@evlocator.com</p>
                <p>Phone: (555) 123-4567</p>
                <p>Address: 123 EV Avenue, CA 94025</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places&callback=initHomeMap" async defer></script>
    
    <script>
        let homeMap;
        let homeMarkers = [];
        let homeStations = [];
        let userMarker = null;
        
        // Station data from database
        const homeStationData = [
            <?php
            $query = "SELECT * FROM ev_stations";
            $result = mysqli_query($conn, $query);
            $first = true;
            while($station = mysqli_fetch_assoc($result)) {
                if(!$first) echo ",";
                echo json_encode([
                    'id' => $station['id'],
                    'name' => $station['station_name'],
                    'lat' => floatval($station['latitude']),
                    'lng' => floatval($station['longitude']),
                    'address' => $station['address'],
                    'connector' => $station['connector_type'],
                    'price' => floatval($station['price_per_kwh']),
                    'available_slots' => intval($station['available_slots']),
                    'hours' => $station['operating_hours']
                ]);
                $first = false;
            }
            ?>
        ];
        
        homeStations = homeStationData;
        
        function initHomeMap() {
            // Default center (USA)
            const defaultCenter = { lat: 39.8283, lng: -98.5795 };
            
            homeMap = new google.maps.Map(document.getElementById("home-map"), {
                zoom: 4,
                center: defaultCenter,
                styles: [
                    {
                        featureType: "poi",
                        elementType: "labels",
                        stylers: [{ visibility: "off" }]
                    }
                ]
            });
            
            // Add markers for all stations
            addHomeMarkers(homeStations);
        }
        
        function addHomeMarkers(stationsToShow) {
            // Clear existing markers
            homeMarkers.forEach(marker => marker.setMap(null));
            homeMarkers = [];
            
            // Add new markers
            stationsToShow.forEach(station => {
                if (station.lat && station.lng) {
                    const marker = new google.maps.Marker({
                        position: { lat: station.lat, lng: station.lng },
                        map: homeMap,
                        title: station.name,
                        icon: {
                            url: station.available_slots > 0 ? 
                                'https://maps.google.com/mapfiles/ms/icons/green-dot.png' : 
                                'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                            scaledSize: new google.maps.Size(35, 35)
                        }
                    });
                    
                    // Create info window content
                    const infoWindow = new google.maps.InfoWindow({
                        content: `
                            <div style="max-width: 280px;">
                                <h3 style="color: #0066cc; margin: 0 0 8px 0;">⚡ ${station.name}</h3>
                                <p style="margin: 5px 0;"><strong>📍 Address:</strong> ${station.address.substring(0, 80)}</p>
                                <p style="margin: 5px 0;"><strong>🔌 Connector:</strong> ${station.connector}</p>
                                <p style="margin: 5px 0;"><strong>💰 Price:</strong> $${station.price}/kWh</p>
                                <p style="margin: 5px 0;"><strong>📦 Slots:</strong> ${station.available_slots} available</p>
                                <p style="margin: 5px 0;"><strong>🕐 Hours:</strong> ${station.hours}</p>
                                <a href="services.php?search=${encodeURIComponent(station.name)}" style="display: inline-block; margin-top: 10px; padding: 8px 15px; background: linear-gradient(135deg, #0066cc, #00a1b0); color: white; text-decoration: none; border-radius: 25px; font-size: 13px;">View Details →</a>
                            </div>
                        `
                    });
                    
                    marker.addListener("click", () => {
                        infoWindow.open(homeMap, marker);
                    });
                    
                    homeMarkers.push(marker);
                }
            });
        }
        
        function getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };
                        homeMap.setCenter(userLocation);
                        homeMap.setZoom(12);
                        
                        // Remove existing user marker if any
                        if (userMarker) {
                            userMarker.setMap(null);
                        }
                        
                        // Add marker for user's location
                        userMarker = new google.maps.Marker({
                            position: userLocation,
                            map: homeMap,
                            title: "Your Location",
                            icon: {
                                url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                                scaledSize: new google.maps.Size(40, 40)
                            },
                            animation: google.maps.Animation.BOUNCE
                        });
                        
                        // Stop bouncing after 1 second
                        setTimeout(() => {
                            userMarker.setAnimation(null);
                        }, 1000);
                        
                        // Find and show nearby stations within 10km
                        const nearbyStations = homeStations.filter(station => {
                            if (!station.lat || !station.lng) return false;
                            const distance = getDistanceFromLatLonInKm(
                                userLocation.lat, userLocation.lng,
                                station.lat, station.lng
                            );
                            return distance <= 10;
                        });
                        
                        if (nearbyStations.length > 0) {
                            addHomeMarkers(nearbyStations);
                            // Show notification
                            showNotification(`Found ${nearbyStations.length} stations within 10km of your location!`, 'success');
                        } else {
                            addHomeMarkers(homeStations);
                            showNotification('No stations found within 10km. Showing all stations.', 'info');
                        }
                    },
                    () => {
                        showNotification('Unable to get your location. Please check your browser settings.', 'error');
                    }
                );
            } else {
                showNotification('Geolocation is not supported by your browser.', 'error');
            }
        }
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.position = 'fixed';
            notification.style.bottom = '20px';
            notification.style.left = '20px';
            notification.style.backgroundColor = type === 'success' ? '#00a1b0' : (type === 'error' ? '#f44336' : '#0066cc');
            notification.style.color = 'white';
            notification.style.padding = '12px 20px';
            notification.style.borderRadius = '10px';
            notification.style.zIndex = '1000';
            notification.style.boxShadow = '0 2px 10px rgba(0,0,0,0.2)';
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }
        
        function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = deg2rad(lat2 - lat1);
            const dLon = deg2rad(lon2 - lon1);
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }
        
        function deg2rad(deg) {
            return deg * (Math.PI/180);
        }
        
        function searchStations() {
            var location = document.getElementById('searchLocation').value;
            if(location) {
                window.location.href = 'services.php?search=' + location;
            }
        }
    </script>
</body>
</html>