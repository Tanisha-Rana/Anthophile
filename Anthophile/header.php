
<?php
	function active($currect_page){
	  $url_array =  explode('/', $_SERVER['REQUEST_URI']) ; // current page url
	  $url = end($url_array);  
	  if($currect_page == $url){
		  echo 'active'; //class name in css 
	  } 
	}
	?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Anthophile — Home</title>
  <link rel="stylesheet" href="css/index.css"> <!-- Bootstrap + Font Awesome -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
    }

    .navbar {
      background-color: #e8f5e9;
    }

    .navbar-brand img {
      height: 50px;
      border-radius: 8px;
    }

    /* Search Bar */
    .search-bar {
      width: 600px;
      max-width: 90%;
    }

    .search-bar input {
      height: 45px;
      border-radius: 25px 0 0 25px;
      border: 2px solid #4caf50;
    }

    .search-bar button {
      border-radius: 0 25px 25px 0;
      background-color: #4caf50;
      border: 2px solid #4caf50;
      color: white;
      font-weight: 500;
    }

    /* Icons Section */
    .icon-section a {
      color: #2e7d32;
      text-decoration: none;
      margin-left: 25px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: color 0.2s;
    }

    .icon-section a:hover {
      color: #1b5e20;
    }

    /* Buttons */
    .btn-login {
      background-color: white;
      color: #2e7d32;
      border: 2px solid #4caf50;
      border-radius: 25px;
      padding: 6px 18px;
      font-weight: 500;
      margin-left: 15px;
    }

    .btn-login:hover {
      background-color: #a5d6a7;
      color: #1b5e20;
    }

    .btn-register {
      background-color: #4caf50;
      color: white;
      border-radius: 25px;
      padding: 6px 18px;
      font-weight: 500;
      margin-left: 10px;
      border: 2px solid #4caf50;
    }

    .btn-register:hover {
      background-color: #2e7d32;
    }

    .location {
      color: #388e3c;
      font-size: 0.9rem;
      margin-right: 20px;
    }

    /* Bottom Menu */
    .menu-bar {
      background-color: #f1f8e9;
      border-top: 1px solid #c8e6c9;
    }

    .menu-bar .nav-link {
      color: #2e7d32 !important;
      font-weight: 500;
    }

    .menu-bar .nav-link:hover {
      color: #1b5e20 !important;
    }
  </style>
</head>
<script> // STEP 1: Try GPS Location function detectLocation() { if (navigator.geolocation) { navigator.geolocation.getCurrentPosition(success, ipFallback); } else { ipFallback(); } } // STEP 2: GPS Success — Get City Name from Lat/Lon function success(position) { let lat = position.coords.latitude; let lon = position.coords.longitude; fetch(https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${lat}&longitude=${lon}&localityLanguage=en) .then(response => response.json()) .then(data => { setLocation(data.city || "Your City"); }) .catch(ipFallback); } // STEP 3: Fallback — Detect via IP function ipFallback() { fetch("https://api.bigdatacloud.net/data/client-info") .then(res => res.json()) .then(data => { let city = data.location ? data.location.city : "Unknown Location"; setLocation(city); }) .catch(() => setLocation("Unable to detect")); } // STEP 4: Set City in Dropdown function setLocation(cityName) { const select = document.getElementById("userLocation"); select.innerHTML = <option selected>${cityName}</option> <option>Ahmedabad</option> <option>Gandhinagar</option> <option>Vadodara</option> <option>Surat</option> ; } // Call Function detectLocation(); </script>

<body>
  <header> <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg py-3 shadow-sm">
      <div class="container-fluid"> <!-- Logo --> <a class="navbar-brand ms-3" href="index.php"> <img
            src="images/logo.jpg" alt=""> </a> <!-- Location --> <!-- Auto Detect Location -->
        <div class="location d-none d-md-block"> <i class="fa-solid fa-location-dot"></i> <select id="userLocation"
            style="border:none; background:transparent; color:#388e3c; font-weight:500; outline:none; cursor:pointer;">
            <option>Detecting location...</option>
          </select> </div> <!-- Search Bar -->
        <form class="d-flex search-bar mx-auto" role="search" method="get" action="search.php"> <input
            class="form-control me-0 px-3" type="search" name="query"
            placeholder="Search Anthophile for plants, pots, gifts..." aria-label="Search"> <button class="btn px-4"
            type="submit"><i class="fa fa-search"></i></button> </form> <!-- Right Side Icons + Buttons -->
      <div class="icon-section d-flex align-items-center me-3">

       <a href="favourite">
        <i class="fa-solid fa-heart"></i> favourite
  </a>
  <a href="cart">
    <i class="fa-solid fa-cart-shopping"></i> Cart
  </a>

  <a href="contact">
    <i class="fa-solid fa-phone"></i> Contact
  </a>

  <?php if(isset($_SESSION['full_name'])) { ?>

    <!-- ✅ After Login -->
    <div class="dropdown ms-3">
      <a class="btn btn-register dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        <i class="fa-solid fa-user"></i> Hi, <?php echo $_SESSION['full_name']; ?>
      </a>

      <ul class="dropdown-menu">
        <li>
          <a class="dropdown-item" href="profile">
            <i class="fa-solid fa-user-circle"></i> Profile
          </a>
        </li>
        <li>
          <a class="dropdown-item text-danger" href="cust_logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a>
        </li>
      </ul>
    </div>

  <?php } else { ?>

    <!-- ❌ Before Login -->
    <a href="login" class="btn btn-login">
      <i class="fa-solid fa-right-to-bracket"></i> Login
    </a>

    <a href="register" class="btn btn-register">
      <i class="fa-solid fa-user-plus"></i> Register
    </a>

  <?php } ?>

</div>

      </div>
    </nav> <!-- Bottom Menu Bar -->
    <nav class="navbar navbar-expand-lg menu-bar">
      <div class="container-fluid justify-content-center">
        <ul class="navbar-nav flex-wrap">
                    <li class="nav-item"><a class="nav-link" href="index">All</a></li>

          <li class="nav-item"><a class="nav-link" href="accessories">Gardening</a></li>
          <li class="nav-item"><a class="nav-link" href="plants">Plants</a></li>
          <li class="nav-item"><a class="nav-link" href="seeds">Seeds</a></li>
          <li class="nav-item"><a class="nav-link" href="fertilizers"> Soil & Fertilizer</a></li>
          <li class="nav-item"><a class="nav-link" href="planters">Planters</a></li>
          <li class="nav-item"><a class="nav-link" href="gifts">Gifts</a></li>
          <li class="nav-item"><a class="nav-link text-danger fw-bold" href="offer">Festival Offers 🎉</a></li>
        </ul>
      </div>
    </nav>
  </header> <!-- Bootstrap Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>