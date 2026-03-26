<?php include 'config.php';
if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // Check if email exists
    $check = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);
    
    if(mysqli_num_rows($result) > 0) {
        $error = 'Email already registered';
    } else {
        $query = "INSERT INTO users (fullname, email, password, phone, user_type) 
                  VALUES ('$fullname', '$email', '$password', '$phone', 'user')";
        
        if(mysqli_query($conn, $query)) {
            $success = 'Account created successfully! Please login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - <?php echo SITE_NAME; ?></title>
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
            .form-container { padding: 1.5rem; margin: 1rem; }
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
                <li><a href="login.php" style="color: #ffffff; text-decoration: none;">Login</a></li>
                <li><a href="signup.php" style="color: #ffffff; text-decoration: none;">Sign Up</a></li>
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
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Join EV Locator 🚗</h1>
            <p style="font-size: 1.2rem;">Start your electric journey with us today</p>
        </div>
    </section>

    <!-- Sign Up Form -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <div style="max-width: 550px; margin: 0 auto; background: #ffffff; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <h2 style="text-align: center; margin-bottom: 2rem; color: #0066cc;">📝 Create Your Account</h2>
                
                <?php if($error): ?>
                    <div style="background: #f44336; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center;">
                        ❌ <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div style="background: #00a1b0; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center;">
                        ✅ <?php echo $success; ?> <a href="login.php" style="color: white; text-decoration: underline;">Login here</a>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">👤 Full Name *</label>
                        <input type="text" name="fullname" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">📧 Email Address *</label>
                        <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">📞 Phone Number *</label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">🔒 Password *</label>
                        <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                        <p style="font-size: 0.8rem; color: #7f8c8d; margin-top: 0.3rem;">Password must be at least 6 characters</p>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">✓ Confirm Password *</label>
                        <input type="password" name="confirm_password" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" required style="width: auto;"> 
                            <span style="color: #2c3e50;">I agree to the <a href="#" style="color: #00a1b0;">Terms of Service</a> and <a href="#" style="color: #00a1b0;">Privacy Policy</a></span>
                        </label>
                    </div>
                    
                    <button type="submit" style="width: 100%; padding: 1rem; border-radius: 50px; border: none; font-size: 1rem; font-weight: 600; background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; cursor: pointer; transition: all 0.3s; margin-bottom: 1rem;">
                        🚀 Sign Up Now
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
                    <p style="color: #2c3e50;">Already have an account? <a href="login.php" style="color: #00a1b0; text-decoration: none; font-weight: bold;">Login here →</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2rem; color: #0066cc; margin-bottom: 3rem;">Why Join EV Locator? ⚡</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔍</div>
                    <h3 style="color: #0066cc;">Find Stations Easily</h3>
                    <p>Locate nearest charging stations with real-time updates</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💰</div>
                    <h3 style="color: #0066cc;">Best Prices</h3>
                    <p>Compare rates and save money on every charge</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📅</div>
                    <h3 style="color: #0066cc;">Easy Booking</h3>
                    <p>Reserve your charging slot in advance</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⭐</div>
                    <h3 style="color: #0066cc;">Rate & Review</h3>
                    <p>Share your experience and help others</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2rem; color: #0066cc; margin-bottom: 3rem;">Membership Benefits ✨</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #ffffff; border-radius: 15px;">
                    <div style="font-size: 2rem;">🎯</div>
                    <div>
                        <h3 style="color: #0066cc;">Free Basic Membership</h3>
                        <p>Access to all basic features at no cost</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #ffffff; border-radius: 15px;">
                    <div style="font-size: 2rem;">📊</div>
                    <div>
                        <h3 style="color: #0066cc;">Track Your Savings</h3>
                        <p>Monitor your charging history and savings</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #ffffff; border-radius: 15px;">
                    <div style="font-size: 2rem;">🔔</div>
                    <div>
                        <h3 style="color: #0066cc;">Smart Notifications</h3>
                        <p>Get alerts about station availability</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2rem; color: #0066cc; margin-bottom: 3rem;">Our Community Numbers 📊</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">500+</div>
                    <p>Charging Stations</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">10,000+</div>
                    <p>Active Users</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">50,000+</div>
                    <p>Charging Sessions</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #0066cc, #00a1b0); border-radius: 15px; color: white;">
                    <div style="font-size: 2.5rem; font-weight: bold;">500+</div>
                    <p>Tons CO2 Saved</p>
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
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Go Electric? 🌱</h2>
            <p style="margin-bottom: 2rem;">Join thousands of EV owners and start saving today!</p>
            <a href="signup.php" style="display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; font-weight: 600; background-color: #ffffff; color: #0066cc;">Create Free Account →</a>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #004d99, #00a1b0); color: #ffffff; padding: 3rem 2rem 1rem; margin-top: 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="margin-bottom: 1rem;">⚡ EV Locator</h3>
                <p>Your trusted partner for EV charging solutions</p>
                <div style="font-size: 2rem; margin-top: 1rem;">⚡🔌</div>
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
                <div style="font-size: 2rem; margin-top: 0.5rem;">🔌⚡</div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; 2024 EV Locator. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>