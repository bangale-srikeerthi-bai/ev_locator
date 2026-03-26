<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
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
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">About EV Locator</h1>
            <p style="font-size: 1.2rem;">Driving the future of sustainable transportation</p>
        </div>
    </section>

    <!-- Our Story -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Our Story</h2>
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=400&fit=crop" alt="EV Story" style="width: 100%; height: 300px; object-fit: cover; border-radius: 15px; margin-bottom: 2rem;">
                <p style="font-size: 1.1rem; line-height: 1.8; color: #2c3e50;">Founded in 2024, EV Locator was born from a simple idea: make EV charging as easy and accessible as possible. We saw the growing need for a reliable platform that connects EV owners with charging stations, and we built a solution that does exactly that.</p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=80&h=80&fit=crop" alt="Mission" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Our Mission</h3>
                    <p style="color: #2c3e50;">To accelerate the adoption of electric vehicles by providing the most comprehensive and user-friendly charging station locator platform.</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=80&h=80&fit=crop" alt="Vision" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Our Vision</h3>
                    <p style="color: #2c3e50;">A world where electric vehicle charging is seamless, accessible, and convenient for everyone, everywhere.</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=80&h=80&fit=crop" alt="Values" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Our Values</h3>
                    <p style="color: #2c3e50;">Sustainability, Innovation, Customer First, Transparency, and Environmental Responsibility.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Offer -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">What We Offer</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=60&h=60&fit=crop" alt="Database" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Comprehensive Database</h3>
                    <p>Access to thousands of charging stations across the country</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=60&h=60&fit=crop" alt="Real-time" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Real-time Updates</h3>
                    <p>Live availability status of charging points</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=60&h=60&fit=crop" alt="Price" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Price Comparison</h3>
                    <p>Find the most affordable charging options</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 1rem;">
                        <img src="https://images.unsplash.com/photo-1620401537469-5b6a6c1b3b8c?w=60&h=60&fit=crop" alt="Connectors" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Multiple Connectors</h3>
                    <p>Support for all major connector types</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Our Leadership Team</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John Anderson" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 1rem; object-fit: cover;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">John Anderson</h3>
                    <p style="color: #00a1b0; font-weight: bold;">CEO & Founder</p>
                    <p style="margin-top: 0.5rem;">EV enthusiast with 15+ years in sustainable tech</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sarah Chen" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 1rem; object-fit: cover;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Sarah Chen</h3>
                    <p style="color: #00a1b0; font-weight: bold;">CTO</p>
                    <p style="margin-top: 0.5rem;">Tech innovator focused on green solutions</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Michael Rodriguez" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 1rem; object-fit: cover;">
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Michael Rodriguez</h3>
                    <p style="color: #00a1b0; font-weight: bold;">Head of Operations</p>
                    <p style="margin-top: 0.5rem;">Ensuring seamless station partnerships</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Our Impact</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">500+</div>
                    <p style="margin-top: 0.5rem;">Charging Stations</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">10,000+</div>
                    <p style="margin-top: 0.5rem;">Active Users</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">50,000+</div>
                    <p style="margin-top: 0.5rem;">Charging Sessions</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">500+</div>
                    <p style="margin-top: 0.5rem;">Tons CO2 Saved</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section style="background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; padding: 4rem 2rem; text-align: center; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;">
            <img src="https://images.unsplash.com/photo-1593948361365-4a5f4ea7c4b6?w=1920&h=400&fit=crop" 
                 alt="EV Charging" 
                 style="width: 100%; height: 100%; object-fit: cover; opacity: 0.15;">
        </div>
        <div style="position: relative; z-index: 1;">
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">Join Our Community</h2>
            <p style="margin-bottom: 2rem;">Be part of the electric revolution</p>
            <a href="signup.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #ffffff; color: #0066cc;">Sign Up Today</a>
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
</body>
</html>