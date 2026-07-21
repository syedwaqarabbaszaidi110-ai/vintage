<?php
include 'header.php';
$projects = [

    [
        "title" => "Shared Hosting",
        "cat" => "Fast & Affordable Hosting",
        "img" => "assets/images/services/hosting/1.avif"
    ],

    [
        "title" => "Cloud Hosting",
        "cat" => "Scalable Cloud Solutions",
        "img" => "assets/images/services/hosting/2.webp"
    ],

    [
        "title" => "VPS Hosting",
        "cat" => "Dedicated Performance",
        "img" => "assets/images/services/hosting/3.jpg"
    ],

    [
        "title" => "Dedicated Servers",
        "cat" => "Enterprise Hosting",
        "img" => "assets/images/services/hosting/4.jpg"
    ],

    [
        "title" => "Managed WordPress Hosting",
        "cat" => "Optimized WordPress Performance",
        "img" => "assets/images/services/hosting/5.jpg"
    ]

];

$faqs = [

    [
        "q" => "What types of hosting do you provide?",
        "a" => "We offer Shared Hosting, VPS Hosting, Cloud Hosting, Dedicated Servers, and Managed WordPress Hosting."
    ],

    [
        "q" => "Do you provide free SSL certificates?",
        "a" => "Yes. Every hosting package includes a free SSL certificate to keep your website secure."
    ],

    [
        "q" => "Can you migrate my existing website?",
        "a" => "Absolutely. We provide secure website migration with minimal downtime."
    ],

    [
        "q" => "Do you offer daily backups?",
        "a" => "Yes. Automated daily backups are included to protect your website and data."
    ],

    [
        "q" => "Is technical support available 24/7?",
        "a" => "Yes. Our expert support team is available 24 hours a day, 7 days a week."
    ],

    [
        "q" => "Which hosting plan is best for WordPress?",
        "a" => "Our Managed WordPress Hosting is specifically optimized for speed, security, automatic updates, and superior performance."
    ]

];
?>
<!-- ECOMMERCE WEBSITE PAGE START -->

<!-- BANNER START -->
<section class="inner-banner banner" style="position: relative;">
    <div class="banner-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-12">
                    <div class="banner-content-inner">
                        <h6 class="web-title">Web Hosting</h6>

                        <h2 class="web-title">
                            Reliable Web Hosting Services
                        </h2>

                        <p>
                            Launch your website with powerful web hosting solutions designed for businesses of every size. Our hosting services provide blazing-fast performance, 99.9% uptime, advanced security, daily backups, and 24/7 expert support.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- BANNER END -->

<!-- PROJECT SHOWCASE START -->
<section class="wd-projects-section spacing-150">
    <div class="container">
        <div class="row cust-gap justify-content-between align-items-end">
            <div class="col-lg-12 col-12">
                <div class="wd-projects-grid">
                    <h6 class="web-title">
                        Hosting Solutions
                    </h6>

                    <h2 class="web-title">
                        Reliable Hosting Infrastructure for Every Business
                    </h2>
                </div>
            </div>
            <div class="col-lg-10 col-12">
                <div class="wd-projects-grid">
                    <p>
                        Discover our secure hosting solutions including Shared Hosting, VPS Hosting, Cloud Hosting, Dedicated Servers, and Managed WordPress Hosting built to deliver exceptional speed, security, and reliability.
                    </p>
                </div>
            </div>

            <?php foreach ($projects as $i => $p): ?>
                <div class="col-lg-<?php echo $i === 0 ? '12' : '6'; ?> ">
                    <a href="contact.php" class="wd-project-card <?php echo $i === 0 ? 'wd-project-card--feature' : ''; ?>" style="background-image:url('<?php echo htmlspecialchars($p['img']); ?>');">
                        <div class="wd-project-overlay">
                            <div class="wd-project-info">
                                <h6 class="web-title wd-project-cat"><?php echo htmlspecialchars($p['cat']); ?></h6>
                                <h5 class="web-title wd-project-title"><?php echo htmlspecialchars($p['title']); ?></h5>
                            </div>
                            <span class="wd-project-arrow"></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- PROJECT SHOWCASE END -->

