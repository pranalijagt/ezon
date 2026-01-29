<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hero Slider</title>

  <!-- BOOTSTRAP CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* HERO SLIDER */
    .hero-slider {
      position: relative;
      height: 80vh;
      overflow: hidden;
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .hero-slide.active {
      opacity: 1;
      z-index: 1;
    }

    /* SLIDER BUTTONS */
    .slider-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0,0,0,0.5);
      color: #fff;
      border: none;
      padding: 10px 15px;
      cursor: pointer;
      z-index: 2;
      font-size: 20px;
    }

    .slider-btn.prev { left: 20px; }
    .slider-btn.next { right: 20px; }

    /* CONTACT POPUP */
    .contact-popup {
      position: fixed;
      top: 0;
      right: -380px;
      width: 360px;
      height: 100vh;
      background: #ffffff;
      box-shadow: -10px 0 25px rgba(0, 0, 0, 0.1);
      transition: right 0.4s ease;
      z-index: 10000;
    }

    .contact-popup.active {
      right: 0;
    }

    .popup-header {
      padding: 15px;
      background: #000;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .popup-header span {
      cursor: pointer;
      font-size: 24px;
    }
    .ezon-hero{
    background: linear-gradient(90deg, #0e2a47, #13385e);
    color: #fff;
    padding: 50px 0;
}
.font-primary {
    font-family: var(--primary-font, 'Inter', sans-serif);
}
*, ::after, ::before {
    box-sizing: border-box;
}
.ezon-intelligence {
    background: #ffffff;
}
.font-primary {
    font-family: var(--primary-font, 'Inter', sans-serif);
}
.py-5 {
    padding-top: 3rem !important;
    padding-bottom: 3rem !important;
}
.ezon-eyebrow {
    font-size: 44px;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: #111;
    text-transform: uppercase;
}
*, ::after, ::before {
    box-sizing: border-box;
}
.text-center {
    text-align: center !important;
}
.intel-icon {
    width: 72px;
    height: 72px;
    border-radius: 10px;
    background: #ececec;
    display: flex
;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
*, ::after, ::before {
    box-sizing: border-box;
}
.intel-card {
    height: 100%;
    padding: 26px 22px;
    border-radius: 18px;
    background: #f7f7f7;
    display: flex
;
    flex-direction: column;
}
.ifpd {
    padding: 80px 0;
}
.font-primary {
    font-family: var(--primary-font, 'Inter', sans-serif);
}
.ifpd__title {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 40px;
    text-align: center;
}
.ifpd__slide h3 {
    font-size: 26px;
    margin-bottom: 10px;
}
.ifpd__slide img {
    width: 100%;
    border-radius: 24px;
    margin-bottom: 20px;
    display: block;
}
img, svg {
    vertical-align: middle;
}
img {
    overflow-clip-margin: content-box;
    overflow: clip;
}
.align-items-center {
    align-items: center !important;
}
.g-5, .gy-5 {
    --bs-gutter-y: 3rem;
}
.row {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    display: flex
;
    flex-wrap: wrap;
    margin-top: calc(-1 * var(--bs-gutter-y));
    margin-right: calc(-.5 * var(--bs-gutter-x));
    margin-left: calc(-.5 * var(--bs-gutter-x));
}
*, ::after, ::before {
    box-sizing: border-box;
}
user agent stylesheet
div {
    display: block;
    unicode-bidi: isolate;
}
.container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    width: 100%;
    padding-right: calc(var(--bs-gutter-x) * .5);
    padding-left: calc(var(--bs-gutter-x) * .5);
    margin-right: auto;
    margin-left: auto;
}
body {
    font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    color: #333;
}
body {
    font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
}
body {
    margin: 0;
    font-family: var(--bs-body-font-family);
    font-size: var(--bs-body-font-size);
    font-weight: var(--bs-body-font-weight);
    line-height: var(--bs-body-line-height);
    color: var(--bs-body-color);
    text-align: var(--bs-body-text-align);
    background-color: var(--bs-body-bg);
    -webkit-text-size-adjust: 100%;
    -webkit-tap-highlight-color: transparent;
}
:host, :root {
    --fa-style-family-classic: "Font Awesome 6 Free";
    --fa-font-solid: normal 900 1em / 1 "Font Awesome 6 Free";
}
:host, :root {
    --fa-font-regular: normal 400 1em / 1 "Font Awesome 6 Free";
}
:host, :root {
    --fa-style-family-brands: "Font Awesome 6 Brands";
    --fa-font-brands: normal 400 1em / 1 "Font Awesome 6 Brands";
}
:root, [data-bs-theme=light] {
    --bs-carousel-indicator-active-bg: #fff;
    --bs-carousel-caption-color: #fff;
    --bs-carousel-control-icon-filter: ;
}
:root, [data-bs-theme=light] {
    --bs-btn-close-filter: ;
}
:root {
    --bs-breakpoint-xs: 0;
    --bs-breakpoint-sm: 576px;
    --bs-breakpoint-md: 768px;
    --bs-breakpoint-lg: 992px;
    --bs-breakpoint-xl: 1200px;
    --bs-breakpoint-xxl: 1400px;
}
:root, [data-bs-theme=light] {
    --bs-blue: #0d6efd;
    --bs-indigo: #6610f2;
    --bs-purple: #6f42c1;
    --bs-pink: #d63384;
    --bs-red: #dc3545;
    --bs-orange: #fd7e14;
    --bs-yellow: #ffc107;
    --bs-green: #198754;
    --bs-teal: #20c997;
    --bs-cyan: #0dcaf0;
    --bs-black: #000;
    --bs-white: #fff;
    --bs-gray: #6c757d;
    --bs-gray-dark: #343a40;
    --bs-gray-100: #f8f9fa;
    --bs-gray-200: #e9ecef;
    --bs-gray-300: #dee2e6;
    --bs-gray-400: #ced4da;
    --bs-gray-500: #adb5bd;
    --bs-gray-600: #6c757d;
    --bs-gray-700: #495057;
    --bs-gray-800: #343a40;
    --bs-gray-900: #212529;
    --bs-primary: #0d6efd;
    --bs-secondary: #6c757d;
    --bs-success: #198754;
    --bs-info: #0dcaf0;
    --bs-warning: #ffc107;
    --bs-danger: #dc3545;
    --bs-light: #f8f9fa;
    --bs-dark: #212529;
    --bs-primary-rgb: 13, 110, 253;
    --bs-secondary-rgb: 108, 117, 125;
    --bs-success-rgb: 25, 135, 84;
    --bs-info-rgb: 13, 202, 240;
    --bs-warning-rgb: 255, 193, 7;
    --bs-danger-rgb: 220, 53, 69;
    --bs-light-rgb: 248, 249, 250;
    --bs-dark-rgb: 33, 37, 41;
    --bs-primary-text-emphasis: #052c65;
    --bs-secondary-text-emphasis: #2b2f32;
    --bs-success-text-emphasis: #0a3622;
    --bs-info-text-emphasis: #055160;
    --bs-warning-text-emphasis: #664d03;
    --bs-danger-text-emphasis: #58151c;
    --bs-light-text-emphasis: #495057;
    --bs-dark-text-emphasis: #495057;
    --bs-primary-bg-subtle: #cfe2ff;
    --bs-secondary-bg-subtle: #e2e3e5;
    --bs-success-bg-subtle: #d1e7dd;
Show all properties (67 more)
}
*, ::after, ::before {
    box-sizing: border-box;
}
*, ::after, ::before {
    box-sizing: border-box;
}
@media (max-width: 991px) {
    .journey-badge {
        justify-content: center;
    }
}
.journey-badge {
    display: flex
;
    align-items: center;
    gap: 10px;
    font-size: 40px;
    letter-spacing: 1px;
    color: #b06c3b;
    margin-bottom: 2px;
    /* text-transform: uppercase; */
}
.journey-btn {
    display: inline-flex
;
    align-items: center;
    gap: 10px;
    padding: 9px 20px;
    border-radius: 40px;
    background: #3c2a1a;
    color: #ffffff;
    font-weight: 600;
    letter-spacing: 1px;
    text-decoration: none;
    transition: all 0.3s ease;
}
.order-1 {
    order: 1 !important;
}
/* .row>* {
    flex-shrink: 0;
    width: 100%;
    max-width: 100%;
    padding-right: calc(var(--bs-gutter-x) * .5);
    padding-left: calc(var(--bs-gutter-x) * .5);
    margin-top: var(--bs-gutter-y);
} */
.intel-icon i {
    font-size: 48px;
    color: #444;
}
.fa-solid, .fas {
    font-weight: 900;
}
.py-5 {
    padding-top: 3rem !important;
    padding-bottom: 3rem !important;
}
.story-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    display: block;
}
.story-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    opacity: 0.85;
}
.story-text {
    position: absolute;
    bottom: 12px;
    left: 14px;
    right: 14px;
    font-size: 14px;
    font-weight: 500;
    color: #fff;
}
.carousel-control-prev i, .carousel-control-next i {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f3f3f3;
    color: #333;
    display: flex
;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}
.fa-solid, .fas {
    font-weight: 900;
}
.carousel-control-prev i, .carousel-control-next i {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f3f3f3;
    color: #333;
    display: flex
;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}
.hik-footer-logo {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #ffffff;
}
.hik-footer-breadcrumb {
    background: #5b5b5b;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    height: 44px;
    display: flex
;
    align-items: center;

}
.hik-footer-social {
    display: flex
;
    align-items: center;
    gap: 22px;
}
.hik-footer-main {
    background: white;
    height: 64px;
    display: flex
;
    align-items: center;
}
.hik-footer-content {
    display: flex
;
    align-items: center;
    justify-content: space-between;
}
@media (min-width: 768px) {
    .container, .container-md, .container-sm {
        max-width: 720px;
    }
}
#openContact {
  position: fixed;
  right: 20px;
  bottom: 20px;
  z-index: 9999;
}

  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-light py-3">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/images/ezon_logo2.png" alt="EZON Logo">
    </a>

    <button class="btn btn-warning" id="openContact">
  Contact us
