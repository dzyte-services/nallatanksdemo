<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- HERO SECTION -->
<section id="hero" class="hero" style="position: relative; overflow: hidden;">
    <!-- Background overlay/video/rain effect -->
    <div class="overlay"></div>
    
    <!-- Rain animation container (CSS based) -->
    <div class="rain"></div>

    <div class="hero-content" data-aos="fade-up">
        <h1>Welcome to Nalla Tanks</h1>
        <h3>Capturing Rain, Save Water, Secure the Future</h3>
        <p>
            Our Rain Water capturing & Harvesting Systems provide a sustainable and cost-effective solution to collect, filter, and store rainwater for everyday use.
        </p>
        <button onclick="openContactModal()">
            Get Free Consultation
        </button>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about" id="about">
  <div class="about-header">
    <h2>About NICE Pvt Ltd</h2>
  </div>

  <div class="about-content">
    <div class="about-image-container" data-aos="fade-right">
      <img src="assets/images/about-section.jpg" alt="RWCH system" class="about-image" />
      <div class="rain-droplets"></div>
    </div>

    <div class="about-text" data-aos="fade-left">
      <p>
        We provide efficient Rain Water Capturing & Harvesting (RWCH) solutions
        for domestic and commercial needs. Our systems collect, filter, and
        safely store rainwater for reuse.
      </p>

      <ul>
        <li>✔ Underground storage tanks</li>
        <li>✔ Advanced filtration</li>
        <li>✔ Optimized for South India rainfall</li>
      </ul>
    </div>
  </div>
</section>

<!-- HOW IT WORKS SECTION -->
<section class="flow" id="process">
  <h2>How It Works</h2>

  <div class="steps" data-aos="zoom-in">
    <div>Roof Collection</div>
    <span>➜</span>
    <div>Filtration</div>
    <span>➜</span>
    <div>Underground Storage</div>
    <span>➜</span>
    <div>Reuse</div>
  </div>
</section>

<!-- VISION & MISSION -->
<?php
    // Embedded content from VisionMission.jsx