<!-- WHY Vintage Design Lab START -->
<section class="wd-why-section">

    <div class="container">
        <div class="row cust-gap align-items-center">

            <div class="col-lg-6">
                <div class="wd-why-media-col">
                    <h3 class="web-title">Why Choose Vintage Design Lab for Web Hosting?</h3>
                    <p>We deliver secure, high-performance hosting solutions backed by enterprise-grade infrastructure, SSD storage, automatic backups, advanced security, and expert technical support. Whether you're running a personal website, an online store, or a large business platform, our hosting services ensure your website remains fast, secure, and always online.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">Lightning Fast Performance</h6>
                                <p>SSD-powered servers, optimized caching, and premium hardware ensure faster website loading times.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">99.9% Uptime Guarantee</h6>
                                <p>Reliable infrastructure keeps your website available around the clock with maximum uptime.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Advanced Security</h6>
                                <p>Free SSL certificates, malware protection, firewalls, DDoS protection, and daily automated backups.</p>
                            </div>
                        </li>
                    </ul>

                    <div class="website-btn have-btn">
                        <a href="contact.php" class="hover-btn">
                            Start Your Project
                        </a>
                    </div>
                </div>

            </div>
            <div class="col-lg-6">
                <div class="wd-why-media">
                    <div class="wd-why-media-img" style="background-image:url('assets/images/services/hosting/about.avif');"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- WHY Vintage Design Lab END -->

<!-- PROCESS STRIP START -->
<section class="services-process-section spacing-150 about position-relative">
    <div class="container">
        <div class="row cust-gap justify-content-center">
            <div class="col-lg-7 text-center">
                <h2 class="web-title">Our Hosting Setup Process</h2>
                <p>A simple and efficient process to get your website online quickly with secure and high-performance hosting.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Choose Your Hosting Plan</h5>
                            <p>Select the perfect hosting package based on your website size and business needs.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Domain & Server Setup</h5>
                            <p>Connect your domain and configure your hosting environment with optimal settings.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Website Migration</h5>
                            <p>Transfer your existing website safely with zero data loss and minimal downtime.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Launch & Support</h5>
                            <p>Go live with confidence while our support team monitors performance and security.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FAQ START -->
<section class="services-faq-section">
    <div class="container">
        <div class="row cust-gap ">
            <div class="col-lg-12">
                <div class="faqs-head text-center">
                    <h6 class="web-title">Hosting FAQs</h6>
                    <h2 class="web-title">Frequently Asked Questions</h2>
                    <p>Find answers to the most common questions about our web hosting services, server performance, website security, and support.</p>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="accordion faq-accordion" id="servicesFaqAccordion">
                    <?php foreach ($faqs as $i => $f): ?>
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header" id="faqHeading<?php echo $i; ?>">
                                <button class="accordion-button faq-btn <?php echo $i === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?php echo $i; ?>" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="faqCollapse<?php echo $i; ?>">
                                    <?php echo htmlspecialchars($f['q']); ?>
                                    <span class="faq-btn-icon"></span>
                                </button>
                            </h2>
                            <div id="faqCollapse<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" aria-labelledby="faqHeading<?php echo $i; ?>" data-bs-parent="#servicesFaqAccordion">
                                <div class="accordion-body faq-body">
                                    <p><?php echo htmlspecialchars($f['a']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FAQ END -->


<section class="have spacing-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-12">
                <div class="have-content text-center">
                    <h2 class="web-title">Ready to Launch Your Website?</h2>
                    <p>Choose Vintage Design Lab for secure, high-speed web hosting backed by expert support, enterprise-grade infrastructure, daily backups, and maximum uptime to keep your business growing online.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Get Started with Hosting</span>
                            <span class="btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 20 17" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.72 0.21934C10.8606 0.0788896 11.0512 0 11.25 0C11.4488 0 11.6394 0.0788896 11.78 0.21934L19.28 7.71934C19.4205 7.85997 19.4993 8.05059 19.4993 8.24934C19.4993 8.44809 19.4205 8.63871 19.28 8.77934L11.78 16.2793C11.7113 16.353 11.6285 16.4121 11.5365 16.4531C11.4445 16.4941 11.3452 16.5162 11.2445 16.5179C11.1438 16.5197 11.0438 16.5012 10.9504 16.4635C10.857 16.4257 10.7722 16.3696 10.701 16.2984C10.6297 16.2272 10.5736 16.1423 10.5359 16.0489C10.4982 15.9555 10.4796 15.8555 10.4814 15.7548C10.4832 15.6541 10.5052 15.5548 10.5462 15.4628C10.5872 15.3708 10.6463 15.288 10.72 15.2193L16.94 8.99934H0.75C0.551088 8.99934 0.360322 8.92032 0.21967 8.77967C0.0790175 8.63902 0 8.44825 0 8.24934C0 8.05043 0.0790175 7.85966 0.21967 7.71901C0.360322 7.57836 0.551088 7.49934 0.75 7.49934H16.94L10.72 1.27934C10.5795 1.13871 10.5007 0.948091 10.5007 0.74934C10.5007 0.550589 10.5795 0.359965 10.72 0.21934Z" fill="white" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ECOMMERCE WEBSITE PAGE END -->

<?php include 'footer.php'; ?>