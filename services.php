<?php
include 'header.php';
$services = [
    [
        "title" => "Web Development",
        "slug"  => "web-development.php",
        "tag"   => "Custom Websites",
        "desc"  => "Fast, secure, and scalable websites built from the ground up around your goals — from simple brochure sites to complex web applications.",
        "points" => ["Responsive design", "Clean, maintainable code", "SEO-ready structure"],
    ],
    [
        "title" => "Ecommerce Website",
        "slug"  => "ecommerce-website.php",
        "tag"   => "Online Stores",
        "desc"  => "Conversion-focused online stores with smooth checkout flows, secure payments, and inventory tools that make selling online effortless.",
        "points" => ["Secure payment gateways", "Mobile-first checkout", "Inventory & order management"],
    ],
    [
        "title" => "App Development",
        "slug"  => "app-development.php",
        "tag"   => "iOS & Android Apps",
        "desc"  => "Custom mobile app development for iOS and Android with intuitive UI, high performance, and scalable architecture tailored to your business needs.",
        "points" => [
            "Native & Cross-Platform Apps",
            "Modern UI/UX Design",
            "API Integration & Maintenance"
        ],
    ],
    [
        "title" => "Content Writing",
        "slug"  => "content-writing.php",
        "tag"   => "Copy & Content",
        "desc"  => "Clear, persuasive copy for websites, blogs, and marketing campaigns — written to match your brand voice and hold your reader's attention.",
        "points" => ["Website & blog copy", "SEO-friendly writing", "Brand tone & voice"],
    ],
    [
        "title" => "Logo Design",
        "slug"  => "logo-design.php",
        "tag"   => "Visual Identity",
        "desc"  => "Distinctive, memorable logos that give your brand a strong first impression across print, digital, and social platforms.",
        "points" => ["Custom concepts", "Multiple file formats", "Unlimited revisions"],
    ],
    [
        "title" => "CV Writing",
        "slug"  => "cv-writing.php",
        "tag"   => "Career Documents",
        "desc"  => "Professionally structured CVs and resumes that highlight your strengths and get you noticed by recruiters and hiring managers.",
        "points" => ["ATS-friendly formatting", "Industry-specific keywords", "Cover letter add-on"],
    ],
    [
        "title" => "Animation",
        "slug"  => "animation.php",
        "tag"   => "Motion Graphics",
        "desc"  => "Engaging 2D animation and motion graphics for explainer videos, social content, and product demos that keep people watching.",
        "points" => ["Explainer videos", "Social media motion", "Storyboarding included"],
    ],
    [
        "title" => "Branding",
        "slug"  => "branding.php",
        "tag"   => "Brand Identity",
        "desc"  => "A complete brand system — colors, typography, guidelines, and assets — so every touchpoint feels consistent and unmistakably you.",
        "points" => ["Brand guidelines", "Color & typography system", "Marketing collateral"],
    ],
    [
        "title" => "SEO",
        "slug"  => "seo.php",
        "tag"   => "Search Visibility",
        "desc"  => "On-page and technical SEO that helps your website rank higher, load faster, and turn search traffic into real customers.",
        "points" => ["Keyword & technical audit", "On-page optimisation", "Monthly performance reports"],
    ],
    [
        "title" => "Hosting",
        "slug"  => "hosting.php",
        "tag"   => "Managed Hosting",
        "desc"  => "Reliable, secure, and fully managed hosting with regular backups and monitoring — so your website stays fast and online, always.",
        "points" => ["99.9% uptime", "Daily backups", "SSL & security monitoring"],
    ],
];

