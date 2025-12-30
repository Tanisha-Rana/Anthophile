


<?php
if(isset($_SESSION['admin_id']))
{
	
}
else
{
	echo "<script>
	window.location='login';
	</script>";
}	
?> 
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel-Anthophile</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <a class="d-flex justify-content-center" href="#">
          <img src="assets\images\logo.jpg" width="45" height="auto">
          <h2 class="text-white">Anthophile</h2>
        </a>


      </div>
  <li class="nav-item dropdown">
              <a class="nav-link " href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-bell" style="color:white">My profile</i>
              </a>
              <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
                <div class="message-body">
                   <a href="admin_logout" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
               
                </div>
              </div>
            </li>
      

    </div>
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index" class="text-nowrap logo-img">
            <h3>Admin Panel</h3>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./index" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->

           
         
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">categories</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_categories">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add categories</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_categories">

                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage categories</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            
         
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Assoceries</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_asso">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Assoceries</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_asso">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Assoceries</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">seeds</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_seeds">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add seed</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_seeds">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage seed</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>


            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Offers</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_offers">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Offers</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_offers">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Offers</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">fertilizer</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_fertilizer">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Fertilizer</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_fertilizer">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Fertilizer</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>


            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Gifts</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_gifts">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Gift</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_gifts">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Gift</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Planters</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_planters">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Planter</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_planters">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Planter</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Plant</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="add_plants">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Plant</span>
                    </div>

                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_plants">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage Plant</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">cart</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">

                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_cart">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage cart</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Contact Us</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">

                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_contactus">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage contact_Us</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">customers</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">

                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_customer">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage customer</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Favourite</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">

                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_favourite">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage favourite</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Feedback</span>
                </div>

              </a>
              <ul aria-expanded="false" class="collapse first-level">

                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between" href="manage_feedback">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Manage feedback</span>
                    </div>

                  </a>
                </li>
              </ul>
            </li>
            <!-- End Sidebar scroll-->
    </aside>
    <script>
/* ================================
   SIDEBAR TOGGLE ONLY
   HEADER / LOGOUT SAFE
================================ */

