<?php include 'config.php';
if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_type'] = $user['user_type'];
            
            if($user['user_type'] == 'admin') {
                header('Location: admindashboard.php');
            } else {
                header('Location: dashboard.php');
            }
            exit();
        } else {
            $error = 'Invalid password';
        }
    } else {
        $error = 'Email not found';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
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
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Welcome Back! 👋</h1>
            <p style="font-size: 1.2rem;">Login to access your EV Locator dashboard</p>
        </div>
    </section>

    <!-- Login Form -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <div style="max-width: 500px; margin: 0 auto; background: #ffffff; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <h2 style="text-align: center; margin-bottom: 2rem; color: #0066cc;">🔐 Login to Your Account</h2>
                
                <?php if($error): ?>
                    <div style="background: #f44336; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center;">
                        ❌ <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">📧 Email Address</label>
                        <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50;">🔒 Password</label>
                        <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" style="width: auto;"> 
                            <span style="color: #2c3e50;">Remember me</span>
                        </label>
                    </div>
                    
                    <button type="submit" style="width: 100%; padding: 1rem; border-radius: 50px; border: none; font-size: 1rem; font-weight: 600; background: linear-gradient(135deg, #0066cc, #00a1b0); color: #ffffff; cursor: pointer; transition: all 0.3s; margin-bottom: 1rem;">
                        🚀 Login
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
                    <p style="color: #2c3e50;">Don't have an account? <a href="signup.php" style="color: #00a1b0; text-decoration: none; font-weight: bold;">Sign up here</a></p>
                    <p style="margin-top: 0.5rem;"><a href="forgot_password.php" style="color: #0066cc; text-decoration: none;">Forgot Password? 🔑</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section style="padding: 4rem 2rem; background: #ffffff;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2rem; color: #0066cc; margin-bottom: 3rem;">Why Choose EV Locator? ✨</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔍</div>
                    <h3 style="color: #0066cc;">Real-time Availability</h3>
                    <p>Check live status of charging stations</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⚡</div>
                    <h3 style="color: #0066cc;">Fast Charging</h3>
                    <p>Multiple connector types supported</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💰</div>
                    <h3 style="color: #0066cc;">Best Prices</h3>
                    <p>Compare and save on charging</p>
                </div>
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 15px;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📱</div>
                    <h3 style="color: #0066cc;">Easy Booking</h3>
                    <p>Reserve slots in advance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section style="padding: 4rem 2rem; background: linear-gradient(135deg, #e6f3ff, #ffffff);">
        <div class="container">
            <h2 style="text-align: center; font-size: 2rem; color: #0066cc; margin-bottom: 3rem;">What Our Users Say 💬</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                    <p>"Best EV charging locator app! Very easy to use."</p>
                    <h4 style="color: #0066cc; margin-top: 1rem;">- John D.</h4>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                    <p>"Real-time availability feature is a lifesaver!"</p>
                    <h4 style="color: #0066cc; margin-top: 1rem;">- Sarah M.</h4>
                </div>
                <div style="text-align: center; padding: 2rem; background: #ffffff; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                    <p>"Great pricing and easy booking process."</p>
                    <h4 style="color: #0066cc; margin-top: 1rem;">- Michael R.</h4>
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
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">New to EV Locator? 🚗</h2>
            <p style="margin-bottom: 2rem;">Join thousands of EV owners and start your electric journey today!</p>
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