$faqs = [
    [
        "q" => "What services does Vintage Design Lab offer?",
        "a" => "We offer web development, ecommerce websites, content writing, logo design, CV writing, animation, branding, SEO, and managed hosting — everything you need to build and grow your online presence under one roof."
    ],
    [
        "q" => "How long does a typical website project take?",
        "a" => "Most brochure websites are delivered in 2–4 weeks, while ecommerce or custom web applications typically take 4–8 weeks depending on scope. We'll give you a clear timeline before work begins."
    ],
    [
        "q" => "Do you provide hosting and ongoing support after launch?",
        "a" => "Yes. We offer managed hosting with daily backups, uptime monitoring, and SSL, along with ongoing maintenance plans so your site stays fast, secure, and up to date long after launch."
    ],
    [
        "q" => "Can you redesign or improve my existing website?",
        "a" => "Absolutely. We regularly audit and rebuild existing sites to improve speed, design, and conversion rate, while keeping the content and structure your visitors already know."
    ],
    [
        "q" => "Do you offer SEO along with web design?",
        "a" => "Yes, every website we build starts with SEO-ready structure, and we offer ongoing SEO packages covering keyword strategy, technical fixes, and monthly reporting to grow your search rankings."
    ],
    [
        "q" => "Can I combine multiple services, like branding and a website?",
        "a" => "Definitely — most clients combine branding, web development, and content writing so the logo, copy, and site all launch together with one consistent identity."
    ],
    [
        "q" => "How much does a project usually cost?",
        "a" => "Pricing depends on scope — a simple website costs less than a full ecommerce build or brand system. Share your requirements and we'll send a clear, itemised quote with no hidden fees."
    ],
];
?>
<!-- SERVICES PAGE START -->

<!-- BANNER START -->
<section class="inner-banner banner" style="position: relative;">
    <div class="trail-images">
        <img class="brand-trail" src="assets/images/landing/HOVER-1.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/HOVER-2.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work1.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work2.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work3.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work4.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work5.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work6.webp" alt="">
        <img class="brand-trail" src="assets/images/landing/work7.webp" alt="">

    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="banner-content-inner">
                    <h6 class="web-title">What We Do</h6>
                    <h1 class="web-title">Services</h1>
                    <p>From your first logo sketch to a fully hosted, search-ready website — Vintage Design Lab covers every step, under one team.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- BANNER END -->

<!-- SERVICES INTRO START -->
<section class="services-intro-section spacing-60 pb-0">
    <div class="container">
        <div class="row cust-gap align-items-center">
            <div class="col-xl-7 col-lg-8 col-md-12 col-12">
                <h2 class="web-title">Digital Success Starts</h2>
            </div>
            <div class="col-xl-5 col-lg-4 col-10">
                <p>Whether you need one service or a complete brand overhaul, our specialists work together so nothing falls through the cracks — and every deliverable actually fits together.</p>
            </div>
        </div>
    </div>
</section>
<!-- SERVICES INTRO END -->

<!-- SERVICES GRID START -->
<section class="services-grid-section spacing-100">
    <div class="container">
        <div class="row cust-gap">
            <?php foreach ($services as $i => $s): ?>
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12">
                    <div class="service-card">
                        <div class="service-card-top">
                            <span class="service-card-index">0<?php echo $i + 1; ?></span>
                            <h6 class="web-title service-card-tag"><?php echo htmlspecialchars($s['tag']); ?></h6>
                        </div>
                        <h5 class="web-title service-card-title"><?php echo htmlspecialchars($s['title']); ?></h5>
                        <p class="service-card-desc"><?php echo htmlspecialchars($s['desc']); ?></p>
                        <ul class="service-card-points">
                            <?php foreach ($s['points'] as $pt): ?>
                                <li><?php echo htmlspecialchars($pt); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?php echo htmlspecialchars($s['slug']); ?>" class="service-card-link">
                            <span>Learn more</span>
                            <i class="service-card-link-arrow"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- SERVICES GRID END -->