?>
<section class="vision-mission-section">
    <div class="vision-mission-container">
        <!-- Vision -->
        <div class="vm-card has-bg" data-aos="fade-right" style="background-image: url('assets/images/vision_green.jpg');">
            <div class="vm-overlay"></div>
            <div class="vm-card-content">
                <div class="vm-icon">🎯</div>
                <h3>Vision</h3>
                <div class="vm-divider"></div>
                <p>To be a leading provider of sustainable rainwater capturing & harvesting solutions for a greener, water-secure future.</p>
            </div>
        </div>
        <!-- Mission -->
        <div class="vm-card has-bg" data-aos="fade-left" style="background-image: url('assets/images/mission_drought.jpg');">
            <div class="vm-overlay"></div>
            <div class="vm-card-content">
                <div class="vm-icon">💼</div>
                <h3>Mission</h3>
                <div class="vm-divider"></div>
                <p>Deliver reliable and affordable rainwater harvesting systems that empower communities to reduce dependency on municipal water and build a sustainable tomorrow.</p>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<section class="services" id="services" style="position: relative;">
    <h2>Our Services</h2>

    <div class="services-list" style="position: relative;">
        <!-- Service Flow SVG Container -->
        <div id="service-flow-container" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0;">
             <svg class="service-flow-svg" viewBox="0 0 100 900" preserveAspectRatio="none" style="width:100%; height:100%;">
                <path id="flow-path" d="M 50 0 C 50 100, 20 100, 20 200 C 20 300, 80 300, 80 400 C 80 500, 20 500, 20 600 C 20 700, 80 700, 80 800 C 80 850, 50 850, 50 900" 
                      fill="none" stroke="url(#flowGradient)" stroke-width="3" stroke-dasharray="10, 5" stroke-linecap="round" />
                <defs>
                    <linearGradient id="flowGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#00d4ff" stop-opacity="0" />
                        <stop offset="50%" stop-color="#00d4ff" />
                        <stop offset="100%" stop-color="#00d4ff" stop-opacity="0" />
                    </linearGradient>
                </defs>
             </svg>
        </div>

        <?php
        $services = [
            [
                "title" => "Rooftop Rainwater Harvesting",
                "icon" => "🏠",
                "image" => "assets/images/rooftop-harvesting.jpg",
                "layout" => "left",
                "imageFormat" => "square",
                "description" => "Our innovative rooftop rainwater harvesting systems efficiently capture water from your roof using advanced gutter and downpipe technology. We design customized collection systems that maximize water yield while minimizing maintenance requirements. Our systems feature high-efficiency collection gutters that work seamlessly with first-flush diverters to ensure superior water quality. We use weather-resistant materials built to withstand India's harsh climate, and each system is customized for your specific roof type and requirements.",
                "benefits" => []
            ],
            [
                "title" => "Underground Storage Solutions",
                "icon" => "🏺",
                "image" => "assets/images/underground-tank.jpg",
                "layout" => "right",
                "imageFormat" => "square",
                "description" => "We provide durable underground storage tanks specifically designed for the Indian climate. Our tanks are built with reinforced concrete and high-quality liners to ensure long-term durability and water safety. Perfect for homes and large institutions. Our tanks offer large capacity storage ranging from 500 to 50,000 liters to meet various needs. The robust concrete construction ensures longevity and reliability, while the underground placement saves valuable ground space. Each design is engineered to be climate-resistant, protecting your water supply in all weather conditions.",
                "benefits" => []
            ],
            [
                "title" => "Advanced Filtration Systems",
                "icon" => "💧",
                "image" => "assets/images/filtration-system.jpg",
                "layout" => "left",
                "imageFormat" => "rectangle",
                "description" => "Our multi-stage filtration technology ensures your harvested rainwater is pure, clean, and safe for all household uses. We employ sand filtration, charcoal beds, and UV sterilization to remove contaminants while maintaining essential minerals. Our systems utilize a comprehensive multi-stage filtration process that combines sand and charcoal filtration beds to remove sediment and odors. Advanced UV sterilization technology eliminates harmful bacteria and pathogens, ensuring BIS certified water quality that meets all safety standards for household consumption.",
                "benefits" => []
            ],
            [
                "title" => "Installation & Maintenance",
                "icon" => "🔧",
                "image" => "assets/images/installation-maintenance.jpg",
                "layout" => "right",
                "imageFormat" => "rectangle",
                "description" => "Our expert team provides professional installation of complete rainwater harvesting systems with precision and care. We also offer comprehensive maintenance packages to ensure your system operates at peak efficiency throughout its lifespan. We deliver professional installation services with meticulous attention to detail and full system integration. Our regular maintenance packages keep your system in optimal condition, while our 24/7 customer support team is always available to assist you. We conduct thorough annual system inspections to identify any issues early and ensure your rainwater harvesting system continues delivering clean, reliable water for years to come.",
                "benefits" => []
            ]
        ];

        foreach($services as $i => $s) {
            $layoutClass = "service-" . $s['layout'];
            $formatClass = "service-" . $s['imageFormat'];
            $delay = $i * 100;

            echo '<div class="service-item '. $layoutClass .' '. $formatClass .'" data-aos="fade-up" data-aos-delay="'. $delay .'">';
            
            // Header
            echo '<div class="service-header">';
            echo '<div class="service-icon">'. $s['icon'] .'</div>';
            echo '<h3>'. $s['title'] .'</h3>';
            echo '</div>'; // End header

            // Content
            echo '<div class="service-content">';
            
            if ($s['layout'] === 'left') {
                // Layout Left: Image then Text
                echo '<div class="service-image-container">';
                echo '<img src="'. $s['image'] .'" alt="'. $s['title'] .'" class="service-image" />';
                echo '<div class="rain-droplets"></div>';
                echo '</div>'; // End image container

                echo '<div class="service-text">';
                echo '<p class="service-description">'. $s['description'] .'</p>';
                echo '</div>'; // End text
            } else {
                // Layout Right: Text then Image
                echo '<div class="service-text">';
                echo '<p class="service-description">'. $s['description'] .'</p>';
                echo '</div>'; // End text

                echo '<div class="service-image-container">';
                echo '<img src="'. $s['image'] .'" alt="'. $s['title'] .'" class="service-image" />';
                echo '<div class="rain-droplets"></div>';
                echo '</div>'; // End image container
            }
            
            echo '</div>'; // End service-content
            echo '</div>'; // End service-item
        }
        ?>
    </div>
