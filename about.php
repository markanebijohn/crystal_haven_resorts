<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Crystal Haven Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f9ff;
      color: #003366;
    }

    
    .navbar {
      background-color: #004aad;
    }

    .navbar-brand {
      color: white !important;
      font-weight: 700;
      font-size: 1.5em;
      letter-spacing: 1px;
    }

    .nav-link {
      color: #ffffff !important;
      margin-right: 15px;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-link:hover, .nav-link.active {
      color: #cce6ff !important;
      text-decoration: underline;
    }

  
    .about-hero {
      background: linear-gradient(rgba(0,74,173,0.6), rgba(0,74,173,0.6)),
                  url('images/resort-hero.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }

    .about-hero h1 {
      font-size: 3em;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .about-hero p {
      font-size: 1.2em;
      color: #e0f2ff;
    }

    /* Story Section */
    .story-section {
      padding: 80px 10%;
      text-align: center;
    }

    .story-section h2 {
      color: #004aad;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .story-section p {
      font-size: 1.05em;
      color: #003366;
      max-width: 900px;
      margin: 0 auto;
      line-height: 1.7;
    }

    /* Mission & Vision */
    .mission-vision {
      background-color: #ffffff;
      padding: 80px 10%;
    }

    .mission-box {
      background: #f0f7ff;
      border-left: 5px solid #004aad;
      border-radius: 10px;
      padding: 40px 30px;
      margin-bottom: 30px;
      box-shadow: 0 4px 10px rgba(0,74,173,0.1);
    }

    .mission-box h3 {
      color: #004aad;
      font-weight: 600;
      margin-bottom: 10px;
    }

    /* Why Choose Us */
    .why-choose {
      background-color: #004aad;
      color: white;
      padding: 80px 10%;
      text-align: center;
    }

    .why-choose h2 {
      font-weight: 700;
      margin-bottom: 40px;
    }

    .why-choose .feature {
      background: white;
      color: #003366;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .why-choose .feature:hover {
      transform: translateY(-5px);
    }

    .why-choose .feature h4 {
      color: #004aad;
      font-weight: 600;
    }

    /* Team Section */
    .team-section {
      padding: 80px 10%;
      text-align: center;
    }

    .team-section h2 {
      color: #004aad;
      font-weight: 700;
      margin-bottom: 40px;
    }

    .team-member {
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,74,173,0.1);
      padding: 20px;
      transition: 0.3s;
    }

    .team-member:hover {
      transform: translateY(-5px);
    }

    .team-member img {
      border-radius: 50%;
      width: 120px;
      height: 120px;
      object-fit: cover;
      margin-bottom: 15px;
    }

    .team-member h5 {
      color: #004aad;
      font-weight: 600;
    }

    footer {
      background-color: #004aad;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 80px;
    }
  </style>
</head>

<body>

 
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Crystal Haven Resort</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="about-hero">
    <h1>About Crystal Haven Resort</h1>
    <p>Your perfect escape, where luxury meets tranquility</p>
  </section>

  <!-- Story Section -->
  <section class="story-section">
    <h2>Our Story</h2>
    <p>
      Founded in 2015, Crystal Haven Resort was built on a dream — a dream to create a haven
      where guests can unwind, reconnect, and experience hospitality at its finest. Nestled by
      the ocean and surrounded by breathtaking views, our resort offers a blend of luxury,
      comfort, and natural beauty.
      <br><br>
      With state-of-the-art amenities, world-class dining, and personalized service, we pride
      ourselves on making every stay memorable.
    </p>
  </section>


  <section class="mission-vision container">
    <div class="mission-box">
      <h3>Our Mission</h3>
      <p>
        To provide guests with an exceptional resort experience that combines comfort, luxury,
        and genuine hospitality — creating lasting memories that make every stay unforgettable.
      </p>
    </div>

    <div class="mission-box">
      <h3>Our Vision</h3>
      <p>
        To be recognized as Africa’s most cherished coastal resort destination, known for
        excellence, elegance, and authentic guest experiences.
      </p>
    </div>
  </section>

  
  <section class="why-choose">
    <h2>Why Choose Crystal Haven Resort?</h2>
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature">
            <h4>🌴 Luxurious Comfort</h4>
            <p>Beautifully designed suites with modern amenities for a relaxing stay.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature">
            <h4>🍽 Fine Dining</h4>
            <p>Enjoy exquisite local and international cuisine prepared by top chefs.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature">
            <h4>🌅 Stunning Views</h4>
            <p>Wake up to breathtaking ocean and garden views from your private balcony.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

 
  <section class="team-section">
    <h2>Meet Our Team</h2>
    <div class="container">
      <div class="row g-4 justify-content-center">
        <div class="col-md-3">
          <div class="team-member">
            <img src="images/manager.jpg" alt="General Manager">
            <h5>Ikala Praise</h5>
            <p>General Manager</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="team-member">
            <img src="images/chef.jpg" alt="Head Chef">
            <h5>James Victor</h5>
            <p>Head Chef</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="team-member">
            <img src="images/receptionist.jpg" alt="Receptionist">
            <h5>Ogah Victoria</h5>
            <p>Front Desk Executive</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <footer>
    <p>&copy; 2025 Crystal Haven Resort. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
