<?php
include 'header.php';
$projects = [
    [
        "title" => "Nova Retail",
        "cat"   => "Ecommerce Platform",
        "img"   => "assets/images/services/web-development/1.avif",
    ],
    [
        "title" => "Arclight Media",
        "cat"   => "Publishing Platform",
        "img"   => "assets/images/services/web-development/2.webp",
    ],
    [
        "title" => "Ledger & Co",
        "cat"   => "Fintech Dashboard",
        "img"   => "assets/images/services/web-development/3.jpg",
    ],
    [
        "title" => "Solace Wellness",
        "cat"   => "Healthcare Booking",
        "img"   => "assets/images/services/web-development/4.webp",
    ],
    [
        "title" => "Circuit Studio",
        "cat"   => "SaaS Dashboard",
        "img"   => "assets/images/services/web-development/5.avif",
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
<!-- WEB DEVELOPMENT PAGE START -->

<!-- BANNER START -->
<section class="inner-banner banner" style="position: relative;">
    <div class="banner-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="banner-content-inner">
                        <h6 class="web-title">What We Build</h6>
                        <h2 class="web-title">Web Development</h2>
                        <p>Fast, secure, and scalable websites built from the ground up around your goals — from simple brochure sites to complex web applications.</p>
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
                    <h2 class="web-title">Modern builds, real results</h2>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="wd-projects-grid">
                    <p>A few of the websites we've designed and developed recently — every one built from scratch around the client's brand and goals.</p>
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
                    <h3 class="web-title">Why Vintage Design Lab?</h3>
                    <p>We are an all-in-house web design agency. We have our own specialists in design, development, SEO and strategy — you get consistency on every project, not a different freelancer each time.</p>
                    <p>No templates, no recycled sites. We build from the ground up, focused on design, speed and security, so your website works as hard as you do.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">In-house team</h6>
                                <p>Design, dev, SEO and strategy under one roof.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">Built from scratch</h6>
                                <p>No templates — every site is custom coded.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Speed & security first</h6>
                                <p>Fast, hardened builds that keep on performing.</p>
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
                    <div class="wd-why-media-img" style="background-image:url('assets/images/services/web-development/about.avif');"></div>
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
            <div class="col-xl-9 col-12">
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