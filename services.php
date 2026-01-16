<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Services | Crystal Haven Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #ffffff;
      color: #003366;
      margin: 0;
      padding: 0;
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

   
    .services-hero {
      background: linear-gradient(rgba(0,74,173,0.6), rgba(0,74,173,0.6)),
                  url('assets/images/services-banner.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }

    .services-hero h1 {
      font-size: 3em;
      font-weight: 700;
    }

    .services-hero p {
      font-size: 1.1em;
      color: #eaf4ff;
    }

    
    .services-section {
      padding: 80px 10%;
      text-align: center;
      background-color: #f4f9ff;
    }

    .services-section h2 {
      font-size: 2.5em;
      color: #004aad;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .services-section p {
      font-size: 1.1em;
      color: #003366;
      margin-bottom: 50px;
      max-width: 750px;
      margin-left: auto;
      margin-right: auto;
    }

  
    .service-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
    }

    .service-box {
      background: #ffffff;
      border-radius: 15px;
      border: 1px solid #004aad;
      box-shadow: 0 4px 20px rgba(0, 74, 173, 0.15);
      width: 320px;
      overflow: hidden;
      text-align: left;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0, 74, 173, 0.25);
    }

    .service-box img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-bottom: 3px solid #004aad;
    }

    .service-content {
      padding: 25px;
    }

    .service-content h3 {
      color: #004aad;
      margin-bottom: 10px;
      font-weight: 600;
      font-size: 1.2em;
    }

    .service-content p {
      color: #003366;
      font-size: 0.95em;
      line-height: 1.6em;
    }

    .services-section h2::after {
      content: "";
      display: block;
      width: 80px;
      height: 4px;
      background: #004aad;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    footer {
      background-color: #004aad;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 80px;
    }

    @media (max-width: 768px) {
      .service-container {
        flex-direction: column;
        align-items: center;
      }
      .service-box {
        width: 90%;
      }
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
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="services-hero">
    <h1>Our Premium Services</h1>
    <p>Luxury, relaxation, and excellence — experience it all at Crystal Haven Resort</p>
  </section>

  <section class="services-section">
    <h2>What We Offer</h2>
    <p>At Crystal Haven Resort, every guest is treated to a world-class experience. From elegant rooms to delightful cuisine and leisure activities, we make sure your stay is unforgettable.</p>

    <div class="service-container">

      <div class="service-box">
        <img src="assets/images/conference.jpg" alt="Conference Hall">
        <div class="service-content">
          <h3>Conference Halls</h3>
          <p>Our modern conference halls are fully equipped with high-speed internet, audio-visual systems, and luxurious seating — perfect for corporate meetings and events.</p>
        </div>
      </div>

      <div class="service-box">
        <img src="assets/images/resturant.jpg" alt="Restaurant">
        <div class="service-content">
          <h3>Restaurants</h3>
          <p>Enjoy fine dining and exquisite cuisine prepared by world-class chefs. Choose from local dishes, continental favorites, and signature resort specialties.</p>
        </div>
      </div>

      <div class="service-box">
        <img src="assets/images/gym.jpg" alt="Gym & Fitness Center">
        <div class="service-content">
          <h3>Gym & Fitness Center</h3>
          <p>Stay active and refreshed in our fully equipped fitness center featuring state-of-the-art workout equipment and personal trainers available on request.</p>
        </div>
      </div>

      <div class="service-box">
        <img src="assets/images/spa.jpg" alt="Spa & Wellness">
        <div class="service-content">
          <h3>Spa & Wellness</h3>
          <p>Rejuvenate your body and soul with soothing massages, aromatherapy, and luxury wellness treatments designed to refresh and relax you.</p>
        </div>
      </div>

      <div class="service-box">
        <img src="assets/images/swimmingpool.jpg" alt="Swimming Pool">
        <div class="service-content">
          <h3>Swimming Pool</h3>
          <p>Dive into our crystal-clear outdoor pool surrounded by lush gardens — the perfect spot to unwind under the tropical sun.</p>
        </div>
      </div>

      <div class="service-box">
        <img src="assets/images/bar.jpg" alt="Lounge Bar">
        <div class="service-content">
          <h3>Lounge & Bar</h3>
          <p>Relax with refreshing cocktails and live music in our elegant lounge bar, where every evening feels like a celebration.</p>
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
