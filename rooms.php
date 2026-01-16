<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Rooms | Crystal Haven Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f9ff;
      color: #003366;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #004aad;
    }

    .navbar-brand {
      font-weight: 700;
      color: #ffffff !important;
      font-size: 1.5em;
      letter-spacing: 1px;
    }

    .navbar-nav .nav-link {
      color: #e3f2ff !important;
      font-weight: 500;
      margin-left: 15px;
      transition: 0.3s;
    }

    .navbar-nav .nav-link:hover {
      color: #ffffff !important;
      text-decoration: underline;
    }

    .navbar-toggler {
      border: none;
    }

    .navbar-toggler-icon {
      filter: brightness(0) invert(1);
    }

   
    .rooms-header {
      background: linear-gradient(rgba(0,74,173,0.6), rgba(0,74,173,0.6)),
      url('assets/images/services-banner.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }

    .rooms-header h1 {
      font-size: 3em;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .rooms-header p {
      font-size: 1.1em;
      color: #e3f2ff;
    }

   
    .rooms-section {
      padding: 80px 10%;
    }

    .room-card {
      background: #ffffff;
      border: 1px solid #004aad;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,74,173,0.1);
      transition: all 0.3s ease;
    }

    .room-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(0,74,173,0.2);
    }

    .room-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-bottom: 3px solid #004aad;
    }

    .room-card-body {
      padding: 25px;
      text-align: center;
    }

    .room-card-body h3 {
      color: #004aad;
      font-weight: 600;
      font-size: 1.3em;
    }

    .room-card-body p {
      color: #003366;
      font-size: 0.95em;
      margin: 10px 0 15px;
    }

    .price {
      font-size: 1.1em;
      color: #004aad;
      font-weight: bold;
    }

    .btn-blue {
      background-color: #004aad;
      color: #ffffff;
      border: none;
      border-radius: 25px;
      padding: 8px 20px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-blue:hover {
      background-color: #003366;
      color: white;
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

  
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand" href="index.php">Crystal Haven Resort</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link active" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

 
  <section class="rooms-header mt-5">
    <h1>Our Rooms</h1>
    <p>Choose from our elegant collection of rooms and suites designed for your comfort.</p>
  </section>

 
  <section class="rooms-section">
    <div class="container">
      <div class="row g-4">

        <div class="col-md-4">
          <div class="room-card">
            <img src="assets/images/room1.jpg" alt="Standard Room">
            <div class="room-card-body">
              <h3>Standard Room</h3>
              <p>Elegant room with modern amenities and a peaceful ambiance.</p>
              <p class="price">₦40,000 / Night</p>
              <a href="room.php?id=1" class="btn btn-blue">Book Now</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="room-card">
            <img src="assets/images/room2.jpg" alt="VIP Room">
            <div class="room-card-body">
              <h3>VIP Room</h3>
              <p>Luxurious space ideal for business travelers and couples.</p>
              <p class="price">₦65,000 / for 24hrs</p>
              <a href="room.php?id=2" class="btn btn-blue">Book Now</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="room-card">
            <img src="assets/images/room3.jpg" alt="Family Apartment">
            <div class="room-card-body">
              <h3>Family Apartment</h3>
              <p>Perfect for families, featuring two bedrooms and a cozy lounge.</p>
              <p class="price">₦180,000 / for 48hrs</p>
              <a href="room.php?id=3" class="btn btn-blue">Book Now</a>
            </div>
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
