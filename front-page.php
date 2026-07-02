<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/images/'; ?>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-bg-grid"></div>
  <div class="hero-content">
    <p class="hero-eyebrow"><span class="dot"></span> KwaZulu-Natal, South Africa · Est. 2025</p>
    <h1 class="hero-title">Innovate.<br/><span class="green">Create.</span><br/>Impact.</h1>
    <p class="hero-sub">A youth innovation hub equipping the next generation of changemakers with hands-on skills in electronics, programming, embedded systems, and 3D design.</p>
    <div class="hero-actions">
      <a href="#about" class="btn-ghost">Who We Are →</a>
    </div>
    <div class="hero-stats">
      <div class="stat"><span class="stat-num">18–30</span><span class="stat-label">Age Group</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-num">8+</span><span class="stat-label">Workshops</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-num">3</span><span class="stat-label">Live Projects</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-num">10+</span><span class="stat-label">Partners</span></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-photo-stack">
      <div class="hero-photo main-photo">
        <img src="<?php echo $img; ?>workshop-1.jpg" alt="Makers Club Workshop Session" loading="eager"/>
      </div>
      <div class="hero-photo side-photo">
        <img src="<?php echo $img; ?>hero-competition.jpg" alt="Makers Club Competition" loading="eager"/>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="about section" id="about">
  <div class="container">
    <div class="section-label">Who We Are</div>
    <div class="about-grid">
      <div class="about-left">
        <h2>Building the next generation of<br/><span class="green">South African innovators</span></h2>
        <p>The Makers Club is a dynamic innovation hub in KwaZulu-Natal dedicated to equipping youth with hands-on skills through open-source technologies and purpose-driven creativity.</p>
        <p>We nurture a generation of changemakers ready to tackle local challenges through technology — building real solutions to real problems right here in KZN.</p>
        
        <div class="about-photos">
          <img src="<?php echo $img; ?>team-1.jpg" alt="Team" loading="lazy"/>
          <img src="<?php echo $img; ?>team-2.jpg" alt="Team" loading="lazy"/>
          <img src="<?php echo $img; ?>team-3.jpg" alt="Team" loading="lazy"/>
        </div>
      </div>
      <div class="about-right">
        <div class="mv-card">
          <div class="mv-icon"><i class="fa-solid fa-bullseye"></i></div>
          <h4>Our Mission</h4>
          <p>Nurture skills in embedded systems, electronics, programming, and 3D design using Arduino to empower young individuals aged 18–30 to develop innovative solutions that promote sustainability in KwaZulu-Natal.</p>
        </div>
        <div class="mv-card">
          <div class="mv-icon green-icon"><i class="fa-solid fa-eye"></i></div>
          <h4>Our Vision</h4>
          <p>Cultivate a community of innovative young leaders who harness the power of technology, design, and creativity to drive sustainable development, social impact, and economic growth in KwaZulu-Natal.</p>
        </div>
        <div class="about-big-photo">
          <img src="<?php echo $img; ?>agritech-device.jpg" alt="SoilSenzu Device Demo" loading="lazy"/>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WORKSHOPS -->
