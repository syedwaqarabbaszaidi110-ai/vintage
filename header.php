<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vintage</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.25/dist/lenis.css">
    <link rel="icon" type="image/x-icon" href="assets/images/logo/fav-icon.webp">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/premium-animations.css">
    <link rel="stylesheet" href="assets/css/responcive.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
</head>

<body class="<?php echo basename($_SERVER['PHP_SELF'], '.php'); ?> ">
    <!-- ====== CUSTOM CURSOR ====== -->
    <div class="cursor-outline"></div>
    <div class="cursor-dot"></div>
    <!-- ====== END CUSTOM CURSOR ====== -->

    <!-- ====== 3D SPINNER LOADER ====== -->
    <div id="loader-overlay">
        <div class="spinner">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- ====== END LOADER ====== -->

    <!-- ====== MOBILE NAV ====== -->
    <div class="mobile-nav-overlay"></div>
    <nav class="mobile-nav">
        <div class="row">
            <div class="col-6">
                <div class="site-logo">
                    <a href="./">
                        <img src="assets/images/logo/logo.webp" alt="">
                    </a>
                </div>
            </div>
        </div>
        <div class="col-12">
            <ul>
                <li><a href="javascript:;">Services</a></li>
                <li><a href="javascript:;">Pricing</a></li>
                <li><a href="javascript:;">Testimonials</a></li>
                <li><a href="javascript:;">About Us</a></li>
                <li><a href="javascript:;">Contact Us</a></li>
            </ul>
            <div class="header-btn">
                <a href="telto:+447476971400" class="hover-btn">+44 7476971400</a>
            </div>
        </div>
    </nav>
    <!-- ====== END MOBILE NAV ====== -->

    <div class="wrapper">
        <!-- HEADER START -->
        <header class="header">
            <div class="container">
                <div class="row align-items-center gx-0">
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="site-logo">
                            <a href="./">
                                <img src="assets/images/logo/logo.webp" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block">
                        <div class="header_menu">
                            <ul>
                                <li><a href="javascript:;" class="">Services</a></li>
                                <li><a href="javascript:;" class="">Pricing</a></li>
                                <li><a href="javascript:;" class="">Testimonials</a></li>
                                <li><a href="javascript:;" class="">About Us</a></li>
                                <li><a href="javascript:;" class="">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="header-btn d-none d-lg-block text-right">
                            <a href="telto:+447476971400" class="hover-btn">+44 7476971400</a>
                        </div>
                        <button class="menu-toggle" aria-label="Toggle menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
        </header>
        <!-- HEADER END -->