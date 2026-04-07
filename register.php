<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropEasy - Create Account</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #1e3a8a;
      --accent-blue: #6376ab;
      --light-gray: #f3f4f6;
      --text-dark: #1f2937;
      --text-muted: #6b7280;
      --border-color: #d1d5db;
    }

    * {
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: var(--light-gray);
      margin: auto;
      padding: 10px;
      /* display: flex; */
      align-items: center;
      justify-content: center;
      /* min-height: 100vh; */
      height: fit-content;
    }

    .main-wrapper {
      margin-left: auto;
      margin-right: auto;
      margin-bottom: 20px;
      display: flex;
      width: 100%;
      max-width: 1200px;
      background: white;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
      border-radius: 4px;
      overflow: hidden;
    }

    /* Left Branding Side */
    .brand-section {
      flex: 1;
      background-image: url(./images/reg.jpg);
      background-size: cover;
      background-position: center;
      color: white;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 24px;
      font-weight: 800;
    }

    .logo-box {
      background: #f97316;
      width: 32px;
      height: 32px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .brand-content h1 {
      font-size: 48px;
      line-height: 1.1;
      margin-bottom: 25px;
      font-weight: 700;
    }

    .brand-content p {
      font-size: 18px;
      opacity: 0.9;
      line-height: 1.5;
      max-width: 400px;
    }

    .testimonial-card {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 25px;
      border-radius: 12px;
      max-width: 380px;
    }

    .stars { color: #f97316; margin-bottom: 10px; }

    .testimonial-text {
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 15px;
      font-weight: 500;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #ccc;
      object-fit: cover;
    }

    .user-info span { font-size: 12px; display: block; }
    .user-name { font-weight: 600; }

    /* Right Form Side */
    .form-section {
      flex: 1.1;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-header {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      margin-bottom: 5px;
    }

    .form-header h2 { font-size: 28px; color: var(--text-dark); }

    .login-link {
      font-size: 13px;
      color: #2b458d;
      text-decoration: none;
      font-weight: 500;
    }

    .sub-header {
      color: var(--text-muted);
      font-size: 14px;
      margin-bottom: 30px;
    }

    /* Role Switcher */
    .role-switcher {
      display: flex;
      background: #fff;
      border-radius: 8px;
      padding: 4px;
      margin-bottom: 25px;
    }

    .role-btn {
      flex: 1;
      padding: 10px;
      border: none;
      border-radius: 6px;
      background: transparent;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      color: var(--text-muted);
    }

    .role-btn.active {
      background: #2b458d;
      color: white;
    }

    /* Input Grid */
    .input-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
    }

    .input-group { margin-bottom: 18px; }

    .full-width { grid-column: span 2; }

    label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 8px;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-wrapper input {
      width: 100%;
      padding: 12px 12px 12px 40px;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      font-size: 14px;
      outline: none;
    }

    .input-wrapper input:focus { border-color: #2b458d; }

    .icon {
      position: absolute;
      left: 14px;
      font-size: 16px;
      color: var(--text-muted);
    }

    .eye-icon {
      position: absolute;
      right: 14px;
      cursor: pointer;
      color: var(--text-muted);
    }

    /* Bottom Form Elements */
    .agreement {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: var(--text-muted);
      margin: 25px 0;
    }

    .agreement a { color: #2b458d; text-decoration: none; font-weight: 600; }

    .submit-btn {
      width: 100%;
      background: var(--accent-blue);
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .copyright {
      text-align: center;
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 40px;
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

    @media (max-width: 1024px) {
      .main-wrapper { flex-direction: column; }
      .brand-section { display: none; }
    }
    
  </style>
</head>
<body>

<div class="main-wrapper">
  <div class="brand-section">
    <div class="brand-logo">
      EZstay
    </div>
    
    <div class="brand-content">
      <h1>Your journey to the perfect property starts here.</h1>
      <p>Join thousands of sellers and tenants who trust EZstay to simplify their real estate experience.</p>
    </div>

    <div class="testimonial-card">
      <div class="stars">★★★★★</div>
      <p class="testimonial-text">"Found my dream home in just two weeks! The process was incredibly smooth."</p>
      <div class="user-profile">
        <img src="https://i.pravatar.cc/150?u=kirabo" alt="User" class="user-avatar">
        <div class="user-info">
          <span class="user-name">Kirabo Mark</span>
          <span class="user-meta">Verified Tenant</span>
        </div>
      </div>
    </div>
  </div>

  <div class="form-section">
    <div class="form-header">
      <h2>Create Account</h2>
      <a href="login.php" class="login-link">Already have an account? Log In</a>
    </div>
    <!-- <p class="sub-header">Select your role and fill in the details below.</p> -->

    <div class="role-switcher">
      <!-- <button class="role-btn active">🔑 Seller</button> -->
      <button class="role-btn active">👤 Tenant</button>
    </div>

    <form method="POST" action="register_process.php">
      <div class="input-grid">
        <div class="input-group">
          <label>Full Name</label>
          <div class="input-wrapper">
            <span class="icon">👤</span>
            <input type="text" placeholder="Yebale Abel">
          </div>
        </div>
        <div class="input-group">
          <label>Email Address</label>
          <div class="input-wrapper">
            <span class="icon">✉</span>
            <input type="email" placeholder="yebale@example.com">
          </div>
        </div>
        <div class="input-group">
          <label>Password</label>
          <div class="input-wrapper">
            <span class="icon">🔒</span>
            <input type="password" placeholder="password">
          </div>
        </div>
        <div class="input-group">
          <label>Confirm Password</label>
          <div class="input-wrapper">
            <span class="icon">🔒</span>
            <input type="password" placeholder="password">
          </div>
        </div>
        
        <div class="input-group full-width">
          <label>Property Address</label>
          <div class="input-wrapper">
            <span class="icon">📍</span>
            <input type="text" placeholder="123 Main St, City, State, ZIP">
          </div>
        </div>

        <div class="input-group full-width">
          <label>Contact Number</label>
          <div class="input-wrapper">
            <span class="icon">📞</span>
            <input type="tel" placeholder="=256 756 8910">
          </div>
        </div>
      </div>

      <div class="agreement">
        <input type="checkbox" id="terms">
        <label for="terms" style="margin: 0; font-weight: 400;">
          I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a>.
        </label>
      </div>

      <button type="submit" class="submit-btn">
        Create Account
      </button>
    </form>

    <p class="copyright">© 2024 EZstay Inc. All rights reserved.</p>
  </div>
</div>
<footer class="footer">
        <p>© 2026 EZstay Real Estate. All rights reserved.</p>
        <div class="footer-links">
            <a href="./home.php">Home</a>
            <a href="./about.php">About</a>
            <a href="./contact.php">Contact</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Help Center</a>
        </div>
    </footer>
</body>
</html>
