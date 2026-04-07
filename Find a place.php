<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Us</title>
    <link rel="stylesheet" href="main.css" />
    <link rel="stylesheet" href="find.css" />
  </head>
  <body>
    <header>
      <div class="row-1">
        <b>❖ EZSTAY</b>
        <h2>Let's get you a home</h2>
        <div class="links">
          <a href="./contact.php">Help</a> |
          <a href="./home.php">Home</a>
        </div>

        <div class="button">
          <button>
           <a href="./login.php">Login</a>
          </button>
          <button>
            <a href="./register.php">Register</a>
          </button>
        </div>
      </div>
    </header>
    <div class="search_container">
      <div class="locate">
        <div class="location">
          <label for="location">Location</label>
          <input
            type="text"
            id=""
            placeholder="e.g., Near 'Name of University'"
          />
        </div>

        <div class="select-group price-select">
          <label for="price">Price Range</label>
          <select name="prices" id="price">
            <option value="any">Any</option>
            <option value="low">$40/night - $60/night</option>
            <option value="med">$61/night - $80/night</option>
          </select>
        </div>

        <div class="select-group amenities-select">
          <label for="amenities">Amenities</label>
          <select name="Amenities" id="amenities">
            <option value="any">Any</option>
            <option value="wifi">Wi-Fi</option>
            <option value="gym">Gym</option>
          </select>
        </div>

        <button class="filter_button">Filter</button>
      </div>
    </div>

    <div class="cards-container">
      <div class="cards">
        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R1.jfif" alt="Cozy Student Residence" />
            <span class="price-tag">$56/night</span>
          </div>
          <div class="card-details">
            <h3>Cozy Student Residence</h3>
            <p class="location-text">Near City Center Campus</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(123)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R2.jfif" alt="Modern Student Living" />
            <span class="price-tag">$75/night</span>
          </div>
          <div class="card-details">
            <h3>Modern Student Living</h3>
            <p class="location-text">10 min walk to Tech University</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(96)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R3.jfif" alt="Budget-Friendly Housing" />
            <span class="price-tag">$48/night</span>
          </div>
          <div class="card-details">
            <h3>Budget-Friendly Housing</h3>
            <p class="location-text">Metro line 2 Access</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(210)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R4.jfif" alt="Luxury Student Apartments" />
            <span class="price-tag">$103/night</span>
          </div>
          <div class="card-details">
            <h3>Luxury Student Apartments</h3>
            <p class="location-text">Arts District</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(45)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R5.jfif" alt="Campus View Residences" />
            <span class="price-tag">$78/night</span>
          </div>
          <div class="card-details">
            <h3>Campus View Residences</h3>
            <p class="location-text">Overlooking Main Campus</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(88)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R6.jfif" alt="Eco-Friendly Dorms" />
            <span class="price-tag">$55/night</span>
          </div>
          <div class="card-details">
            <h3>Eco-Friendly Dorms</h3>
            <p class="location-text">Near North Park</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(150)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R7.jfif" alt="Urban Student Lofts" />
            <span class="price-tag">$60/night</span>
          </div>
          <div class="card-details">
            <h3>Urban Student Lofts</h3>
            <p class="location-text">Downtown Core</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(62)</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-image-wrapper">
            <img src="./images/R8.jfif" alt="Student Co-living Spaces" />
            <span class="price-tag">$65/night</span>
          </div>
          <div class="card-details">
            <h3>Student Co-living Spaces</h3>
            <p class="location-text">Innovation District</p>
            <div class="rating">
              <p>
                Rating:
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">☆</span>
              </p>
              <span class="review-count">(189)</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <footer class="main-footer">
      <div class="footer-content">
        <div class="footer-section">
          <h2 class="footer-logo">EZStay</h2>
          <p>Your home away from home, made easy.</p>
        </div>
        <div class="footer-section">
          <h4>Navigate</h4>
          <ul>
            <li><a href="./home.php">Home</a></li>
            <li><a href="./about.php">About Us</a></li>
            <li><a href="./contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Support</h4>
          <ul>
            <li><a href="#">Help Center</a></li>
            <li><a href="#">Terms of Service</a></li>
            <li><a href="#">Privacy Policy</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Connect</h4>
          <div class="social-icons">
            <a href="#">T</a> <a href="#">F</a> <a href="#">I</a>
          </div>
        </div>
        <div class="copyright">© 2024 EZStay. All rights reserved.</div>
      </div>
    </footer>
  </body>
</html>
