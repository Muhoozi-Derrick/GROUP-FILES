<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EstatePro - Contact Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #0f172a;
      --accent-orange: #ff6b00;
      --bg-light: #f1f5f9;
      --text-dark: #1e293b;
      --text-muted: #64748b;
      --border-color: #cbd5e1;
      --white: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: var(--bg-light);
      color: var(--text-dark);
      line-height: 1.5;
    }

    /* Navigation */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 80px;
      background: var(--white);
      border-bottom: 1px solid var(--border-color);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 20px;
      color: var(--primary-blue);
    }

    .logo-icon {
      background: var(--primary-blue);
      color: white;
      padding: 4px 6px;
      border-radius: 4px;
    }

    .nav-links {
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-muted);
      font-size: 14px;
      font-weight: 500;
    }

    .nav-links a.active {
      color: var(--primary-blue);
      border-bottom: 2px solid var(--primary-blue);
      padding-bottom: 4px;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .login-link {
      text-decoration: none;
      color: var(--text-muted);
      font-size: 14px;
    }

    .get-started-btn {
      background: var(--primary-blue);
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
    }

    /* Main Content */
    .container {
      max-width: 1100px;
      margin: 50px auto;
      padding: 0 20px;
    }

    .header-section {
      text-align: center;
      margin-bottom: 40px;
    }

    .header-section h1 {
      font-size: 36px;
      color: var(--primary-blue);
      margin-bottom: 10px;
    }

    .header-section p {
      color: var(--text-muted);
      max-width: 600px;
      margin: 0 auto;
    }

    .content-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
    }

    /* Form Styling */
    .form-card {
      background: var(--white);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .input-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
    }

    .input-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-bottom: 20px;
    }

    .input-group label {
      font-size: 13px;
      font-weight: 600;
      color: var(--text-dark);
    }

    .input-group input,
    .input-group select,
    .input-group textarea {
      padding: 12px;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      font-size: 14px;
      outline: none;
    }

    .input-group textarea {
      height: 120px;
      resize: none;
    }

    .send-btn {
      width: 100%;
      background: var(--accent-orange);
      color: white;
      border: none;
      padding: 14px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }

    .form-footer-text {
      text-align: center;
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 15px;
    }

    /* Sidebar Styling */
    .sidebar {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .contact-info-card {
      background: var(--white);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .info-item {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
    }

    .info-icon {
      background: #f8fafc;
      width: 35px;
      height: 35px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      border: 1px solid #e2e8f0;
    }

    .info-text h4 {
      font-size: 14px;
      margin-bottom: 2px;
    }

    .info-text p {
      font-size: 13px;
      color: var(--text-muted);
    }

    .why-us-card {
      background: var(--primary-blue);
      color: white;
      padding: 30px;
      border-radius: 12px;
    }

    .why-us-card h3 {
      margin-bottom: 20px;
      font-size: 18px;
    }

    .feature-item {
      display: flex;
      gap: 10px;
      font-size: 13px;
      margin-bottom: 15px;
      align-items: flex-start;
    }

    .check-icon {
      color: var(--accent-orange);
    }

    /* Footer */
    .main-footer {
      margin-top: 60px;
      padding: 30px 80px;
      background: var(--white);
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      color: var(--text-muted);
      border-top: 1px solid var(--border-color);
    }

    .footer-links {
      display: flex;
      gap: 20px;
      text-decoration: none;
    }
    .footer-links a {
      text-decoration: none;
    }
    
    @media (max-width: 850px) {
      .content-grid {
        grid-template-columns: 1fr;
      }

      .navbar,
      .main-footer {
        padding: 15px 20px;
      }

      .input-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <nav class="navbar">
    <div class="logo">
      <div class="logo-icon">❖</div>
      EZstay
    </div>
    <div class="nav-links">
      <a href="./home.php">Home</a>
      <a href="./about.php">About US</a>
      <a href="#">Testimonials</a>
      <a href="./contact.php" class="active">Contact Us</a>
    </div>
    <div class="nav-actions">
      <a href="./login.php" class="login-link">Login</a>
      <a href="./register.php" class="get-started-btn">Get Started</a>
    </div>
  </nav>

  <div class="container">
    <header class="header-section">
      <h1>Contact Us</h1>
      <p>Have questions or want to learn more? Fill out the form below and our team will get back to you as soon as possible.</p>
    </header>

    <div class="content-grid">
      <div class="form-card">
        <form action="contact_process.php" method="POST">
          <div class="input-row">
            <div class="input-group">
              <label>Full Name *</label>
              <input type="text" placeholder="Birigwa Martin">
            </div>
            <div class="input-group">
              <label>Email Address *</label>
              <input type="email" placeholder="martin@example.com">
            </div>
          </div>

          <div class="input-row">
            <div class="input-group">
              <label>Phone Number *</label>
              <input type="tel" placeholder="(123) 456-7890">
            </div>
            <div class="input-group">
              <label>Preferred Contact Method</label>
              <select>
                <option>Email</option>
                <option>Phone</option>
              </select>
            </div>
          </div>

          <div class="input-group">
            <label>Property Address *</label>
            <input type="text" placeholder="123 Main St, City, State, ZIP">
          </div>

          <div class="input-group">
            <label>Estimated Property Value</label>
            <input type="text" placeholder="UGX 500,000">
          </div>

          <div class="input-group">
            <label>Message (Optional)</label>
            <textarea placeholder="Tell us more about your property or any specific requirements..."></textarea>
          </div>

          <button type="submit" class="send-btn">Send Inquiry</button>
          <p class="form-footer-text">By submitting this form, you agree to our Privacy Policy and Terms of Service.</p>
        </form>
      </div>

      <div class="sidebar">
        <div class="contact-info-card">
          <h3 style="margin-bottom: 20px; font-size: 16px;">Direct Contact</h3>
          <div class="info-item">
            <div class="info-icon">📞</div>
            <div class="info-text">
              <h4>Call Us</h4>
              <p>EZstay</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon">✉</div>
            <div class="info-text">
              <h4>Email</h4>
              <p>hello@ezstay.com</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon">📍</div>
            <div class="info-text">
              <h4>Office</h4>
              <p>123 Business Ave, Suite 400<br>Nakawa, MUBS</p>
            </div>
          </div>
        </div>

        <div class="why-us-card">
          <h3>Why Sell With Us?</h3>
          <div class="feature-item">
            <span class="check-icon">✔</span>
            <p>AI-driven property valuation for max ROI</p>
          </div>
          <div class="feature-item">
            <span class="check-icon">✔</span>
            <p>Access to thousands of pre-approved buyers</p>
          </div>
          <div class="feature-item">
            <span class="check-icon">✔</span>
            <p>Dedicated agent from listing to closing</p>
          </div>
          <div class="feature-item">
            <span class="check-icon">✔</span>
            <p>Average sale time: 14 days on market</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="main-footer">
      <h3>EZstay © 2026</h3>
     
    <div class="footer-links">
      <a href="./home.php">Home</a>
      <a href="./about.php">About US</a>
      <a href="./Find a place.php"></a>
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
      <a href="#">Sitemap</a>
    </div>
  </footer>

</body>

</html>