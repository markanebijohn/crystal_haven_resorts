<?php
require "config/db-connect.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crystal Haven Resort | Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #ffffff;
      color: #003366;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    h1, h2, h5 {
      color: #004aad;
      font-weight: 600;
    }

    
    .navbar {
      background-color: #004aad !important;
      border-bottom: 3px solid #007bff;
    }
    .navbar-brand {
      color: #ffffff !important;
      font-weight: 700;
      letter-spacing: 1px;
    }
    .navbar-nav .nav-link {
      color: #ffffff !important;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .navbar-nav .nav-link:hover, 
    .navbar-nav .nav-link.active {
      color: #ffd700 !important;
    }

    /* Hero Section */
    .hero-section {
      text-align: center;
      background-color: #e9f3ff;
      padding: 100px 20px 50px;
    }
    .hero-section img {
      width: 100%;
      max-height: 500px;
      object-fit: cover;
      border-radius: 10px;
      margin-top: 20px;
      box-shadow: 0 4px 20px rgba(0, 74, 173, 0.3);
    }
    .hero-section .header {
      font-size: 2.8rem;
      font-weight: 700;
      color: #004aad;
    }
    .hero-section p {
      font-size: 1.2rem;
      color: #003366;
    }

    /* History Section */
    .container.text-center.my-5 {
      background-color: #f8fbff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 74, 173, 0.1);
    }

    /* Cards (Rooms) */
    .card {
      background-color: #ffffff;
      color: #003366;
      border: 1px solid #004aad;
      border-radius: 10px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 74, 173, 0.3);
    }
    .card-title {
      color: #004aad;
      font-weight: 600;
      text-transform: capitalize;
    }
    .card-text {
      color: #333;
    }
    .btn-outline-primary {
      color: #004aad;
      border-color: #004aad;
      transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
      background-color: #004aad;
      color: #fff;
    }


    .bg-light.py-5 {
      background-color: #e9f3ff !important;
      border-top: 2px solid #004aad;
      border-bottom: 2px solid #004aad;
    }
    .bg-light h5 {
      color: #004aad;
      font-weight: 600;
    }
    .bg-light p {
      color: #003366;
    }

    /* Footer */
    footer {
      background-color: #004aad;
      color: #ffffff;
      text-align: center;
      padding: 25px 0;
      margin-top: 40px;
    }
    footer p {
      margin: 0;
    }

    
    h2.mb-4 {
      color: #004aad;
      border-bottom: 2px solid #004aad;
      display: inline-block;
      padding-bottom: 8px;
      margin-bottom: 30px;
    }

    
    * {
      transition: all 0.3s ease;
    }
  </style>
</head>
<body>
  <h1>crystal hotel</h1>
  
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand" href="#">CRYSTAL HAVEN RESTOR</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  
  <section class="hero-section text-center">
    <h1 class="header">Welcome to Crystal Haven Resort</h1>
    <p>Experience comfort, elegance, and exceptional service.</p>
    <img src="assets/images/hotelfnt.jpg" class="container" alt="photo">
  </section>
 

 
  <section class="container text-center my-5">
    <h2 class="mb-4">Our History</h2>
    <p class="lead">Nestled in the heart of nature’s beauty, Crystal Haven Resort was founded with a single vision — to create a luxurious retreat where comfort, tranquility, and hospitality meet in perfect harmony.

From humble beginnings as a small coastal getaway, Crystal Haven has grown into a world-class destination renowned for its elegance, personalized service, and breathtaking surroundings. Over the years, we’ve welcomed travelers from around the globe, each leaving with unforgettable memories and a renewed sense of peace.

Today, our legacy continues — blending timeless charm with modern sophistication to offer an experience that feels both indulgent and home-like. At Crystal Haven Resort, we don’t just host guests — we create cherished moments that last a lifetime.</p>
  </section>

 #

  <section class="container my-5">
    <h2 class="text-center mb-4">Featured Rooms</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="assets/images/room1.jpg" class="card-img-top" alt="Room 1">
          <div class="card-body">
            <h5 class="card-title">standard room</h5>
            <p class="card-text">Very comfortable with nice decors.</p>
            <a href="room.php?id=1" class="btn btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="assets/images/room2.jpg" class="card-img-top" alt="Room 2">
          <div class="card-body">
            <h5 class="card-title">the vip rooms</h5>
            <p class="card-text">Enjoy a luxurious suite with king-size bed and balcony.</p>
            <a href="room.php?id=2" class="btn btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="assets/images/room3.jpg" class="card-img-top" alt="Room 3">
          <div class="card-body">
            <h5 class="card-title">appartment</h5>
            <p class="card-text">Perfect for families, featuring multiple beds and amenities has rooms and parlor very confortable.</p>
            <a href="room.php?id=3" class="btn btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  
  <section class="bg-light py-5">
    <div class="container text-center">
      <h2 class="mb-4">Our Services</h2>
      <div class="row">
        <div class="col-md-4">
          <h5>Conference Hall</h5>
          <p>Spacious and fully equipped for corporate meetings.</p>
        </div>
        <div class="col-md-4">
          <h5>Restaurant</h5>
          <p>Enjoy fine dining with local and international cuisine.</p>
        </div>
        <div class="col-md-4">
          <h5>Gym & Spa</h5>
          <p>Relax and rejuvenate with our modern fitness and wellness facilities.</p>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Crystal Haven Resort. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



