<?php include 'config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Here you would typically send an email or save to database
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo SITE_NAME; ?></title>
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
            .form-container { padding: 1.5rem; }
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
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Contact Us</h1>
            <p style="font-size: 1.2rem;">We'd love to hear from you! Get in touch with our team</p>
        </div>
    </section>

    <!-- Contact Info -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📍</div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Our Location</h3>
                    <p>123 EV Avenue<br>Silicon Valley, CA 94025<br>United States</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📞</div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Phone Numbers</h3>
                    <p>Main: (555) 123-4567<br>Support: (555) 987-6543<br>Mon-Fri: 9AM - 6PM</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">✉️</div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Email Addresses</h3>
                    <p>General: info@evlocator.com<br>Support: support@evlocator.com<br>Partnerships: partners@evlocator.com</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">⏰</div>
                    <h3 style="color: #0066cc; margin-bottom: 1rem;">Business Hours</h3>
                    <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Send Us a Message</h2>
            <?php if(isset($success)): ?>
                <div style="background: #00a1b0; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center;">
                    ✅ Thank you for contacting us! We'll get back to you soon.
                </div>
            <?php endif; ?>
            <div style="max-width: 800px; margin: 0 auto; background: #ffffff; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <form method="POST" action="">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">Full Name *</label>
                        <input type="text" name="name" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">Email Address *</label>
                        <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">Phone Number</label>
                        <input type="tel" name="phone" style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">Subject *</label>
                        <input type="text" name="subject" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">Message *</label>
                        <textarea name="message" rows="5" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; font-family: inherit;"></textarea>
                    </div>
                    <button type="submit" style="width: 100%; padding: 1rem; border-radius: 50px; border: none; font-size: 1rem; font-weight: 600; background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; cursor: pointer; transition: all 0.3s;">📧 Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Find Us Here</h2>
            <div style="background: linear-gradient(135deg, #e6f3ff, #ffffff); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🗺️</div>
                    <p style="color: #0066cc;">Interactive Map Will Load Here</p>
                    <p style="color: #00a1b0; font-size: 0.9rem;">123 EV Avenue, Silicon Valley, CA</p>
                </div>
                <!-- You can embed Google Maps here -->
            </div>
        </div>
    </section>

    <!-- Support Team -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Our Support Team</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">👩‍💼</div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Customer Support</h3>
                    <p>For general inquiries and assistance</p>
                    <p style="color: #00a1b0; margin-top: 0.5rem;">support@evlocator.com</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🔧</div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Technical Support</h3>
                    <p>For technical issues and bug reports</p>
                    <p style="color: #00a1b0; margin-top: 0.5rem;">tech@evlocator.com</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🤝</div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Partnerships</h3>
                    <p>For business collaborations</p>
                    <p style="color: #00a1b0; margin-top: 0.5rem;">partners@evlocator.com</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Contact -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.5rem; color: #0066cc; margin-bottom: 3rem; position: relative;">Before Contacting Us</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Check Our FAQ</h3>
                    <p>Many questions are answered in our FAQ section</p>
                    <a href="services.php#faq" style="display: inline-block; margin-top: 1rem; padding: 0.8rem 2rem; border-radius: 50px; background: linear-gradient(135deg, #0066cc, #00a1b0); color: white; text-decoration: none;">View FAQs</a>
                </div>
                <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 15px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💬</div>
                    <h3 style="color: #0066cc; margin-bottom: 0.5rem;">Live Chat</h3>
                    <p>Chat with our support team in real-time</p>
                    <button style="margin-top: 1rem; padding: 0.8rem 2rem; border-radius: 50px; background: linear-gradient(135deg, #0066cc, #00a1b0); color: white; border: none; cursor: pointer;">Start Chat</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #004d99, #00a1b0); color: #ffffff; padding: 3rem 2rem 1rem; margin-top: 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="margin-bottom: 1rem;">⚡ EV Locator</h3>
                <p>Your trusted partner for EV charging solutions</p>
                <div style="font-size: 2rem; margin-top: 1rem;">⚡</div>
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
                <p>📧 info@evlocator.com</p>
                <p>📞 (555) 123-4567</p>
                <p>📍 123 EV Avenue, CA 94025</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Follow Us</h4>
                <p>📘 Facebook | 🐦 Twitter | 📸 Instagram</p>
                <div style="font-size: 2rem; margin-top: 0.5rem;">📱</div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>