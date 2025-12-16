<!-- Header Links-->
<?php
$this->load->view('includes/header');
$this->load->view('includes/loader');
?>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<link rel="stylesheet" type="text/css" href="./assets/css/index.css?v=<?php echo time(); ?>">
<section class="main-banner position-relative" style="background-image: url('./assets/images/banner-bg.webp');">
    <!-- Navbar -->
    <?php $this->load->view('includes/navbar'); ?>
    <div class="container-fluid banner-container h-100">
        <div class="row h-100">

            <div class="offset-lg-1 col-lg-4 col-md-6">
                <div class="d-flex align-items-center h-100 pt-5 pt-lg-0">
                    <div class="banner-heads left-section pt-5 pt-lg-0">
                        <div class="pe-xxl-5">
                            <h1 class="gilroy-heavy text-white">Learn <br> Build <br> Achieve <span class="banner-withus-txt mb-0 txt-red">with us</span></h1>

                            <h5 class="gilroy-medium text-white banner-roots mt-3 mt-lg-4">The roots of education are bitter, but the fruit is sweet</h5>
                            <p class="text-white banner-roots-para gilroy-light mt-3">Caring is the essence of nursing. Being a Nurse is an endless loving act of the heart.</p>
                        </div>
                        <div class="mt-5 d-flex justify-content-center justify-content-md-start">
                            <a class="btn btn-blue d-flex justify-content-center align-items-center me-2 me-md-3" href="assets/pdf/brochure.pdf" download>
                                <div class="d-flex justify-content-center download-icon">
                                    <span class="text-start">BROCHURE</span>
                                    <?php $this->load->view('includes/button-download-img'); ?>
                                </div>
                            </a>
                            <a class="btn btn-red d-flex justify-content-center align-items-center" href="assets/pdf/A4_Application_Form.pdf" download>APPLICATION
                                <?php $this->load->view('includes/button_img'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="offset-lg-1 col-md-6">
                <div class="overflow-hidden">
                    <!-- <img src="./assets/images/banner-nurse.png" class="banner-nurse-img" alt="Learn Build Achieve with us – Nursing College Banner Quote"> -->

                    <div id="carouselExampleIndicators" class="carousel slide banner-carousel" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="./assets/images/banner-slide1.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="./assets/images/banner-slide2.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="./assets/images/banner-slide3.jpg" class="d-block w-100" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex align-items-end justify-content-end banner-right-sec">
        <div class="banner-vector-shape">
            <a href="javascript:"><img src="./assets/images/icons/facebook.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote" /></a>
            <a href="javascript:"><img src="./assets/images/icons/youtube.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote" /></a>
            <a href="javascript:"><img src="./assets/images/icons/instagram.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote" /></a>
        </div>
    </div>
</section>

<?php $this->load->view('includes/admission.php'); ?>

<!-- your content Start -->
<section class="py-4">
    <div class="container">
        <div>
            <h3 class="text-center gilroy-bold">We Providing Quality Education Since 2021</h3>
        </div>
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="provide-card animate-item animate__animate" data-animation="animate__fadeInLeft">
                    <div class="pe-lg-5">
                        <img src="./assets/images/aboutus-clipart.png" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                        <h1 class="gilroy-bold mt-2">ABOUT US</h1>
                        <p>St.Joseph’s Academy of Nursing, a pioneering nursing college, under the Grace Educational Trust. Located in Umtrew, Along the Guwahati- Shillong highway, it upholds traditional values, spirituality and academic excellence and provides a calm, serene atmosphere for the students. Shillong, the hill station of Meghalaya is the educational hub of the Seven Sister State of India. Along with a team of dedicated faculty we are commited to character formation, academic process and selfless service.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="provide-card animate-item animate__animate" data-animation="animate__fadeInRight">
                    <div class="pe-lg-5">
                        <img src="./assets/images/binocular-clipart.png" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                        <h1 class="gilroy-bold mt-2">VISION</h1>
                        <p>Our educational institution was established with the aim to promote premier nursing education to bring out service minded youth to serve humanity.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="provide-card animate-item animate__animated">
                    <div class="pe-lg-5">
                        <img src="./assets/images/mission-clipart.png" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                        <h1 class="gilroy-bold mt-2">MISSION</h1>
                        <p>We are committed to provide value based education to one and all irrespective of caste, creed and religion. To bear witness to Christ’s compassionate love with a sensitive heart and to render selfless, efficient and comprehensive nursing care.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="provide-card animate-item animate__animated">
                    <div class="pe-lg-5">
                        <img src="./assets/images/books-clipart.png" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                        <h1 class="gilroy-bold mt-2">PHILOSOPHY</h1>
                        <p>Life is precious and we believe that it is our duty to safeguard this gift from God. We encourage students to think, question everything and share their passion to learn new skills and imbibe knowledge. Our aim is to equip students with the right skills, concepts and insights so that they can be good healers, angles of God.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mt-4 mb-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="">Courses <span class="gilroy-bold">Offered</span></h1>
            </div>
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="course-img">
                    <img src="./assets/images/bsc_nursing.jpg" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                </div>
            </div>
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="course-img">
                    <img src="./assets/images/gnm.jpg" alt="Learn Build Achieve with us – Nursing College Banner Quote" />
                </div>
            </div>
        </div>

        <div class="row justify-content-center course-offered-contents mt-4">
            <div class="col-md-4 col-xl-3 col-xxl-3 mb-3 mb-md-0">
                <a href="<?php echo base_url('contact?form') ?>" class="text-decoration-none">
                    <div class="card">
                        <div class="card-body bg-red d-flex flex-column justify-content-center align-items-center">
                            <img src="./assets/images/icons/admission.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                            <h4 class="gilroy-bold text-white mt-2 mb-0">Admission</h4>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-xl-3 col-xxl-3 mb-3 mb-md-0">
                <a href="javascript:" class="text-decoration-none apply_now_modal_btn">
                    <div class="card">
                        <div class="card-body bg-main d-flex flex-column justify-content-center align-items-center">
                            <img src="./assets/images/icons/how-to-apply.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                            <h4 class="gilroy-bold text-white mt-2 mb-0">How to apply</h4>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-xl-3 col-xxl-3 mb-3 mb-md-0">
                <a href="<?php echo base_url('contact?form') ?>" class="text-decoration-none">
                    <div class="card">
                        <div class="card-body bg-secondary d-flex flex-column justify-content-center align-items-center">
                            <img src="./assets/images/icons/placement.svg" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                            <h4 class="gilroy-bold text-white mt-2 mb-0">Placements</h4>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <h2 class="text-black gilroy-regular">Founder and Chairman <span class="gilroy-extrabold">Message</span></h2>
            <div class="col-lg-9 order-2 order-md-1">
                <div class="card message-contents mb-4">
                    <div class="card-body ps-0 pe-xl-5">
                        <p>It is with great pride and immense joy that I welcome you to our Institution. As the Founder and Chairman, I am deeply committed to shaping the future of healthcare through the education and empowerment of compassionate, skilled nurses. Our Mission is to Provide value-based Education to one and all irrespective of caste, creed, religion and to bear witness to Christ’s compassionate love with a sensitive heart and render selfless, efficient and comprehensive Nursing Care. Our college is founded on the belief that Nursing is not just a profession, but a calling- one that requires empathy, dedication, and a strong sense of responsibility to those in our care.</p>

                        <p>From the very beginning, we have strived to create an institution that provides more than just academic knowledge. We aim to nurture well-rounded healthcare professionals who are equipped not only with the academic expertise required to excel in the field but also with the values of integrity, compassion, and leadership. Our rigorous curriculum, combined with hands-on clinical experience, prepares our students to meet the challenges of the ever-evolving healthcare environment.</p>

                        <p>As we look to the future, we remain focused on fostering an environment where innovation, research, and continuous learning are encouraged. Our faculty members, all highly skilled and experienced in their respective fields, are dedicated to providing personalized attention and mentoring to every student, ensuring their academic and professional growth.</p>

                        <p>At our Institution, we understand the importance of nurturing the next generation of healthcare professionals who will play a pivotal role in enhancing patient care, advocating for health and wellness, and making a meaningful impact in their communities. We are proud of the success of our graduates, who have gone on to become leaders in nursing and healthcare systems across the Globe.</p>

                        <p>We believe that choosing a nursing career is not just about education; it’s about a lifelong journey of service to others. I am confident that our institution will provide you with the knowledge, skills, and inspiration to thrive in this noble profession and to make a lasting difference in the world of healthcare.</p>

                        <p class="mb-0">Thank you for considering us as your partner in this transformative journey. I am excited for you to join our community of dedicated learners and future leaders. Together, we will continue to make strides toward a healthier, more compassionate world</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 order-1 order-md-2">
                <div class="text-center">
                    <img src="./assets/images/simeon.png" class="img-fluid simeon-img" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                    <h5 class="gilroy-bold">Mr. Simeon.T</h5>
                    <p class="gilroy-medium">Founder and Chairman</p>
                </div>
            </div>
        </div>
        <h2 class="text-black gilroy-regular">Message from <span class="gilroy-extrabold">Our Helm</span></h2>
        <div class="card message-contents mb-4">
            <div class="card-body ps-0">
                <p>We are thrilled to announce a significant development at our institution that heralds an exciting new chapter in our journey. As we remain steadfast in our commitment to excellence and innovation, we are launching a series of initiatives designed to advance our mission and elevate our impact.</p>

                <p>Our focus is on enriching the educational experience and expanding opportunities for growth within our community. We are introducing advanced programs, integrating cutting-edge technologies, and enhancing our curriculum to better serve our students, faculty, and stakeholders.</p>

                <p>Your continued support and engagement have been pivotal to our achievements, and we are deeply appreciative of your partnership. As we embark on this new phase, we are energized by the possibilities that lie ahead. With your involvement, we are confident that we will reach new heights and set new benchmarks in education.</p>

                <p>Together, we will explore new frontiers, embrace innovation, and turn challenges into triumphs. We look forward to sharing more details with you and celebrating our shared successes.</p>

                <p class="mb-0">Thank you for being an invaluable part of our institution’s community. Your dedication fuels our passion, and we are excited to move forward together.</p>
            </div>
        </div>

        <div class="row align-items-center">
            <h2 class="text-black gilroy-regular">Managing <span class="gilroy-extrabold">Director</span></h2>
            <div class="col-lg-9 order-2 order-md-1">
                <div class="card message-contents mb-4">
                    <div class="card-body ps-0 pe-xl-5">
                        <p class="mb-0">We, human beings, the most intelligent creatures on earth are made as the crown of creation and designed for greater purpose and glory. The Holy scripture says,” God created man in his own image......... little less than the Angels”. The realisation of this status of man will lead him to discover the purpose of his life in the world. So life is a gift and it offers us the privilege, opportunity and responsibility to give something back by becoming more of what the creator intended us to be. You become that possibility by learning, growing and becoming and this is the purpose of life and what the Almighty intended. As you pursue your higher education in the city of gardens in the institute of The Good Shepherd’s - realise, you are a special creation of God with unimaginable possibilities for expansion of horizons and extended hands of God to love and show care and concern to others; for the ultimate goal of education is to spark a pursuit of knowledge in the learners so that they keep on learning as they grow into whatever they choose to be</p>
                        <p class="mb-1">“It takes courage to grow up and become who you really are”. There is an inner call that pushes you or create a desire or aptitude towards the realisation of the purpose for which you are born by choosing a career that helps you to blossom and become your dream. Nursing is one of the best decisions you can make in your life. Also it is one of the most challenging things you can do. Keep a positive attitude as you chase your dreams.</p>
                        <p class="mb-0">Choose wisely - Listen to the inner call - make your life blessed. God bless you!</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 order-1 order-md-2">
                <div class="text-center">
                    <img src="./assets/images/director.png" class="img-fluid" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                    <h5 class="gilroy-bold">Mrs. Ibalari Siangshai</h5>
                    <p class="gilroy-medium">Managing Director</p>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <h2 class="text-black gilroy-regular">Principal <span class="gilroy-extrabold">Message</span></h2>
            <div class="col-lg-9 order-2 order-md-1">
                <div class="card message-contents mb-4">
                    <div class="card-body ps-0 pe-xl-5">
                        <p class="mb-1">It gives me immense pleasure to address you as the Principal of St. Joseph's Academy of Nursing, a college par excellence and producing some of the country’s finest nurses. We believe in maintaining the highest quality in academics and strict discipline in our campus.</p>
                        <p class="mb-1">We work relentlessly to nurture nurses who are compassionate, courageous, non-judgmental, responsible and empathise with people from all walks of life. A nurse’s job is quite challenging and our aim is to groom young and dynamic individuals to meet the global health care challenges. Our students are mentored by eminent experts to give them an exceptional clinical experience.</p>
                        <p class="mb-0">With the support of our highly qualified and experienced faculty, we strive towards bringing out the best in our students. We believe, along with academics, team work, communication and creativity are skills that go hand in hand to create excellent nurses in this real world</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 order-1 order-md-2">
                <div class="text-center">
                    <img src="./assets/images/principal.png" class="img-fluid" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                    <h5 class="gilroy-bold">Mrs. Ibanrilin Ranee</h5>
                    <p class="gilroy-medium">Principal of Academy</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div>
                    <img src="./assets/images/florence.webp" class="img-fluid" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                </div>
            </div>

            <div class="col-lg-6">
                <h1 class="gilroy-bold txt-main">Florence Nightingale</h1>
                <p class="txt-main florence-tagline tag-opacity">the founder of modern nursing</p>
                <p class="txt-balck mb-0">Nursing involves managing illness, promoting health and supporting people in
                    all aspects of health.Florence Nightingale (1820-1910), known as “The Lady With
                    the Lamp”, was a British nurse, social reformer and statistician best known as the
                    founder of modern nursing.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-2 py-md-5">
    <div class="container">
        <h2 class="text-black gilroy-regular mb-4">St.Joseph's in <span class="gilroy-extrabold">Numbers</span></h2>

        <div class="row justify-content-center border-black">
            <div class="col-lg-3">
                <div class="card border-0 num-card">
                    <div class="card-body text-center">
                        <h1 class="gilroy-bold">42</h1>
                        <p class="gilroy-medium mb-0">TOTAL EMPLOYEES</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card border-0 num-card">
                    <div class="card-body text-center">
                        <h1 class="gilroy-bold">3592</h1>
                        <p class="gilroy-medium mb-0">BOOKS IN LIBRARY</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card border-0 num-card">
                    <div class="card-body text-center">
                        <h1 class="gilroy-bold">200+</h1>
                        <p class="gilroy-medium mb-0">STUDENTS</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 overflow-hidden">
    <div class="container">
        <h2 class="gilroy-thin mb-4">what people <span class="gilroy-extrabold"> are saying</span></h2>
        <h5 class="gilroy-regular mb-0">Alumini <span class="gilroy-extrabold"> Review</span></h5>


        <?php
        $testimonial_json = file_get_contents('assets/json/testimony.json');
        $testimonials = json_decode($testimonial_json, true); // true = associative array
        $testimonial_count = count($testimonials);
        ?>

        <div id="carouselExampleDark" class="carousel slide quote-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php for ($i = 1; $i <= $testimonial_count; $i++) { ?>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="<?php echo $i ?>" class="<?php echo $i == 1 ? 'active' : ''; ?>" aria-current="true" aria-label="Slide <?php echo $i ?>"></button>
                <?php } ?>

                <!-- <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button> -->
            </div>
            <div class="carousel-inner">
                <?php foreach ($testimonials as $key => $testimonial) { ?>
                    <div class="carousel-item <?php echo $key == 1 ? 'active' : ''; ?>">
                        <div class="d-md-flex">
                            <div>
                                <img src="./assets/images/icons/quote-icon-<?php echo $testimonial['type'] == 'gnm' ? 'blue' : 'red' ?>.svg" width="100" class="mb-3" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                            </div>
                            <div class="ps-md-4">
                                <p class="gilroy-regular testionial-cont"><?php echo $testimonial['content'] ?></p>
                                <div class="d-flex align-items-center quote-profile-div pt-2">
                                    <img src="./assets/images/alumini_profile/<?php echo $testimonial['profile_img'] ?>" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                                    <div class="ps-3">
                                        <h6 class="text-black gilroy-bold"><?php echo $testimonial['name'] ?></h6>
                                        <p class="mb-0"><?php echo $testimonial['batch'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<section class="py-4 overflow-hidden d-none">
    <div class="container">
        <h2 class="gilroy-thin mb-4">Latest <span class="gilroy-extrabold">News</span></h2>
        <div class="d-flex justify-content-between align-items-center swipe-more-div py-4">
            <i class='fas fa-caret-left'></i>
            <p class="gilroy-light text-center mb-0"><span>swipe more updates</span></p>
            <i class='fas fa-caret-right'></i>
        </div>
    </div>
    <div class="container-fluid">

        <div class="swiper-container">
            <div class="swiper-wrapper">
                <?php
                $images = [
                    1 => 'slider1.png',
                    2 => 'slider2.png',
                    3 => 'slider3.png',
                    4 => 'slider4.png',
                    5 => 'slider5.png',
                    6 => 'slider1.png',
                    7 => 'slider2.png',
                    8 => 'slider3.png',
                    9 => 'slider4.png',
                    10 => 'slider5.png'
                ];
                $contents = [
                    1 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    2 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    3 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    4 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    5 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    6 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    7 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    8 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    9 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                    10 => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s",
                ];
                foreach ($images as $key => $image) {
                    echo '<div class="swiper-slide">
                            <div class="flip-card">
                                <div class="flip-card-inner">
                                    <div class="flip-card-front">
                                    <img src="./assets/images/' . $image . '" class="img-fluid" alt="Learn Build Achieve with us – Nursing College Banner Quote">
                                    </div>
                                    <div class="flip-card-back">
                                        <p>' . $contents[$key] . '</p>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
                ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- logo slider is now hidden -->
<section class="py-4 overflow-hidden d-none">
    <div class="container-fluid">
        <div class="swiper-container-2">
            <div class="swiper-wrapper">
                <?php
                $images = [
                    'education.png',
                    'nursing.png',
                    'excellence.png',
                    'nurselife.png',
                    'brilliance.png',
                    'education.png',
                    'nursing.png',
                    'excellence.png',
                    'nurselife.png',
                    'brilliance.png'
                ];
                foreach ($images as $image) {
                    echo '<div class="swiper-slide btm-slider"><img src="./assets/images/' . $image . '" alt="Learn Build Achieve with us – Nursing College Banner Quote" ></div>';
                }
                ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>


<!-- your content End -->

<!-- Footer Scripts-->
<?php $this->load->view('includes/footer.php'); ?>
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollegeOrUniversity",
        "name": "St. Joseph's Academy of Nursing",
        "url": "https://academystjosephs.com/",
        "address": {
            "@type": "PostalAddress",
            "addressRegion": "Meghalaya",
            "addressCountry": "IN"
        },
        "description": "St. Joseph's Nursing College in Meghalaya offers B.Sc Nursing and GNM courses with clinical training and expert faculty.",
        "foundingDate": "20XX",

    }
    //"sameAs": [
    //  "https://www.facebook.com/yourpage",
    //  "https://www.instagram.com/yourpage"
    //]
</script>
<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/js/index.js') ?>"></script>