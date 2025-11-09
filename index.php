<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<!-- Hero Banner with Carousel -->
<!-- Enhanced Hero Section -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/carousel-1.jpg" class="d-block w-100" alt="Solar Energy Solutions">
            </div>
            <div class="carousel-item">
                <img src="assets/images/carousel-2.jpg" class="d-block w-100" alt="Construction & Infrastructure">
            </div>
            <div class="carousel-item">
                <img src="assets/images/carousel-3.jpg" class="d-block w-100" alt="Consulting Services">
            </div>
        </div>
    </div>
    
    <div class="hero-content">
        <h1 class="hero-title">Building Sustainable Futures</h1>
        <p class="hero-subtitle">Innovative Solar, Construction & Consulting Solutions for a Better Tomorrow</p>
        <div class="hero-buttons">
            <a href="services.php" class="btn btn-primary btn-lg me-3">Our Services</a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">Get Quote</a>
        </div>
    </div>
    
    <div class="hero-stats container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number" data-target="250">0</span>
                    <span class="stat-label">Projects Completed</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number" data-target="50">0</span>
                    <span class="stat-label">MW Solar Installed</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number" data-target="15">0</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <span class="stat-number" data-target="98">0</span>
                    <span class="stat-label">Client Satisfaction</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Services Section -->
<section class="services-section py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="section-title">Our Premium Services</h2>
                <p class="section-subtitle">Comprehensive solutions tailored to your energy and infrastructure needs</p>
            </div>
        </div>
        <div class="row g-4">
            <!-- Solar Energy Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-solar-panel"></i>
                    </div>
                    <h4>Solar Energy Solutions</h4>
                    <p class="mb-4">Complete solar power systems with advanced monitoring and maintenance services for sustainable energy generation.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Residential Solar Systems</li>
                        <li><i class="fas fa-check text-success me-2"></i> Commercial Solar Plants</li>
                        <li><i class="fas fa-check text-success me-2"></i> Solar Farm Development</li>
                        <li><i class="fas fa-check text-success me-2"></i> Solar Water Heating</li>
                        <li><i class="fas fa-check text-success me-2"></i> Maintenance & Monitoring</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">Explore Solar Solutions</a>
                </div>
            </div>

            <!-- Construction & Infrastructure -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h4>Construction & Infrastructure</h4>
                    <p class="mb-4">End-to-end construction services with quality assurance, timely delivery, and sustainable building practices.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Residential Construction</li>
                        <li><i class="fas fa-check text-success me-2"></i> Commercial Complexes</li>
                        <li><i class="fas fa-check text-success me-2"></i> Industrial Facilities</li>
                        <li><i class="fas fa-check text-success me-2"></i> Infrastructure Development</li>
                        <li><i class="fas fa-check text-success me-2"></i> Renovation & Upgrades</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">View Construction Projects</a>
                </div>
            </div>

            <!-- Consulting Services -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4>IT Service & Consultancy</h4>
                    <p class="mb-4">Expert guidance and strategic solutions for energy efficiency, project planning, and sustainable development.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Energy Audits</li>
                        <li><i class="fas fa-check text-success me-2"></i> Project Feasibility Studies</li>
                        <li><i class="fas fa-check text-success me-2"></i> Regulatory Compliance</li>
                        <li><i class="fas fa-check text-success me-2"></i> Sustainability Consulting</li>
                        <li><i class="fas fa-check text-success me-2"></i> Technical Advisory</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">Get Expert Consultation</a>
                </div>
            </div>
        </div>

        <!-- Services Stats Row -->
        <div class="row mt-5 pt-5">
            <div class="col-12">
                <div class="services-stats bg-primary text-white rounded-4 p-5">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">15+</h3>
                                <p class="stat-label mb-0">Years Experience</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">250+</h3>
                                <p class="stat-label mb-0">Projects Completed</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">50+</h3>
                                <p class="stat-label mb-0">Expert Team Members</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">98%</h3>
                                <p class="stat-label mb-0">Client Satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Services Section -->
<section class="services-section py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="section-title">Our Premium Services</h2>
                <p class="section-subtitle">Comprehensive solutions tailored to your energy and infrastructure needs</p>
            </div>
        </div>
        <div class="row g-4">
            <!-- Solar Energy Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-solar-panel"></i>
                    </div>
                    <h4>Solar Energy Solutions</h4>
                    <p class="mb-4">Complete solar power systems with advanced monitoring and maintenance services for sustainable energy generation.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Residential Solar Systems</li>
                        <li><i class="fas fa-check text-success me-2"></i> Commercial Solar Plants</li>
                        <li><i class="fas fa-check text-success me-2"></i> Solar Farm Development</li>
                        <li><i class="fas fa-check text-success me-2"></i> Solar Water Heating</li>
                        <li><i class="fas fa-check text-success me-2"></i> Maintenance & Monitoring</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">Explore Solar Solutions</a>
                </div>
            </div>

            <!-- Construction & Infrastructure -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h4>Construction & Infrastructure</h4>
                    <p class="mb-4">End-to-end construction services with quality assurance, timely delivery, and sustainable building practices.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Residential Construction</li>
                        <li><i class="fas fa-check text-success me-2"></i> Commercial Complexes</li>
                        <li><i class="fas fa-check text-success me-2"></i> Industrial Facilities</li>
                        <li><i class="fas fa-check text-success me-2"></i> Infrastructure Development</li>
                        <li><i class="fas fa-check text-success me-2"></i> Renovation & Upgrades</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">View Construction Projects</a>
                </div>
            </div>

            <!-- Consulting Services -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4>IT Service & Consultancy</h4>
                    <p class="mb-4">Expert guidance and strategic solutions for energy efficiency, project planning, and sustainable development.</p>
                    <ul class="list-unstyled text-start mb-4">
                        <li><i class="fas fa-check text-success me-2"></i> Energy Audits</li>
                        <li><i class="fas fa-check text-success me-2"></i> Project Feasibility Studies</li>
                        <li><i class="fas fa-check text-success me-2"></i> Regulatory Compliance</li>
                        <li><i class="fas fa-check text-success me-2"></i> Sustainability Consulting</li>
                        <li><i class="fas fa-check text-success me-2"></i> Technical Advisory</li>
                    </ul>
                    <a href="services.php" class="btn btn-outline-primary">Get Expert Consultation</a>
                </div>
            </div>
        </div>

        <!-- Services Stats Row -->
        <div class="row mt-5 pt-5">
            <div class="col-12">
                <div class="services-stats bg-primary text-white rounded-4 p-5">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">15+</h3>
                                <p class="stat-label mb-0">Years Experience</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">250+</h3>
                                <p class="stat-label mb-0">Projects Completed</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">50+</h3>
                                <p class="stat-label mb-0">Expert Team Members</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number display-4 fw-bold mb-2">98%</h3>
                                <p class="stat-label mb-0">Client Satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Projects -->
