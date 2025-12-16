<?php 
    $CI =& get_instance();
    $first_segment = $CI->uri->segment(1);
    $is_service_page = $first_segment == 'service' ? true : false;
?>
<header id="header" class="header d-flex align-items-center fixed-top">
    <div
        class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="<?php echo base_url(); ?>" class="logo d-flex align-items-center me-auto me-xl-0">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <img src="<?php echo base_url('assets/img/mms-logo-gold.png') ?>" alt="">
            <!-- <h1 class="sitename">Strategy</h1> -->
        </a>
        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="<?php echo $is_service_page ? base_url() : '#hero' ?>" class="<?php echo $is_service_page != 'service' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?php echo $is_service_page ? base_url('#about') : '#about' ?>">About</a></li>
                <li><a href="<?php echo $is_service_page ? base_url('#brandManagement') : '#brandManagement' ?>">Brand Management</a></li>
                <!-- <li><a href="#services">Services</a></li> -->
                <li class="dropdown"><a href="javascript:"><span class="<?php echo $is_service_page == 'service' ? 'active' : '' ?>">Services</span> <i class="bi bi-chevron-down toggle-dropdown <?php echo $is_service_page == 'service' ? 'active' : '' ?>"></i></a>
                    <ul>
                        <li><a href="<?php echo base_url('service/content-management') ?>">Content Management</a></li>
                        <li><a href="<?php echo base_url('service/animation-video') ?>">2D & 3D Animation Videos</a></li>
                        <li><a href="<?php echo base_url('service/website-development') ?>">Website Development & Designing</a></li>
                        <li><a href="<?php echo base_url('service/digital-marketing') ?>">Digital Marketing</a></li>
                        <li><a href="<?php echo base_url('service/web-hosting') ?>">Web Hosting</a></li>

                    </ul>
                </li>
                <li><a href="<?php echo $is_service_page ? base_url('#team') : '#team' ?>">Team</a></li>

                <li><a href="<?php echo $is_service_page ? base_url('#contact') : '#contact' ?>">Contact</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" id="" target="_blank" href="https://www.paypal.com/ncp/payment/Q54LAB9Y3BBLS">Pay Now</a>

    </div>
</header>