</button>

  </div>
</nav>

<!-- HERO SLIDER -->
<div class="hero-slider">
  <div class="hero-slide active" style="background-image: url('assets/images/banner1.png');"></div>
  <div class="hero-slide" style="background-image: url('assets/images/banner2.png');"></div>

  <button class="slider-btn prev">❮</button>
  <button class="slider-btn next">❯</button>
</div>

<!-- CONTACT POPUP -->
<div class="contact-popup" id="contactPopup">
  <div class="popup-header">
    <h5 class="mb-0">Contact Us</h5>
    <span id="btnCloseForm">&times;</span>
  </div>

  <form class="p-3">
    <div class="mb-3">
      <input type="text" class="form-control" placeholder="Your Name">
    </div>

    <div class="mb-3">
      <input type="email" class="form-control" placeholder="Your Email">
    </div>

    <div class="mb-3">
      <textarea class="form-control" rows="3" placeholder="Message"></textarea>
    </div>

    <button type="submit" class="btn btn-dark w-100">Submit</button>
  </form>
</div>

<!-- JAVASCRIPT -->
<script>
  const slides = document.querySelectorAll('.hero-slide');
  const nextBtn = document.querySelector('.next');
  const prevBtn = document.querySelector('.prev');

  let currentSlide = 0;
  const slideInterval = 3000;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    slides[index].classList.add('active');
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }

  function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
  }

  setInterval(nextSlide, slideInterval);

  nextBtn.addEventListener('click', nextSlide);
  prevBtn.addEventListener('click', prevSlide);

  // CONTACT POPUP
  const popup = document.getElementById('contactPopup');
  document.getElementById('openContact').onclick = () => popup.classList.add('active');
  document.getElementById('btnCloseForm').onclick = () => popup.classList.remove('active');
