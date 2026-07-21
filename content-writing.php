<?php
include 'header.php';
$projects = [
    [
        "title" => "TechNova Solutions",
        "cat" => "Website Copywriting",
        "img" => "assets/images/services/content/1.webp"
    ],

    [
        "title" => "Growth Marketing Blog",
        "cat" => "SEO Blog Writing",
        "img" => "assets/images/services/content/2.jpg"
    ],

    [
        "title" => "Luxury Fashion Brand",
        "cat" => "Product Descriptions",
        "img" => "assets/images/services/content/3.jpg"
    ],

    [
        "title" => "SaaS Landing Page",
        "cat" => "Conversion Copywriting",
        "img" => "assets/images/services/content/4.jpg"
    ],

    [
        "title" => "Health & Wellness",
        "cat" => "Email Marketing Content",
        "img" => "assets/images/services/content/5.jpg"
    ]
];

$faqs = [

    [
        "q" => "What content writing services do you offer?",
        "a" => "We provide website copywriting, blog writing, SEO articles, landing pages, product descriptions, email campaigns, social media content, and more."
    ],

    [
        "q" => "Is your content SEO optimized?",
        "a" => "Yes. Every article is written using SEO best practices including keyword placement, headings, readability, and search intent."
    ],

    [
        "q" => "Do you write content for any industry?",
        "a" => "Yes. Our writers create content for technology, healthcare, finance, education, ecommerce, real estate, and many other industries."
    ],

    [
        "q" => "Can you rewrite existing website content?",
        "a" => "Absolutely. We can improve your existing content to make it more engaging, SEO-friendly, and conversion-focused."
    ],

    [
        "q" => "Will the content be plagiarism-free?",
        "a" => "Yes. Every project is written from scratch and checked for originality before delivery."
    ],

    [
        "q" => "How long does content writing take?",
        "a" => "Delivery depends on project size, but most content projects are completed within 2–7 business days."
    ],

    [
        "q" => "Do you provide ongoing monthly content writing?",
        "a" => "Yes. We offer monthly content writing packages for businesses that need consistent blogs, website updates, newsletters, and SEO content."

    ]

];
?>
<!-- ECOMMERCE WEBSITE PAGE START -->

<!-- BANNER START -->
<section class="inner-banner banner" style="position: relative;">
    <div class="banner-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="banner-content-inner">
                        <h6 class="web-title">Content Writing Services</h6>
                        <h2 class="web-title">Words That Build Trust, Improve Rankings & Drive Sales</h2>
                        <p>Create content that speaks to your audience and helps your business grow. From SEO blog posts and website copy to product descriptions and email campaigns, we write content that informs, engages, and converts.</p>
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
                    <h6 class="web-title">Recent Work</h6>
                    <h2 class="web-title">Content That Delivers Results</h2>
                </div>
            </div>
            <div class="col-lg-10 col-12">
                <div class="wd-projects-grid">
                    <p>From startup websites to enterprise brands, we've helped businesses communicate their message through strategic content writing that improves visibility, builds credibility, and increases conversions.</p>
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
<section class="wd-why-section  ">
    <div class="container">
        <div class="row cust-gap align-items-center">

            <div class="col-lg-6">
                <div class="wd-why-media-col">
                    <h3 class="web-title">Why Choose Vintage Design Lab?</h3>
                    <p>Our experienced content writers create original, SEO-focused, and conversion-driven content tailored to your industry. Every word is written with your audience and business goals in mind.</p>
                    <p>Whether you need website content, blog articles, product descriptions, landing pages, or email campaigns, we ensure every piece is engaging, optimized, and aligned with your brand voice.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">Professional Writers</h6>
                                <p>Experienced writers across multiple industries.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">SEO Optimized</h6>
                                <p>Content designed to rank higher on search engines.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Conversion Focused</h6>
                                <p>Words that turn readers into customers.</p>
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
                    <div class="wd-why-media-img" style="background-image:url('assets/images/services/content/about.webp');"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- WHY Vintage Design Lab END -->

<!-- PROCESS STRIP START -->
<section class="services-process-section about spacing-150 position-relative">
    <div class="container">
        <div class="row cust-gap justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="web-title">Our Content Writing Process</h2>
                <p>A proven workflow that ensures every piece of content aligns with your business goals and audience.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">Research</h5>
                            <p>We understand your business, audience, and competitors.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Strategy</h5>
                            <p>We create a content plan focused on SEO and conversions.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Writing</h5>
                            <p>Professional writers craft engaging, original, and optimized content.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Review & Delivery</h5>
                            <p>Every piece is edited, proofread, and delivered ready to publish.</p>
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
            <div class="col-lg-10">
                <div class="have-content text-center">
                    <h2 class="web-title">Need High-Quality Content That Gets Results?</h2>
                    <p>Let's create content that attracts visitors, improves your search rankings, and turns readers into loyal customers.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Start Your Project</span>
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