</section>

<!-- IMAGE COMPARISON -->
<section id="comparison" class="py-5 bg-dark">
    <div class="container">
        <div class="text-center text-white mb-5" data-aos="fade-up">
            <h2>The Nalla Difference</h2>
            <p class="text-white-50">Drag slider to see filtration results</p>
        </div>
        <!-- Wrapper for JS logic -->
        <div id="image-comparison" class="position-relative mx-auto rounded-4 overflow-hidden border border-secondary" style="max-width: 900px; height: 500px; cursor: ew-resize;">
            <!-- Rendered via JS/CSS -->
        </div>
    </div>
</section>

<!-- CALCULATOR & 3D TANK -->
<section id="calculator" class="py-5">
    <div class="container">
        <h2 class="text-center text-white mb-5" data-aos="fade-up">Water Savings Calculator</h2>
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                    <div class="mb-4">
                        <label for="roof-input" class="form-label d-flex justify-content-between">
                            <span>🏠 Roof Area (sq ft)</span>
                            <span id="roof-val" class="text-info fw-bold">900</span>
                        </label>
                        <input type="range" class="form-range" id="roof-input" name="roof-area" min="500" max="5000" step="100" value="900">
                    </div>
                    <div class="mb-4">
                        <label for="rain-input" class="form-label d-flex justify-content-between">
                            <span>🌧️ Rainfall (mm)</span>
                            <span id="rain-val" class="text-info fw-bold">850</span>
                        </label>
                        <input type="range" class="form-range" id="rain-input" name="rainfall" min="200" max="3000" step="50" value="850">
                    </div>
                    <div class="text-center mt-4 p-3 rounded-3" style="background: rgba(0,212,255,0.1);">
                        <h4 class="text-white-50">Potential Harvest</h4>
                        <div class="display-4 fw-bold text-info"><span id="saved-val">0</span> L</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 position-relative">
                <!-- CSS Wave Tank -->
                <div class="tank-container">
                    <div class="tank-lid"></div>
                    
                    <!-- Water -->
                    <div class="water-fill" id="water-fill">
                        <div class="water-wave"></div>
                        <div class="water-wave"></div>
                    </div>
                    
                    <!-- Ruler lines -->
                    <div class="tank-ruler">
                        <div class="tick major"></div>
                        <div class="tick"></div>
                        <div class="tick major"></div>
                        <div class="tick"></div>
                        <div class="tick major"></div>
                    </div>
                </div>

                <!-- Stats Label -->
                <div class="tank-stats" style="right: 15%;">
                     <div id="tank-pct" style="font-size: 3rem; font-weight: 700; text-shadow: 0 0 20px rgba(0,212,255,0.5);">0%</div>
                     <div style="font-size: 1.2rem; color: rgba(255,255,255,0.7);">Capacity</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GALLERY -->