<section class="workshops section" id="workshops">
  <div class="container">
    <div class="section-label">What We Offer</div>
    <h2>Workshops & <span class="green">Skill Development</span></h2>
    <p class="section-desc">Hands-on learning across technology, art, and engineering — guided by expert instructors for all skill levels.</p>
    <div class="workshops-grid">
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-wifi"></i></div>
        <h4>IoT Fundamentals</h4>
        <p>Build your first connected device — sensors, microcontrollers, and real-time data. Beginner friendly.</p>
        <div class="w-meta"><span>3 Days</span><span class="w-price">R 350</span></div>
      </div>
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-code"></i></div>
        <h4>Web Development Basics</h4>
        <p>HTML, CSS, and JavaScript from scratch. Build and deploy your first live website.</p>
        <div class="w-meta"><span>3 Days</span><span class="w-price">R 350</span></div>
      </div>
      <div class="workshop-card featured-workshop">
        <div class="w-icon"><i class="fa-solid fa-robot"></i></div>
        <h4>Introduction to AI</h4>
        <p>Machine learning, neural networks, and real-world AI applications explained hands-on.</p>
        <div class="w-meta"><span>3 Days</span><span class="w-price">R 400</span></div>
        <span class="featured-badge">Popular</span>
      </div>
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-seedling"></i></div>
        <h4>Introduction to Agritech</h4>
        <p>Technology's role in agriculture — smart farming, IoT sensors, and sustainable food production.</p>
        <div class="w-meta"><span>2 Days</span><span class="w-price">R 350</span></div>
      </div>
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-microchip"></i></div>
        <h4>Embedded Systems + Arduino</h4>
        <p>Design and program embedded systems using Arduino. Build circuits and real hardware projects.</p>
        <div class="w-meta"><span>5 Days</span><span class="w-price">R 500</span></div>
      </div>
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-cube"></i></div>
        <h4>3D Design with TinkerCAD</h4>
        <p>Model and 3D print real objects using TinkerCAD — from concept to physical prototype.</p>
        <div class="w-meta"><span>2 Days</span><span class="w-price">R 280</span></div>
      </div>
      <div class="workshop-card">
        <div class="w-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h4>Cybersecurity Intro</h4>
        <p>Protect systems and networks from digital threats. Risk management and threat mitigation basics.</p>
        <div class="w-meta"><span>2 Days</span><span class="w-price">R 300</span></div>
      </div>
      <div class="workshop-card featured-workshop">
        <div class="w-icon"><i class="fa-solid fa-layer-group"></i></div>
        <h4>Full Workshop Bundle</h4>
        <p>All 7 workshops at a discounted rate. The complete Makers Club experience — save R 530.</p>
        <div class="w-meta"><span>All Access</span><span class="w-price">R 2,100</span></div>
        <span class="featured-badge">Best Value</span>
      </div>
    </div>
    <div class="workshops-photo-row">
      <img src="<?php echo $img; ?>workshop-2.jpg" alt="Workshop session" loading="lazy"/>
      <img src="<?php echo $img; ?>workshop-3.jpg" alt="Workshop session" loading="lazy"/>
      <img src="<?php echo $img; ?>workshop-4.jpg" alt="Workshop session" loading="lazy"/>
      <img src="<?php echo $img; ?>workshop-5.jpg" alt="Workshop session" loading="lazy"/>
    </div>
    <div style="text-align:center; margin-top:40px;">
      <a href="<?php echo esc_url(home_url('/book')); ?>" class="btn-primary"><i class="fa-solid fa-calendar-check"></i> Book Your Workshop Now</a>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section class="projects section" id="projects">
  <div class="container">
    <div class="section-label">Our Innovations</div>
    <h2>Projects Making <span class="green">Real Impact</span></h2>
    <p class="section-desc">Real-world solutions built by our members to address challenges in South Africa and beyond.</p>
    <div class="projects-grid">
      <div class="project-card big-card">
        <div class="project-img">
          <img src="<?php echo $img; ?>agritech-field.jpg" alt="SoilSenzu field testing" loading="lazy"/>
        </div>
        <div class="project-tag">AgriTech · IoT</div>
        <h3>SoilSenzu</h3>
        <p>An IoT-based smart farming system that monitors soil health and environmental data to improve crop management. Includes a handheld device for low-literacy users, offering updates in their preferred language.</p>
        <ul class="project-features">
          <li><i class="fa-solid fa-check"></i> Real-time soil moisture & temperature monitoring</li>
          <li><i class="fa-solid fa-check"></i> Multilingual handheld communication device</li>
          <li><i class="fa-solid fa-check"></i> Data-driven crop management reports</li>
          <li><i class="fa-solid fa-check"></i> Promotes sustainable water usage</li>
        </ul>
        <div class="tech-stack"><span>Arduino</span><span>IoT Sensors</span><span>Mobile App</span></div>
      </div>
      <div class="project-card">
        <div class="project-img small-img">
          <img src="<?php echo $img; ?>workshop-6.jpg" alt="MineSphere" loading="lazy"/>
        </div>
        <div class="project-tag">Mining · IoT</div>
        <h3>MineSphere</h3>
        <p>A comprehensive IoT-enabled platform empowering mining operations to optimize efficiency, reduce costs, and enhance safety through real-time monitoring and predictive maintenance.</p>
        <div class="tech-stack"><span>IoT</span><span>Dashboard</span><span>Predictive AI</span></div>
      </div>
      <div class="project-card">
        <div class="project-img small-img">
          <img src="<?php echo $img; ?>team-4.jpg" alt="AquaMagna" loading="lazy"/>
        </div>
        <div class="project-tag">Water · Environment</div>
        <h3>AquaMagna</h3>
        <p>A groundbreaking 3-stage filtration system designed to combat river pollution and water waste while promoting sustainable water management for communities and industries.</p>
        <div class="tech-stack"><span>3D Design</span><span>Engineering</span><span>Sustainability</span></div>
      </div>
    </div>
  </div>
</section>

