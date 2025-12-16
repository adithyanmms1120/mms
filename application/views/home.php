<!-- Header Links-->
<?php
$this->load->view('includes/header');
?>
<!-- <script
    src="https://www.paypal.com/sdk/js?client-id=BAAJ9-XAHgdertljm2njIoDs0LJt2kEP--B1PiyMD_NwPmvwkSKpbQTIeIXnIPYqmX8_Vx9EpS7aZg5jDY&components=hosted-buttons&disable-funding=venmo&currency=USD">
</script>

<script>
    paypal.HostedButtons({
        hostedButtonId: "YF7YBKF8PCAVE",
    }).render("#paypal-container-YF7YBKF8PCAVE")
</script> -->


<body class="index-page">
    <?php $this->load->view('includes/navbar'); ?>
    <main class="main">
        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 content-col" data-aos="fade-up">
                        <div class="content">
                            <div class="agency-name">
                                <h5></h5>
                            </div>

                            <div class="main-heading">
                                <h1>YOUR BRAND <br> WE MANAGE !!!</h1>
                            </div>

                            <div class="divider"></div>

                            <div class="description">
                                <p>Branding is the strategic process of creating & managing the identity of a business, product, or service. Branding involves in defining how an organization is understands its target audience through visual elements like creating Logo, colours, design, websites, overall customer experience.</p>
                            </div>

                            <div class="cta-button">
                                <a href="#services" class="btn">
                                    <span>EXPLORE SERVICES</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5" data-aos="zoom-out">
                        <div class="visual-content">
                            <div class="fluid-shape">
                                <img src="assets/img/abstract/abstract-1.webp" alt="Abstract Fluid Shape" class="fluid-img">
                            </div>

                            <div class="stats-card d-none">
                                <div class="stats-number">
                                    <h2>5K</h2>
                                </div>
                                <div class="stats-label">
                                    <p>Successful Campaigns</p>
                                </div>
                                <div class="stats-arrow">
                                    <a href="#portfolio"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>About</h2>
                <div><span>Learn More</span> <span class="description-title">About Us</span></div>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="about-image position-relative">
                            <img src="assets/img/about/about-portrait-1.webp" class="img-fluid rounded-4 shadow-sm" alt="About Image"
                                loading="lazy">
                            <div class="experience-badge">
                                <span class="years">8+</span>
                                <span class="text">Years of Expertise</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-4 mt-lg-0" data-aos="fade-left" data-aos-delay="300">
                        <div class="about-content">
                            <h2>MediaMatic Studio (MMS) could be a perfect one-stop solution to manage all your Branding Activities.</h2>
                            <p class="lead">Since our journey began in 2017, the one thing we have been hugely passionate about is always delivering exceptional services focused on connecting ideas to audiences globally. And over the years, we have built a reputation for being innovative, reliable, and committed to excellence. This milestone marked a new chapter in our journey, allowing us to streamline operations and offer our clients the best branding service.</p>
                            <p>While our progression has been steady, it has been fuelled by a crystal-clear vision and unwavering dedication to meeting the evolving needs of our clients. Now, MediaMatic Studio is ready to scale new heights. We are taking our expertise to the global stage, ensuring businesses and individuals worldwide can benefit from our top-notch Branding service.</p>

                            <div class="row g-4 mt-3">
                                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <h5>Our Mission</h5>
                                        <p>2017 – Start-Up</p>
                                        <p>2022 – As a Registered Company</p>
                                        <p>2024 – Aiming to be one of the Global Fortune Company by 2030</p>
                                    </div>
                                </div>
                                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="450">
                                    <div class="feature-item">
                                        <i class="bi bi-lightbulb-fill"></i>
                                        <h5>Forward-Thinking Approach</h5>
                                        <p>We embrace innovative methodologies to develop unique strategies that drive lasting success.</p>
                                    </div>
                                </div>
                            </div>

                            <a href="#" class="btn btn-primary mt-4">Explore Our Services</a>
                        </div>
                    </div>
                </div>

                <div class="testimonial-section mt-5 pt-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="row">
                        <div class="col-lg-4" data-aos="fade-right" data-aos-delay="200">
                            <div class="testimonial-intro">
                                <h3>Our Clients Speak Highly</h3>
                                <p>Hear directly from those who have experienced the impact of our partnership and achieved their
                                    strategic goals.</p>
                                <div class="swiper-nav-buttons mt-4">
                                    <button class="slider-prev"><i class="bi bi-arrow-left"></i></button>
                                    <button class="slider-next"><i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8" data-aos="fade-left" data-aos-delay="300">
                            <div class="testimonial-slider swiper init-swiper">
                                <script type="application/json" class="swiper-config">
                                    {
                                        "loop": true,
                                        "speed": 800,
                                        "autoplay": {
                                            "delay": 5000
                                        },
                                        "slidesPerView": 1,
                                        "spaceBetween": 30,
                                        "navigation": {
                                            "nextEl": ".slider-next",
                                            "prevEl": ".slider-prev"
                                        },
                                        "breakpoints": {
                                            "768": {
                                                "slidesPerView": 2
                                            }
                                        }
                                    }
                                </script>
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="rating mb-3">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                            </div>
                                            <p>"Their strategic vision and unwavering commitment to results provided exceptional value. Our
                                                operational efficiency has signficantly improved."</p>
                                            <div class="client-info d-flex align-items-center mt-4">
                                                <img src="assets/img/person/default-dp.jpg" class="client-img" alt="Client" loading="lazy">
                                                <div>
                                                    <h6 class="mb-0">Eleanor</h6>
                                                    <span>Operations Manager</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="rating mb-3">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <p>"Collaborating with their team was a revelation. Their innovative strategies guided us toward
                                                achieving our objectives with precision and speed."</p>
                                            <div class="client-info d-flex align-items-center mt-4">
                                                <img src="assets/img/person/default-dp.jpg" class="client-img" alt="Client" loading="lazy">
                                                <div>
                                                    <h6 class="mb-0">David</h6>
                                                    <span>Product Lead</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="rating mb-3">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                            </div>
                                            <p>"The depth of knowledge and unwavering dedication they bring to every project is exceptional.
                                                They've become an essential ally in driving our expansion."</p>
                                            <div class="client-info d-flex align-items-center mt-4">
                                                <img src="assets/img/person/default-dp.jpg" class="client-img" alt="Client" loading="lazy">
                                                <div>
                                                    <h6 class="mb-0">Isabella</h6>
                                                    <span>Research Analyst</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="rating mb-3">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-half"></i>
                                            </div>
                                            <p>"Their dedication to delivering superior solutions and their meticulous attention to detail
                                                have profoundly impacted our corporate growth trajectory."</p>
                                            <div class="client-info d-flex align-items-center mt-4">
                                                <img src="assets/img/person/default-dp.jpg" class="client-img" alt="Client" loading="lazy">
                                                <div>
                                                    <h6 class="mb-0">Olivia</h6>
                                                    <span>Development Strategist</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Brand Management Section -->
        <section class="faq-9 faq section" id="brandManagement">

            <div class="container">
                <div class="row">

                    <div class="col-lg-5" data-aos="fade-up">
                        <h2 class="faq-title">Brand Management</h2>
                        <p class="faq-description">Branding is the strategic process of creating & managing the identity of a business, product, or service.</p>
                        <p class="faq-description">Branding involves in defining how an organization is understands its target audience through visual elements like creating Logo, colors, design, websites, overall customer experience.</p>
                        <p class="faq-description">Branding is an art & science of shaping perceptions to recognize, trust over competitors and reach target audience.</p>
                        <div class="faq-arrow d-none d-lg-block" data-aos="fade-up" data-aos-delay="200">
                            <svg class="faq-arrow" width="200" height="211" viewBox="0 0 200 211" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z"
                                    fill="currentColor"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="300">
                        <div class="faq-container">

                            <div class="faq-item faq-active">
                                <h3>Key Components of Branding</h3>
                                <div class="faq-content">
                                    <p>Brand Identity – Visual and verbal expression.</p>
                                    <p>Brand Positioning – How the brand differentiates itself in the market and competitors.</p>
                                    <p>Brand Promise – The value or experience customers can consistently expect.</p>
                                    <p>Brand Personality – Human-like quality like, innovative, trustworthy, fun, etc.,</p>
                                    <p>Brand Experience – How target audience interact & feel about the brand at every touchpoint.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item faq-active">
                                <h3>Why Branding Matters?</h3>
                                <div class="faq-content">
                                    <div>
                                        <p>Builds recognition and trust</p>
                                        <p>Creates emotional connections with target audience</p>
                                        <p>Supports premium pricing and loyalty</p>
                                        <p>Helps businesses stand out in competitive markets.</p>
                                    </div>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->
                        </div>
                        <h5 class="mt-4"><i>“Branding is the process of defining & communicating a business identity and value proposition to its target audience, shaping client’s perceptions and building long-term loyalty.”</i></h5>
                    </div>

                </div>
            </div>
        </section><!-- /Faq Section -->

        <!-- Services Section -->
        <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Services</h2>
                <div><span>Check Our</span> <span class="description-title">Services</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="service-header">
                    <div class="row align-items-center">
                        <div class="col-lg-8 col-md-12">
                            <div class="service-intro">
                                <h2 class="service-heading">
                                    <div>Innovative business</div>
                                    <div><span>performance solutions</span></div>
                                </h2>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <!-- <div class="service-summary">
                                <p>
                                    We integrate forward-thinking strategies, creative approaches, and state-of-the-art technologies to
                                    deliver exceptional customer experiences that drive growth and engage target markets.
                                </p>
                                <a href="services.html" class="service-btn">
                                    View All Services
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <a href="<?php echo base_url('service/content-management') ?>"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="<?php echo base_url('service/content-management') ?>">
                                    Content <span>Management</span>
                                </a>
                            </h3>
                            <p>
                                At MediaMatic Studio, we specialize in providing the best content writing services tailored to our client's needs.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-camera-video"></i>
                            </div>
                            <a href="<?php echo base_url('service/animation-video') ?>"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="<?php echo base_url('service/animation-video') ?>">
                                    2D & 3D <span>Animation</span>
                                </a>
                            </h3>
                            <p>
                                At MediaMatic Studio, we are dedicated to transforming your business ideas into compelling visual stories.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-gem"></i>
                            </div>
                            <a href="<?php echo base_url('service/digital-marketing') ?>"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="<?php echo base_url('service/digital-marketing') ?>">
                                    Digital <span>Marketing</span>
                                </a>
                            </h3>
                            <p>
                                Explore your company, content, brand, product, etc. with MediaMatic Studio and watch your business
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-code-slash"></i>
                            </div>
                            <a href="<?php echo base_url('service/website-development') ?>"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="<?php echo base_url('service/website-development') ?>">
                                    Website <span>Development</span>
                                </a>
                            </h3>
                            <p>
                                Your go-to digital partner right here in India, We're not just another tech company; we're your digital dream team.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>
                            <a href="<?php echo base_url('service/web-hosting') ?>"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="<?php echo base_url('service/web-hosting') ?>">
                                    Web <span>Hosting</span>
                                </a>
                            </h3>
                            <p>
                                Your Trusted Web Hosting & Domain Services Partner, we offer top-notch web hosting and domain services
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 d-none" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <a href="service-details.html"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="service-details.html">
                                    Growth <span>acceleration</span>
                                </a>
                            </h3>
                            <p>
                                Aenean vel augue vel nisi bibendum posuere. Phasellus in lacus quis urna sodales dignissim. Duis aliquam
                                libero eget risus facilisis. Quisque eget libero vel nisl fringilla.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 d-none" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card position-relative z-1">
                            <div class="service-icon">
                                <i class="bi bi-camera-video"></i>
                            </div>
                            <a href="service-details.html"
                                class="card-action d-flex align-items-center justify-content-center rounded-circle">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <h3>
                                <a href="service-details.html">
                                    Media <span>solutions</span>
                                </a>
                            </h3>
                            <p>
                                Etiam efficitur lacus in diam finibus, nec ultrices est sagittis. Maecenas elementum magna sed risus
                                faucibus, nec commodo purus facilisis. Vestibulum accumsan magna.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Services Section -->

        <!-- Steps Section -->
        <section id="steps" class="steps section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Steps</h2>
                <div><span>How we</span> <span class="description-title">Work</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="steps-wrapper">

                    <div class="step-item" data-aos="fade-right" data-aos-delay="200">
                        <div class="step-content">
                            <div class="step-icon">
                                <i class="bi bi-lightbulb"></i>
                            </div>
                            <div class="step-info">
                                <span class="step-number">Step 01</span>
                                <h3>Discovery Phase</h3>
                                <p>During this initial stage, we delve deep into understanding client's business goals, target audience, and market landscape. We conduct thorough research and analysis to identify opportunities and challenges, laying the foundation for a successful campaign.</p>
                            </div>
                        </div>
                    </div><!-- End Step Item -->

                    <div class="step-item" data-aos="fade-left" data-aos-delay="300">
                        <div class="step-content">
                            <div class="step-icon">
                                <i class="bi bi-gear"></i>
                            </div>
                            <div class="step-info">
                                <span class="step-number">Step 02</span>
                                <h3>Strategy Development</h3>
                                <p>With insights gathered from the discovery phase, we develop a customized strategy tailored to your specific needs and objectives. This comprehensive plan outlines the key tactics, channels, and timelines needed to achieve client's business goals effectively.</p>
                            </div>
                        </div>
                    </div><!-- End Step Item -->

                    <div class="step-item" data-aos="fade-right" data-aos-delay="400">
                        <div class="step-content">
                            <div class="step-icon">
                                <i class="bi bi-bar-chart"></i>
                            </div>
                            <div class="step-info">
                                <span class="step-number">Step 03</span>
                                <h3>Implementation and Execution</h3>
                                <p>Once the strategy is finalized and approved, we roll up our sleeves and put the plan into action. Our expert team utilizes cutting-edge tools and techniques to execute each component of the strategy with precision and efficiency, whether it's optimizing your website for search engines, crafting engaging social media content, or designing captivating visuals.</p>
                            </div>
                        </div>
                    </div><!-- End Step Item -->

                    <div class="step-item" data-aos="fade-left" data-aos-delay="500">
                        <div class="step-content">
                            <div class="step-icon">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                            <div class="step-info">
                                <span class="step-number">Step 04</span>
                                <h3>Monitoring and Optimization</h3>
                                <p>Continuous monitoring and optimization are essential to ensuring the success and effectiveness of our projects. We closely track key performance indicators (KPIs) and metrics, analysing data to identify areas for improvement and making necessary adjustments to optimize results. This interactive process allows us to adapt to changes in the market and maximize the return on our client investment.</p>
                            </div>
                        </div>
                    </div><!-- End Step Item -->

                </div>

            </div>

        </section><!-- /Steps Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="advertise-1 d-flex flex-column flex-lg-row gap-4 align-items-center position-relative">

                    <div class="content-left flex-grow-1" data-aos="fade-right" data-aos-delay="200">
                        <span class="badge text-uppercase mb-2">Don't Miss!</span>
                        <h2>Revolutionize Your Digital Experience Today</h2>
                        <p class="my-4">Strategia accelerates your business growth through innovative solutions and cutting-edge
                            technology. Join thousands of satisfied customers who have transformed their operations.</p>

                        <div class="features d-flex flex-wrap gap-3 mb-4">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Premium Support</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Cloud Integration</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Real-time Analytics</span>
                            </div>
                        </div>

                        <div class="cta-buttons d-flex flex-wrap gap-3">
                            <a href="#" class="btn btn-primary">Start Free Trial</a>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>

                    <div class="content-right position-relative" data-aos="fade-left" data-aos-delay="300">
                        <img src="assets/img/misc/misc-1.webp" alt="Digital Platform" class="img-fluid rounded-4">
                        <div class="floating-card">
                            <div class="card-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="card-content">
                                <span class="stats-number">245%</span>
                                <span class="stats-text">Growth Rate</span>
                            </div>
                        </div>
                    </div>

                    <div class="decoration">
                        <div class="circle-1"></div>
                        <div class="circle-2"></div>
                    </div>

                </div>

            </div>

        </section><!-- /Call To Action Section -->

        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section light-background d-none">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Testimonials</h2>
                <div><span>Check Our</span> <span class="description-title">Testimonials</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="testimonials-slider swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                        {
                            "slidesPerView": 1,
                            "loop": true,
                            "speed": 600,
                            "autoplay": {
                                "delay": 5000
                            },
                            "navigation": {
                                "nextEl": ".swiper-button-next",
                                "prevEl": ".swiper-button-prev"
                            }
                        }
                    </script>

                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h2>Sed ut perspiciatis unde omnis</h2>
                                        <p>
                                            Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus.
                                            Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.
                                        </p>
                                        <p>
                                            Beatae magnam dolore quia ipsum. Voluptatem totam et qui dolore dignissimos. Amet quia sapiente
                                            laudantium nihil illo et assumenda sit cupiditate. Nam perspiciatis perferendis minus consequatur.
                                            Enim ut eos quo.
                                        </p>
                                        <div class="profile d-flex align-items-center">
                                            <img src="assets/img/person/person-m-7.webp" class="profile-img" alt="">
                                            <div class="profile-info">
                                                <h3>Saul Goodman</h3>
                                                <span>Client</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-none d-lg-block">
                                        <div class="featured-img-wrapper">
                                            <img src="assets/img/person/person-m-7.webp" class="featured-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Testimonial Item -->

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h2>Nemo enim ipsam voluptatem</h2>
                                        <p>
                                            Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram
                                            malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.
                                        </p>
                                        <p>
                                            Dolorem excepturi esse qui amet maxime quibusdam aut repellendus voluptatum. Corrupti enim a
                                            repellat cumque est laborum fuga consequuntur. Dolorem nostrum deleniti quas voluptatem iure
                                            dolorum rerum. Repudiandae doloribus ut repellat harum vero aut. Modi aut velit aperiam aspernatur
                                            odit ut vitae.
                                        </p>
                                        <div class="profile d-flex align-items-center">
                                            <img src="assets/img/person/person-f-8.webp" class="profile-img" alt="">
                                            <div class="profile-info">
                                                <h3>Sara Wilsson</h3>
                                                <span>Designer</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-none d-lg-block">
                                        <div class="featured-img-wrapper">
                                            <img src="assets/img/person/person-f-8.webp" class="featured-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Testimonial Item -->

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h2>
                                            Labore nostrum eos impedit
                                        </h2>
                                        <p>
                                            Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit
                                            minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.
                                        </p>
                                        <p>
                                            Itaque ut explicabo vero occaecati est quam rerum sed. Numquam tempora aut aut quaerat quia illum.
                                            Nobis quia autem odit ipsam numquam. Doloribus sit sint corporis eius totam fuga. Hic nostrum
                                            suscipit corrupti nam expedita adipisci aut optio.
                                        </p>
                                        <div class="profile d-flex align-items-center">
                                            <img src="assets/img/person/person-m-9.webp" class="profile-img" alt="">
                                            <div class="profile-info">
                                                <h3>Matt Brandon</h3>
                                                <span>Freelancer</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-none d-lg-block">
                                        <div class="featured-img-wrapper">
                                            <img src="assets/img/person/person-m-9.webp" class="featured-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Testimonial Item -->

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <h2>Impedit dolor facilis nulla</h2>
                                        <p>
                                            Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim
                                            tempor labore quem eram duis noster aute amet eram fore quis sint minim.
                                        </p>
                                        <p>
                                            Omnis aspernatur accusantium qui delectus praesentium repellendus. Facilis sint odio aspernatur
                                            voluptas commodi qui qui qui pariatur. Corrupti deleniti itaque quaerat ipsum deleniti culpa
                                            tempora tempore. Et consequatur exercitationem hic aspernatur nobis est voluptatibus architecto
                                            laborum.
                                        </p>
                                        <div class="profile d-flex align-items-center">
                                            <img src="assets/img/person/person-f-10.webp" class="profile-img" alt="">
                                            <div class="profile-info">
                                                <h3>Jena Karlis</h3>
                                                <span>Store Owner</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 d-none d-lg-block">
                                        <div class="featured-img-wrapper">
                                            <img src="assets/img/person/person-f-10.webp" class="featured-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Testimonial Item -->

                    </div>

                    <div class="swiper-navigation w-100 d-flex align-items-center justify-content-center">
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>

                </div>

            </div>

        </section><!-- /Testimonials Section -->

        <!-- Portfolio Section -->
        <section id="portfolio" class="portfolio section d-none">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Portfolio</h2>
                <div><span>Check Our</span> <span class="description-title">Portfolio</span></div>
            </div><!-- End Section Title -->

            <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                    <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
                        <li data-filter="*" class="filter-active">
                            <i class="bi bi-grid-3x3"></i> All Projects
                        </li>
                        <li data-filter=".filter-ui">
                            <i class="bi bi-phone"></i> UI/UX
                        </li>
                        <li data-filter=".filter-development">
                            <i class="bi bi-code-slash"></i> Development
                        </li>
                        <li data-filter=".filter-photography">
                            <i class="bi bi-camera"></i> Photography
                        </li>
                        <li data-filter=".filter-marketing">
                            <i class="bi bi-graph-up"></i> Marketing
                        </li>
                    </ul>

                    <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-ui">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-1.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">UI/UX Design</div>
                                            <h3 class="entry-title">Mobile Banking App</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-1.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-ui"
                                                    data-glightbox="title: Mobile Banking App; description: Praesent commodo cursus magna, vel scelerisque nisl consectetur.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-development">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-10.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Development</div>
                                            <h3 class="entry-title">E-Learning Platform</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-10.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-development"
                                                    data-glightbox="title: E-Learning Platform; description: Nulla vitae elit libero, a pharetra augue mollis interdum.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-7.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Photography</div>
                                            <h3 class="entry-title">Urban Architecture</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-7.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-photography"
                                                    data-glightbox="title: Urban Architecture; description: Sed ut perspiciatis unde omnis iste natus error sit voluptatem.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-marketing">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-4.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Marketing</div>
                                            <h3 class="entry-title">Social Media Campaign</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-4.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-marketing"
                                                    data-glightbox="title: Social Media Campaign; description: Quis autem vel eum iure reprehenderit qui in ea voluptate.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-ui">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-2.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">UI/UX Design</div>
                                            <h3 class="entry-title">Smart Home Interface</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-2.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-ui"
                                                    data-glightbox="title: Smart Home Interface; description: At vero eos et accusamus et iusto odio dignissimos ducimus.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-development">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-11.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Development</div>
                                            <h3 class="entry-title">Cloud Management System</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-11.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-development"
                                                    data-glightbox="title: Cloud Management System; description: Temporibus autem quibusdam et aut officiis debitis.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-8.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Photography</div>
                                            <h3 class="entry-title">Nature Collection</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-8.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-photography"
                                                    data-glightbox="title: Nature Collection; description: Integer posuere erat a ante venenatis dapibus posuere velit aliquet.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-marketing">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="assets/img/portfolio/portfolio-5.webp" class="img-fluid" alt="" loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">Marketing</div>
                                            <h3 class="entry-title">Brand Strategy</h3>
                                            <div class="entry-links">
                                                <a href="assets/img/portfolio/portfolio-5.webp" class="glightbox"
                                                    data-gallery="portfolio-gallery-marketing"
                                                    data-glightbox="title: Brand Strategy; description: Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum.">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                <a href="portfolio-details.html">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div><!-- End Portfolio Item -->

                    </div><!-- End Portfolio Container -->

                </div>

            </div>

        </section><!-- /Portfolio Section -->

        <!-- Team Section -->
        <section id="team" class="team section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Team</h2>
                <div><span>Check Our</span> <span class="description-title">Team</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="team-member d-flex">
                            <div class="member-img">
                                <img src="assets/img/person/reshma.png" class="img-fluid" alt="" loading="lazy">
                            </div>
                            <div class="member-info flex-grow-1">
                                <h4>RESHMA.S</h4>
                                <span>Proprietor</span>
                                <p></p>
                                <div class="social">
                                    <!-- <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-twitter-x"></i></a> -->
                                    <a href="https://www.linkedin.com/in/reshma-s-1b7218276/"><i class="bi bi-linkedin"></i></a>
                                    <!-- <a href=""><i class="bi bi-youtube"></i></a> -->
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="team-member d-flex">
                            <div class="member-img">
                                <img src="assets/img/person/zulfikar.png" class="img-fluid" alt="" loading="lazy">
                            </div>
                            <div class="member-info flex-grow-1">
                                <h4>ZULFIKAR.S</h4>
                                <span>Founder & CEO</span>
                                <p></p>
                                <div class="social">
                                    <!-- <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-twitter-x"></i></a> -->
                                    <a href="www.linkedin.com/in/szulfikar"><i class="bi bi-linkedin"></i></a>
                                    <!-- <a href=""><i class="bi bi-youtube"></i></a> -->
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="team-member d-flex">
                            <div class="member-img">
                                <img src="assets/img/person/thasleema.png" class="img-fluid" alt="" loading="lazy">
                            </div>
                            <div class="member-info flex-grow-1">
                                <h4>THASLEEMA.N</h4>
                                <span>Managing Director</span>
                                <p></p>
                                <div class="social">
                                    <!-- <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-twitter-x"></i></a> -->
                                    <a href="https://www.linkedin.com/in/thasleema-nasrin-338685330/"><i class="bi bi-linkedin"></i></a>
                                    <!-- <a href=""><i class="bi bi-youtube"></i></a> -->
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                </div>

            </div>

        </section><!-- /Team Section -->

        <!-- Pricing Section -->
        <section id="pricing" class="pricing section d-none">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Pricing</h2>
                <div><span>Check Our</span> <span class="description-title">Pricing</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">
                    <!-- Basic Plan -->
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="pricing-card">
                            <div class="plan-header">
                                <div class="plan-icon">
                                    <i class="bi bi-box"></i>
                                </div>
                                <h3>Starter</h3>
                                <p>For individuals just getting started</p>
                            </div>
                            <div class="plan-pricing">
                                <div class="price">
                                    <span class="currency">$</span>
                                    <span class="amount">12</span>
                                    <span class="period">/month</span>
                                </div>
                            </div>
                            <div class="plan-features">
                                <ul>
                                    <li><i class="bi bi-check-circle-fill"></i> Nullam accumsan lorem</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Vestibulum auctor dapibus</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Nulla consequat massa</li>
                                    <li class="disabled"><i class="bi bi-x-circle-fill"></i> In enim justo rhoncus ut</li>
                                    <li class="disabled"><i class="bi bi-x-circle-fill"></i> Curabitur ullamcorper ultricies</li>
                                </ul>
                            </div>
                            <div class="plan-cta">
                                <a href="#" class="btn-plan">Choose Plan</a>
                            </div>
                        </div>
                    </div><!-- End Basic Plan -->

                    <!-- Professional Plan -->
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="pricing-card popular">
                            <div class="popular-tag">Most Popular</div>
                            <div class="plan-header">
                                <div class="plan-icon">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <h3>Professional</h3>
                                <p>For small teams and growing businesses</p>
                            </div>
                            <div class="plan-pricing">
                                <div class="price">
                                    <span class="currency">$</span>
                                    <span class="amount">39</span>
                                    <span class="period">/month</span>
                                </div>
                            </div>
                            <div class="plan-features">
                                <ul>
                                    <li><i class="bi bi-check-circle-fill"></i> Donec quam felis ultricies</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Nam eget dui etiam rhoncus</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Maecenas tempus tellus</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Donec pede justo fringilla</li>
                                    <li class="disabled"><i class="bi bi-x-circle-fill"></i> Cras dapibus vivamus</li>
                                </ul>
                            </div>
                            <div class="plan-cta">
                                <a href="#" class="btn-plan">Choose Plan</a>
                            </div>
                        </div>
                    </div><!-- End Professional Plan -->

                    <!-- Enterprise Plan -->
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                        <div class="pricing-card">
                            <div class="plan-header">
                                <div class="plan-icon">
                                    <i class="bi bi-building"></i>
                                </div>
                                <h3>Enterprise</h3>
                                <p>For large organizations and corporations</p>
                            </div>
                            <div class="plan-pricing">
                                <div class="price">
                                    <span class="currency">$</span>
                                    <span class="amount">79</span>
                                    <span class="period">/month</span>
                                </div>
                            </div>
                            <div class="plan-features">
                                <ul>
                                    <li><i class="bi bi-check-circle-fill"></i> Etiam sit amet orci eget</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Pellentesque posuere vulputate</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Quisque rutrum aenean</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Fusce vulputate eleifend</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Phasellus viverra nulla</li>
                                </ul>
                            </div>
                            <div class="plan-cta">
                                <a href="#" class="btn-plan">Choose Plan</a>
                            </div>
                        </div>
                    </div><!-- End Enterprise Plan -->
                </div>

            </div>

        </section><!-- /Pricing Section -->



        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <div><span>Let's</span> <span class="description-title">Connect</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Contact Info Boxes -->
                <div class="row gy-4 mb-5">
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-info-box">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="info-content">
                                <h4>Our Address</h4>
                                <p>COVAI TECH PARK,KALAPATTI, COIMBATORE.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="contact-info-box">
                            <div class="icon-box">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h4>Email Address</h4>
                                <p>support@mediamaticstudio.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="contact-info-box">
                            <div class="icon-box">
                                <i class="bi bi-headset"></i>
                            </div>
                            <div class="info-content">
                                <h4>Hours of Operation</h4>
                                <p>Sunday-Fri: 9.00am - 8.30pm</p>
                                <p>Saturday: 10.00am - 6.30pm</p>
                                <p>Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Google Maps (Full Width) -->
            <div class="map-section" data-aos="fade-up" data-aos-delay="200">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3915.883535925273!2d77.04237169999999!3d11.047357800000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859e917e14165%3A0x862614d85d3a08f9!2sMediamatic%20Studio%20-%20Complete%20Digital%20Solution!5e0!3m2!1sen!2sin!4v1756126340458!5m2!1sen!2sin"
                    width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Contact Form Section (Overlapping) -->
            <div class="container form-container-overlap">
                <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-lg-10">
                        <div class="contact-form-wrapper">
                            <h2 class="text-center mb-4">Get in Touch</h2>

                            <form action="forms/contact.php" method="post" class="php-email-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <i class="bi bi-person"></i>
                                                <input type="text" class="form-control" name="name" placeholder="First Name" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <i class="bi bi-envelope"></i>
                                                <input type="email" class="form-control" name="email" placeholder="Email Address" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <i class="bi bi-text-left"></i>
                                                <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <div class="input-with-icon">
                                                <i class="bi bi-chat-dots message-icon"></i>
                                                <textarea class="form-control" name="message" placeholder="Write Message..."
                                                    style="height: 180px" required=""></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="loading">Loading</div>
                                        <div class="error-message"></div>
                                        <div class="sent-message">Your message has been sent. Thank you!</div>
                                    </div>

                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-primary btn-submit">SEND MESSAGE</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Contact Section -->

        <?php $this->load->view('includes/footer'); ?>
    </main>
</body>

</html>