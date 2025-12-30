<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Anthophile</title>

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CUSTOM THEME -->
  <style>
    body {
      background: #f7f9fc;
      font-family: "Poppins", sans-serif;
    }

    .register-card {
      max-width: 550px;
      margin: 60px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.08);
      padding: 35px 40px;
    }

    .title {
      font-weight: 700;
      color: #2b5e2b;
      text-align: center;
      margin-bottom: 20px;
    }

    .form-control {
      border-radius: 10px;
      padding: 10px 12px;
    }

    .btn-plant {
      background: #2b5e2b;
      color: #fff;
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      transition: 0.3s;
      font-weight: 600;
    }

    .btn-plant:hover {
      background: #1f441f;
      color: #fff;
    }

    label {
      font-weight: 500;
    }

    .form-section {
      margin-bottom: 18px;
    }
  </style>
</head>

<body>

  <div class="register-card">
    <h2 class="title">Create Your Anthophile Account</h2>

    <form action="" method="POST">

      <!-- FULL NAME -->
      <div class="form-section">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Enter your full name" required>
      </div>

      <!-- EMAIL -->
      <div class="form-section">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <!-- PHONE -->
      <div class="form-section">
        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" required>
      </div>

      <!-- PASSWORD -->
      <div class="form-section">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Create a password" required>
      </div>

      <!-- ADDRESS -->
      <div class="form-section">
        <label for="address">Full Address</label>
        <textarea name="address" id="address" rows="3" class="form-control" placeholder="Enter your full address" required></textarea>
      </div>

      <!-- SUBMIT -->
      <button type="submit" class="btn btn-plant mt-2" name="submit">Register</button>
    </form>
  </div>

</body>
</html>
