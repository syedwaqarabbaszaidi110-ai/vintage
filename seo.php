<?php
include 'header.php';
$projects = [

    [
        "title" => "Ecommerce SEO",
        "cat" => "Organic Traffic Growth",
        "img" => "assets/images/services/seo/1.webp"
    ],

    [
        "title" => "Local SEO Campaign",
        "cat" => "Google Business Profile",
        "img" => "assets/images/services/seo/2.jpg"
    ],

    [
        "title" => "Technical SEO",
        "cat" => "Website Optimization",
        "img" => "assets/images/services/seo/3.webp"
    ],

    [
        "title" => "SEO Audit",
        "cat" => "Performance Analysis",
        "img" => "assets/images/services/seo/4.jpg"
    ],

    [
        "title" => "Keyword Research",
        "cat" => "Content Strategy",
        "img" => "assets/images/services/seo/5.jpg"
    ]

];

$faqs = [

    [
        "q" => "How long does SEO take?",
        "a" => "SEO usually starts showing noticeable improvements within 3 to 6 months depending on your industry, competition, and website condition."
    ],

    [
        "q" => "Do you provide Local SEO?",
        "a" => "Yes, we optimize Google Business Profiles, local citations, and location-specific keywords."
    ],

    [
        "q" => "Can SEO increase website traffic?",
        "a" => "Yes. Proper SEO improves search rankings which results in more organic visitors and qualified leads."
    ],

    [
        "q" => "Do you perform Technical SEO?",
        "a" => "Yes. We optimize website speed, Core Web Vitals, indexing, schema markup, and overall technical performance."
    ],

    [
        "q" => "Will you provide monthly reports?",
        "a" => "Yes, every month you'll receive detailed ranking, traffic, keyword, and performance reports."
    ],

    [
        "q" => "Do you optimize Shopify and WordPress websites?",
        "a" => "Yes, we provide SEO services for Shopify, WordPress, WooCommerce, Magento, and custom websites."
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
                        <h6 class="web-title">Seo</h6>
                        <h2 class="web-title">Professional SEO Services</h2>
                        <p>Boost your website rankings, increase qualified traffic, and generate more leads with data-driven SEO strategies tailored to your business.</p>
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
                    <h2 class="web-title">SEO Success Stories</h2>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="wd-projects-grid">
                    <p>Explore how our SEO experts helped businesses improve Google rankings, increase organic traffic, and generate more conversions through customized search engine optimization strategies.</p>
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
                    <h3 class="web-title">Why Choose Vintage Design Lab For SEO?</h3>
                    <p>Our SEO specialists use proven strategies to improve your search engine visibility, attract qualified visitors, and increase conversions. From technical optimization to content strategy, we help businesses dominate Google search results.</p>

                    <ul class="wd-why-list">
                        <li>
                            <span class="wd-why-list-icon">01</span>
                            <div>
                                <h6 class="web-title">SEO Strategy</h6>
                                <p>Comprehensive keyword research and competitor analysis to build a winning SEO roadmap.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">02</span>
                            <div>
                                <h6 class="web-title">Technical SEO</h6>
                                <p>Improve Core Web Vitals, site speed, crawlability, indexing, and website structure.</p>
                            </div>
                        </li>
                        <li>
                            <span class="wd-why-list-icon">03</span>
                            <div>
                                <h6 class="web-title">Long-Term Growth</h6>
                                <p>Generate sustainable organic traffic without relying entirely on paid advertising.</p>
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
                    <div class="wd-why-media-img" style="background-image:url('assets/images/services/seo/about.jpg');"></div>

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
            <div class="col-lg-7 text-center">
                <h2 class="web-title">Our SEO Process</h2>
                <p>A collaborative process that transforms your business into a memorable and consistent brand.</p>
            </div>
            <div class="col-lg-12">
                <div class="row cust-gap">
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">01</span>
                            <h5 class="web-title" style="color: var(--c3);">SEO Audit</h5>
                            <p>Analyze website performance, technical issues, and opportunities.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">02</span>
                            <h5 class="web-title" style="color: var(--c3);">Keyword Research</h5>
                            <p>Find high-converting keywords your customers actually search.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">03</span>
                            <h5 class="web-title" style="color: var(--c3);">Optimization</h5>
                            <p>Improve content, metadata, internal linking, and technical SEO.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="process-step text-center">
                            <span class="process-step-num">04</span>
                            <h5 class="web-title" style="color: var(--c3);">Monitoring & Reporting</h5>
                            <p>Track rankings, traffic, conversions, and continuously optimize performance.</p>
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
                    <h2 class="web-title">Ready To Rank Higher On Google?</h2>
                    <p>Partner with Vintage Design Lab and let our SEO experts help your business attract more customers, generate qualified leads, and achieve long-term online growth through professional search engine optimization.</p>
                    <div class="have-btn">
                        <a href="contact.php" class="hover-btn">
                            <span class="btn-text-wrap">Start Your SEO Project</span>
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