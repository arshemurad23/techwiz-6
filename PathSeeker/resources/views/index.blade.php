<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Career Passport</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  
</head>

<body class="index-page">

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <!-- Logo -->
      <a href="index.html" class="logo d-flex align-items-center">
        <i class="bi bi-briefcase-fill"></i>
        <h1 class="sitename">Career Passport</h1>
      </a>

      <!-- Navbar -->
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.html" class="active">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="careers.html">Careers</a></li>
          <li><a href="contact.html">Contact</a></li>

          @if(!session()->has('user'))

          <li><a href="{{ url('user-login') }}">Login</a></li>
          
          <li><a href="{{ url('user-registration') }}">Signup</a></li>
        
          @else

          <li><a href="{{ url('user-logout') }}">Logout</a></li>
          <li><a href="#">"{{session('user')['uname']}}"</a></li>



          @endif
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>
  <!-- End Header -->

  <main class="main">

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero section dark-background">
    <div class="hero-container">
      <video autoplay muted loop playsinline class="video-background">
        <source src="assets/img/education/video-2.mp4" type="video/mp4">
      </video>
      <div class="overlay"></div>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7" data-aos="zoom-out" data-aos-delay="100">
            <div class="hero-content">
              <h1>Discover What Fits You Best</h1>
              <p>Career Passport helps students, graduates, and professionals explore careers, take quizzes, and access resources to make informed career choices.</p>
              <div class="cta-buttons">
                <a href="careers.html" class="btn-primary">Explore Careers</a>
                <!-- <a href="careers.html" class="btn-secondary">Explore Careers</a> -->
              </div>
            </div>
          </div>
          <div class="col-lg-5" data-aos="zoom-out" data-aos-delay="200">
            <div class="stats-card">
              <div class="stats-header">
                <h3>Why Choose Career Passport?</h3>
                <div class="decoration-line"></div>
              </div>
              <div class="stats-grid">
                <div class="stat-item">
                  <div class="stat-icon"><i class="bi bi-person-workspace"></i></div>
                  <div class="stat-content">
                    <h4>Personalized</h4>
                    <p>Role-based guidance for Students, Graduates & Professionals</p>
                  </div>
                </div>
                <div class="stat-item">
                  <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
                  <div class="stat-content">
                    <h4>Career Bank</h4>
                    <p>Explore careers with filters like skills, salary & demand</p>
                  </div>
                </div>
                <div class="stat-item">
                  <div class="stat-icon"><i class="bi bi-clipboard-check-fill"></i></div>
                  <div class="stat-content">
                    <h4>Interest Quiz</h4>
                    <p>Get recommendations based on your answers</p>
                  </div>
                </div>
                <div class="stat-item">
                  <div class="stat-icon"><i class="bi bi-folder-symlink"></i></div>
                  <div class="stat-content">
                    <h4>Resources</h4>
                    <p>Download guides, infographics & success stories</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Hero Section -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about section">
    <div class="container" data-aos="fade-up">
      <div class="row">
        <div class="col-lg-6">
          <h2 class="fw-bold mb-4">About <span>Career Passport</span></h2>
          <p>Career Passport is a platform that guides students, graduates and professionals in making career decisions through quizzes, a career bank, multimedia resources, and success stories. It provides role-based personalized dashboards and admin-controlled content.</p>
        </div>
        <div class="col-lg-6">
          <img src="assets/img/education/students-2.webp" alt="Career Guidance" class="img-fluid rounded-4 shadow-lg">
        </div>
      </div>
    </div>
  </section>
  <!-- End About Section -->


    <!-- ======= Careers Section ======= -->
  <section id="careers" class="careers section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Explore Careers</h2>
      <p>Browse careers, apply filters, and find what suits you.</p>
    </div>
    <div class="container">
      <div class="row g-4">
        <!-- Career Item -->
        <div class="col-md-4" data-aos="zoom-in">
          <div class="card p-3 shadow">
            <i class="bi bi-code-slash fs-1 text-primary"></i>
            <h4>Software Developer</h4>
            <p>Design, develop and test software applications.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="card p-3 shadow">
            <i class="bi bi-hospital fs-1 text-success"></i>
            <h4>Healthcare Specialist</h4>
            <p>Work in the medical field providing patient care.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="card p-3 shadow">
            <i class="bi bi-bar-chart-line-fill fs-1 text-warning"></i>
            <h4>Data Analyst</h4>
            <p>Analyze and interpret data to help in decision-making.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Careers Section -->





    <!-- Stats Section -->
    <section id="stats" class="stats section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-6">
            <div class="stats-overview" data-aos="fade-right" data-aos-delay="200">
              <h2 class="stats-title">Excellence in Education for Over 50 Years</h2>
              <p class="stats-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris vel ultricies magna. Maecenas finibus convallis turpis, non facilisis justo egestas in. Nulla facilisi. Fusce consectetur, enim eget aliquet volutpat, lacus nulla semper velit.</p>
              <div class="stats-cta">
                <a href="#" class="btn btn-primary">Learn More</a>
                <a href="#" class="btn btn-outline">Virtual Tour</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="300">
                  <div class="stats-icon">
                    <i class="bi bi-people-fill"></i>
                  </div>
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="94" data-purecounter-duration="1" class="purecounter"></span>%
                  </div>
                  <div class="stats-label">Graduation Rate</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="400">
                  <div class="stats-icon">
                    <i class="bi bi-person-workspace"></i>
                  </div>
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>:1
                  </div>
                  <div class="stats-label">Student-Faculty Ratio</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="500">
                  <div class="stats-icon">
                    <i class="bi bi-award"></i>
                  </div>
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="125" data-purecounter-duration="1" class="purecounter"></span>+
                  </div>
                  <div class="stats-label">Academic Programs</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="stats-card" data-aos="zoom-in" data-aos-delay="600">
                  <div class="stats-icon">
                    <i class="bi bi-cash-stack"></i>
                  </div>
                  <div class="stats-number">$<span data-purecounter-start="0" data-purecounter-end="42" data-purecounter-duration="1" class="purecounter"></span>M
                  </div>
                  <div class="stats-label">Research Funding</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-5">
          <div class="col-lg-12">
            <div class="achievements-gallery" data-aos="fade-up" data-aos-delay="700">
              <div class="row g-4">
                <div class="col-md-4">
                  <div class="achievement-item">
                    <img src="assets/img/education/education-1.webp" alt="Achievement" class="img-fluid">
                    <div class="achievement-content">
                      <h4>Top-Ranked Programs</h4>
                      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris vel ultricies magna.</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="achievement-item">
                    <img src="assets/img/education/education-2.webp" alt="Achievement" class="img-fluid">
                    <div class="achievement-content">
                      <h4>State-of-the-Art Facilities</h4>
                      <p>Maecenas finibus convallis turpis, non facilisis justo egestas in. Nulla facilisi.</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="achievement-item">
                    <img src="assets/img/education/education-3.webp" alt="Achievement" class="img-fluid">
                    <div class="achievement-content">
                      <h4>Global Alumni Network</h4>
                      <p>Fusce consectetur, enim eget aliquet volutpat, lacus nulla semper velit, et luctus.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Recent News</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>

              <div class="post-img">
                <img src="assets/img/blog/blog-post-1.webp" alt="" class="img-fluid">
              </div>

              <p class="post-category">Politics</p>

              <h2 class="title">
                <a href="blog-details.html">Dolorum optio tempore voluptas dignissimos</a>
              </h2>

              <div class="d-flex align-items-center">
                <img src="assets/img/person/person-f-12.webp" alt="" class="img-fluid post-author-img flex-shrink-0">
                <div class="post-meta">
                  <p class="post-author">Maria Doe</p>
                  <p class="post-date">
                    <time datetime="2022-01-01">Jan 1, 2022</time>
                  </p>
                </div>
              </div>

            </article>
          </div><!-- End post list item -->

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <article>

              <div class="post-img">
                <img src="assets/img/blog/blog-post-2.webp" alt="" class="img-fluid">
              </div>

              <p class="post-category">Sports</p>

              <h2 class="title">
                <a href="blog-details.html">Nisi magni odit consequatur autem nulla dolorem</a>
              </h2>

              <div class="d-flex align-items-center">
                <img src="assets/img/person/person-f-13.webp" alt="" class="img-fluid post-author-img flex-shrink-0">
                <div class="post-meta">
                  <p class="post-author">Allisa Mayer</p>
                  <p class="post-date">
                    <time datetime="2022-01-01">Jun 5, 2022</time>
                  </p>
                </div>
              </div>

            </article>
          </div><!-- End post list item -->

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <article>

              <div class="post-img">
                <img src="assets/img/blog/blog-post-3.webp" alt="" class="img-fluid">
              </div>

              <p class="post-category">Entertainment</p>

              <h2 class="title">
                <a href="blog-details.html">Possimus soluta ut id suscipit ea ut in quo quia et soluta</a>
              </h2>

              <div class="d-flex align-items-center">
                <img src="assets/img/person/person-m-10.webp" alt="" class="img-fluid post-author-img flex-shrink-0">
                <div class="post-meta">
                  <p class="post-author">Mark Dower</p>
                  <p class="post-date">
                    <time datetime="2022-01-01">Jun 22, 2022</time>
                  </p>
                </div>
              </div>

            </article>
          </div><!-- End post list item -->

        </div><!-- End recent posts list -->

      </div>

    </section><!-- /Recent News Section -->

  </main>

  <footer id="footer" class="footer position-relative dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Career Passport</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Nazimabad, Pakistan</p>
            <p>Aptech Site</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+92 335 3438 370</span></p>
            <p><strong>Email:</strong> <span>support@careerpassport.com</span></p>
          </div>
        
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Careers</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Privacy policy</a></li>
            <li><a href="#">Terms of services</a></li>
           
          </ul>
        </div>

       

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">MyWebsite</strong> <span>All Rights Reserved</span></p>
     
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>