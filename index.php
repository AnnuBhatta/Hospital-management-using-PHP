<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City General Hospital</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        header {
            background: linear-gradient(to right, #4b6cb7, #182848);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .hospital-name {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .tagline {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .main-content {
            display: flex;
            min-height: 500px;
        }

        .left-panel {
            flex: 1;
            background: #f8f9fa;
            padding: 40px;
            border-right: 1px solid #e9ecef;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            background: white;
        }

        .welcome-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #4b6cb7;
        }

        .login-form {
            max-width: 400px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4b6cb7;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #4b6cb7, #182848);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: linear-gradient(to right, #667eea, #764ba2);
            margin-top: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #4b6cb7;
        }

        footer {
            background: #182848;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }

            .left-panel {
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">CITY GENERAL HOSPITAL</div>
            <h1 class="hospital-name">CITY GENERAL HOSPITAL</h1>
            <p class="tagline">Compassionate Care, Advanced Medicine</p>
        </header>

        <div class="main-content">
            <div class="left-panel">
                <div class="welcome-box">
                    <h2>Welcome to Our Hospital Management System</h2>
                    <p>Experience seamless healthcare management with our state-of-the-art system.</p>

                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">APPT</div>
                            <h3>Online Appointments</h3>
                            <p>Book appointments 24/7</p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">MD</div>
                            <h3>Expert Doctors</h3>
                            <p>Specialist care across departments</p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">BILL</div>
                            <h3>Easy Billing</h3>
                            <p>Transparent pricing</p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">EHR</div>
                            <h3>Digital Records</h3>
                            <p>Secure and accessible</p>
                        </div>
                    </div>
                </div>

                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <p>Doctors</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <p>Emergency</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5000+</div>
                        <p>Patients</p>
                    </div>
                </div>
            </div>

            <div class="right-panel">
                <div class="login-form">
                    <h2>Login to Your Account</h2>
                    <p style="color: #666; margin-bottom: 30px;">Access your healthcare dashboard</p>

                    <form action="login.php" method="POST" id="login-form">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Enter your username" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn">Login</button>

                        <div style="text-align: center; margin: 20px 0;">
                            <span style="color: #666;">Don't have an account? </span>
                            <a href="register.php" style="color: #4b6cb7; text-decoration: none; font-weight: 600;">Register here</a>
                        </div>
                    </form>

                    <div style="margin-top: 30px;">
                        <h3>Quick Links</h3>
                        <div style="display: flex; gap: 10px; margin-top: 15px;">
                            <a href="appointments.php" style="flex: 1;">
                                <button type="button" class="btn btn-secondary">Book Appointment</button>
                            </a>
                            <a href="register.php" style="flex: 1;">
                                <button type="button" class="btn btn-secondary">Create Account</button>
                            </a>
                        </div>
                    </div>

                    <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <h4>Emergency Contacts</h4>
                        <p style="margin-top: 10px; color: #666;">
                            Ambulance: 102<br>
                            Emergency: 108<br>
                            Helpline: 1800-123-4567
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> City General Hospital. All rights reserved.</p>
            <p style="margin-top: 10px; font-size: 0.9em; opacity: 0.8;">
                Address: 123 Healthcare Street, Medical City | Email: info@cityhospital.com | Phone: (123) 456-7890
            </p>
        </footer>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