</script>

</body>
<section class="ezon-hero font-primary">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">

        <!-- TOP META -->
        <div class="ezon-hero-meta">
          <img src="https://placehold.co/90x30?text=EZON" class="ezon-logo">
          <span class="ezon-meta-text">
            Interactive Flat Panel Displays
          </span>
        </div>

        <h1 class="ezon-title">
          eZon Interactive Flat Panel Displays
        </h1>

        <p class="ezon-subtitle">
          Beyond Display. Towards Intelligent Collaboration
        </p>

        <p class="ezon-desc">
          All-in-one interactive display for meetings, classrooms,
          and hybrid collaboration
        </p>

        <div class="ezon-cta-wrap">
          <div class="ezon-actions">
            <a href="#" class="btn btn-warning">
              Get Price / Book Demo
            </a>
            <a href="#" class="btn btn-outline-light">
              Download Product Brochure
            </a>
          </div>

          <ul class="ezon-specs">
            <li>4K Zero-Bonding Anti-Glare Display</li>
            <li>AI Camera + 8 Mic Array</li>
            <li>Android + Windows Dual OS</li>
          </ul>
        </div>

      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-6 text-center">
        <img src="https://placehold.co/560x360" class="img-fluid ezon-hero-image" alt="eZon Display">
      </div>

    </div>
  </div>
