<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ICT-Assisted Rural Crisis Settlement</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"/>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.5)), url('assets/img/hero.jpg') center/cover no-repeat;
      color: white;
      height: 100vh;
      display: flex;
      align-items: center;
      text-align: center;
    }

    .section-title {
      font-weight: bold;
      margin-bottom: 40px;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.75);
      border-radius: 15px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      padding: 20px;
      margin-bottom: 30px;
    }

    .icon-circle {
      width: 60px;
      height: 60px;
      background-color: #0d6efd;
      color: #fff;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 24px;
      margin: auto;
    }

    footer {
      background: #222;
      color: #ccc;
      padding: 40px 0;
    }

    .btn-primary {
      border-radius: 30px;
      padding: 10px 30px;
    }

    .btn-light {
      border-radius: 30px;
      padding: 10px 30px;
    }
    .navbar {
  transition: background-color 0.4s ease;
}

.navbar.scrolled {
  background-color: rgba(0, 0, 0, 0.8) !important;
}

  </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar">

<!-- Navbar -->
  <nav id="navbar" class="navbar navbar-expand-lg navbar-dark fixed-top bg-transparent">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">RCCSS</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
  
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#objectives">Objectives</a></li>
          <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimonials">Voices</a></li>
           <li class="nav-item">
          <a href="login.php" class="btn btn-outline-light ms-3">Login</a>
        </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <div class="container">
      <h1 class="display-3 fw-bold" data-aos="fade-up">ICT Rural Community Crisis Settlement System</h1>
      <p class="lead mb-4" data-aos="fade-up" data-aos-delay="100">
        Using technology to empower communities, resolve crises, and build sustainable futures.
      </p>
      <div class="d-flex justify-content-center gap-3" data-aos="zoom-in" data-aos-delay="200">
      <a href="#about" class="btn btn-primary btn-lg">Discover More</a>
      <a href="register.php" class="btn btn-primary btn-lg">Get Started</a>
    </div>
    </div>
  </header>

  <!-- About -->
  <section id="about" class="py-5">
    <div class="container text-center">
      <h2 class="section-title" data-aos="fade-up">About the Initiative</h2>
      <p class="lead" data-aos="fade-up" data-aos-delay="100">
       ICT Rural Community Crisis Settlement System Approach for a Leveled Administration and Sustainable Economy is a transformative initiative designed to address conflicts and underdevelopment in Nigeria’s oil-producing rural regions. By integrating Information and Communication Technologies (ICT), the initiative empowers local communities to report crises, access real-time support, and participate in decision-making processes. It promotes transparency, peacebuilding, and equitable resource management through digital tools, capacity building, and inclusive governance. The goal is to foster a more balanced administrative structure where youth, women, and traditional leaders work together to achieve sustainable economic growth and long-term community resilience.
      </p>
    </div>
  </section>

  <!-- Objectives -->
  <section class="py-5 bg-light" id="objectives">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Key Objectives</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
          <div class="glass-card text-center">
            <div class="icon-circle"><i class="bi bi-shield-check"></i></div>
            <h5 class="mt-3">Crisis Resolution</h5>
            <p>Real-time incident reporting and transparent monitoring tools for effective response.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="glass-card text-center">
            <div class="icon-circle"><i class="bi bi-people-fill"></i></div>
            <h5 class="mt-3">Inclusive Engagement</h5>
            <p>Bridges traditional rulers, NGOs, and agencies for inclusive governance.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="glass-card text-center">
            <div class="icon-circle"><i class="bi bi-bar-chart-fill"></i></div>
            <h5 class="mt-3">Sustainable Development</h5>
            <p>Promotes transparency and growth through policy support and data analytics.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section class="py-5" >
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">How It Works</h2>
      <div class="row text-center g-4">
        <div class="col-md-3" data-aos="fade-up">
          <div class="glass-card">
            <h6>1. Register</h6>
            <p>Create a secure account as a citizen, admin, or stakeholder.</p>
          </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
          <div class="glass-card">
            <h6>2. Report</h6>
            <p>Submit verified reports with details and supporting media.</p>
          </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
          <div class="glass-card">
            <h6>3. Monitor</h6>
            <p>Follow the status of your reports via your personal dashboard.</p>
          </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
          <div class="glass-card">
            <h6>4. Collaborate</h6>
            <p>Stakeholders respond, mediate, and resolve issues collaboratively.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Blog -->
  <section class="py-5 bg-light" id="blog">
  <div class="container">
    <h2 class="section-title text-center" data-aos="fade-up">Latest News</h2>
    <div class="row g-4">
      
      <!-- Blog 1 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100">
          <img src="assets/img/training.jpg" class="card-img-top" alt="News 1">
          <div class="card-body">
            <h5 class="card-title">Community ICT Training </h5>
            <p class="card-text">Over 200 youths empowered with tools to report and monitor crises digitally.</p>
            <a href="#" class="btn btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog 2 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100">
          <img src="assets/img/stakeholder.jfif" class="card-img-top" alt="News 2">
          <div class="card-body">
            <h5 class="card-title">Stakeholder Forum </h5>
            <p class="card-text">Traditional rulers and local government leaders strategize on peaceful resource sharing.</p>
            <a href="#" class="btn btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog 3 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100">
          <img src="assets/img/webapp.png" class="card-img-top" alt="News 3">
          <div class="card-body">
            <h5 class="card-title">Web App Launch</h5>
            <p class="card-text">A new Web app allows real-time anonymous crisis reporting from rural communities.</p>
            <a href="#" class="btn btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog 4 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="card h-100">
          <img src="assets/img/women.jfif" class="card-img-top" alt="News 4">
          <div class="card-body">
            <h5 class="card-title">Women in Mediation Program</h5>
            <p class="card-text">Over 50 women trained in negotiation and peacebuilding for grassroots conflict resolution.</p>
            <a href="#" class="btn btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- Testimonials -->
  <section class="py-5" id="testimonials">
    <div class="container text-center">
      <h2 class="section-title" data-aos="fade-up">Community Voices</h2>
      <div class="row g-4">
        <div class="col-md-6" data-aos="fade-right">
          <blockquote class="blockquote">
            <p>"We used the system to track a conflict that could've become violent. It worked!"</p>
            <footer class="blockquote-footer">Chief Okoro</footer>
          </blockquote>
        </div>
        <div class="col-md-6" data-aos="fade-left">
          <blockquote class="blockquote">
            <p>"For the first time, we can submit issues with evidence and get actual feedback."</p>
            <footer class="blockquote-footer">Martha I., Community Youth</footer>
          </blockquote>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-5 bg-primary text-white text-center">
    <div class="container" data-aos="zoom-in">
      <h2>Be a Catalyst for Peace and Progress</h2>
      <p>Together, we can build stronger, smarter, and more resilient communities.</p>
      
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center">
    <div class="container">
      <p>&copy; 2025 ICT-Assisted Crisis Settlement. All rights reserved.</p>
      <small>Designed by Rural DevTech | <a href="#">Privacy Policy</a></small>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
   
  AOS.init();

  // Change navbar background on scroll
  window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
</script>

  </script>
</body>
</html>