<!-- TRACK RECORD -->
<section class="track section">
  <div class="container">
    <div class="track-inner">
      <div class="track-left">
        <div class="section-label">Our Track Record</div>
        <h2>Recognised on<br/><span class="green">Global Stages</span></h2>
        <p>Our work has earned recognition in some of the most competitive innovation competitions in South Africa and globally.</p>
        <div class="award-photos">
          <img src="<?php echo $img; ?>award-1.jpg" alt="Competition" loading="lazy"/>
          <img src="<?php echo $img; ?>award-2.jpg" alt="Competition" loading="lazy"/>
        </div>
      </div>
      <div class="track-right">
        <div class="achievement"><div class="ach-num green">Top 10</div><div class="ach-desc">TCS Sustainathon 2024</div></div>
        <div class="achievement"><div class="ach-num green">3rd Place</div><div class="ach-desc">YIC Durban 2025</div></div>
        <div class="achievement"><div class="ach-num green">Regional Finals</div><div class="ach-desc">Huawei ICT Competition 2024</div></div>
        <div class="achievement"><div class="ach-num green">Top 10</div><div class="ach-desc">Global Cleantech Innovation by TIA 2025/26</div></div>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="gallery-section section" id="gallery">
  <div class="container">
    <div class="section-label">Gallery</div>
    <h2>Life at <span class="green">The Makers Club</span></h2>
    <p class="section-desc">Workshops, competitions, fieldwork, and community — captured in the moment.</p>
    <div class="gallery-grid">
      <div class="gallery-item tall"><img src="<?php echo $img; ?>gallery-1.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-2.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-3.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item wide"><img src="<?php echo $img; ?>gallery-4.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-5.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-6.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item tall"><img src="<?php echo $img; ?>gallery-7.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-8.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-9.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item wide"><img src="<?php echo $img; ?>award-3.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-10.jpg" alt="Makers Club" loading="lazy"/></div>
      <div class="gallery-item"><img src="<?php echo $img; ?>gallery-11.jpg" alt="Makers Club" loading="lazy"/></div>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<section class="partners section" id="partners">
  <div class="container">
    <div class="section-label">Our Network</div>
    <h2>Partners Who <span class="green">Back Us</span></h2>
    <p class="section-desc">A vibrant network of partners sharing our commitment to innovation and collaboration.</p>
    <div class="partners-grid">
      <div class="partner-pill">Innovate Durban</div>
      <div class="partner-pill">GCIP</div>
      <div class="partner-pill">Moses Kotane Research Institute</div>
      <div class="partner-pill">KZN Tech Mbokodo</div>
      <div class="partner-pill">AlgoAtWork Robotics Academy</div>
      <div class="partner-pill">Tech Horizons</div>
      <div class="partner-pill">Technology Innovation Agency</div>
      <div class="partner-pill">GeeKulcha</div>
      <div class="partner-pill">ArcAnaTech</div>
      <div class="partner-pill">OAH</div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section class="contact section" id="contact">
  <div class="container">
    <div class="section-label">Get In Touch</div>
    <h2>Let's Build Something <span class="green">Extraordinary</span></h2>
    <div class="contact-grid">
      <div class="contact-left">
        <p>Ready to partner with us, enquire about workshops, or just say hello? Choose the type of enquiry below.</p>
        <div class="contact-info">
          <div class="contact-item"><i class="fa-solid fa-phone"></i><span>+27 68 114 1745</span></div>
          <div class="contact-item"><i class="fa-solid fa-envelope"></i><span>themakersclubpr@outlook.com</span></div>
          <div class="contact-item"><i class="fa-solid fa-globe"></i><span>www.themakersclub.co.za</span></div>
          <div class="contact-item"><i class="fa-solid fa-location-dot"></i><span>KwaZulu-Natal, South Africa</span></div>
        </div>
        <div class="contact-photo">
          <img src="<?php echo $img; ?>team-5.jpg" alt="The Makers Club Team" loading="lazy"/>
        </div>
      </div>
      <div class="contact-right">
        <div class="enquiry-tabs">
          <button class="etab active" onclick="switchTab('general', this)">General</button>
          <button class="etab" onclick="switchTab('workshop', this)">Workshop</button>
          <button class="etab" onclick="switchTab('partnership', this)">Partnership</button>
        </div>
        <form class="contact-form" id="contactForm" onsubmit="submitContactForm(event)">
          <input type="hidden" id="enquiryType" value="General Enquiry"/>
          <input type="hidden" id="contactNonce" value="<?php echo wp_create_nonce('makers_club_nonce'); ?>"/>
          <div class="form-row">
            <input type="text" id="contactName" placeholder="Your Name *" required/>
            <input type="email" id="contactEmail" placeholder="Email Address *" required/>
          </div>
          <input type="text" id="contactSubject" placeholder="Subject"/>
          <textarea id="contactMessage" placeholder="Your message..." rows="5" required></textarea>
          <button type="submit" class="btn-primary full-btn"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
          <div id="formMsg" style="display:none;margin-top:12px;padding:12px;border-radius:8px;font-size:14px;"></div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