</section>
<section class="ezon-intelligence font-primary py-5">
  <div class="container">

    <div class="text-center mb-5">
      <span class="ezon-eyebrow">Why eZon?</span>
      <h2 class="fw-bold">Smarter Collaboration Starts Here</h2>
    </div>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="intel-card">
          <div class="intel-icon">
            <i class="fa-solid fa-display"></i>
          </div>

          <span class="intel-label">Signal</span>
          <h5>Zero-Bonding 4K Display</h5>

          <span class="intel-label mt-3">Intelligence</span>
          <p class="text-dark">No air gap, true colours, low glare</p>

          <div class="intel-impact">
            Less eye strain<br>Sharper visuals
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="intel-card">
          <div class="intel-icon">
            <i class="fa-solid fa-video"></i>
          </div>

          <span class="intel-label">Signal</span>
          <h5>AI Camera + 8 Mic Array</h5>

          <span class="intel-label mt-3">Intelligence</span>
          <p class="text-dark">Speaker tracking and noise reduction</p>

          <div class="intel-impact">
            Perfect hybrid meetings
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="intel-card">
          <div class="intel-icon">
            <i class="fa-solid fa-wifi"></i>
          </div>

          <span class="intel-label">Signal</span>
          <h5>Wireless Casting</h5>

          <span class="intel-label mt-3">Intelligence</span>
          <p class="text-dark">Up to 4 devices sharing simultaneously</p>

          <div class="intel-impact">
            Faster collaboration
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="intel-card">
          <div class="intel-icon">
            <i class="fa-solid fa-layer-group"></i>
          </div>

          <span class="intel-label">Signal</span>
          <h5>Dual OS Support</h5>

          <span class="intel-label mt-3">Intelligence</span>
          <p class="text-dark">Android and Windows flexibility</p>

          <div class="intel-impact">
            Easy IT integration
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
<section class="collaboration-products font-primary py-5">
  <div class="container">

    <h2 class="text-center fw-bold mb-3">
      Lorem ipsum dolor sit  Neque
    </h2>


<style>
.ezon-usecases {
  padding: 10px 0 5px;
  background: #fff;
  font-family: 'Poppins', 'Helvetica Neue', Helvetica, Arial, sans-serif;
}

.ezon-usecase-wrap {
  display: flex;
  justify-content: center;
  gap: 18px;
  flex-wrap: wrap;
}

.ezon-usecase-item {
  background: #ffffff;
  border-radius: 14px;
  padding: 20px 18px;
  min-width: 130px;
  text-align: center;
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  transition: transform 0.2s ease;
  cursor: pointer;
}

.ezon-usecase-item:hover {
  transform: translateY(-4px);
}

.ezon-usecase-item i {
  font-size: 36px;
  color: grey; /* professional accent color */
  margin-bottom: 12px;
}

