<?php
include 'header.php';
$projects = [

    [
        "title" => "Food Delivery App",
        "cat"   => "Android & iOS Development",
        "img"   => "assets/images/services/app/app.jpg",
    ],

    [
        "title" => "Healthcare Mobile App",
        "cat"   => "Custom App Development",
        "img"   => "assets/images/services/app/healthcare.webp",
    ],

    [
        "title" => "Ecommerce Shopping App",
        "cat"   => "Flutter App Development",
        "img"   => "assets/images/services/app/ecommerce.webp",
    ],

    [
        "title" => "Finance Mobile App",
        "cat"   => "UI/UX & App Design",
        "img"   => "assets/images/services/app/finance.webp",
    ],

    [
        "title" => "Business Management App",
        "cat"   => "Enterprise Mobile Solutions",
        "img"   => "assets/images/services/app/enterprise.webp",
    ],

];

$faqs = [

    [
        "q" => "Which mobile platforms do you develop for?",
        "a" => "We build Android, iOS, Flutter, React Native, and cross-platform mobile applications."
    ],

    [
        "q" => "Can you build custom business apps?",
        "a" => "Yes. We create fully customized mobile applications tailored to your business needs and workflow."
    ],

    [
        "q" => "Do you publish apps on the App Store and Google Play?",
        "a" => "Yes. We handle complete app submission and deployment for both Apple App Store and Google Play Store."
    ],

    [
        "q" => "How long does mobile app development take?",
        "a" => "Depending on complexity, most mobile apps are completed within 6 to 16 weeks."
    ],

    [
        "q" => "Do you provide app maintenance?",
        "a" => "Yes. We offer regular updates, security patches, bug fixes, and ongoing technical support."
    ],

    [
        "q" => "Can you redesign an existing mobile app?",
        "a" => "Absolutely. We improve existing apps with modern UI/UX design, better performance, and new features."
    ],

    [
        "q" => "Will my app be scalable?",
        "a" => "Yes. Every application is developed using scalable architecture to support future growth and additional features."
    ]

];
?>
<!-- ECOMMERCE WEBSITE PAGE START -->

<!-- BANNER START -->
<section class="inner-banner banner" style="position: relative;">
    <div class="banner-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 col-12">
                    <div class="banner-content-inner">
                        <h6 class="web-title">App Development</h6>
                        <h2 class="web-title">Smart App Development</h2>
                        <p>Transform your business ideas into powerful mobile applications with our custom app development services. We design and develop secure, scalable, and user-friendly Android, iOS, and cross-platform apps that deliver exceptional user experiences and business growth.</p>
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
            <div class="col-lg-12">
                <div class="wd-projects-grid">
                    <h6 class="web-title">Recent Projects</h6>
                    <h2 class="web-title">Mobile Apps Designed to Deliver Exceptional User Experiences</h2>
                </div>
            </div>
            <div class="col-lg-10">
                <div class="wd-projects-grid">
                    <p>Explore our portfolio of Android apps, iOS applications, Flutter apps, ecommerce apps, healthcare platforms, and enterprise mobile solutions developed for businesses across multiple industries. </p>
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
<section class="wd-why-section ">

    <div class="container">
        <div class="row cust-gap align-items-center">
            <div class="col-lg-6">
                <div class="wd-why-media-col">
                    <h3 class="web-title">Why Choose Vintage Design Lab for App Development?</h3>
                    <p>We specialize in building custom Android, iOS, and cross-platform mobile applications that combine beautiful design with high performance. From startups to enterprises, we develop scalable apps that engage users and accelerate business growth.</p>
                    <p>Whether you need an ecommerce app, booking platform, healthcare application, fintech solution, or enterprise mobile app, our experienced developers deliver secure, fast, and feature-rich mobile experiences.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">Custom Mobile Apps</h6>
                                <p>Tailor-made Android and iOS applications designed specifically for your business goals.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">Modern UI/UX Design</h6>
                                <p>Beautiful, intuitive interfaces that improve user engagement and customer satisfaction.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Scalable & Secure</h6>
                                <p>High-performance applications built with modern technologies, security best practices, and future scalability.</p>
                            </div>
                        </li>
                    </ul>

                    <div class="website-btn have-btn">
                        <a href="javascript:;" class="hover-btn">
                            Start Your Project
                        </a>
                    </div>
                </div>

            </div>
            <div class="col-lg-6">
                <div class="wd-why-media">
                    <div class="wd-why-media-img" style="background-image:url('assets/images/services/app/about.jpg');"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- WHY Vintage Design Lab END -->

<!-- PROCESS STRIP START -->
<section class="services-process-section about position-relative spacing-150">
    <div class="container">
        <div class="row cust-gap justify-content-center">
            <div class="col-lg-10 text-center">
                <h2 class="web-title">Our App Development Process</h2>
                <p>A proven development process that transforms your app idea into a successful mobile application.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Discovery & Planning</h5>
                            <p>Understanding your business goals, users, and project requirements.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">UI/UX Design</h5>
                            <p>Creating interactive wireframes and beautiful mobile app designs.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">App Development</h5>
                            <p>Developing secure Android, iOS, and cross-platform applications using modern technologies.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Testing & Launch</h5>
                            <p>Quality assurance, performance testing, App Store deployment, and ongoing maintenance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- PROCESS STRIP END -->

<!-- FAQ START -->
<section class="services-faq-section">
    <div class="container">
        <div class="row cust-gap ">
            <div class="col-lg-12">
                <div class="faqs-head text-center">
                    <h6 class="web-title">App Development FAQs</h6>
                    <h2 class="web-title">Frequently Asked Questions</h2>
                    <p>Find answers to common questions about mobile app development, Android apps, iOS applications, Flutter development, pricing, timelines, and ongoing support.</p>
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
                    <h2 class="web-title">Ready to Build Your Mobile App?</h2>
                    <p>Partner with Vintage Design Lab to create high-performance Android and iOS applications that deliver exceptional user experiences, drive business growth, and keep your customers connected anytime, anywhere.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Start Your App Development Project</span>
                            <span class="btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 20 17" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.72 0.21934C10.8606 0.0788896 11.0512 0 11.25 0C11.4488 0 11.6394 0.0788896 11.78 0.21934L19.28 7.71934C19.4205 7.85997 19.4993 8.05059 19.4993 8.24934C19.4993 8.44809 19.4205 8.63871 19.28 8.77934L11.78 16.2793C11.7113 16.353 11.6285 16.4121 11.5365 16.4531C11.4445 16.4941 11.3452 16.5162 11.2445 16.5179C11.1438 16.5197 11.0438 16.5012 10.9504 16.4635C10.857 16.4257 10.7722 16.3696 10.701 16.2984C10.6297 16.2272 10.5736 16.1423 10.5359 16.0489C10.4982 15.9555 10.4796 15.8555 10.4814 15.7548C10.4832 15.6541 10.5052 15.5548 10.5462 15.4628C10.5872 15.3708 10.6463 15.288 10.72 15.2193L16.94 8.99934H0.75C0.551088 8.99934 0.360322 8.92032 0.21967 8.77967C0.0790175 8.63902 0 8.44825 0 8.24934C0 8.05043 0.0790175 7.85966 0.21967 7.71901C0.360322 7.57836 0.551088 7.49934 0.75 7.49934H16.94L10.72 1.27934C10.5795 1.13871 10.5007 0.948091 10.5007 0.74934C10.5007 0.550589 10.5795 0.359965 10.72 0.21934Z" fill="black" />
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