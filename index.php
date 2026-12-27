
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/lucide@latest/" rel="stylesheet">
  <?php 
  require_once __DIR__ . '/app/config/base_path.php';
  include __DIR__ . '/app/includes/head_common.php';
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/message.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/animation.css') ?>">
  <script type="module" src="<?= baseUrl('assets/public/js/send_msg/userSendMsg.js') ?>"></script>
</head>
<body data-auto-loader="true">
  <div class="night-light-overlay"></div>
  <?php
  $activePage = 'home';
  $showStaffLink = true;
  include __DIR__ . '/app/includes/navbar.php';
  ?>

  <!-- Hero Section -->
    <section id="home" class="index-hero hero">
        <div class="container">
            <div class="hero-content">
                <!-- <div class="verification">
                    <i data-lucide="shield-check"></i>
                    <span>Trusted IT Solutions Since 2010</span>
                </div> -->
                <h1>Your Trusted IT Partner for Digital Excellence</h1>
                <p>Computing Veterans delivers cutting-edge IT solutions to help businesses thrive in the digital age. From cybersecurity to cloud infrastructure, we've got you covered.</p>
                <div class="hero-buttons">
                    <div class="btn start-button">
                        <a href="#contact" class="btn-primary">Get Started </a>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                    <div class="hero-button">
                        <a href="#services" class="btn btn-outline">Explore Services</a>
                    </div>
                </div>
                <!-- <div class="hero-stat">
                    <div>
                        <div class="stat-number" data-count="50">50+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div>
                        <div class="stat-number" data-count="3">3+</div>
                        <div class="stat-label">Years Experience</div>
                    </div>
                    <div>
                        <div class="stat-number" data-count="99">99%</div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                </div> -->
            </div>
            <div class="hero-image">
                <img 
                    src="<?= baseUrl('assets/hero-image.svg') ?>" 
                    alt="Hero Illustration"
                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1759844197486-5b3612c7d534?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWNobm9sb2d5JTIwb2ZmaWNlJTIwdGVhbXxlbnwxfHx8fDE3NjE4OTk2NDB8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral';">
                
                    <div class="expert">
                        <i class="fa-solid fa-users"></i>
                        <div class="hero-image-overlay-text">
                            <span class="overlay-title">Expert Team</span>
                            <span class="overlay-text">50+ Professionals</span>
                        </div>
                    </div>
                    <div class="response">
                        <i class="fa-solid fa-bolt"></i>
                        <div class="hero-image-overlay-text">
                            <span class="overlay-title">Fast Response</span>
                            <span class="overlay-text">24/7 Support</span>
                        </div>
                    </div>
            </div>
        </div>
   </section>

  <!-- Services Section -->
  <section id="services" class="services">
    <div class="container">
      <div class="section-header services">
        <h3>Our Services</h3>
        <p>We provide end-to-end IT services designed to transform your business and drive digital innovation and Comprehensive IT Solutions for Every Need.</p>
      </div>
      <div class="services-grid" id="services-container">
      </div>
    </div>
  </section>

  <!-- Service Detail Modal -->
  <div id="service-modal" class="modal">
    <div class="modal-content">
      <button class="close-modal">&times;</button>
      <div id="service-detail">
        <!-- Service details will be loaded here -->
      </div>
    </div>
  </div>

  <!-- About Section -->
  <section id="about" class="about">
    <div class="container">
      <div class="section-header about">
        <h3>About Us</h3>
        <p>Computing Veterans has been at the forefront of IT innovation, We're passionate about helping businesses leverage technology to achieve their goals.</p>
      </div>
      <div class="about-content-wrapper">
        <div class="about-main-content">
          <div class="about-content-layout">
            <div class="about-text-block">
              <h4>Empowering Businesses Through Technology</h4>
              <p>At Computing Veterans, we specialize in delivering comprehensive IT solutions that transform how businesses operate. Our expertise spans across multiple domains, enabling us to provide end-to-end technology services that drive growth and innovation.</p>
              <p>We understand that every business has unique challenges and requirements. That's why we take a holistic approach, combining our deep technical knowledge with practical business insights to deliver solutions that not only work but also create lasting value.</p>
            </div>
            <div class="about-image-block">
              <img src="assests/image/about.jpg" alt="Computing Veterans Team" 
              onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1522071820081-009f0129c71c?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWFtJTIwd29ya2luZyUyMGNvbXB1dGVyJTIwb2ZmaWNlfGVufDF8fHx8MTc2MTkwNjMyNHww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral';">
            </div>
          </div>
          <div class="about-features-layout">
            <div class="about-features-image">
              <img src="assests/image/about.jpg" alt="IT Solutions" 
              onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1451187580459-43490279c0fa?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWNobm9sb2d5JTIwdGVhbSUyMHdvcmtpbmd8ZW58MXx8fHwxNzYxOTA2MzI0fDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral';">
            </div>
            <div class="about-features-content">
              <div class="about-features-list">
                <div class="about-feature-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <div class="feature-item-content">
                    <h4>Experienced Professionals</h4>
                    <p>Our team brings over 15 years of industry expertise to every project, combining deep technical knowledge with practical business insights.</p>
                  </div>
                </div>
                <div class="about-feature-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <div class="feature-item-content">
                    <h4>Client-Centric Approach</h4>
                    <p>We prioritize your needs and deliver solutions tailored to your business, ensuring every project fits your unique requirements and goals.</p>
                  </div>
                </div>
                <div class="about-feature-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <div class="feature-item-content">
                    <h4>Cutting-Edge Technology</h4>
                    <p>We stay ahead of the curve with the latest tools and methodologies, leveraging modern technology to give you a competitive edge.</p>
                  </div>
                </div>
              </div>
              <div class="about-values">
                <div class="about-value-item">
                  <i class="fa-solid fa-award"></i>
                  <span>Excellence</span>
                </div>
                <div class="about-value-item">
                  <i class="fa-solid fa-lightbulb"></i>
                  <span>Innovation</span>
                </div>
                <div class="about-value-item">
                  <i class="fa-solid fa-heart"></i>
                  <span>Integrity</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features">
    <div class="container">
      <div class="section-header why-us">
        <h3> Why Choose Us </h3>
        <p>The Computing Veterans Advantage</p>
        <p style="color: gray;">We combine expertise, dedication, and cutting-edge technology to deliver exceptional results for your business.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa-solid fa-clock"></i>
          </div>
          <h3>24/7 Support</h3>
          <p>Round-the-clock assistance whenever you need it</p>
          <div class="why-us-stats">
            <span> < 15 min</span>
            <p>Response Time</p>
          </div>
        </div>
               <div class="feature-card">
          <div class="feature-icon">
            <i class="fa-solid fa-thumbs-up"></i>
          </div>
          <h3>Proven Results</h3>
          <p>Track record of successful implementations</p>
          <div class="why-us-stats">
            <span> 500+ </span>
            <p>Projects Delivered</p>
          </div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa-solid fa-chart-line"></i>
          </div>
          <h3>Scalable Solutions</h3>
          <p>Grow your infrastructure as your business expands</p>
          <div class="why-us-stats">
            <span>300%</span>
            <p>Avg Growth</p>
          </div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
          </div>
          <h3>Modern Technology</h3>
          <p>Latest tools and best practicest</p>
          <div class="why-us-stats">
            <span>100%</span>
            <p>Up-to-date</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact">
    <div class="container">
      <div class="section-header contact">
        <h3>Get In Touch </h3>
        <p>Get in touch with us for any inquiries or to discuss your project.</p>
        <p style="color: gray;">Let's discuss how Computer Veterans can help your business thrive. Reach out today for a free consultation.</p>
      </div>
      <div class="contact-content">
        <div class="contact-info">
          <div class="contact-details">
            <div class="contact-item">
              <div class="contact-icon phone">
                <i class="fa-solid fa-phone-volume"></i>
              </div>
              <div class="contact-item-content">
                <h3>Phone</h3>
                <span>+250 791641761</span>
                <p>Mon-Fri 9am-22pm</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-icon email">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <div class="contact-item-content">
                <h3>Email</h3>
                <span>computingveterans@gmail.com</span>
                <p>For general inquiries and support</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-icon office">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="contact-item-content">
                <h3>Office</h3>
                <span>123 Tech Boulevard</span>
                <p>Busanza, Radari</p>
              </div>
            </div>
          </div>
        </div>
        <form id="contact-form" class="contact-form">
          <div class="combined">
              <div class="form-group">
                <label for="name">Name <span style="color: red;">*</span></label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>
              </div>
              <div class="form-group">
                <label for="email">Email <span style="color: red;">*</span></label>
                <input type="email" id="email" name="email" placeholder="Your Email" required>
              </div>
          </div>
          <div class="form-group">
            <label for="subject">Phone <span style="color: red;">*</span></label>
            <input type="number" id="subject" name="phone" placeholder="Phone" required>
          </div>
          <div class="form-group">
            <label for="message">Message <span style="color: red;">*</span></label>
            <textarea id="message" name="message" rows="5" placeholder="Your Message" required></textarea>
          </div>
          <button type="submit" class="send-button" id="sendMsgBtn">Send Message <i class="fa-solid fa-paper-plane "></i></button>
        </form>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/app/includes/footer.php'; ?>

  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>

  <!-- Scripts -->
  <script src="<?= baseUrl('assets/public/js/scroll-animations.js') ?>"></script>
  <script type="module" src="<?= baseUrl('assets/public/js/services.js') ?>"></script>
</body>
</html>