.ezon-usecase-item span {
  display: block;
  font-size: 16px;
  font-weight: 500;
  color: #333;
  white-space: nowrap;
}
</style>

<div class="ezon-usecases">
  <div class="container">
    <div class="ezon-usecase-wrap">

      <div class="ezon-usecase-item">
<img src="assets/images/icon/12.png" alt="4K">
        <span>Meeting Rooms</span>
      </div>

      <div class="ezon-usecase-item">
        <img src="assets/images/icon/13.png" alt="4K">
        <span>Education Efficiency</span>
      </div>

      <div class="ezon-usecase-item">
        <img src="assets/images/icon/14.png" alt="4K">
        <span>Retail</span>
      </div>

      <div class="ezon-usecase-item">
        <img src="assets/images/icon/17.png" alt="4K">
        <span>Conferences</span>
      </div>

      <div class="ezon-usecase-item">
        <img src="assets/images/icon/16.png" alt="4K">
        <span>Seamless Tasks</span>
      </div>

      <div class="ezon-usecase-item">
       <img src="assets/images/icon/15.png" alt="4K">
        <span>Healthcare</span>
      </div>

    </div>
  </div>
</div>



    <div class="row g-4 mt-2">

      <!-- Left large card -->
      <div class="col-lg-4">
        <div class="product-card h-100">
          <h5 class="product-title">Ultra series</h5>
          <img src="https://placehold.co/500x670" class="img-fluid " alt="Ultra series">
        </div>
      </div>

      <!-- Middle column -->
      <div class="col-lg-4">
        <div class="row g-4 h-100">

          <div class="col-12">
            <div class="product-card">
              <h5 class="product-title">Performance series</h5>
              <img src="https://placehold.co/500x250" class="img-fluid" alt="Performance series">
            </div>
          </div>

          <div class="col-12">
            <div class="product-card">
              <h5 class="product-title">
                Conference devices
              </h5>
              <img src="https://placehold.co/500x250" class="img-fluid mb-3" alt="Conference devices">
              
            </div>
          </div>

        </div>
      </div>

      <!-- Right column -->
      <div class="col-lg-4">
        <div class="row g-4 h-100">

          <div class="col-12">
            <div class="product-card">
              <h5 class="product-title">Value series</h5>
              <img src="https://placehold.co/500x250" class="img-fluid" alt="Value series">
            </div>
          </div>

          <div class="col-12">
            <div class="product-card">
              <h5 class="product-title ">
                Accessories
              </h5>
              <img src="https://placehold.co/500x250" class="img-fluid mb-3" alt="Accessories">
              
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
<section class="interactive-display-section">
  <style>
    .interactive-display-section {
      font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #0b1624, #0f2238);
      color: #ffffff;
      padding: 80px 0;
    }

    .interactive-display-section h2 {
      font-size: 2.3rem;
      font-weight: 600;
      line-height: 1.3;
      margin-bottom: 24px;
    }

    .interactive-display-section ul {
      padding-left: 0;
      list-style: none;
    }

    .interactive-display-section ul li {
      font-size: 17px;
      color: #cfd8e3;
      margin-bottom: 10px;
    }

    .display-sizes {
      margin-top: 28px;
      font-size: 0.9rem;
      color: #9fb3c8;
      font-weight: 500;
    }

    .performance-title {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.06);
      border-radius: 12px;
      padding: 20px 15px;
      text-align: center;
      height: 100%;
    }

    .feature-card i {
      font-size: 28px;
      color: #4da3ff;
      margin-bottom: 10px;
      display: block;
    }

    .feature-card span {
      font-size:14px;
      color: #cfd8e3;
      line-height: 1.4;
      display: block;
    }

    .cast-title {
      margin-top: 40px;
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .cast-list li {
      font-size: 0.9rem;
      color: #cfd8e3;
      margin-bottom: 8px;
    }
    
    
  </style>

  <div class="container">
    <div class="row align-items-center">
      
      <!-- LEFT CONTENT -->
      <div class="col-lg-5 mb-5 mb-lg-0">
        <h2>
          Write, Connect, Collaborate.<br>
          Present, All in One Touch.
        </h2>

        <ul>
          <li>• Natural pen-on-paper feel</li>
          <li>• Erase with hand (no tools)</li>
          <li>• Multi-user writing &amp; annotation</li>
          <li>• Insert tables, documents</li>
          <li>• Share images, videos, graphics instantly</li>
        </ul>

        <div class="display-sizes">
          55" &nbsp;|&nbsp; 65" &nbsp;|&nbsp; 75" &nbsp;|&nbsp; 86" &nbsp;|&nbsp; 98" &nbsp;|&nbsp; 110"
        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-7">
        <div class="performance-title">Designed for Performance</div>

        <div class="row g-3">

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/1.png" alt="4K">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/2.png" alt="Touch">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/3.png" alt="Fast">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/4.png" alt="Multi User">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/5.png" alt="Bluetooth">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/6.png" alt="Casting">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/7.png" alt="WiFi">
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="feature-card" style="background: none;">
      <img src="assets/images/icon/8.png" alt="Touch Screen">
    </div>
  </div>

</div>


        <div class="cast-title">Cast &amp; Collaborate, Wirelessly</div>
        <ul class="cast-list">
          <li>• Split screen into multiple devices</li>
          <li>• Cast from Windows, iOS, Android</li>
          <li>• Quick local interface sharing</li>
          <li>• Built-in sharing menu for fast access</li>
        </ul>
      </div>

    </div>
  </div>

  
</section>
<section class="ifpd font-primary">
  <div class="ifpd__container">
    <h2 class="ifpd__title">dolor sit amet consectetur adipisicing elit</h2>

    <div class="ifpd__slider">
      <div class="ifpd__viewport">
        <div class="ifpd__track" style="transform: translateX(0px);">

          <article class="ifpd__slide">
            <img src="https://placehold.co/900x350/E5E5E5/6B7280" alt="">
            <h3 class="text-center">Automation Unleashed</h3>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipiscing elit.</p>
          </article>

          <article class="ifpd__slide">
            <img src="https://placehold.co/900x350/F3F4F6/111827" alt="">
            <h3 class="text-center">Quality Matters</h3>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipiscing elit.</p>
          </article>

          <article class="ifpd__slide">
            <img src="https://placehold.co/900x350" alt="">
            <h3 class="text-center">Innovation at Scale</h3>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipiscing elit.</p>
          </article>

        </div>
      </div>

      <button class="ifpd__btn prev">‹</button>
      <button class="ifpd__btn next">›</button>
    </div>
  </div>
</section>
<section class="journey-section">
  <div class="container">
    <div class="row align-items-center gy-5">

      <!-- IMAGE -->
      <div class="col-lg-6 order-2 order-lg-1">
        <div class="journey-image">
          <img src="https://placehold.co/750x536" alt="Collaboration Experience" class="img-fluid">
        </div>
      </div>

      <!-- CONTENT -->
      <div class="col-lg-6 order-1 order-lg-2">
        <div class="journey-content">

          <div class="journey-badge">
            Collaboration Experience
          </div>

          <h2 class="journey-title">
            Write, Connect, Collaborate.
          </h2>

          <ul class="journey-text">
            <li>Natural pen-on-paper writing experience</li>
            <li>Hand-erase functionality without using tools</li>
            <li>Multi-user writing and real-time annotation</li>
            <li>Seamless Bluetooth connectivity with devices</li>
            <li>Instant insertion of tables, videos, and graphics</li>
          </ul>

          <a href="#" class="journey-btn">
            Explore Collaboration
            <span class="arrow">→</span>
          </a>

        </div>
      </div>

    </div>
  </div>
</section>
<div class="container">
    <div class="row align-items-center gy-5">

      <!-- CONTENT (LEFT) -->
      <div class="col-lg-6 order-1 order-lg-1">
        <div class="journey-content">

          <div class="journey-badge">
            Wireless Casting
          </div>

          <h2 class="journey-title">
            Cast &amp; Collaborate, Wirelessly
          </h2>

          <ul class="journey-text">
            <li>Split screen support for up to four simultaneous displays</li>
            <li>Wireless casting from mobile, tablet, and laptop</li>
            <li>QR-based instant file and content transfer</li>
            <li>Smart annotation across any connected interface</li>
            <li>Fully editable welcome screen</li>
          </ul>

          <a href="#" class="journey-btn">
            Discover Wireless Sharing
            <span class="arrow">→</span>
          </a>

        </div>
      </div>

      

    </div>
  </div>
  <div class="col-lg-6 order-2 order-lg-1">
        <div class="journey-image">
          <img src="https://placehold.co/750x536" alt="Visual Superiority &amp; Compatibility" class="img-fluid">
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2">
        <div class="journey-content">

          <div class="journey-badge">
            Visual Superiority
          </div>

          <h2 class="journey-title">
            Stunning Visuals, Exceptional Clarity.
          </h2>

          <ul class="journey-text">
            <li>4mm tempered anti-glare glass for enhanced durability</li>
            <li>Compatible with Android, Windows, and iOS platforms</li>
            <li>Global floating menu for quick and easy access</li>
                        <li>Zero-bonding screen technology with no dust and no reflection</li>

          </ul>

          <a href="#" class="journey-btn">
            View Display Excellence
            <span class="arrow">→</span>
          </a>

        </div>
      </div>
      <div class="collaboration__content">

      <div class="collaboration__panel is-active" id="conf">
        <div class="collaboration__media">
          <img src="assets/images/tab1.png" alt="Conference Rooms">
        </div>
      </div>

      <!-- <div class="collaboration__panel" id="classroom">
        <div class="collaboration__media">
          <img src="https://placehold.co/900x350/FAFAFA/D1D5DB" alt="Classroom Hub">
        </div>
      </div>

      <div class="collaboration__panel" id="training">
        <div class="collaboration__media">
          <img src="https://placehold.co/900x350/FFFFFF/E5E7EB" alt="Training Rooms">
        </div>
      </div>

      <div class="collaboration__panel" id="executive">
        <div class="collaboration__media">
          <img src="https://placehold.co/900x350/F7F8FA/CFD4DC" alt="Executive Board">
        </div>
      </div>

      <div class="collaboration__panel" id="hybrid">
        <div class="collaboration__media">
          <img src="https://placehold.co/900x350" alt="Hybrid Workspaces">
        </div>
      </div> -->
      <section class="success-stories py-5">
  <div class="container">

    <h2 class="section-title text-center mb-5">Debitis dolorem odio vero</h2>

    <div id="successCarousel" class="carousel slide" data-bs-ride="false">
<!-- CAROUSEL WRAPPER -->
<div id="successCarousel" class="carousel slide" data-bs-ride="carousel">

  <div class="carousel-inner">

    <!-- SLIDE 1 -->
    <div class="carousel-item active">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Lorem ipsum dolor sit amet.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Lorem ipsum dolor sit amet.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Lorem ipsum dolor sit amet.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="carousel-item">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Sed do eiusmod tempor.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Sed do eiusmod tempor.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Sed do eiusmod tempor.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 3 -->
    <div class="carousel-item">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Ut enim ad minim veniam.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Ut enim ad minim veniam.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="story-card">
            <img src="https://placehold.co/416x260" alt="">
            <div class="story-text">Ut enim ad minim veniam.</div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- CONTROLS -->
  <div class="carousel-controls text-center mt-4">
    <button class="carousel-control-prev position-static d-inline-block me-3"
            type="button"
            data-bs-target="#successCarousel"
            data-bs-slide="prev">
      <i class="fa-solid fa-chevron-left"></i>
    </button>

    <button class="carousel-control-next position-static d-inline-block"
            type="button"
            data-bs-target="#successCarousel"
            data-bs-slide="next">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
  </div>

</div>

</section>
<section class="download-section py-5">
  <style>
    .download-section {
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
    }

    .download-card {
      background: #f8f9fa;
      border-radius: 12px;
      padding: 20px;
      transition: transform 0.3s;
    }

    .download-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .download-card h6 {
      font-weight: 600;
      margin-bottom: 16px;
      color: #222;
    }

    .download-card a {
      display: block;
      font-size: 1rem;
      color: #0d6efd;
      margin-bottom: 8px;
      text-decoration: none;
      font-weight: 500;
    }

    .download-card a span {
      font-weight: 700;
    }

    .section-title {
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 40px;
    }
  </style>

  <div class="container">

    <h2 class="section-title text-center mb-4">
      The eZon ROI Advantage
    </h2>

    <div class="row g-4 justify-content-center">

      <!-- Metrics Cards -->
      <div class="col-md-2 col-6 text-center">
        <div class="download-card">
          <h6>Meeting Efficiency</h6>
          <a href="#"><span>+30%</span></a>
        </div>
      </div>

      <div class="col-md-2 col-6 text-center">
        <div class="download-card">
          <h6>Maintenance Cost</h6>
          <a href="#"><span>−40%</span></a>
        </div>
      </div>

      <div class="col-md-2 col-6 text-center">
        <div class="download-card">
          <h6>Engagement</h6>
          <a href="#"><span>+25%</span></a>
        </div>
      </div>

      <div class="col-md-2 col-6 text-center">
        <div class="download-card">
          <h6>IT Admin Load</h6>
          <a href="#"><span>−35%</span></a>
        </div>
      </div>

      <div class="col-md-2 col-6 text-center">
        <div class="download-card">
          <h6>Energy Savings</h6>
          <a href="#"><span>−20%</span></a>
        </div>
      </div>

    </div>

    

  </div>
</section>
<section class="py-5 bg-light" style="margin-bottom:50px;">
  <div class="container">

    <!-- Heading -->
    <div class="row justify-content-center text-center mb-4">
      <div class="col-lg-8">
        <h3 class="fw-normal mb-3" style="font-size:44px;">
          eiusmod
        </h3>
        <p class="fs-5 text-muted">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit.
          Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>
      </div>
    </div>

    <!-- Form -->
    <form>
      <div class="row justify-content-center">

        <div class="col-lg-3 mb-4">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" placeholder="Your name">
        </div>

        <div class="col-lg-3 mb-4">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Your email">
        </div>

        <div class="col-lg-3 mb-4">
          <label class="form-label">Mobile</label>
          <div class="d-flex">
            <select class="form-select rounded-0 rounded-start" style="max-width:90px;">
              <option>+91</option>
              <option>+971</option>
              <option>+1</option>
            </select>
            <input type="tel" class="form-control rounded-0 rounded-end" placeholder="Mobile number">
          </div>
        </div>

        <div class="col-lg-3 mb-4">
          <label class="form-label">Choose a product</label>
          <select class="form-select">
            <option>Lorem Product One</option>
            <option>Lorem Product Two</option>
            <option>Lorem Product Three</option>
          </select>
        </div>

        <div class="col-lg-12 mb-4">
          <label class="form-label">Message</label>
          <textarea class="form-control" rows="4" placeholder="Lorem ipsum dolor sit amet, consectetur adipiscing elit."></textarea>
        </div>

        <div class="col-lg-2 text-center">
          <button type="submit" class="btn btn-dark px-5 py-2">
            Submit
          </button>
        </div>

      </div>
    </form>

  </div>
</section>
<footer class="hik-footer">

  <!-- Top breadcrumb strip -->
  <div class="hik-footer-breadcrumb">
   
  </div>

  <!-- Main footer bar -->
  <div class="hik-footer-main">
    <div class="container hik-footer-content">

      <!-- Left: Logo -->
      <div class="hik-footer-logo">
        <a class="navbar-brand safar-font-brand" href="#">
        <img src="assets/images/ezon_logo.png" alt="Safar Logo" class="safar-logo" style="border-radius: 10px;">
      </a>
      </div>

      <!-- Right: Social Icons -->
      <div class="hik-footer-social">
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-linkedin-in"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-youtube"></i>
        <i class="fas fa-comment-dots"></i>
      </div>

    </div>
  </div>

</footer>
    </div>
    </div>
</html>
