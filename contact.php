<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Crystal Haven Resort</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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

    .contact-hero {
      background: linear-gradient(rgba(0,74,173,0.6), rgba(0,74,173,0.6)),
                  url('images/contact-banner.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
    }

    .contact-hero h1 {
      font-size: 3em;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .contact-hero p {
      font-size: 1.2em;
      color: #e0f2ff;
    }

    
    .contact-info {
      padding: 60px 10%;
      text-align: center;
    }

    .contact-info h2 {
      color: #004aad;
      font-weight: 700;
      margin-bottom: 40px;
    }

    .info-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,74,173,0.1);
      padding: 30px;
      transition: 0.3s;
    }

    .info-card:hover {
      transform: translateY(-5px);
    }

    .info-card i {
      font-size: 2em;
      color: #004aad;
      margin-bottom: 15px;
    }

    .info-card h5 {
      color: #004aad;
      font-weight: 600;
      margin-bottom: 10px;
    }

    /* Contact Form */
    .contact-form-section {
      background-color: #ffffff;
      padding: 80px 10%;
    }

    .contact-form {
      background: #f0f7ff;
      border-radius: 10px;
      padding: 40px;
      box-shadow: 0 4px 15px rgba(0,74,173,0.1);
    }

    .contact-form h3 {
      color: #004aad;
      font-weight: 600;
      margin-bottom: 30px;
      text-align: center;
    }

    .btn-blue {
      background-color: #004aad;
      color: #ffffff;
      border: none;
      transition: 0.3s;
    }

    .btn-blue:hover {
      background-color: #003366;
    }

   
    .map-section iframe {
      width: 100%;
      height: 400px;
      border: 0;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,74,173,0.1);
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
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  
  <section class="contact-hero">
    <h1>Contact Crystal Haven Resort</h1>
    <p>We’d love to hear from you — get in touch with us anytime</p>
  </section>

  <section class="contact-info container">
    <h2>Get in Touch</h2>
    <div class="row g-4 justify-content-center">

      <div class="col-md-4">
        <div class="info-card">
          <i class="bi bi-geo-alt-fill"></i>
          <h5>Our Location</h5>
          <p>Crystal Haven Resort, Victoria Island, Lagos, Nigeria</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="info-card">
          <i class="bi bi-telephone-fill"></i>
          <h5>Call Us</h5>
          <p>+234 801 234 5678<br>+234 809 876 5432</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="info-card">
          <i class="bi bi-envelope-fill"></i>
          <h5>Email Us</h5>
          <p>crystalhavenresort@gmail.com<br>reservations@crystalhaven.com</p>
        </div>
      </div>

    </div>
  </section>


  <section class="contact-form-section">
    <div class="container">
      <div class="contact-form">
        <h3>Send Us a Message</h3>
        <form action="send-message.php" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="col-12">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" id="subject" name="subject" class="form-control" required>
            </div>
            <div class="col-12">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
            </div>
            <div class="col-12 text-center">
              <button type="submit" class="btn btn-blue px-5 mt-3">Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>

  <section class="map-section container my-5">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.628849490853!2d3.4219536152590743!3d6.431063895345936!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b2c22cf5b33%3A0x85b7df2d2efb1c4d!2sVictoria%20Island%2C%20Lagos%2C%20Nigeria!5e0!3m2!1sen!2sng!4v1700000000000!5m2!1sen!2sng"
      allowfullscreen="" loading="lazy"></iframe>
  </section>

  
  <footer>
    <p>&copy; 2025 Crystal Haven Resort. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