document.addEventListener("DOMContentLoaded", function () {

  // Sidebar submenu toggle
  document.querySelectorAll(".has-arrow").forEach(function (menu) {

    menu.addEventListener("click", function (e) {
      e.preventDefault();

      let parentItem = this.closest(".sidebar-item");
      let submenu = parentItem.querySelector(".first-level");

      // Close other open menus
      document.querySelectorAll(".sidebar-item").forEach(function (item) {
        if (item !== parentItem) {
          item.classList.remove("active");
          let ul = item.querySelector(".first-level");
          if (ul) ul.style.display = "none";
        }
      });

      // Toggle current
      parentItem.classList.toggle("active");
      if (submenu) {
        submenu.style.display =
          submenu.style.display === "block" ? "none" : "block";
      }
    });

  });

});
</script>
<style>
  /* =====================================
   GLOBAL WEBSITE FEEL
===================================== */
body {
  background: linear-gradient(135deg, #f1f8e9, #e8f5e9);
  font-family: "Poppins", sans-serif;
}

/* =====================================
   TOP HEADER (WEBSITE STYLE)
===================================== */
.app-topstrip {
  background: linear-gradient(90deg, #1b5e20, #2e7d32) !important;
  border-bottom-left-radius: 25px;
  border-bottom-right-radius: 25px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}

.app-topstrip h2 {
  font-weight: 700;
  letter-spacing: 1.2px;
}

/* =====================================
   SIDEBAR – WEBSITE NAVIGATION LOOK
===================================== */
.left-sidebar {
  background: linear-gradient(180deg, #ffffff, #f1f8e9);
  box-shadow: 6px 0 25px rgba(0,0,0,0.1);
  border-top-right-radius: 30px;
  border-bottom-right-radius: 30px;
}

/* Logo */
.brand-logo h3 {
  font-weight: 700;
  color: #1b5e20;
}

/* Menu item */
.sidebar-link {
  border-radius: 14px;
  margin: 6px 12px;
  padding: 12px 15px;
  font-weight: 500;
  transition: all 0.35s ease;
}

/* Hover = website animation */
.sidebar-link:hover {
  background: linear-gradient(90deg, #e8f5e9, #c8e6c9);
  transform: translateX(8px);
}

/* Active menu */
.sidebar-item.active > .sidebar-link {
  background: linear-gradient(90deg, #2e7d32, #66bb6a);
  color: #ffffff !important;
  box-shadow: 0 6px 18px rgba(46,125,50,0.45);
}

.sidebar-item.active > .sidebar-link i {
  color: #fff;
}

/* Icons */
.sidebar-link i {
  font-size: 18px;
  color: #2e7d32;
}

/* =====================================
   SUB MENU – CLEAN WEBSITE STYLE
===================================== */
.first-level {
  padding-left: 12px;
}

.first-level .sidebar-link {
  font-size: 14px;
  padding: 10px 14px;
  border-radius: 12px;
}

.first-level .sidebar-link:hover {
  background: #e8f5e9;
}

/* =====================================
   DROPDOWN (MY PROFILE)
===================================== */
.dropdown-menu {
  border-radius: 18px;
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.dropdown-menu a {
  font-weight: 600;
}

/* Logout Button */
.dropdown-menu .btn {
  border-radius: 30px;
  font-weight: 600;
}

/* =====================================
   SCROLLBAR – PREMIUM
===================================== */
.scroll-sidebar::-webkit-scrollbar {
  width: 6px;
}

.scroll-sidebar::-webkit-scrollbar-thumb {
  background: linear-gradient(#66bb6a, #2e7d32);
  border-radius: 10px;
}

.scroll-sidebar::-webkit-scrollbar-track {
  background: transparent;
}

/* =====================================
   CONTENT AREA (DASHBOARD FEEL)
===================================== */
.page-wrapper {
  padding: 15px;
}

/* Cards (dashboard pages ke liye) */
.card, .container, .content-wrapper {
  border-radius: 20px !important;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  background: #ffffff;
}
/* =====================================
   LUXURY BACKGROUND
===================================== */
body {
  background: radial-gradient(circle at top, #f1f8e9, #e8f5e9, #c8e6c9);
  font-family: "Poppins", sans-serif;
}

/* =====================================
   TOP BAR – GLASS + GLOW
===================================== */
.app-topstrip {
  background: linear-gradient(90deg, #1b5e20, #43a047) !important;
  backdrop-filter: blur(6px);
  border-bottom-left-radius: 35px;
  border-bottom-right-radius: 35px;
  box-shadow: 0 10px 35px rgba(0,0,0,0.35);
  position: sticky;
  top: 0;
  z-index: 999;
}

.app-topstrip h2 {
  font-weight: 800;
  letter-spacing: 1.5px;
}

/* =====================================
   SIDEBAR – PREMIUM NAV
===================================== */
.left-sidebar {
  background: linear-gradient(180deg, #ffffff, #ecf5ec);
  border-top-right-radius: 40px;
  border-bottom-right-radius: 40px;
  box-shadow: 8px 0 35px rgba(0,0,0,0.12);
}

/* Logo Glow */
.brand-logo h3 {
  font-weight: 800;
  color: #1b5e20;
  text-shadow: 0 2px 6px rgba(46,125,50,0.4);
}

/* Sidebar item */
.sidebar-link {
  border-radius: 18px;
  margin: 8px 14px;
  padding: 14px 18px;
  font-weight: 600;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

/* Shine effect */
.sidebar-link::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
  transition: 0.6s;
}

.sidebar-link:hover::before {
  left: 100%;
}

/* Hover motion */
.sidebar-link:hover {
  background: linear-gradient(90deg, #e8f5e9, #c8e6c9);
  transform: translateX(10px) scale(1.02);
}

/* Active */
.sidebar-item.active > .sidebar-link {
  background: linear-gradient(90deg, #2e7d32, #66bb6a);
  color: #fff !important;
  box-shadow: 0 8px 25px rgba(46,125,50,0.55);
}

.sidebar-item.active > .sidebar-link i {
  color: #fff;
}

/* Icons */
.sidebar-link i {
  font-size: 19px;
  color: #2e7d32;
}

/* =====================================
   SUBMENU – FLOATING FEEL
===================================== */
.first-level {
  margin-left: 18px;
  border-left: 2px dashed #c8e6c9;
}

.first-level .sidebar-link {
  background: rgba(232,245,233,0.6);
  margin: 6px 10px;
}

/* =====================================
   DROPDOWN (MY PROFILE)
===================================== */
.dropdown-menu {
  border-radius: 22px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  animation: fadeDown 0.4s ease;
}

@keyframes fadeDown {
  from {opacity:0; transform:translateY(-10px);}
  to {opacity:1; transform:translateY(0);}
}

/* =====================================
   SCROLLBAR – MODERN
===================================== */
.scroll-sidebar::-webkit-scrollbar {
  width: 6px;
}
.scroll-sidebar::-webkit-scrollbar-thumb {
  background: linear-gradient(#81c784, #2e7d32);
  border-radius: 20px;
}

/* =====================================
   DASHBOARD CONTENT
===================================== */
.card, .container, .content-wrapper {
  border-radius: 25px !important;
  box-shadow: 0 12px 30px rgba(0,0,0,0.1);
  animation: floatUp 0.6s ease;
}

@keyframes floatUp {
  from {opacity:0; transform:translateY(15px);}
  to {opacity:1; transform:translateY(0);}
}
/* =====================================
   GLOBAL SMOOTHNESS
===================================== */
* {
  transition: all 0.35s ease;
}

/* =====================================
   BODY – SOFT LUXURY
===================================== */
body {
  background: linear-gradient(135deg, #f1f8e9, #e3f2fd);
  font-family: "Poppins", sans-serif;
}

/* =====================================
   TOP HEADER – PRO SaaS BAR
===================================== */
.app-topstrip {
  height: 75px;
  background: linear-gradient(90deg, #1b5e20, #2e7d32, #66bb6a) !important;
  border-radius: 0 0 40px 40px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.35);
}

.app-topstrip img {
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
}

.app-topstrip h2 {
  font-size: 26px;
  font-weight: 900;
  letter-spacing: 2px;
}

/* =====================================
   SIDEBAR – SaaS NAV
===================================== */
.left-sidebar {
  background: linear-gradient(180deg, #ffffff, #f1f8e9);
  border-top-right-radius: 45px;
  border-bottom-right-radius: 45px;
  box-shadow: 12px 0 40px rgba(0,0,0,0.18);
}

/* Sidebar section title */
.nav-small-cap span {
  color: #2e7d32;
  font-weight: 700;
  letter-spacing: 1px;
}

/* Sidebar item base */
.sidebar-link {
  margin: 10px 14px;
  padding: 15px 22px;
  border-radius: 22px;
  font-size: 15px;
  font-weight: 600;
  background: rgba(255,255,255,0.7);
  box-shadow: inset 0 0 0 rgba(0,0,0,0);
}

/* Hover – premium motion */
.sidebar-link:hover {
  background: linear-gradient(90deg, #e8f5e9, #c8e6c9);
  transform: translateX(12px);
  box-shadow: 0 8px 22px rgba(46,125,50,0.35);
}

/* Active item */
.sidebar-item.active > .sidebar-link {
  background: linear-gradient(90deg, #1b5e20, #43a047);
  color: #fff !important;
  transform: translateX(14px);
  box-shadow: 0 10px 30px rgba(27,94,32,0.6);
}

/* Icons */
.sidebar-link i {
  font-size: 20px;
  margin-right: 10px;
  color: #1b5e20;
}

/* =====================================
   SUBMENU – CARD STYLE
===================================== */
.first-level {
  margin: 12px;
  padding: 12px;
  background: rgba(232,245,233,0.6);
  border-radius: 22px;
  border-left: none;
  box-shadow: inset 0 0 15px rgba(0,0,0,0.08);
}

.first-level .sidebar-link {
  margin: 6px 0;
  background: #fff;
}

/* =====================================
   DROPDOWN PROFILE – MODERN
===================================== */
.dropdown-menu {
  border-radius: 24px;
  backdrop-filter: blur(10px);
  background: rgba(255,255,255,0.95);
  box-shadow: 0 25px 50px rgba(0,0,0,0.3);
}

/* Logout button highlight */
.dropdown-menu .btn {
  border-radius: 30px;
  font-weight: 700;
}

/* =====================================
   CONTENT AREA – CARD GRID FEEL
===================================== */
.container,
.content-wrapper,
.card {
  background: rgba(255,255,255,0.92);
  border-radius: 30px !important;
  box-shadow: 0 20px 50px rgba(0,0,0,0.12);
  padding: 25px;
}

/* =====================================
   SCROLLBAR – PRO TOUCH
===================================== */
.scroll-sidebar::-webkit-scrollbar {
  width: 7px;
}
.scroll-sidebar::-webkit-scrollbar-thumb {
  background: linear-gradient(#66bb6a, #1b5e20);
  border-radius: 20px;
}

/* =====================================
   MICRO INTERACTIONS
===================================== */
.sidebar-link:active {
  transform: scale(0.96);
}

button:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* =====================================
   PAGE ANIMATION
===================================== */
.content-wrapper {
  animation: slideUp 0.7s ease;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(25px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

</style>