<footer id="footer" class="footer">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-12 footer-about">
                <a href="<?php echo base_url(); ?>" class="logo d-flex align-items-center">
                    <img src="<?php echo base_url('assets/img/mms-logo-gold.png') ?>" alt="">
                </a>
                <!-- <p>Cras fermentum odio eu feugiat lide par naso tierra. Justo eget nada terra videa magna derita valies darta
                    donna mare fermentum iaculis eu non diam phasellus.</p> -->
                <div class="social-links d-flex mt-4">
                    <a href="https://x.com/_media_matic"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.facebook.com/mediamatic.studio1"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/mediamaticstudio/"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.linkedin.com/company/media-matic-studio"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-6 footer-links">
                <h4>Useful Links</h4>
                <ul>
                    <li><a href="<?php echo !empty($is_service_page) ? base_url() : '#' ?>">Home</a></li>
                    <li><a href="<?php echo !empty($is_service_page) ? base_url('#about') : '#about' ?>">About us</a></li>
                    <li><a href="<?php echo !empty($is_service_page) ? base_url('#brandManagement') : '#brandManagement' ?>">Brand Management</a></li>
                    <li><a href="<?php echo !empty($is_service_page) ? base_url('#services') : '#services' ?>">Services</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-6 footer-links">
                <h4>Our Services</h4>
                <ul>
                    <li><a href="<?php echo base_url('service/content-management') ?>">Content Management</a></li>
                    <li><a href="<?php echo base_url('service/animation-video') ?>">2D & 3D Animation</a></li>
                    <li><a href="<?php echo base_url('service/website-development') ?>">Web Development</a></li>
                    <li><a href="<?php echo base_url('service/digital-marketing') ?>">Digital Marketing</a></li>
                    <li><a href="<?php echo base_url('service/web-hosting') ?>">Web Hosting</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                <h4>Corporate Office</h4>
                <p>COVAI TECH PARK, Site No: 90, Kovai Thiru Nagar, Kalapatty Village, Coimbatore - 641 014</p>
                <br>

                <h4>Branch Office</h4>
                <p>Civil Aerodrome  post, No. 97, Dr Jaganathanagar, Coimbatore - 641 014</p>
                <p class="mt-4"><strong>Office Direct:</strong> <span> 0422-4772362</span></p>
                <p class="mt-4"><strong>Office Mobile:</strong> <span> +91 96295 93615</span></p><br>
                <p><strong>US Toll Free Number:</strong> <span> (+1) (888) 219 5755</span></p>
                <p><strong>Email:</strong> <span>support@mediamaticstudio.com</span></p>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">MediaMatic</strong> <span>All Rights Reserved</span></p>
        <div class="credits">
            Designed by <a href="<?php echo  base_url(); ?>">MediaMatic Solution</a>
        </div>
    </div>

</footer>

<!-- whatsapp icon -->
<!-- <div class="whatsapp-container">
    <a href="https://api.whatsapp.com/send?phone=919150160688&amp;amptext=Hi" target="_blank">
        <img src="<?php echo base_url('assets/img/whatsapp.png'); ?>" alt="Chat on WhatsApp" width="60" height="60">
    </a>
</div> -->

<!-- Scroll Top -->
<!-- <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i>
</a> -->
<!-- WhatsApp Icon -->
<div class="whatsapp-container">
    <a href="https://api.whatsapp.com/send?phone=919150160688&text=Hi" target="_blank">
        <img src="<?php echo base_url('assets/img/whatsapp.png'); ?>" 
             alt="Chat on WhatsApp" width="60" height="60">
    </a>
</div>

<!-- Start of Tawk.to Script -->
<script type="text/javascript">
var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
(function () {
    var s1 = document.createElement("script"),
        s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/67d523dba66ab5190dc5917a/1imc98590';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
</script>
<!-- End of Tawk.to Script -->


<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/php-email-form/validate.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/aos/aos.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?php echo base_url('assets/vendor/isotope-layout/isotope.pkgd.min.js') ?>"></script>

<!-- Main JS File -->
<script src="<?php echo base_url('assets/js/main.js') ?>"></script>