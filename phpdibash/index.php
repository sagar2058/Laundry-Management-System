<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LMS Homepage | Laundry Management System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <style>
    /* ========== General Reset ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }
    body {
      background-color: #f5f8fa;
      color: #333;
      overflow-x: hidden;
    }
    a {
      text-decoration: none;
      transition: 0.3s;
    }

    /* ========== Header ========== */
    header {
      position: fixed;
      top: 0;
      width: 100%;
      background: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      z-index: 1000;
    }
    .nav-container {
      max-width: 1200px;
      margin: auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 30px;
    }
    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #0078ff;
    }
    nav a {
      margin-left: 25px;
      color: #333;
      font-weight: 500;
    }
    nav a:hover {
      color: #0078ff;
    }

    /* ========== Banner (Swiper Slider) ========== */
    .swiper {
      width: 100%;
      height: 90vh;
      margin-top: 70px;
    }
    .swiper-slide {
      position: relative;
      color: white;
      text-align: center;
      background-size: cover;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }
    .swiper-slide::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
    }
    .slide-content {
      position: relative;
      z-index: 2;
      text-align: center;
    }
    .slide-content h1 {
      font-size: 60px;
      margin-bottom: 10px;
    }
    .slide-content p {
      font-size: 18px;
      max-width: 700px;
      margin: auto;
    }
    .bannerIcons {
      margin-top: 25px;
    }
    .bannerIcons i {
      margin: 0 15px;
      font-size: 30px;
      cursor: pointer;
      transition: transform 0.3s, color 0.3s;
    }
    .bannerIcons i:hover {
      transform: scale(1.2);
      color: #00d4ff;
    }

    /* ========== Features ========== */
    .homepageContainer {
      max-width: 1200px;
      margin: auto;
      padding: 80px 20px;
    }
    .homepageFeatures {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 25px;
    }
    .homepageFeature {
      flex: 1 1 300px;
      background: white;
      border-radius: 12px;
      text-align: center;
      padding: 30px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }
    .homepageFeature:hover {
      transform: translateY(-8px);
    }
    .featureIcon {
      font-size: 45px;
      color: #0078ff;
      margin-bottom: 10px;
    }
    .featureTitle {
      color: #0078ff;
      margin-bottom: 10px;
    }
    .featureDescription {
      color: #555;
      font-size: 15px;
    }

    /* ========== Notification / Subscribe Section ========== */
    .homepageNotified {
      background-color: #eaf3fc;
      padding: 70px 20px;
    }
    .homepageNotifiedContainer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
    }
    .emailForm {
      flex: 1;
      min-width: 300px;
    }
    .emailForm h3 {
      color: #0078ff;
      font-size: 24px;
      margin-bottom: 15px;
    }
    .formContainer {
      display: flex;
      margin-top: 15px;
    }
    .formContainer input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px 0 0 8px;
      flex: 1;
    }
    .formContainer button {
      background: #0078ff;
      border: none;
      color: white;
      padding: 12px 25px;
      border-radius: 0 8px 8px 0;
      cursor: pointer;
    }
    .video img {
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      width: 500px;
      max-width: 100%;
    }

    /* ========== Footer ========== */
    footer {
      background-color: #0078ff;
      color: white;
      text-align: center;
      padding: 30px 20px;
      margin-top: 40px;
    }
    footer .links {
      margin-bottom: 15px;
    }
    footer .links a {
      margin: 0 15px;
      color: white;
      font-weight: 500;
    }
    footer .links a:hover {
      text-decoration: underline;
    }
    .footer-icons i {
      margin: 0 10px;
      font-size: 22px;
      cursor: pointer;
      transition: transform 0.3s;
    }
    .footer-icons i:hover {
      transform: scale(1.2);
    }

    /* ========== Popups ========== */
    .popup {
      display: none;
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      background-color: white;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      padding: 25px;
      border-radius: 12px;
      width: 90%;
      max-width: 500px;
      z-index: 1000;
      animation: popupFade 0.3s ease;
    }
    @keyframes popupFade {
      from { opacity: 0; transform: translate(-50%, -60%); }
      to { opacity: 1; transform: translate(-50%, -50%); }
    }
    .popup-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }
    .close-btn {
      cursor: pointer;
      color: red;
      font-weight: bold;
      float: right;
      font-size: 18px;
    }

    /* ========== Responsive ========== */
    @media (max-width: 768px) {
      .nav-container {
        flex-direction: column;
        align-items: flex-start;
      }
      nav a {
        display: inline-block;
        margin: 8px 10px;
      }
      .slide-content h1 {
        font-size: 38px;
      }
      .homepageFeatures {
        flex-direction: column;
        align-items: center;
      }
      .homepageNotifiedContainer {
        flex-direction: column;
        text-align: center;
      }
      .btn-started {
  display: inline-block;
  margin-top: 25px;
  background: #00aaff;
  color: #fff;
  padding: 12px 28px;
  border-radius: 30px;
  font-size: 16px;
  font-weight: 500;
  text-decoration: none;
  transition: background 0.3s ease, transform 0.3s ease;
}
.btn-started:hover {
  background: #0078ff;
  transform: translateY(-3px);
}
html {
  scroll-behavior: smooth;
}


    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="nav-container">
      <div class="logo">🧺 LMS</div>
      <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="signup.php">Signup</a>
        <a href="javascript:void(0);" onclick="openPopup('contactPopup')">Contact</a>
      </nav>
    </div>
  </header>

  <!-- Swiper Banner -->
  <!-- Swiper Banner -->
<div class="swiper mySwiper">
  <div class="swiper-wrapper">
    <!-- Slide 1 -->
    <div class="swiper-slide" style="background-image: url('images/five.jpg');">
      <div class="slide-content">
        <h1>Welcome to LMS</h1>
        <p>Manage your laundry business effortlessly with smart tools and automation.</p>
        <a href="login.php" class="btn-started">Get Started</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="swiper-slide" style="background-image: url('images/three.png');">
      <div class="slide-content">
        <h1>Track Every Step</h1>
        <p>From washing to delivery, keep your services organized and efficient.</p>
        <a href="signup.php" class="btn-started">Join Now</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="swiper-slide" style="background-image: url('images/home-slide-3.jpg');">
      <div class="slide-content">
        <h1>Smart & Modern Design</h1>
        <p>Clean interface, real-time updates, and accessible from anywhere.</p>
        <a href="#features" class="btn-started">Explore Features</a>
      </div>
    </div>
  </div>

  <div class="swiper-pagination"></div>
</div>


  <!-- Features -->
  <div class="homepageContainer">
    <div class="homepageFeatures">
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-cog"></i></span>
        <h3 class="featureTitle">Smart Management</h3>
        <p class="featureDescription">Track washing, drying, and delivery effortlessly with our system.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-star"></i></span>
        <h3 class="featureTitle">Modern Interface</h3>
        <p class="featureDescription">Clean, user-friendly interface for easy operations.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-globe"></i></span>
        <h3 class="featureTitle">Online Access</h3>
        <p class="featureDescription">Manage your laundry business from anywhere, anytime.</p>
      </div>
    </div>
  </div>

  <!-- Notification Section -->
  <div class="homepageNotified">
    <div class="homepageNotifiedContainer">
      <div class="emailForm">
        <h3>Stay Updated with LMS</h3>
        <p>Subscribe for the latest updates and features!</p>
        <div class="formContainer">
          <input type="text" placeholder="Enter your email" />
          <button>Notify Me</button>
        </div>
      </div>
      <div class="video">
        <img src="images/img-2.jpg" alt="Laundry" />
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="links">
      <a href="#">Home</a>
      <a href="#">Services</a>
      <a href="#">Pricing</a>
      <a href="#">Gallery</a>
      <a href="#">Privacy</a>
    </div>
    <div class="footer-icons">
      <i class="fab fa-facebook"></i>
      <i class="fab fa-instagram"></i>
      <i class="fab fa-twitter"></i>
      <i class="fab fa-whatsapp"></i>
    </div>
    <p style="margin-top:10px;">© 2025 Laundry Management System | All Rights Reserved</p>
  </footer>

  <!-- Popups -->
  <div id="popup-overlay" class="popup-overlay" onclick="closePopup()"></div>
  <div id="contactPopup" class="popup">
    <span class="close-btn" onclick="closePopup()">X</span>
    <h2>Contact Us</h2>
    <p>📞 Call: 9861489382</p>
    <p>✉️ Email: theuncalled48@gmail.com</p>
  </div>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".mySwiper", {
      loop: true,
      pagination: { el: ".swiper-pagination", clickable: true },
      autoplay: { delay: 4000, disableOnInteraction: false },
      effect: "fade",
    });

    function openPopup(id) {
      document.getElementById(id).style.display = 'block';
      document.getElementById('popup-overlay').style.display = 'block';
    }

    function closePopup() {
      document.querySelectorAll('.popup').forEach(p => p.style.display = 'none');
      document.getElementById('popup-overlay').style.display = 'none';
    }
  </script>
</body>
</html>