<section class="pricing">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pricing-head text-center">
                    <h2 class="web-title">Our Affordable Pricing</h2>
                    <p>Vintage Design Lab Design lab is a global creative studio creafting thoughtful digital expereinces , bold brands, and stunning visuals that inspire and make impact</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="portfolio-btns">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo" type="button" role="tab" aria-controls="logo" aria-selected="true">Logo</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="one-tab" data-bs-toggle="tab" data-bs-target="#one" type="button" role="tab" aria-controls="one" aria-selected="false">Web Design</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="two-tab" data-bs-toggle="tab" data-bs-target="#two" type="button" role="tab" aria-controls="two" aria-selected="false">E-Commerce</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="branding-tab" data-bs-toggle="tab" data-bs-target="#branding" type="button" role="tab" aria-controls="branding" aria-selected="false">Branding</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">SEO</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="video-tab" data-bs-toggle="tab" data-bs-target="#video" type="button" role="tab" aria-controls="video" aria-selected="false">Video Animation</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="content-tab" data-bs-toggle="tab" data-bs-target="#content" type="button" role="tab" aria-controls="content" aria-selected="false">Content Writing</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="marketing-tab" data-bs-toggle="tab" data-bs-target="#marketing" type="button" role="tab" aria-controls="marketing" aria-selected="false">Marketing</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="tab-content port-items-main" id="myTabContent">

                    <!-- ===== LOGO (matches reference screenshot) ===== -->
                    <div class="tab-pane fade show active" id="logo" role="tabpanel" aria-labelledby="logo-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">

                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header">
                                            <span>Bronze Logo</span>
                                            <div class="pricing">
                                                <h5>£ 25</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Bronze Logo</span>
                                            <div class="pricing">
                                                <h5>£ 25</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Bronze Logo</span>
                                            <div class="pricing">
                                                <h5>£ 25</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                                <li>Consectetur adipiscing elit, sed do</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>

                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    </div>

                    <!-- ===== WEB DESIGN (your real content) ===== -->
                    <div class="tab-pane fade" id="one" role="tabpanel" aria-labelledby="one-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">

                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header">
                                            <span>Startup Website</span>
                                            <div class="pricing">
                                                <h5>£699</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>5 Pages Website</li>
                                                <li>3 Banner Design</li>
                                                <li>Mobile Responsive</li>
                                                <li>5 Stock Photos</li>
                                                <li>1 jQuery Slider Banner</li>
                                                <li>FREE Google Friendly Sitemap</li>
                                                <li>48 to 72 hours TAT</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Professional Website</span>
                                            <div class="pricing">
                                                <h5>£1199</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>10 Unique Pages Website</li>
                                                <li>CMS / Admin Panel Support</li>
                                                <li>5 Banner Designs</li>
                                                <li>Mobile Responsive</li>
                                                <li>8 Stock images</li>
                                                <li>1 jQuery Slider Banner</li>
                                                <li>FREE Google Friendly Sitemap</li>
                                                <li>48 to 72 hours TAT</li>
                                                <li>Complete Deployment</li>
                                                <li>3 Social Media Pages Setup (any 3)</li>
                                                <li>3 Business Emails</li>
                                                <li>Social Media Integration</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Elite Website</span>
                                            <div class="pricing">
                                                <h5>£1799</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Upto 20 Unique Pages Website</li>
                                                <li>Conceptual and Dynamic Website</li>
                                                <li>Mobile Responsive</li>
                                                <li>Online Reservation/Appointment Tool (Optional)</li>
                                                <li>Online Payment Integration (Optional)</li>
                                                <li>Custom Forms</li>
                                                <li>Lead Capturing Forms (Optional)</li>
                                                <li>Striking Hover Effects</li>
                                                <li>Newsletter Subscription (Optional)</li>
                                                <li>Newsfeed Integration</li>
                                                <li>Social Media Integration</li>
                                                <li>Search Engine Submission</li>
                                                <li>5 Stock Photos</li>
                                                <li>3 Unique Banner Design</li>
                                                <li>1 jQuery Slider Banner</li>
                                                <li>48 to 72 hours TAT</li>
                                                <li>Complete Deployment</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Corporate Website</span>
                                            <div class="pricing">
                                                <h5>£2999</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>30 to 40 Pages Website</li>
                                                <li>Custom Made, Interactive, Dynamic High End Design</li>
                                                <li>Custom WP (or) Custom PHP Development</li>
                                                <li>1 jQuery Slider Banner</li>
                                                <li>Up to 10 Custom Made Banner Designs</li>
                                                <li>10 Stock Images</li>
                                                <li>Unlimited Revisions</li>
                                                <li>Special Hoover Effects</li>
                                                <li>Content Management System (CMS)</li>
                                                <li>Online Appointment/Scheduling/Online Ordering Integration (Optional)</li>
                                                <li>Online Payment Integration (Optional)</li>
                                                <li>Multi Lingual (Optional)</li>
                                                <li>Custom Dynamic Forms (Optional)</li>
                                                <li>Signup Area (For Newsletters, Offers etc.)</li>
                                                <li>Search Bar</li>
                                                <li>Live Feeds of Social Networks integration (Optional)</li>
                                                <li>Mobile Responsive</li>
                                                <li>FREE 5 Years Domain Name</li>
                                                <li>Free Google Friendly Sitemap</li>
                                                <li>Search Engine Submission</li>
                                                <li>Industry Specified Team of Expert Designers and Developers</li>
                                                <li>Complete Deployment</li>
                                                <li>Dedicated Accounts Manager</li>
                                                <li>100% Ownership Rights</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <!-- ===== E-COMMERCE (your real content) ===== -->
                    <div class="tab-pane fade" id="two" role="tabpanel" aria-labelledby="two-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">

                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header">
                                            <span>Startup Website</span>
                                            <div class="pricing">
                                                <h5>£899</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Customized Design</li>
                                                <li>Up-To 50 Products</li>
                                                <li>Content Management System (CMS)</li>
                                                <li>Shopping Cart Integration</li>
                                                <li>Payment Module Integration</li>
                                                <li>Easy Product Search</li>
                                                <li>Dedicated Designer Developer</li>
                                                <li>Unlimited Revisions</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Professional Website</span>
                                            <div class="pricing">
                                                <h5>£1499</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Customized Design</li>
                                                <li>Up-To 100 - 250 Products</li>
                                                <li>Content Management System (CMS)</li>
                                                <li>Full Shopping Cart Integration</li>
                                                <li>Payment Module Integration</li>
                                                <li>Easy Product Search</li>
                                                <li>Product Reviews</li>
                                                <li>5 Promotional Banners</li>
                                                <li>Team Of Expert Designers Developers</li>
                                                <li>Unlimited Revisions</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Elite Website</span>
                                            <div class="pricing">
                                                <h5>£2499</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Unlimited Pages Website with Unique Design</li>
                                                <li>5 Custom Logo Design</li>
                                                <li>CMS / Backend Adminstrative System</li>
                                                <li>Upto 250 - 1000 Products</li>
                                                <li>FREE Unlimited Revisions</li>
                                                <li>Custom Shopping Cart Integration</li>
                                                <li>Multiple Payment Module Integration</li>
                                                <li>Multiple Shipping Module Integration</li>
                                                <li>Product Ratings Reviews</li>
                                                <li>Sales Inventory Management System</li>
                                                <li>Multiple Currency Support</li>
                                                <li>Customer Login Area (Sign-Up Sign-In)</li>
                                                <li>Mobile Responsive</li>
                                                <li>Social Media Designs (Facebook, Twitter, Youtube)</li>
                                                <li>Dedicated Team of Expert Designers Developers</li>
                                                <li>Dedicated Project Manager</li>
                                                <li>News Letter Subscription</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header">
                                            <span>Advance Website</span>
                                            <div class="pricing">
                                                <h5>£3999</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Custom designed Homepage (3x concepts)</li>
                                                <li>20 Custom designed Inner pages</li>
                                                <li>Interactive and Dynamic Website Design</li>
                                                <li>Unlimited Products with Unlimited Categories</li>
                                                <li>Upto 20 Categories</li>
                                                <li>25 Premium Stock Photos</li>
                                                <li>15 Promotional Banners</li>
                                                <li>2 Landing Pages Design</li>
                                                <li>Interactive jQuery Slider</li>
                                                <li>Customer Login/Signup Area</li>
                                                <li>Complete Database Creation</li>
                                                <li>Live Chat/Bot Chat Integration (Optional)</li>
                                                <li>Shipping Merchant Integration</li>
                                                <li>Multi-Currency Support (Optional)</li>
                                                <li>Dropshipping Integration (Optional)</li>
                                                <li>Content Management System</li>
                                                <li>Sales Inventory Management</li>
                                                <li>Manage orders (track order, billing history, order status, automated invoicing)</li>
                                                <li>Product offers (wish-list, discount options, coupon codes)</li>
                                                <li>Multiple Product variation (Color, Size, Quantity, and other attributes)</li>
                                                <li>Intelligent search system with filtering options (search by price, categories, Styles, etc)</li>
                                                <li>Product sorting (Newest, Featured, Popular, Best Seller)</li>
                                                <li>Product rating reviews</li>
                                                <li>Easy Product Search</li>
                                                <li>Full Shopping Cart Integration</li>
                                                <li>Payment Module Integration</li>
                                                <li>Guest Checkout</li>
                                                <li>Social Media Integration (Facebook, Twitter, LinkedIn)</li>
                                                <li>3rd Party API Integration</li>
                                                <li>1 year free hosting</li>
                                                <li>1 year free domain registration</li>
                                                <li>SEO friendly coding (Meta-tags, Meta Titles, Meta Description, Keywords, W3C compliant etc)</li>
                                                <li>On-page SEO configuration</li>
                                                <li>Search Engine Indexing (Google, Yahoo, Bing, etc)</li>
                                                <li>Cross platform (Desktop, iPhone, Android, etc) responsive compatibility</li>
                                                <li>Cross browser (Chrome, Firefox, Safari, etc) compatibility</li>
                                                <li>Email Marketing Campaigns</li>
                                                <li>Fast Load Time</li>
                                                <li>Security plugins</li>
                                                <li>W3C Certified HTML</li>
                                                <li>Google Friendly Sitemap</li>
                                                <li>Google Analytic Installation</li>
                                                <li>Google Webmaster Tool</li>
                                                <li>Complete Deployment</li>
                                                <li>5 Business Email Address</li>
                                                <li>180 Days Free Maintenance (Post-launch support)</li>
                                                <li>How-to-use Training Manual for CMS</li>
                                                <li>Industry Specified Team of Expert Designers and Developers</li>
                                                <li>Dedicated Account Manager</li>
                                                <li>24/7 Customer Support</li>
                                                <li>Unlimited Revisions</li>
                                                <li>100% Ownership Rights</li>
                                                <li>Marketplace Development - (£749)</li>
                                                <li>30 Seconds Explainer Video - (£349)</li>
                                                <li>100% Satisfaction Guarantee</li>
                                                <li>100% Unique Design Guarantee</li>
                                                <li>100% Money Back Guarantee *</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Order Now</a></div>
                                    </div>
                                </div>

                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="branding" role="tabpanel" aria-labelledby="branding-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header"><span>Basic Branding</span>
                                            <div class="pricing">
                                                <h5>£ 149</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Logo + Brand Colors</li>
                                                <li>Basic Style Guide</li>
                                                <li>2 Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Standard Branding</span>
                                            <div class="pricing">
                                                <h5>£ 299</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Logo + Full Brand Kit</li>
                                                <li>Typography + Color System</li>
                                                <li>Business Card Design</li>
                                                <li>5 Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Premium Branding</span>
                                            <div class="pricing">
                                                <h5>£ 599</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Complete Brand Identity</li>
                                                <li>Social Media Kit</li>
                                                <li>Stationery Design</li>
                                                <li>Unlimited Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header"><span>Starter SEO</span>
                                            <div class="pricing">
                                                <h5>£ 199/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>On-page SEO (5 pages)</li>
                                                <li>Keyword Research</li>
                                                <li>Monthly Report</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Growth SEO</span>
                                            <div class="pricing">
                                                <h5>£ 399/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>On-page + Technical SEO</li>
                                                <li>Content Optimization</li>
                                                <li>Link Building (10/mo)</li>
                                                <li>Bi-Weekly Report</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Enterprise SEO</span>
                                            <div class="pricing">
                                                <h5>£ 799/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>Full Site SEO Overhaul</li>
                                                <li>Competitor Analysis</li>
                                                <li>Link Building (25/mo)</li>
                                                <li>Dedicated SEO Manager</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="video" role="tabpanel" aria-labelledby="video-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header"><span>Basic Animation</span>
                                            <div class="pricing">
                                                <h5>£ 249</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>30 Sec Explainer Video</li>
                                                <li>Basic Script Writing</li>
                                                <li>2 Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Standard Animation</span>
                                            <div class="pricing">
                                                <h5>£ 499</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>60 Sec Explainer Video</li>
                                                <li>Custom Voiceover</li>
                                                <li>Script + Storyboard</li>
                                                <li>4 Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Premium Animation</span>
                                            <div class="pricing">
                                                <h5>£ 899</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>90 Sec HD Animation</li>
                                                <li>Custom Characters</li>
                                                <li>Sound Design</li>
                                                <li>Unlimited Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="content" role="tabpanel" aria-labelledby="content-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header"><span>Basic Content</span>
                                            <div class="pricing">
                                                <h5>£ 99</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>5 Web Pages (up to 500 words)</li>
                                                <li>Basic SEO Keywords</li>
                                                <li>1 Revision</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Standard Content</span>
                                            <div class="pricing">
                                                <h5>£ 199</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>10 Web Pages + Blog (2 posts)</li>
                                                <li>SEO Optimized Copy</li>
                                                <li>3 Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Premium Content</span>
                                            <div class="pricing">
                                                <h5>£ 399</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>20 Web Pages + Blog (5 posts)</li>
                                                <li>In-depth Keyword Research</li>
                                                <li>Editing + Proofreading</li>
                                                <li>Unlimited Revisions</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="marketing" role="tabpanel" aria-labelledby="marketing-tab">
                        <div class="swiper pricing-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="package-item is-featured">
                                        <div class="package-header"><span>Starter Marketing</span>
                                            <div class="pricing">
                                                <h5>£ 249/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>2 Social Platforms</li>
                                                <li>12 Posts / Month</li>
                                                <li>Monthly Report</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Growth Marketing</span>
                                            <div class="pricing">
                                                <h5>£ 499/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>4 Social Platforms</li>
                                                <li>20 Posts / Month</li>
                                                <li>Paid Ads Management</li>
                                                <li>Bi-Weekly Report</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="package-item">
                                        <div class="package-header"><span>Full Service Marketing</span>
                                            <div class="pricing">
                                                <h5>£ 999/mo</h5>
                                            </div>
                                        </div>
                                        <div class="package-list">
                                            <ul>
                                                <li>All Social Platforms</li>
                                                <li>Daily Posting + Ads</li>
                                                <li>Email Marketing</li>
                                                <li>Dedicated Manager</li>
                                            </ul>
                                        </div>
                                        <div class="package-btn"><a href="javascript:;" class="hover-btn">Get It Now</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-prev custom-arrow"></div>
                            <div class="swiper-button-next custom-arrow"></div>
                        </div>
                    </div>

                </div>
                <div class="pack-btn-main text-center">
                    <a href="javascript:;" class="hover-btn-2">View All</a>
                </div>
            </div>
        </div>


    </div>
</section>

<!-- PROCESS STRIP START -->
<section class="services-process-section spacing-150">
    <div class="container">
        <div class="row cust-gap justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="web-title">How a project runs</h2>
                <p>A simple, transparent process from first call to launch day.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Discovery</h5>
                            <p>We learn about your goals, audience, and brand.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Plan</h5>
                            <p>Scope, timeline, and a clear quote — no surprises.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Build</h5>
                            <p>Design and development, with regular check-ins.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Launch</h5>
                            <p>We ship it, host it, and stay on for support.</p>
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
                    <h6 class="web-title">FAQs</h6>
                    <h2 class="web-title">Questions, answered</h2>
                    <p>Still unsure about something? These are the questions we hear most about our services.</p>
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
            <div class="col-xl-10 col-lg-12 col-12">
                <div class="have-content text-center">
                    <h2 class="web-title">Not sure which service you need?</h2>
                    <p>Tell us what you're trying to achieve and we'll recommend the right mix of services to get there.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Talk to us</span>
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
<!-- SERVICES PAGE END -->

<?php include 'footer.php'; ?>