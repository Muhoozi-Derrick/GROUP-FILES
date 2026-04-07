<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="main.css" />
  <link rel="stylesheet" href="home.css?v=<?php echo time(); ?>" />
  <title>Home</title>
</head>

<body>
  <main>
    <!-- Hero Section -->
    <section class="hero">

      <nav class="navbar">
        <div class="navbar__logo">
          <span class="navbar__logo-icon">❖</span>EZSTAY
        </div>
        <div class="navbar__links">
          <a href="./Find a place.php" class="navbar__link">Get me a Stay</a>
          <a href="#" class="navbar__link">Experiences</a>
          <a href="#" class="navbar__link">Blog</a>
          <a href="./About.php" class="navbar__link">About</a>
          <a href="./list a place.php" class="navbar__link">Become a Host</a>
        </div>
        <div class="navbar__action">
          <button class="btn btn--primary"><a href="./register.php">Get Started</a></button>
        </div>
      </nav>

      <div class="hero__content">

        <div class="hero__text-area">
          <h1 class="hero__title">
            Find Your Home, Simplified with EZstay Trusted<br>Housing Marketplace
          </h1>
          <p class="hero__description">
            Connect with verified hosts and find your perfect accommodation. Browse, compare, and book your ideal stay
            all in one place.
          </p>
        </div>
      </div>


    </section>

    <!-- Featured Listings Section -->
    <h3 style="text-align: center">Featured Listings</h3>
    <div class="row-3">
      <div class="card">
        <img src="./images/moden house.jpg" alt="modern-house" />
        <h4>Modern Homes</h4>
        <p>
          Spacious 2-bedroom apartment with contemporary design, high-speed
          WiFi, fully equipped kitchen, and close to public transport. Perfect
          for students and professionals seeking comfort and convenience.
        </p>
        <button><a href="./Find a place.php">View Details</a></button>
      </div>
      <div class="card">
        <img src="./images/hostel.jpg" alt="hostel" />
        <h4>Hostels for Students</h4>
        <p>
          Affordable hostel rooms designed for university students, featuring
          shared amenities, study areas, high-speed internet, and a safe,
          friendly environment. Ideal for students looking for budget-friendly
          accommodation close to campus.
        </p>
        <button><a href="./Find a place.php">View Details</a></button>
      </div>
      <div class="card">
        <img src="./images/apastments.jpg" alt="apartment-block" />
        <h4>Apartments</h4>
        <p>
          Comfortable apartments suitable for everyone, featuring private
          bedrooms, modern amenities, secure access, and flexible lease
          options. Ideal for families, professionals, and students seeking a
          welcoming and versatile living space.
        </p>
        <button><a href="./Find a place.php">View Details</a></button>
      </div>
      <div class="card">
        <img src="./images/interori.jpg" alt="interior" />
        <h4>Interiors</h4>
        <p>
          Discover beautifully designed interiors with stylish furnishings,
          ample natural light, and modern finishes. Enjoy spacious living
          areas, cozy bedrooms, and functional layouts that create a warm and
          inviting atmosphere for every resident.
        </p>
        <button><a href="./Find a place.php">View Details</a></button>
      </div>
    </div>

    <!-- Why Choose Us Section -->

    <div class="row-4">
      <div class="title">
        <h3>Why Choose EZstay?</h3>
      </div>
      <div class="reason">
        <p>
          Ready to find a home that fits your lifestyle and budget? At EZstay
          we curate verified listings, provide powerful search filters,
          transparent pricing, and fast direct contact with landlords. <br>
          You
          spend less time searching and more time settling in. Start your
          search today and discover safe, affordable, move-in-ready homes
          backed by trusted reviews and local support.
        </p>
      </div>
    </div>

    <!-- HOW IT WORKS-->
    <h3 style="text-align: center">How It Works</h3>
    <div class="how">

      <div class="step">
        <img src="./images/person-check-fill.svg" alt="person-check-fill-icons" width="32" height="32" />
        <h4>1. Sign Up</h4>
        <p>Create an account to start your home search.</p>
      </div>
      <div class="step">
        <img src="./images/search-heart-fill.svg" alt="search" width="32" height="32" />
        <h4>2. Browse Listings</h4>
        <p>Explore a variety of properties that fit your needs.</p>
      </div>
      <div class="step">
        <img src="./images/telephone-outbound-fill.svg" alt="telephone-outbound" width="32" height="32" />

        <h4>3. Contact Hosts</h4>
        <p>Reach out to landlords directly through our platform.</p>
      </div>
      <div class="step">
        <img src="./images/house-check-fill.svg" alt="house-icon" width="32" height="32" />
        <h4>4. Secure Your Home</h4>
        <p>Finalize your rental agreement with confidence.</p>
      </div>

    </div>

    <!-- Reviews Section -->
    <h3 style="text-align: center">What Our Customers Say</h3>
    <div class="reviews">
      <div class="review-card">
        <div class="reviewcont">
          <div class="review-stars">★★★★★</div>
          <p>
            "EZstay helped me find a great apartment near campus. The process
            was quick and easy!"
          </p>
          <h4 class="customer-name">Samuel K</h4>
          <span class="customer-title">Student</span>
        </div>
      </div>
      <div class="review-card">
        <div class="reviewcont">
          <div class="review-stars">★★★★★</div>
          <p>
            "EZstay made finding my apartment so easy! The listings were
            accurate and the process was smooth."
          </p>
          <h4 class="customer-name">Enoch Vybz</h4>
          <span class="customer-title">Young Professional</span>
        </div>
      </div>
      <div class="review-card">
        <div class="reviewcont">
          <div class="review-stars">★★★★★</div>
          <p>
            "I found the perfect place through EZstay. The platform is
            user-friendly and the support team is fantastic! I highly recommend it.
          </p>
          <h4 class="customer-name">Charlton A</h4>
          <span class="customer-title">Student</span>
        </div>
      </div>
      <div class="review-card">
        <div class="reviewcont">
          <div class="review-stars">★★★★★</div>
          <p>
            "EZstay made my house search stress-free. I quickly found a
            comfortable place and the service was excellent!"
          </p>
          <h4 class="customer-name">Muju</h4>
          <span class="customer-title">Professional</span>
        </div>
      </div>
    </div>

    <!-- Call to Action Section-->
    <div class="get-started">
      <h3>Ready to Find Your New Home?</h3>
      <p>Sign up today and start browsing our extensive listings!</p>
      <p></p>
      <button><a href="register.php">Sign Up Now</a></button>
    </div>

    <!-- Footer Section-->
    <footer>
      <div class="last-row">
        <div class="sections">
          <h4>About EZstay</h4>
          <p>Your trusted platform for finding the perfect home.</p>
        </div>
        <div class="sections">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="./home.php">Home</a></li>
            <li><a href="./about.php">About</a></li>
            <li><a href="./contact.php">Contact</a></li>
            <li><a href="./login.php">Login</a></li>
            <li><a href="./register.php">Register</a></li>
          </ul>
        </div>
        <div class="sections">
          <h4>Contact Us</h4>
          <p>Email:themightydroupD@gmail.com</p>
          <p>Phone: +256 756 8910</p>
        </div>
        <div class="sections">
          <h4>Follow Us</h4>
          <p>Facebook | Twitter | Instagram</p>
        </div>
      </div>
    </footer>
  </main>
</body>

</html>