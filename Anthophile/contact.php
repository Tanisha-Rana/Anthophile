<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — Anthophile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f1f8e9;
      font-family: "Poppins", sans-serif;
    }

    .contact-section {
      padding: 60px 0;
    }

    .contact-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      padding: 40px;
    }

    h2 {
      color: #2e7d32;
      font-weight: 700;
      text-align: center;
      margin-bottom: 30px;
    }

    .btn-send {
      background-color: #4caf50;
      color: #fff;
      border-radius: 25px;
      padding: 10px 0;
      width: 100%;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-send:hover {
      background-color: #388e3c;
    }

    label {
      font-weight: 500;
      color: #1b5e20;
    }

    textarea {
      resize: none;
    }

    iframe {
      width: 100%;
      height: 100%;
      border: 0;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .map-col {
      height: 500px;
    }

    @media (max-width: 768px) {
      .map-col {
        height: 300px;
        margin-bottom: 30px;
      }
    }
  </style>
</head>
<?php

include_once('header.php');
?>
<body>
  <div class="container contact-section">
    <h2>Contact Us</h2>
    <div class="row align-items-center">
      
      <!-- 🌍 Map on Left -->
      <div class="col-lg-6 col-md-12 map-col mb-4 mb-lg-0">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3683.2002129973895!2d72.57136227473785!3d23.02250597916565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84f6c5f5a78d%3A0x5d2b0c12d67419ce!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1705001234567!5m2!1sen!2sin" 
          allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

      <!-- ✉️ Contact Form on Right -->
      <div class="col-lg-6 col-md-12">
        <div class="contact-card">
          <form action="" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject">
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="btn btn-send" name="submit">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
<?php
include_once('footer.php');
?>

</html>
