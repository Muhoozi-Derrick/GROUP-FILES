<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EZStay - List Your Place</title>
  <link rel="stylesheet" href="main.css">
  <link rel="stylesheet" href="list.css">

</head>
<body>

  <!-- HEADER -->
  <header class="main-header">
    <div class="container">
      <a href="home.php" class="logo">EZ<span>Stay</span></a>
      <nav class="main-nav">
        <a href="home.php">Home</a>
         <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main>
    <section class="list-hero">
      <div class="container">
        <h2>List your place</h2>
        <p>Help students find their perfect home away from home.</p>
      </div>
    </section>

    <section class="form-section">
      <form action="list_process.php" method="POST">
        <div class="form-group">
          <label for="hostelName">Hostel Name</label>
          <input type="text" id="hostelName" placeholder="e.g., Akamwesi Hostel">
        </div>

        <div class="form-group">
          <label for="location">Location</label>
          <input type="text" id="location" placeholder="e.g.,  10km near MUBS">
        </div>

        <div class="form-group">
          <label for="price">Price (per month)</label>
          <input type="text" id="price" placeholder="$ 500">
        </div>

        <div class="form-group">
          <label>Amenities</label>
          <div class="amenities">
            <label><input type="checkbox"> Wi-Fi</label>
            <label><input type="checkbox"> Laundry</label>
            <label><input type="checkbox"> Kitchen</label>
            <label><input type="checkbox"> Study Room</label>
            <label><input type="checkbox"> Gym</label>
            <label><input type="checkbox"> Parking</label>
          </div>
        </div>

        <div class="form-group">
          <label>Upload Images</label>
          <div class="upload-box">
            <p>Click to upload or drag images here</p>
          </div>
        </div>

        <div class="form-group">
          <label for="contactInfo">Contact Information</label>
          <input type="text" id="contactInfo" placeholder="Email or phone number">
        </div>

        <button type="submit" class="btn submit-btn">Submit Listing</button>
        <button type="submit" class="btn submit-btn" style="margin-top: 10px;"><a href="Find a place.php">View Listings</a></button>
      </form>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="main-footer">
    <div class="container">
      <p>© 2025 EZStay. All rights reserved.</p>
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </div>
    </div>
  </footer>

</body>
</html>
