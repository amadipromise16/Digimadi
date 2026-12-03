<?php
/**
 * DIGIMADI — Official Content & Modular Page Registry
 */

declare(strict_types=1);

return [
    // =========================================================================
    // HOME — HERO SECTION & 3-SECOND LAPTOP OPENING SHOWREEL
    // =========================================================================
    'hero' => [
        'badge'       => 'DIGIMADI — Your Ideas. Our Technology. Endless Possibilities.',
        'headline_a'  => 'Transforming Ideas Into',
        'headline_b'  => 'Powerful',
        'headline_c'  => 'Digital Experiences.',
        'subheadline' => "Welcome to DIGIMADI, your trusted partner in digital innovation, technology, and creative solutions. From professional website design and mobile apps to custom software, branding, and automation, we turn your ideas into reality.",
        'cta_primary' => [
            'label' => 'Get Started',
            'href'  => 'index.php#contact',
        ],
        'cta_secondary' => [
            'label' => 'Explore Our Services',
            'href'  => 'page.php?slug=services',
        ],
        'reel_button' => 'Watch Studio Reel',
        'trust_note'  => 'Website packages starting from ₦200,000 ($133 USD) — built for startups & enterprises',
        'reel_scenes' => [
            [
                'code'    => '01',
                'tag'     => 'Web & Software',
                'title'   => 'Professional Websites & Custom Software',
                'caption' => 'Modern responsive platforms, dashboards, and business systems built around your goals.',
                'image'   => 'assets/images/hero-laptop-scene.jpg',
                'metric'  => 'Web • Software • Automation',
            ],
            [
                'code'    => '02',
                'tag'     => 'Mobile Apps',
                'title'   => 'Android & iOS Mobile Applications',
                'caption' => 'Intuitive mobile apps engineered for performance, usability, and customer engagement.',
                'image'   => 'assets/images/hero-devices-scene.jpg',
                'metric'  => 'Android • iOS • Booking',
            ],
            [
                'code'    => '03',
                'tag'     => 'Brand & Creative',
                'title'   => 'UI/UX, Branding & Digital Growth',
                'caption' => 'Visual identity, product design, and marketing built to help your brand stand out.',
                'image'   => 'assets/images/hero-studio-reel.jpg',
                'metric'  => 'UI/UX • Branding • SEO',
            ],
        ],
        'marquee_items' => [
            'Professional Website Design and Development',
            'Mobile Application Development',
            'Custom Software Development',
            'E-Commerce Website Development',
            'UI/UX Design',
            'Graphic Design and Branding',
            'Digital Marketing',
            'Business Automation',
            'Website Maintenance & Technical Support',
        ],
    ],

    // =========================================================================
    // HOME — OVERVIEW ("WE BUILD MORE THAN WEBSITES. WE BUILD DIGITAL FUTURES.")
    // =========================================================================
    'overview' => [
        'eyebrow'     => 'Why DIGIMADI?',
        'heading'     => 'We Build More Than Websites. We Build Digital Futures.',
        'lead'        => "At DIGIMADI, we believe that every great idea deserves the opportunity to become something extraordinary. We are a digital technology company dedicated to helping individuals, startups, entrepreneurs, and established businesses build a strong presence in today's digital world.",
        'description' => "Your business deserves more than an ordinary online presence. It deserves a professional digital experience that attracts customers, builds trust, and creates opportunities. Whether you want to launch a new business, develop a mobile application, automate your business operations, or take your existing brand to the next level, DIGIMADI is here to make it happen.",
        'metrics'     => [
            [
                'value'   => 'Creativity',
                'label'   => 'Innovation & Modern Tech',
                'detail'  => 'Our team focuses on creativity, innovation, functionality, and modern technology to deliver solutions that make a real difference.',
                'accent'  => 'teal',
                'preview' => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'value'   => 'Precision',
                'label'   => 'Attention to Detail',
                'detail'  => 'Every project receives attention to detail, professional execution, and a steadfast commitment to quality.',
                'accent'  => 'cobalt',
                'preview' => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'value'   => 'Growth',
                'label'   => 'Designed Around Your Goals',
                'detail'  => 'We combine creativity and technology to deliver digital solutions built around your business objectives and long-term scale.',
                'accent'  => 'obsidian',
                'preview' => 'assets/images/portfolio-media.jpg',
            ],
        ],
    ],

    // =========================================================================
    // SERVICES — ALL 9 OFFICIAL SERVICES
    // =========================================================================
    'capabilities' => [
        'eyebrow'  => 'What We Do',
        'heading'  => 'Everything You Need to Build, Grow and Succeed Digitally.',
        'subtitle' => 'At DIGIMADI, we provide a wide range of technology and creative services designed to help businesses establish their online presence, improve operations, connect with customers, and grow in the digital world.',
        'items'    => [
            [
                'id'           => 'svc-web',
                'num'          => '01',
                'title'        => 'Website Design and Development',
                'short'        => 'Professional, responsive & modern websites',
                'description'  => 'We design and develop professional, responsive, and modern websites that help businesses establish a strong online presence. Whether you need a simple business website or a complex platform, we create websites that represent your brand and provide an excellent user experience.',
                'deliverables' => [
                    'Business websites',
                    'Corporate websites',
                    'Personal portfolio websites',
                    'Educational websites',
                    'Hospital and healthcare websites',
                    'E-commerce websites',
                    'Real estate websites',
                    'Restaurant websites',
                    'Landing pages',
                    'Custom web applications',
                ],
                'image'        => 'assets/images/hero-laptop-scene.jpg',
            ],
            [
                'id'           => 'svc-mobile',
                'num'          => '02',
                'title'        => 'Mobile Application Development',
                'short'        => 'Android, iOS & custom business apps',
                'description'  => 'We develop modern mobile applications designed to make everyday tasks easier and improve how businesses interact with their customers. Our applications are developed with functionality, performance, and user experience in mind.',
                'deliverables' => [
                    'Android applications',
                    'iOS applications',
                    'Business applications',
                    'Shopping applications',
                    'Educational applications',
                    'Booking applications',
                    'Custom mobile applications',
                ],
                'image'        => 'assets/images/hero-devices-scene.jpg',
            ],
            [
                'id'           => 'svc-software',
                'num'          => '03',
                'title'        => 'Custom Software Development',
                'short'        => 'Management systems & custom business software',
                'description'  => 'Every business has unique needs. We create customized software solutions that help organizations manage operations, save time, and improve productivity.',
                'deliverables' => [
                    'School management systems',
                    'Hospital management systems',
                    'Inventory management systems',
                    'Business management systems',
                    'Point-of-sale systems',
                    'Customer management systems',
                    'Administrative dashboards',
                    'Custom business software',
                ],
                'image'        => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'id'           => 'svc-ecommerce',
                'num'          => '04',
                'title'        => 'E-commerce Solutions',
                'short'        => 'Online stores, checkout & payment integration',
                'description'  => 'We help businesses sell products and services online through modern e-commerce platforms. Our solutions provide businesses with professional online stores where customers can explore products, place orders, and interact with the brand.',
                'deliverables' => [
                    'Product management & catalogue',
                    'Shopping carts',
                    'Checkout systems',
                    'Payment integration',
                    'Order tracking & management',
                ],
                'image'        => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'id'           => 'svc-uiux',
                'num'          => '05',
                'title'        => 'UI/UX Design',
                'short'        => 'Modern, accessible & user-friendly interfaces',
                'description'  => 'We create modern and user-friendly interfaces that make websites and applications attractive, accessible, and easy to navigate. Our design process focuses on understanding users, improving usability, and creating enjoyable digital experiences.',
                'deliverables' => [
                    'User research & wireframing',
                    'High-fidelity UI design',
                    'Interactive prototypes',
                    'Design systems & accessibility',
                ],
                'image'        => 'assets/images/hero-studio-reel.jpg',
            ],
            [
                'id'           => 'svc-branding',
                'num'          => '06',
                'title'        => 'Graphic Design and Branding',
                'short'        => 'Logos, brand identity & promotional graphics',
                'description'  => 'Your brand deserves a unique identity. We help businesses communicate their identity through professional visual designs and creative branding solutions.',
                'deliverables' => [
                    'Logo design',
                    'Brand identity',
                    'Business cards',
                    'Flyers and posters',
                    'Social media designs',
                    'Company profiles',
                    'Promotional graphics',
                ],
                'image'        => 'assets/images/portfolio-media.jpg',
            ],
            [
                'id'           => 'svc-marketing',
                'num'          => '07',
                'title'        => 'Digital Marketing',
                'short'        => 'Online visibility, SEO & brand promotion',
                'description'  => 'We help businesses improve their online visibility, reach their target audience, and build stronger relationships with customers.',
                'deliverables' => [
                    'Social media marketing',
                    'Search engine optimization',
                    'Content creation',
                    'Online advertising',
                    'Brand promotion',
                ],
                'image'        => 'assets/images/cta-agency-hub.jpg',
            ],
            [
                'id'           => 'svc-support',
                'num'          => '08',
                'title'        => 'Website Maintenance and Technical Support',
                'short'        => 'Updates, troubleshooting & speed optimization',
                'description'  => 'We provide technical support and maintenance services to help keep websites functioning properly, securely, and reliably around the clock.',
                'deliverables' => [
                    'Regular updates & security checks',
                    'Troubleshooting & fixes',
                    'Performance improvements',
                    'Content updates & general support',
                ],
                'image'        => 'assets/images/hero-laptop-scene.jpg',
            ],
            [
                'id'           => 'svc-automation',
                'num'          => '09',
                'title'        => 'Business Automation and Digital Solutions',
                'short'        => 'Automated workflows & operational efficiency',
                'description'  => 'We help businesses reduce repetitive tasks and improve efficiency through digital tools and automation. From automated workflows to custom management systems, we develop solutions that make business processes easier.',
                'deliverables' => [
                    'Automated business workflows',
                    'Custom operations portals',
                    'API & tool integrations',
                    'Reporting & data pipelines',
                ],
                'image'        => 'assets/images/portfolio-fintech.jpg',
            ],
        ],
    ],

    // =========================================================================
    // SELECTED PORTFOLIO SHOWCASE
    // =========================================================================
    'portfolio' => [
        'eyebrow'  => 'Showcase & Capabilities',
        'heading'  => 'Digital Solutions Built for Authority and Growth.',
        'subtitle' => 'Explore the types of responsive web platforms, custom management software, online stores, and mobile experiences DIGIMADI builds.',
        'filters'  => ['All', 'Web & Software', 'E-Commerce', 'Mobile & Media'],
        'projects' => [
            [
                'id'       => 'enterprise-dashboard',
                'category' => 'Web & Software',
                'year'     => '2026',
                'client'   => 'Business & Admin Systems',
                'title'    => 'Custom Management & Operations Suite',
                'summary'  => 'Tailored administrative dashboards, inventory/POS workflows, school and hospital management portals, and customer tracking software.',
                'impact'   => 'Streamlined Operations & Reporting',
                'stack'    => ['PHP 8 Backend', 'Custom Dashboards', 'Database Systems'],
                'image'    => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'id'       => 'commerce-storefront',
                'category' => 'E-Commerce',
                'year'     => '2026',
                'client'   => 'Online Retail & Brands',
                'title'    => 'Modern E-Commerce Storefront',
                'summary'  => 'Complete online store featuring product catalogues, shopping carts, responsive checkout systems, payment integration, and order management.',
                'impact'   => 'Built for Seamless Online Sales',
                'stack'    => ['Product Catalogue', 'Checkout & Payments', 'Mobile Store UI'],
                'image'    => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'id'       => 'booking-portal',
                'category' => 'Mobile & Media',
                'year'     => '2026',
                'client'   => 'Hospitality, Healthcare & Booking',
                'title'    => 'Web & Mobile Booking Experience',
                'summary'  => 'Multi-device web and mobile platform uniting responsive booking workflows, brand storytelling, and user-friendly mobile navigation.',
                'impact'   => 'Cross-Device Customer Engagement',
                'stack'    => ['Responsive Web', 'iOS & Android UI', 'Booking Workflows'],
                'image'    => 'assets/images/portfolio-media.jpg',
            ],
        ],
    ],

    // =========================================================================
    // INTERACTIVE DEVICE LAB & PARTICLE CTA
    // =========================================================================
    'device_lab' => [
        'eyebrow'  => 'Cross-Device Engineering',
        'heading'  => 'Modern technology built for desktop, tablet, and mobile.',
        'subtitle' => 'Switch environments below to preview how DIGIMADI combines functionality, modern UI/UX design, and clean backend engineering.',
        'modes'    => [
            [
                'id'      => 'software',
                'tab'     => 'Custom Software & Dashboards',
                'title'   => 'Business Systems Built Around Your Workflow',
                'desc'    => 'From school, hospital, and inventory systems to POS and customer portals, we build software that saves time and improves productivity.',
                'image'   => 'assets/images/portfolio-fintech.jpg',
                'bullets' => [
                    'Administrative dashboards with clean PHP & database backends',
                    'Automated workflows that eliminate repetitive manual tasks',
                    'Responsive layouts built for office desktops and mobile managers',
                ],
            ],
            [
                'id'      => 'ecommerce',
                'tab'     => 'E-Commerce & Online Stores',
                'title'   => 'Sell Products & Services With Confidence',
                'desc'    => 'Give customers a modern store where they can browse catalogues, manage carts, check out smoothly, and track orders.',
                'image'   => 'assets/images/portfolio-commerce.jpg',
                'bullets' => [
                    'Clean product merchandising and fast mobile browsing',
                    'Payment integration where supported & order management tools',
                    'SEO-ready architecture to attract new buyers',
                ],
            ],
            [
                'id'      => 'mobile',
                'tab'     => 'Mobile & Booking Platforms',
                'title'   => 'Android & iOS Apps Designed for Everyday Use',
                'desc'    => 'Custom mobile apps and responsive portals tailored for shopping, education, hospitality, healthcare, and customer booking.',
                'image'   => 'assets/images/portfolio-media.jpg',
                'bullets' => [
                    'User registration, login, and secure database synchronization',
                    'Intuitive UI/UX crafted around real user journeys',
                    'Testing, performance optimization, and deployment assistance',
                ],
            ],
        ],
        'particle_eyebrow'  => 'Ready to Build Something Amazing?',
        'particle_heading'  => 'Your next big idea could be the beginning of something extraordinary.',
        'particle_desc'     => "Let's work together to create something powerful, modern, and meaningful. DIGIMADI — Your Ideas. Our Technology. Endless Possibilities.",
    ],

    // =========================================================================
    // DIGIMADI PRICING & PACKAGES (OFFICIAL NGN + USD STRUCTURE)
    // =========================================================================
    'packages' => [
        'eyebrow'         => 'DIGIMADI Pricing & Packages',
        'heading'         => 'Flexible Pricing Built Around Quality and Value.',
        'subtitle'        => 'At DIGIMADI, we offer premium digital solutions designed to meet the needs of businesses, entrepreneurs, startups, and organizations. Our website development packages start from ₦200,000, with international pricing available in US dollars.',
        'flexible_title'  => 'Flexible Pricing',
        'flexible_copy'   => [
            'Our website development packages start from ₦200,000, with international pricing available in US dollars.',
            'Every package is designed around specific business needs, project sizes, and functionality requirements.',
        ],
        'tiers' => [
            [
                'num'       => '01',
                'name'      => 'Basic Website',
                'tag'       => 'Starter package',
                'price_ngn' => '₦200,000',
                'price_usd' => '$133 USD',
                'featured'  => false,
                'summary'   => 'Best for startups, individuals, and small businesses.',
                'features'  => [
                    '1–4 pages',
                    'Modern website design',
                    'Mobile-responsive layout',
                    'About and services sections',
                    'Contact form',
                    'WhatsApp integration',
                    'Social media links',
                    'Basic SEO setup',
                    '14 days of support',
                ],
            ],
            [
                'num'       => '02',
                'name'      => 'Business Website',
                'tag'       => 'Most popular',
                'price_ngn' => '₦300,000',
                'price_usd' => '$200 USD',
                'featured'  => true,
                'summary'   => 'Best for growing businesses and professional brands.',
                'features'  => [
                    '5–7 pages',
                    'Custom website design',
                    'Responsive layouts',
                    'Services and portfolio sections',
                    'Testimonials section',
                    'Contact form',
                    'WhatsApp integration',
                    'Google Maps integration',
                    'Basic SEO optimization',
                    '30 days of support',
                ],
            ],
            [
                'num'       => '03',
                'name'      => 'Professional Website',
                'tag'       => 'Premium choice',
                'price_ngn' => '₦450,000',
                'price_usd' => '$300 USD',
                'featured'  => false,
                'summary'   => 'Best for established companies and organizations.',
                'features'  => [
                    '8–12 pages',
                    'Premium custom design',
                    'Advanced animations',
                    'Portfolio and project gallery',
                    'Blog and news section',
                    'Advanced contact forms',
                    'SEO optimization',
                    'Analytics integration',
                    'Speed optimization',
                    '45 days of support',
                ],
            ],
            [
                'num'       => '04',
                'name'      => 'Premium Enterprise Website',
                'tag'       => 'Advanced solution',
                'price_ngn' => '₦750,000',
                'price_usd' => '$500 USD',
                'featured'  => false,
                'summary'   => 'Best for large companies and institutions.',
                'features'  => [
                    '13–20 pages',
                    'Fully customized design',
                    'Advanced functionality',
                    'Admin dashboard where required',
                    'Database integration',
                    'User accounts where required',
                    'API integrations',
                    'Advanced SEO setup',
                    'Security configuration',
                    '60 days of support',
                ],
            ],
            [
                'num'       => '05',
                'name'      => 'Enterprise Custom Solution',
                'tag'       => 'Custom development',
                'price_ngn' => '₦1,200,000+',
                'price_usd' => '$800+ USD',
                'featured'  => false,
                'summary'   => 'For organizations requiring advanced digital platforms.',
                'features'  => [
                    '20+ pages or custom application scope',
                    'Custom software functionality',
                    'Advanced database systems',
                    'Management dashboards',
                    'API and third-party integrations',
                    'Custom automation',
                    'Advanced testing',
                    'Deployment assistance',
                    'Dedicated support agreement',
                ],
            ],
        ],
        'additional_services' => [
            ['service' => 'Extra website page', 'ngn' => '₦20,000', 'usd' => '$13'],
            ['service' => 'Website redesign', 'ngn' => '₦100,000+', 'usd' => '$67+'],
            ['service' => 'Logo design', 'ngn' => '₦35,000', 'usd' => '$23'],
            ['service' => 'SEO services', 'ngn' => '₦60,000+', 'usd' => '$40+'],
            ['service' => 'Website maintenance', 'ngn' => '₦30,000/mo', 'usd' => '$20/mo'],
            ['service' => 'Website content writing', 'ngn' => '₦40,000+', 'usd' => '$27+'],
            ['service' => 'Speed optimization', 'ngn' => '₦40,000', 'usd' => '$27'],
        ],
        'other_packages' => [
            ['service' => 'Android application', 'ngn' => '₦500,000', 'usd' => '$333'],
            ['service' => 'Professional mobile app', 'ngn' => '₦900,000', 'usd' => '$600'],
            ['service' => 'Advanced mobile app', 'ngn' => '₦1,500,000+', 'usd' => '$1,000+'],
            ['service' => 'School management system', 'ngn' => '₦700,000+', 'usd' => '$467+'],
            ['service' => 'Hospital management system', 'ngn' => '₦900,000+', 'usd' => '$600+'],
            ['service' => 'Inventory management', 'ngn' => '₦450,000+', 'usd' => '$300+'],
            ['service' => 'Custom business software', 'ngn' => '₦1,200,000+', 'usd' => '$800+'],
        ],
        'payment_terms' => [
            '60% deposit before project development begins.',
            '40% balance before final delivery.',
            'Custom projects are quoted according to requirements.',
            'Domain registration and hosting renewals are charged separately unless included in the package.',
            'Additional features may attract additional charges.',
        ],
        'custom_title' => 'Need Something Custom?',
        'custom_copy'  => 'If our standard packages do not match your requirements, we can create a customized package specifically for your project.',
        'custom_cta'   => "Let's build something extraordinary with DIGIMADI.",
    ],

    // =========================================================================
    // ABOUT DIGIMADI — FULL CONTENT
    // =========================================================================
    'about' => [
        'eyebrow'     => 'About DIGIMADI',
        'headline'    => 'Innovation, Creativity and Technology Working Together.',
        'intro'       => [
            'DIGIMADI is a digital technology and creative solutions company committed to transforming ideas into innovative digital products.',
            'We exist to help businesses, entrepreneurs, startups, organizations, and individuals take advantage of the opportunities that technology provides.',
            "In today's rapidly changing digital world, having a strong online presence is no longer just an option; it is an important part of business growth. That is why DIGIMADI focuses on providing professional, reliable, and innovative digital solutions that help our clients stand out.",
            'From designing beautiful and responsive websites to developing powerful mobile applications and customized software, we bring creativity and technology together to solve problems and create opportunities.',
        ],
        'story'       => [
            'DIGIMADI was established around a simple idea: technology should make life easier, businesses stronger, and possibilities greater.',
            'We recognized that many individuals and businesses have amazing ideas but need the right technical support to bring them to life.',
            'DIGIMADI aims to bridge that gap by providing accessible digital services, creative thinking, and modern technology solutions.',
            'Our goal is to become a trusted digital partner for businesses and individuals looking to grow, innovate, and succeed.',
        ],
        'mission'     => 'Our mission is to empower businesses and individuals through innovative digital solutions, professional creativity, and accessible technology. We aim to create products and services that improve productivity, strengthen brands, simplify business operations, and open doors to new opportunities.',
        'vision'      => 'To become a leading and trusted digital technology brand recognized for excellence in website development, software innovation, application development, and creative digital services.',
        'values'      => [
            ['title' => 'Innovation', 'desc' => 'We embrace new ideas and modern technologies to create better solutions.'],
            ['title' => 'Quality', 'desc' => 'We believe every project deserves attention to detail and professional execution.'],
            ['title' => 'Creativity', 'desc' => 'We approach every project with fresh ideas and unique perspectives.'],
            ['title' => 'Integrity', 'desc' => 'We value honesty, transparency, and trust in every relationship.'],
            ['title' => 'Customer Satisfaction', 'desc' => "Our clients' goals and experiences remain important throughout every project."],
            ['title' => 'Continuous Improvement', 'desc' => 'We constantly seek better ways to deliver value through technology.'],
        ],
        'different'   => [
            "At DIGIMADI, we don't believe in one-size-fits-all solutions. Every business has different goals, challenges, and expectations.",
            'We take time to understand what our clients need before developing solutions that match their vision.',
            'We focus on creating digital experiences that are visually attractive, easy to use, functional, and built with growth in mind.',
        ],
        'promise'     => 'When you choose DIGIMADI, you choose a team that values your ideas and works towards turning them into reality. We are not just interested in completing projects. We want to help create digital solutions that make a lasting difference.',
        'closing'     => 'DIGIMADI – Building Tomorrow\'s Digital Possibilities Today.',
    ],

    // =========================================================================
    // CLIENT PERSPECTIVES & FAQS
    // =========================================================================
    'testimonials' => [
        [
            'quote'   => 'DIGIMADI combines creativity and technology with remarkable attention to detail—our digital presence now earns trust from the very first visit.',
            'author'  => 'Client Partner',
            'role'    => 'Growing Brand',
            'project' => 'Business Website Package',
        ],
        [
            'quote'   => 'Instead of a one-size-fits-all template, they took time to understand our goals and built a clean system around how our team actually operates.',
            'author'  => 'Operations Lead',
            'role'    => 'Enterprise Organization',
            'project' => 'Custom Software & Automation',
        ],
        [
            'quote'   => 'From UI/UX design to launch and ongoing support, DIGIMADI made turning our idea into a live digital product straightforward.',
            'author'  => 'Founder',
            'role'    => 'Startup Venture',
            'project' => 'Web & Mobile Application',
        ],
    ],

    'faqs' => [
        [
            'q' => 'What are DIGIMADI’s website package prices and payment terms?',
            'a' => 'Website packages start at ₦200,000 ($133 USD) for Basic Website, ₦300,000 ($200 USD) for Business Website, ₦450,000 ($300 USD) for Professional Website, ₦750,000 ($500 USD) for Premium Enterprise, and ₦1,200,000+ ($800+ USD) for Enterprise Custom Solutions. Payment terms are 60% deposit before development begins and 40% balance before final delivery.',
        ],
        [
            'q' => 'Are domain registration and hosting renewals included?',
            'a' => 'Domain registration and hosting renewals are charged separately unless explicitly included in your selected package. Additional requested features may also attract additional charges quoted transparently upfront.',
        ],
        [
            'q' => 'Do you also build mobile apps and custom management systems?',
            'a' => 'Yes. Android applications start from ₦500,000 ($333), Professional mobile apps from ₦900,000 ($600), Advanced mobile apps from ₦1,500,000+ ($1,000+), Inventory management from ₦450,000+ ($300+), School management from ₦700,000+ ($467+), Hospital management from ₦900,000+ ($600+), and Custom business software from ₦1,200,000+ ($800+).',
        ],
        [
            'q' => 'Can I add extra pages, logo design, SEO, or monthly maintenance?',
            'a' => 'Yes. You can add Extra website pages (₦20,000 / $13), Logo design (₦35,000 / $23), Website redesign (₦100,000+ / $67+), SEO services (₦60,000+ / $40+), Speed optimization (₦40,000 / $27), Content writing (₦40,000+ / $27+), or Monthly website maintenance (₦30,000/mo / $20/mo).',
        ],
    ],
];
