<?php
include 'header.php';
$projects = [
    [
        "title" => "Nova Retail",
        "cat"   => "Fashion Ecommerce Store",
        "img"   => "assets/images/services/ecommerce/1.avif",
    ],
    [
        "title" => "Urban Goods Co.",
        "cat"   => "Multi-Vendor Marketplace",
        "img"   => "assets/images/services/ecommerce/2.avif",
    ],
    [
        "title" => "Pure Skin Lab",
        "cat"   => "Beauty & Cosmetics Store",
        "img"   => "assets/images/services/ecommerce/3.avif",
    ],
    [
        "title" => "Craftline Furniture",
        "cat"   => "Home & Furniture Store",
        "img"   => "assets/images/services/ecommerce/4.avif",
    ],
    [
        "title" => "GearUp Sports",
        "cat"   => "Sports & Fitness Store",
        "img"   => "assets/images/services/ecommerce/5.avif",
    ],
];

$faqs = [
    [
        "q" => "What does Vintage Design Lab offer for ecommerce websites?",
        "a" => "We build complete ecommerce stores — product catalogues, cart and checkout, payment gateway integration, order management, and admin dashboards — so you can start selling online with everything in one place."
    ],
    [
        "q" => "Which platforms do you build ecommerce stores on?",
        "a" => "We build on Shopify, WooCommerce, and fully custom-coded platforms depending on your budget, catalogue size, and how much control you need over the backend."
    ],
    [
        "q" => "How long does it take to launch an online store?",
        "a" => "A standard ecommerce store is usually delivered in 4–6 weeks, while larger catalogues or custom-built marketplaces can take 8–12 weeks depending on features and integrations."
    ],
    [
        "q" => "Can you integrate payment gateways and shipping for my country?",
        "a" => "Yes, we integrate local and international payment gateways along with shipping and courier APIs, so orders, payments, and delivery all flow automatically once a customer checks out."
    ],
    [
        "q" => "Can you migrate my existing store to a new platform?",
        "a" => "Absolutely. We migrate products, customers, and order history from your current store to a new platform without losing data or disrupting your existing sales."
    ],
    [
        "q" => "Do you offer SEO and marketing setup for ecommerce stores?",
        "a" => "Yes, every store we build is SEO-ready from day one, and we also offer product SEO, Google Shopping setup, and ongoing ecommerce marketing packages to drive traffic and sales."
    ],
    [
        "q" => "How much does an ecommerce website cost?",
        "a" => "Pricing depends on the number of products, features like multi-vendor or subscriptions, and platform choice. Share your requirements and we'll send a clear, itemised quote with no hidden fees."
    ],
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
                        <h6 class="web-title">What We Build</h6>
                        <h2 class="web-title">Ecommerce Website</h2>
                        <p>Fast, secure, and conversion-focused online stores built to turn visitors into customers — from single-product shops to full multi-vendor marketplaces.</p>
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
            <div class="col-lg-8">
                <div class="wd-projects-grid">
                    <h6 class="web-title">Recent Work</h6>
                    <h2 class="web-title">Stores built to sell</h2>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="wd-projects-grid">
                    <p>A few of the online stores we've designed and developed recently — every one built around the client's products and customers.</p>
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
                    <h3 class="web-title">Why Vintage Design Lab?</h3>
                    <p>We are an all-in-house ecommerce agency. We have our own specialists in design, development, payments and SEO — you get consistency on every project, not a different freelancer each time.</p>
                    <p>No templates, no recycled themes. We build stores from the ground up, focused on speed, checkout experience and security, so every visitor has a reason to buy.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">In-house team</h6>
                                <p>Design, dev, payments and SEO under one roof.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">Built to convert</h6>
                                <p>Every store designed around checkout and sales.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Speed & security first</h6>
                                <p>Fast, hardened stores that keep on selling.</p>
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
                    <div class="wd-why-media-img" style="background-image: url(assets/images/services/ecommerce/about.avif);"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- WHY Vintage Design Lab END -->

<!-- PROCESS STRIP START -->
<section class="services-process-section spacing-150 about position-relative">v>
    <div class="container">
        <div class="row cust-gap justify-content-center">
            <div class="col-lg-7 text-center">
                <h2 class="web-title">How a project runs</h2>
                <p>A simple, transparent process from first call to store launch.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Discovery</h5>
                            <p>We learn about your products, audience, and brand.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Plan</h5>
                            <p>Scope, platform, and a clear quote — no surprises.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Build</h5>
                            <p>Store design, catalogue and payment setup, with regular check-ins.</p>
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
                    <p>Still unsure about something? These are the questions we hear most about ecommerce websites.</p>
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
                    <h2 class="web-title">Not sure which platform you need?</h2>
                    <p>Tell us about your products and we'll recommend the right platform and features to get your store selling.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Talk to us</span>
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