<section id="gallery" class="py-5 bg-black text-white">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Project Gallery</h2>
        <div class="row g-4">
            <!-- PHP Loop for Gallery Images -->
            <?php
            $gallery = [
                ["src" => "assets/images/gallery/diagram.png", "span" => "col-md-8"],
                ["src" => "assets/images/gallery/tanks.png", "span" => "col-md-4"],
                ["src" => "assets/images/filtration-system.jpg", "span" => "col-md-4"],
                ["src" => "assets/images/underground-tank.jpg", "span" => "col-md-4"],
                ["src" => "assets/images/rooftop-harvesting.jpg", "span" => "col-md-4"]
            ];
            foreach($gallery as $g) {
                echo '
                <div class="'. $g['span'] .'" data-aos="zoom-in">
                    <div class="position-relative overflow-hidden rounded-4 gallery-item" style="height: 300px;">
                        <img src="'. $g['src'] .'" class="w-100 h-100 object-fit-cover" style="transition: transform 0.5s;">
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

</section>

<!-- WHY CHOOSE US SECTION -->
<section class="why-choose-us">
  <div class="why-container">
    <h2 data-aos="fade-down">Why Choose Us</h2>
    <p class="why-subtitle" data-aos="fade-up" data-aos-delay="200">Leading rainwater harvesting solutions trusted by thousands</p>

    <div class="reasons-grid">
      <?php
      $reasons = [
          ["icon" => "💰", "title" => "Cost Saving", "desc" => "Reduce water bills by up to 50%"],
          ["icon" => "🌍", "title" => "Eco-Friendly", "desc" => "Sustainable water conservation"],
          ["icon" => "🔧", "title" => "Durable", "desc" => "Built to last 25+ years"],
          ["icon" => "💧", "title" => "Soft Water", "desc" => "Chemical-free pure water"]
      ];
      foreach($reasons as $i => $r) {
          $delay = $i * 100;
          echo '
          <div class="reason-card" data-aos="fade-up" data-aos-delay="'.$delay.'">
              <div class="reason-icon">'. $r['icon'] .'</div>
              <h4>'. $r['title'] .'</h4>
              <p>'. $r['desc'] .'</p>
          </div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS SECTION -->
<section class="testimonials">
  <div class="testimonials-header" data-aos="fade-up">
    <span class="testimonials-label">TESTIMONIAL</span>
    <h2>What Are Clients Says</h2>
  </div>

  <div class="testimonials-grid">
    <?php
    $testimonials = [
        [
            "name" => "Soundarajan",
            "phone" => "94432 31245",
            "initials" => "SR",
            "text" => "NICE Pvt Ltd provided an excellent rain water capturing & harvesting solution for our home. Their system is efficient, cost-effective, and easy to maintain!",
            "rating" => 5
        ],
        [
            "name" => "balasubramanian",
            "phone" => "97918 52425",
            "initials" => "BS",
            "text" => "Highly satisfied with their service! The underground water tank and filtration system ensure clean and safe water for daily use.",
            "rating" => 5
        ],
        [
            "name" => "Geraldine",
            "phone" => "94430 69061",
            "initials" => "GD",
            "text" => "Great company for sustainable water solutions! Their expertise in rain water capturing & harvesting has helped us conserve water effortlessly.",
            "rating" => 5
        ],
        [
            "name" => "Sobhi",
            "phone" => "94432 31245",
            "initials" => "SB",
            "text" => "Professional team and top-quality products. Our rain water capturing & harvesting setup is working perfectly, reducing our water bills significantly.",
            "rating" => 5
        ]
    ];
    foreach($testimonials as $i => $t) {
        $delay = $i * 100;
        echo '
        <div class="testimonial-card" data-aos="zoom-in" data-aos-delay="'.$delay.'">
            <div class="testimonial-stars">';
            for($x=0; $x<$t['rating']; $x++) { echo '<span>⭐</span>'; }
        echo '</div>
            <p class="testimonial-text">'. $t['text'] .'</p>
            <div class="testimonial-author">
              <div class="author-avatar">'. $t['initials'] .'</div>
              <div class="author-info">
                <h4>'. $t['name'] .'</h4>
                <p>'. $t['phone'] .'</p>
              </div>
            </div>
        </div>';
    }
    ?>
  </div>
</section>

<!-- CONTACT MODAL (Bootstrap 5) -->
<div class="modal fade" id="contactModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Get Free Consultation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="contactForm">
            <div class="mb-3">
                <label for="contact-name" class="visually-hidden">Your Name</label>
                <input type="text" class="form-control" id="contact-name" name="name" placeholder="Your Name" required aria-label="Your Name">
            </div>
            <div class="mb-3">
                <label for="contact-phone" class="visually-hidden">Phone Number</label>
                <input type="tel" class="form-control" id="contact-phone" name="phone" placeholder="Phone Number" required aria-label="Phone Number">
            </div>
            <div class="mb-3">
                <label for="contact-message" class="visually-hidden">Message</label>
                <textarea class="form-control" id="contact-message" name="message" rows="3" placeholder="Describe your requirement" aria-label="Describe your requirement"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Request</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
