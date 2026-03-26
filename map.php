<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EV Station Map - <?php echo SITE_NAME; ?></title>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .hero h1 { font-size: 1.5rem; }
            .sidebar { width: 100%; max-height: 300px; overflow-y: auto; }
            .map-container { height: 50vh; }
        }
        
        /* Map container styles */
        #map {
            height: calc(100vh - 80px);
            width: 100%;
            border-radius: 10px;
        }
        
        .map-container {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }
        
        .station-info-window {
            max-width: 300px;
        }
        
        .station-info-window h3 {
            color: #0066cc;
            margin-bottom: 0.5rem;
        }
        
        .station-info-window p {
            margin: 0.3rem 0;
            font-size: 0.9rem;
        }
        
        .book-btn {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #0066cc, #00a1b0);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .book-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0,102,204,0.3);
        }
        
        .filter-section {
            background: white;
            padding: 1rem;
            border-radius: 15px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filter-group {
            margin-bottom: 1rem;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #0066cc;
        }
        
        .filter-group select, .filter-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        
        .station-list-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .station-list-item:hover {
            background: #e6f3ff;
            transform: translateX(5px);
        }
        
        .station-list-item h4 {
            color: #0066cc;
            margin-bottom: 0.3rem;
        }
        
        .station-list-item p {
            font-size: 0.85rem;
            color: #666;
        }
        
        .availability-badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-top: 0.3rem;
        }
        
        .available {
            background-color: #00a1b0;
            color: white;
        }
        
        .unavailable {
            background-color: #dc3545;
            color: white;
        }
        
        .loading {
            text-align: center;
            padding: 2rem;
            color: #0066cc;
        }
        
        .current-location-btn {
            background: white;
            border: none;
            padding: 0.8rem;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            transition: all 0.3s;
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .current-location-btn:hover {
            transform: scale(1.05);
            background: #0066cc;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav style="background: linear-gradient(135deg, #0066cc, #00a1b0); padding: 1rem 2rem; position: fixed; width: 100%; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" style="color: #ffffff; font-size: 1.5rem; font-weight: bold; text-decoration: none;">🗺️ EV Locator Map</a>
            <ul style="display: flex; list-style: none; gap: 2rem;">
                <li><a href="index.php" style="color: #ffffff; text-decoration: none;">Home</a></li>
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

    <!-- Main Content -->
    <div style="padding-top: 80px;">
        <div class="container" style="max-width: 1400px; margin: 0 auto; padding: 1rem;">
            <div style="display: grid; grid-template-columns: 350px 1fr; gap: 1.5rem;">
                <!-- Sidebar with Filters and Station List -->
                <div class="sidebar">
                    <div class="filter-section">
                        <h3 style="color: #0066cc; margin-bottom: 1rem;">🔍 Filter Stations</h3>
                        <div class="filter-group">
                            <label>🔌 Connector Type</label>
                            <select id="connectorFilter">
                                <option value="all">All Connectors</option>
                                <option value="CCS">CCS</option>
                                <option value="CHAdeMO">CHAdeMO</option>
                                <option value="NACS">NACS</option>
                                <option value="Type 2">Type 2</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>⚡ Charging Speed</label>
                            <select id="speedFilter">
                                <option value="all">All Speeds</option>
                                <option value="Level 2">Level 2</option>
                                <option value="DC Fast Charging">DC Fast Charging</option>
                                <option value="Ultra Fast Charging">Ultra Fast Charging</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>💰 Max Price ($/kWh)</label>
                            <input type="range" id="priceFilter" min="0" max="1" step="0.05" value="1">
                            <span id="priceValue">$1.00</span>
                        </div>
                        <div class="filter-group">
                            <label>📦 Availability</label>
                            <select id="availabilityFilter">
                                <option value="all">All Stations</option>
                                <option value="available">Available Only</option>
                            </select>
                        </div>
                        <button onclick="applyFilters()" style="width: 100%; padding: 0.8rem; background: linear-gradient(135deg, #0066cc, #00a1b0); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold;">
                            Apply Filters
                        </button>
                    </div>
                    
                    <div>
                        <h3 style="color: #0066cc; margin-bottom: 1rem;">📍 Nearby Stations</h3>
                        <div id="stationList">
                            <div class="loading">Loading stations...</div>
                        </div>
                    </div>
                </div>
                
                <!-- Map Container -->
                <div class="map-container" style="position: relative;">
                    <div id="map" style="height: calc(100vh - 100px);"></div>
                    <button class="current-location-btn" onclick="getUserLocation()" title="My Location">
                        📍
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #004d99, #00a1b0); color: #ffffff; padding: 2rem 2rem 1rem; margin-top: 2rem;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="margin-bottom: 1rem;">🗺️ EV Locator Map</h3>
                <p>Find EV charging stations anywhere</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Quick Links</h4>
                <p><a href="index.php" style="color: white; text-decoration: none;">Home</a></p>
                <p><a href="services.php" style="color: white; text-decoration: none;">Services</a></p>
                <p><a href="contact.php" style="color: white; text-decoration: none;">Contact</a></p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Contact Info</h4>
                <p>📧 info@evlocator.com</p>
                <p>📞 (555) 123-4567</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places&callback=initMap" async defer></script>
    
    <script>
        let map;
        let markers = [];
        let stations = [];
        let infoWindow;
        
        // Sample station data (in production, fetch from database)
        const stationData = [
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
                    'speed' => $station['charging_speed'],
                    'price' => floatval($station['price_per_kwh']),
                    'available_slots' => intval($station['available_slots']),
                    'total_slots' => intval($station['total_slots']),
                    'amenities' => $station['amenities'],
                    'hours' => $station['operating_hours']
                ]);
                $first = false;
            }
            ?>
        ];
        
        stations = stationData;
        
        function initMap() {
            // Default center (USA)
            const defaultCenter = { lat: 39.8283, lng: -98.5795 };
            
            map = new google.maps.Map(document.getElementById("map"), {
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
            
            infoWindow = new google.maps.InfoWindow();
            
            // Add markers for all stations
            addMarkers(stations);
            
            // Try to get user's location
            getUserLocation();
        }
        
        function addMarkers(stationsToShow) {
            // Clear existing markers
            markers.forEach(marker => marker.setMap(null));
            markers = [];
            
            // Update station list
            updateStationList(stationsToShow);
            
            // Add new markers
            stationsToShow.forEach(station => {
                if (station.lat && station.lng) {
                    const marker = new google.maps.Marker({
                        position: { lat: station.lat, lng: station.lng },
                        map: map,
                        title: station.name,
                        icon: getMarkerIcon(station.available_slots > 0)
                    });
                    
                    // Create info window content
                    const content = `
                        <div class="station-info-window">
                            <h3>${station.name}</h3>
                            <p>📍 ${station.address}</p>
                            <p>🔌 ${station.connector}</p>
                            <p>⚡ ${station.speed}</p>
                            <p>💰 $${station.price}/kWh</p>
                            <p>📦 ${station.available_slots}/${station.total_slots} slots available</p>
                            <p>✨ ${station.amenities}</p>
                            <p>🕐 ${station.hours}</p>
                            ${station.available_slots > 0 ? 
                                `<a href="dashboard.php?book=${station.id}" class="book-btn">Book Now →</a>` : 
                                '<p style="color: #dc3545;">Fully Booked</p>'}
                        </div>
                    `;
                    
                    marker.addListener("click", () => {
                        infoWindow.setContent(content);
                        infoWindow.open(map, marker);
                    });
                    
                    markers.push(marker);
                }
            });
        }
        
        function getMarkerIcon(isAvailable) {
            return {
                url: isAvailable ? 
                    'https://maps.google.com/mapfiles/ms/icons/green-dot.png' : 
                    'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                scaledSize: new google.maps.Size(40, 40)
            };
        }
        
        function updateStationList(stationsToShow) {
            const listContainer = document.getElementById('stationList');
            
            if (stationsToShow.length === 0) {
                listContainer.innerHTML = '<div style="text-align: center; padding: 2rem;">No stations found</div>';
                return;
            }
            
            let html = '';
            stationsToShow.forEach(station => {
                html += `
                    <div class="station-list-item" onclick="focusOnStation(${station.lat}, ${station.lng}, '${station.name}')">
                        <h4>${station.name}</h4>
                        <p>📍 ${station.address.substring(0, 60)}...</p>
                        <p>🔌 ${station.connector} | ⚡ ${station.speed}</p>
                        <p>💰 $${station.price}/kWh</p>
                        <span class="availability-badge ${station.available_slots > 0 ? 'available' : 'unavailable'}">
                            ${station.available_slots > 0 ? '✅ Available' : '❌ Unavailable'}
                        </span>
                    </div>
                `;
            });
            
            listContainer.innerHTML = html;
        }
        
        function focusOnStation(lat, lng, name) {
            map.setCenter({ lat: lat, lng: lng });
            map.setZoom(15);
            
            // Find and open the info window for this station
            const station = stations.find(s => s.lat === lat && s.lng === lng);
            if (station) {
                const marker = markers.find(m => m.getPosition().lat() === lat && m.getPosition().lng() === lng);
                if (marker) {
                    google.maps.event.trigger(marker, 'click');
                }
            }
        }
        
        function getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };
                        map.setCenter(userLocation);
                        map.setZoom(12);
                        
                        // Add a marker for user's location
                        new google.maps.Marker({
                            position: userLocation,
                            map: map,
                            title: "Your Location",
                            icon: {
                                url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                                scaledSize: new google.maps.Size(40, 40)
                            }
                        });
                        
                        // Find nearby stations
                        findNearbyStations(userLocation);
                    },
                    () => {
                        console.log("Error: The Geolocation service failed.");
                    }
                );
            } else {
                console.log("Error: Your browser doesn't support geolocation.");
            }
        }
        
        function findNearbyStations(userLocation) {
            const nearbyStations = stations.filter(station => {
                if (!station.lat || !station.lng) return false;
                const distance = getDistanceFromLatLonInKm(
                    userLocation.lat, userLocation.lng,
                    station.lat, station.lng
                );
                return distance <= 10; // Within 10 km
            });
            
            if (nearbyStations.length > 0) {
                addMarkers(nearbyStations);
            }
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
        
        function applyFilters() {
            const connector = document.getElementById('connectorFilter').value;
            const speed = document.getElementById('speedFilter').value;
            const maxPrice = parseFloat(document.getElementById('priceFilter').value);
            const availability = document.getElementById('availabilityFilter').value;
            
            let filtered = stations.filter(station => {
                if (connector !== 'all' && !station.connector.includes(connector)) return false;
                if (speed !== 'all' && station.speed !== speed) return false;
                if (station.price > maxPrice) return false;
                if (availability === 'available' && station.available_slots === 0) return false;
                return true;
            });
            
            addMarkers(filtered);
            
            // Update price display
            document.getElementById('priceValue').innerText = `$${maxPrice.toFixed(2)}`;
        }
        
        // Update price display on slider change
        document.addEventListener('DOMContentLoaded', () => {
            const priceSlider = document.getElementById('priceFilter');
            if (priceSlider) {
                priceSlider.addEventListener('input', (e) => {
                    document.getElementById('priceValue').innerText = `$${parseFloat(e.target.value).toFixed(2)}`;
                });
            }
        });
    </script>
</body>
</html>