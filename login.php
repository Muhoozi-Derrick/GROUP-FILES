<?php
// Initialize feedback message variable
$message = "";
$message_class = "";

// ii. Properly use PHP variables and $_POST to retrieve form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieving data from the POST array
    $email = $_POST['email'];
    $password = $_POST['password'];

    // iii. Use conditional logic to validate login credentials
    // For this assignment, we are using hardcoded credentials as an example
    if ($email === "student@example.com" && $password === "password123") {
        // iv. Display appropriate feedback messages
        $message = "Login successful! Welcome back.";
        $message_class = "success";
    } else {
        // iv. Display appropriate feedback messages
        $message = "Invalid login. Please check your email and password.";
        $message_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nestora - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-orange: #f5a623;
            --dark-blue: #0f172a;
            --text-gray: #64748b;
            --border-color: #e2e8f0;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8fafc;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header Navigation */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 80px;
            background: var(--white);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 20px;
            color: var(--dark-blue);
        }

        .logo-icon {
            background: var(--primary-orange);
            color: white;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-gray);
            font-size: 14px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--dark-blue);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .phone-number {
            font-size: 14px;
            color: var(--dark-blue);
            font-weight: 500;
        }

        .register-btn {
            background: var(--primary-orange);
            color: white;
            padding: 10px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(245, 166, 35, 0.3);
        }

        /* Main Content Container */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-card {
            display: flex;
            width: 1000px;
            max-width: 100%;
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        /* Left Side - Hero Section */
        .hero-section {
            flex: 1;
            background: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.8)),
                url(./images/why4.jpg);
            background-size: cover;
            background-position: center;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: white;
        }

        .badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
            width: fit-content;
        }

        .hero-section h1 {
            font-size: 32px;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero-section p {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .stats-row {
            display: flex;
            gap: 40px;
        }

        .stat-item h3 {
            font-size: 24px;
        }

        .stat-item span {
            font-size: 12px;
            opacity: 0.7;
        }

        /* Right Side - Form Section */
        .form-section {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
        }

        .form-header h2 {
            font-size: 28px;
            color: var(--dark-blue);
            margin-bottom: 8px;
        }

        .form-header p {
            color: var(--text-gray);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }

        .social-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .social-btn:hover {
            background: #f1f5f9;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin-bottom: 25px;
            color: #cbd5e1;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider span {
            padding: 0 10px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark-blue);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 40px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            background: #fcfcfd;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            font-size: 14px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-gray);
        }

        .forgot-link {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
        }

        .sign-in-btn {
            width: 100%;
            padding: 14px;
            background: var(--dark-blue);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 25px;
        }

        .signup-prompt {
            text-align: center;
            font-size: 13px;
            color: var(--text-gray);
        }

        .signup-prompt a {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
        }

        /* Footer */
        .footer {
            display: flex;
            justify-content: space-between;
            padding: 20px 80px;
            font-size: 12px;
            color: var(--text-gray);
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            text-decoration: none;
            color: var(--text-gray);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .hero-section {
                display: none;
            }

            .header {
                padding: 20px;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo-section">
            <div class="logo-icon">❖</div>
            <span>EZstay</span>
        </div>
        <nav class="nav-links">
            <a href="./home.php">Home</a>
            <a href="./about.php">About us</a>
            <a href="./Find a plce.php">Properties</a>
            <a href="#">Services</a>
        </nav>
    </header>

    <main class="main-container">
        <div class="login-card">
            <div class="hero-section">
                <span class="badge">★ Premium Real Estate</span>
                <h1>Discover Homes Built on<br>Trust & Elegance</h1>
                <p>Join our exclusive network to access premium listings, personalized recommendations, and expert
                    guidance.</p>
                <div class="stats-row">
                    <div class="stat-item">
                        <h3>500+</h3>
                        <span>Premium Homes</span>
                    </div>
                    <div class="stat-item">
                        <h3>98%</h3>
                        <span>Client Satisfaction</span>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-header">
                    <h2>Welcome Back</h2>
                    <p>Please enter your details to sign in.</p>
                </div>

                <div class="social-login">
                    <button class="social-btn">
                        <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="18"
                            alt="Google">
                        Continue with Google
                    </button>
                    <button class="social-btn">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" width="16"
                            alt="Apple">
                        Continue with Apple
                    </button>
                </div>

                <div class="divider">
                    <span>or sign in with email</span>
                </div>

                <form method="POST" action="login_process.php">
                    <div class="input-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">✉</span>
                            <input type="email" placeholder="Enter your email">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" placeholder="Enter your password">
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox"> Remember for 30 days
                        </label>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="sign-in-btn">Sign In</button>
                </form>

                <p class="signup-prompt">
                    Don't have an account? <a href="./register.php">Sign up for free</a>
                </p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>© 2026 EZstay Real Estate. All rights reserved.</p>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Help Center</a>
        </div>
    </footer>

</body>

</html>