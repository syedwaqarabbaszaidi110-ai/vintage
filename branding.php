<?php
include 'header.php';
$projects = [
    [
        "title" => "Nova Coffee",
        "cat"   => "Brand Identity Design",
        "img"   => "assets/images/services/branding/identity.jpg",
    ],
    [
        "title" => "Urban Fashion",
        "cat"   => "Luxury Branding",
        "img"   => "assets/images/services/branding/luxury.jpg",
    ],
    [
        "title" => "Green Organics",
        "cat"   => "Packaging & Branding",
        "img"   => "assets/images/services/branding/packaging.webp",
    ],
    [
        "title" => "TechFlow",
        "cat"   => "Corporate Identity",
        "img"   => "assets/images/services/branding/corporate.jpg",
    ],
    [
        "title" => "Bloom Studio",
        "cat"   => "Visual Brand System",
        "img"   => "assets/images/services/branding/bloom.jpg",
    ],
];

$faqs = [

    [
        "q" => "What branding services do you provide?",
        "a" => "We offer logo design, brand identity development, color palettes, typography selection, brand guidelines, stationery, packaging, and social media branding."
    ],

    [
        "q" => "What's included in a branding package?",
        "a" => "Our branding packages typically include logo design, color palette, typography, brand guidelines, business card design, and digital branding assets."
    ],

    [
        "q" => "Can you redesign my existing brand?",
        "a" => "Yes. We can refresh or completely redesign your existing brand identity while maintaining your business values and recognition."
    ],

    [
        "q" => "Do you provide brand guidelines?",
        "a" => "Absolutely. We create detailed brand guidelines to ensure consistent branding across all marketing materials."
    ],

    [
        "q" => "Will I receive editable source files?",
        "a" => "Yes. You'll receive AI, EPS, SVG, PDF, PNG, JPG, and all editable branding assets."
    ],

    [
        "q" => "How long does branding take?",
        "a" => "Most branding projects are completed within 1–3 weeks depending on project scope and revisions."
    ],

    [
        "q" => "Can you design packaging and marketing materials?",
        "a" => "Yes. We also create packaging, brochures, social media graphics, presentations, and other branded materials."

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
                        <h6 class="web-title">Branding Services</h6>
                        <h2 class="web-title">Build a Brand </h2>
                        <p>Your brand is more than a logo—it's the complete experience your customers remember. We create distinctive brand identities that communicate your values, build trust, and help your business stand out across every platform.</p>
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
                    <h6 class="web-title">Recent Work</h6>
                    <h2 class="web-title">Brand Identities That Leave a Lasting Impression</h2>
                </div>
            </div>
            <div class="col-lg-10 col-12">
                <div class="wd-projects-grid">
                    <p>Explore our branding projects featuring complete visual identities, logo systems, brand guidelines, packaging, and marketing assets designed to help businesses grow with confidence.</p>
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
                    <h3 class="web-title">Why Choose Vintage Design Lab?</h3>
                    <p>Strong branding creates recognition, builds credibility, and inspires customer loyalty. Our creative team develops strategic brand identities that reflect your business values while connecting with your target audience.</p>
                    <p>From logo design and color palettes to typography, brand guidelines, packaging, and marketing materials, we create cohesive branding systems that strengthen your business across every touchpoint.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">Strategic Brand Identity</h6>
                                <p>Unique branding tailored to your business vision and audience.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">Consistent Visual Design</h6>
                                <p>Colors, typography, icons, and graphics that work together seamlessly.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Complete Brand Assets</h6>
                                <p>Everything you need—from logos and stationery to social media branding.</p>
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
                    <div class="wd-why-media-img" style="background-image:url('https://images.unsplash.com/photo-1497366754035-f200968a6e72');"></div>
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
                <h2 class="web-title">Our Branding Process</h2>
                <p>A collaborative process that transforms your business into a memorable and consistent brand.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Brand Discovery</h5>
                            <p>Learning about your business, goals, audience, and competitors.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Strategy & Concepts</h5>
                            <p>Developing creative concepts, mood boards, and visual direction.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Brand Design</h5>
                            <p>Creating logos, colors, typography, and complete visual identity.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Launch & Guidelines</h5>
                            <p>Delivering brand assets, guidelines, and files ready for print and digital use.</p>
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
                    <h2 class="web-title">Let's Build a Brand That Stands Out</h2>
                    <p>Whether you're launching a new business or refreshing an existing identity, we'll create a powerful brand that captures attention, builds trust, and drives long-term growth.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Start Your Branding Journey</span>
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