<!-- Enhanced Projects with Filter -->
<section class="projects-section py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="section-title">Featured Projects</h2>
                <p class="section-subtitle">Showcasing our innovative implementations across various sectors</p>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col">
                <div class="project-filters text-center">
                    <button class="btn btn-outline-primary active me-2 mb-2" data-filter="all">All Projects</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="solar">Solar</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="residential">Residential</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="commercial">Commercial</button>
                    <button class="btn btn-outline-primary mb-2" data-filter="industrial">Industrial</button>
                </div>
            </div>
        </div>
        
        <div class="row g-4 project-grid">
            <div class="col-lg-4 col-md-6" data-category="solar commercial">
                <div class="project-card">
                    <img src="assets/images/project-solar-farm.jpg" class="project-image w-100" alt="Solar Farm Project">
                    <div class="project-overlay">
                        <span class="project-category">Solar</span>
                        <h5 class="project-title">25MW Solar Farm</h5>
                        <p class="project-description">Large-scale solar power plant with advanced tracking technology</p>
                        <a href="projects.php" class="btn btn-sm btn-primary">View Case Study</a>
                    </div>
                </div>
            </div>
            <!-- More project cards -->
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="section-title">Client Testimonials</h2>
                <p class="section-subtitle">What our clients say about us</p>
            </div>
        </div>
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="testimonial-card text-center p-4">
                                <div class="testimonial-text mb-3">
                                    <i class="fas fa-quote-left text-primary me-2"></i>
                                    <p class="fst-italic">VJ Infratech delivered our solar project ahead of schedule and within budget. Their expertise and professionalism were impressive throughout the process.</p>
                                    <i class="fas fa-quote-right text-primary ms-2"></i>
                                </div>
                                <div class="testimonial-author">
                                    <h5 class="mb-1">Rajesh Kumar</h5>
                                    <p class="text-muted">CEO, Green Energy Solutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="testimonial-card text-center p-4">
                                <div class="testimonial-text mb-3">
                                    <i class="fas fa-quote-left text-primary me-2"></i>
                                    <p class="fst-italic">The construction quality and attention to detail by VJ Infratech team is exceptional. They transformed our vision into reality with precision.</p>
                                    <i class="fas fa-quote-right text-primary ms-2"></i>
                                </div>
                                <div class="testimonial-author">
                                    <h5 class="mb-1">Priya Sharma</h5>
                                    <p class="text-muted">Director, Urban Developers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="testimonial-card text-center p-4">
                                <div class="testimonial-text mb-3">
                                    <i class="fas fa-quote-left text-primary me-2"></i>
                                    <p class="fst-italic">Their consulting services helped us optimize our energy consumption and reduce costs significantly. Highly recommended for any energy project.</p>
                                    <i class="fas fa-quote-right text-primary ms-2"></i>
                                </div>
                                <div class="testimonial-author">
                                    <h5 class="mb-1">Amit Patel</h5>
                                    <p class="text-muted">Operations Manager, Tech Park Ltd.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="mb-2">Ready to Start Your Project?</h3>
                <p class="mb-0">Get in touch with our experts for a free consultation</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="contact.php" class="btn btn-light btn-lg">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Brand Partnerships -->
<section class="brands-section py-5">
    <div class="container">
        <div class="row text-center mb-4">
            <div class="col">
                <h2 class="section-title">Our Partners</h2>
                <p class="section-subtitle">Trusted by industry leaders</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div id="brandCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row align-items-center">
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand1.png" alt="Brand 1" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand2.png" alt="Brand 2" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand3.png" alt="Brand 3" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand4.png" alt="Brand 4" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand5.png" alt="Brand 5" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand6.png" alt="Brand 6" class="img-fluid brand-logo">
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row align-items-center">
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand7.png" alt="Brand 7" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand8.png" alt="Brand 8" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand9.png" alt="Brand 9" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand10.png" alt="Brand 10" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand11.png" alt="Brand 11" class="img-fluid brand-logo">
                                </div>
                                <div class="col-4 col-md-2 text-center">
                                    <img src="assets/images/brand12.png" alt="Brand 12" class="img-fluid brand-logo">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>