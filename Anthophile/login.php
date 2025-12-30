<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Anthophile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f1f8e9;
      font-family: "Poppins", sans-serif;
    }
    .auth-container {
      max-width: 420px;
      margin: 80px auto;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h2 {
      color: #2e7d32;
      font-weight: 600;
      margin-bottom: 25px;
      text-align: center;
    }
    .btn-login {
      background-color: #4caf50;
      color: white;
      border-radius: 25px;
      padding: 10px 0;
      font-weight: 500;
      transition: 0.3s;
      width: 100%;
    }
    .btn-login:hover {
      background-color: #388e3c;
    }
    a {
      color: #388e3c;
      text-decoration: none;
      font-weight: 500;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <h2>Login to Anthophile</h2>
    <form action="" method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <input type="checkbox" id="remember"> <label for="remember">Remember Me</label>
        </div>
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn btn-login" name="submit">Login 
        
      </button>

      <p class="text-center mt-3">
        Don’t have an account? <a href="register.php">Register Now</a>
      </p>
    </form>
  </div>
</body>
</html>
