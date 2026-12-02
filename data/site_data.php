<?php
/**
 * DIGIMADI MEDIA — Structured Content & Extensible Page Registry
 *
 * All section copy, portfolio items, service modules, packages, and FAQs
 * live here as clean PHP arrays. When you supply custom text, new pages,
 * or extra sections, only this registry (or dedicated subpage templates) needs updating.
 */

declare(strict_types=1);

return [
    // =========================================================================
    // HERO SECTION & 3-SECOND LAPTOP OPENING SHOWREEL
    // =========================================================================
    'hero' => [
        'badge'       => 'Digital Engineering • Brand & Media Studio',
        'headline_a'  => 'Digital Products Built',
        'headline_b'  => 'To Command',
        'headline_c'  => 'Attention & Growth.',
        'subheadline' => 'DIGIMADI MEDIA engineers flagship websites, mobile platforms, and cohesive media systems for ambitious brands ready to stand apart online.',
        'cta_primary' => [
            'label' => 'Start a Project',
            'href'  => '#contact',
        ],
        'cta_secondary' => [
            'label' => 'Watch Studio Reel',
        ],
        'trust_note' => 'Engineered for speed, clarity, and measurable conversion',
        'reel_scenes' => [
            [
                'code'     => '01',
                'tag'      => 'Web Architecture',
                'title'    => 'Custom Interactive Web Platforms',
                'caption'  => 'Clean codebases, crisp motion, and tailored backend logic.',
                'image'    => 'assets/images/hero-laptop-scene.jpg',
                'metric'   => '99.4% Performance Score',
            ],
            [
                'code'     => '02',
                'tag'      => 'Mobile & Product UI',
                'title'    => 'Cross-Device Digital Experiences',
                'caption'  => 'Seamless precision from widescreen desktop to mobile touch.',
                'image'    => 'assets/images/hero-devices-scene.jpg',
                'metric'   => 'iOS • Android • Web',
            ],
            [
                'code'     => '03',
                'tag'      => 'Creative Studio',
                'title'    => 'Media Production & Brand Systems',
                'caption'  => 'Visual identity, UI systems, and motion crafted in sync.',
                'image'    => 'assets/images/hero-studio-reel.jpg',
                'metric'   => 'End-to-End Delivery',
            ],
        ],
        'marquee_items' => [
            'Custom Web Engineering',
            'Mobile Product Design',
            'Brand & Media Identity',
            'PHP & API Architecture',
            'Interactive UI Systems',
            'E-Commerce Platforms',
            'Search & Speed Optimization',
            'Cloud Deployment',
        ],
    ],

    // =========================================================================
    // EXECUTIVE STATEMENT & METRIC SHOWCASE (LIGHT CONTRAST BAND)
    // =========================================================================
    'overview' => [
        'eyebrow'     => 'The DIGIMADI Standard',
        'heading'     => 'Strategy, engineering, and visual direction unified into one digital presence.',
        'description' => 'Rather than relying on generic templates, we build tailored websites and digital platforms designed to establish authority, earn buyer confidence, and scale as your business grows.',
        'metrics'     => [
            [
                'value'   => '120+',
                'label'   => 'Digital Launches',
                'detail'  => 'Websites, portals, and mobile products shipped cleanly from concept to production.',
                'accent'  => 'teal',
                'preview' => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'value'   => '98.6%',
                'label'   => 'Client Retention',
                'detail'  => 'Long-term partners who return for new features, campaigns, and platform expansion.',
                'accent'  => 'cobalt',
                'preview' => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'value'   => '< 1.2s',
                'label'   => 'Target Load Speed',
                'detail'  => 'Lean PHP architecture and tuned front-end assets engineered for instant first paint.',
                'accent'  => 'obsidian',
                'preview' => 'assets/images/portfolio-media.jpg',
            ],
        ],
    ],

    // =========================================================================
    // INTERACTIVE CAPABILITIES & EXPANDING DISCIPLINE STRIP
    // =========================================================================
    'capabilities' => [
        'eyebrow'  => 'What We Engineer',
        'heading'  => 'Integrated digital capabilities built for brands that refuse to blend in.',
        'subtitle' => 'Select any discipline below to inspect our scope, deliverables, and visual direction.',
        'items'    => [
            [
                'num'          => '01',
                'title'        => 'Website Architecture',
                'short'        => 'Custom multi-page platforms & corporate sites',
                'description'  => 'Bespoke websites engineered in clean PHP and modern front-end motion—structured for speed, authority, and frictionless client conversion.',
                'deliverables' => ['Custom UI/UX Systems', 'Modular PHP Backend', 'Responsive Motion', 'Technical SEO Ready'],
                'image'        => 'assets/images/hero-laptop-scene.jpg',
            ],
            [
                'num'          => '02',
                'title'        => 'Web Applications & Portals',
                'short'        => 'Dashboards, client portals & booking engines',
                'description'  => 'Interactive business applications with database persistence, client workflows, quote engines, and secure API integrations tailored to your operations.',
                'deliverables' => ['Custom Admin Workflows', 'REST & JSON APIs', 'Database Architecture', 'Role-Based Security'],
                'image'        => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'num'          => '03',
                'title'        => 'Mobile App Engineering',
                'short'        => 'iOS & Android product interfaces & builds',
                'description'  => 'Cohesive mobile experiences designed for fluid gesture interaction, real-time notifications, and reliable payment or service workflows.',
                'deliverables' => ['iOS & Android Builds', 'Design Systems', 'Push & Auth Flows', 'App Store Launch Prep'],
                'image'        => 'assets/images/hero-devices-scene.jpg',
            ],
            [
                'num'          => '04',
                'title'        => 'E-Commerce Experiences',
                'short'        => 'High-converting digital storefronts & catalogs',
                'description'  => 'Editorial product showcases paired with fast checkout flows, inventory filters, and seamless local & international payment gateways.',
                'deliverables' => ['Product Merchandising', 'Gateway Integration', 'Cart Optimization', 'Order Management'],
                'image'        => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'num'          => '05',
                'title'        => 'Brand & Digital Media',
                'short'        => 'Visual systems, launch media & motion assets',
                'description'  => 'Cohesive brand guidelines, high-impact launch visuals, and interactive storytelling assets that give every touchpoint unmistakable polish.',
                'deliverables' => ['Visual Identity', 'Motion Direction', 'Interactive Showreels', 'Campaign Graphics'],
                'image'        => 'assets/images/hero-studio-reel.jpg',
            ],
            [
                'num'          => '06',
                'title'        => 'Cloud, Speed & Growth',
                'short'        => 'Hosting architecture, hardening & search reach',
                'description'  => 'Production deployment, SSL & security hardening, Core Web Vitals tuning, and structured metadata built so qualified prospects find you first.',
                'deliverables' => ['Core Web Vitals', 'Security Hardening', 'Analytics Instrumentation', 'Ongoing Retainers'],
                'image'        => 'assets/images/cta-agency-hub.jpg',
            ],
        ],
    ],

    // =========================================================================
    // FEATURED PORTFOLIO CASE STUDIES
    // =========================================================================
    'portfolio' => [
        'eyebrow'  => 'Selected Work',
        'heading'  => 'Digital Flagships Engineered to Perform.',
        'subtitle' => 'A curated showcase of web platforms, mobile interfaces, and commerce experiences crafted to elevate client credibility.',
        'filters'  => ['All', 'Web Platforms', 'E-Commerce', 'Media & SaaS'],
        'projects' => [
            [
                'id'       => 'kestrel-wealth',
                'category' => 'Web Platforms',
                'year'     => '2026',
                'client'   => 'Kestrel Financial Systems',
                'title'    => 'Kestrel Treasury & Analytics Suite',
                'summary'  => 'Unified real-time portfolio telemetry, executive reporting, and companion mobile approvals inside a high-trust dark-and-light interface.',
                'impact'   => '+64% Enterprise Demo Requests',
                'stack'    => ['PHP 8 API', 'Interactive Charts', 'Mobile Companion UI'],
                'image'    => 'assets/images/portfolio-fintech.jpg',
            ],
            [
                'id'       => 'atelier-aura',
                'category' => 'E-Commerce',
                'year'     => '2026',
                'client'   => 'Atelier Hardware & Goods',
                'title'    => 'Atelier Minimalist Flagship Store',
                'summary'  => 'Architectural product storytelling with instant variant switching, crisp editorial pacing, and streamlined one-screen mobile checkout.',
                'impact'   => '3.4x Mobile Checkout Completion',
                'stack'    => ['Custom Storefront', 'Checkout Engine', 'Motion Micro-UI'],
                'image'    => 'assets/images/portfolio-commerce.jpg',
            ],
            [
                'id'       => 'luxe-residences',
                'category' => 'Media & SaaS',
                'year'     => '2026',
                'client'   => 'Luxe Curated Stays & Media',
                'title'    => 'Hospitality Booking & Studio Portal',
                'summary'  => 'Immersive property showcase integrated with a live reservation search bar, digital media archive, and global concierge routing.',
                'impact'   => '2.8x Direct Booking Volume',
                'stack'    => ['PHP Booking Engine', 'Media Gallery', 'Responsive Web App'],
                'image'    => 'assets/images/portfolio-media.jpg',
            ],
        ],
    ],

    // =========================================================================
    // INTERACTIVE MULTI-DEVICE ENGINEERING LAB
    // =========================================================================
    'device_lab' => [
        'eyebrow'  => 'Interactive Product Lab',
        'heading'  => 'One engineering vision across desktop, tablet, and pocket screens.',
        'subtitle' => 'Switch environments below to preview how DIGIMADI MEDIA structures responsive interfaces and backend workflows.',
        'modes'    => [
            [
                'id'       => 'treasury',
                'tab'      => 'Fintech & Dashboards',
                'title'    => 'Real-Time Operations & Analytics',
                'desc'     => 'Structured KPI hierarchy, instant filtering, and responsive card geometry designed for high-stakes decision making.',
                'image'    => 'assets/images/portfolio-fintech.jpg',
                'bullets'  => [
                    'Live PHP JSON endpoints with strict CSRF protection',
                    'Responsive grid continuity from 375px mobile to 4K monitors',
                    'High-contrast obsidian and white legibility modes',
                ],
            ],
            [
                'id'       => 'commerce',
                'tab'      => 'Commerce & Retail',
                'title'    => 'Editorial Storefronts That Convert',
                'desc'     => 'Showcase hero hardware, fashion, or services with tactile product cards, live estimates, and zero checkout friction.',
                'image'    => 'assets/images/portfolio-commerce.jpg',
                'bullets'  => [
                    'Fast product filtering without jarring page reloads',
                    'Payment-ready modular checkout endpoints',
                    'Crisp visual framing that elevates brand pricing power',
                ],
            ],
            [
                'id'       => 'hospitality',
                'tab'      => 'Booking & Media',
                'title'    => 'Curated Portals & Content Hubs',
                'desc'     => 'Pair rich visual reels with structured availability booking, media libraries, and direct lead capture.',
                'image'    => 'assets/images/portfolio-media.jpg',
                'bullets'  => [
                    'Custom availability & inquiry storage in SQLite/JSON',
                    'Smooth hardware-accelerated transitions on scroll',
                    'Built-in expandable sections for future subpages',
                ],
            ],
        ],
    ],

    // =========================================================================
    // PACKAGES & TRANSPARENT ENGAGEMENT TIERS (EDITABLE)
    // =========================================================================
    'packages' => [
        'eyebrow'  => 'Engagement Models',
        'heading'  => 'Flexible structures built around your launch stage.',
        'subtitle' => 'Choose a structured starting package or configure an instant scope estimate tailored to your exact deliverables.',
        'tiers'    => [
            [
                'name'     => 'Launch Foundation',
                'tag'      => 'For Emerging Brands',
                'price'    => '$1,200',
                'unit'     => 'starting engagement',
                'featured' => false,
                'summary'  => 'A crisp, credible multi-section website built on clean PHP to establish immediate market trust.',
                'features' => [
                    'Custom 5-page responsive architecture',
                    'Branded animations & clean mobile drawer',
                    'Contact form with PHP storage & validation',
                    'Technical SEO structure & SSL readiness',
                    '30 days post-launch stabilization support',
                ],
            ],
            [
                'name'     => 'Growth Flagship',
                'tag'      => 'Most Requested',
                'price'    => '$2,800',
                'unit'     => 'complete build',
                'featured' => true,
                'summary'  => 'Full custom brand storytelling, interactive portfolio systems, bespoke studio visuals, and PHP workflow integrations.',
                'features' => [
                    'Up to 15 bespoke pages & dynamic PHP views',
                    'Interactive hero showcase & scroll-reveal system',
                    'Custom quote/booking or CMS database storage',
                    'Dedicated brand photography & visual direction',
                    '90 days priority engineering & updates',
                ],
            ],
            [
                'name'     => 'Enterprise Platform',
                'tag'      => 'Custom Scope',
                'price'    => '$5,500+',
                'unit'     => 'scoped architecture',
                'featured' => false,
                'summary'  => 'End-to-end web application, mobile product companion, custom APIs, and scalable infrastructure.',
                'features' => [
                    'Bespoke web platform + mobile app companion',
                    'Custom dashboards, auth & third-party APIs',
                    'Payment gateway & automated reporting pipelines',
                    'Performance profiling & security audit',
                    'Dedicated studio engineering retainer option',
                ],
            ],
        ],
    ],

    // =========================================================================
    // CLIENT PERSPECTIVES (TESTIMONIALS)
    // =========================================================================
    'testimonials' => [
        [
            'quote'   => 'DIGIMADI MEDIA elevated our entire digital presence from an outdated brochure site into a flagship platform that immediately commands enterprise trust.',
            'author'  => 'Tunde Adeyemi',
            'role'    => 'Managing Partner, Kestrel Financial Systems',
            'project' => 'Treasury Web Platform',
        ],
        [
            'quote'   => 'Every detail—from the opening device showcase to the speed of the PHP backend—feels intentional, mature, and genuinely built to convert visitors.',
            'author'  => 'Amara Nwosu',
            'role'    => 'Creative Director, Atelier Hardware',
            'project' => 'E-Commerce Flagship',
        ],
        [
            'quote'   => 'Their ability to combine sharp visual direction with clean, extensible PHP code made adding new campaigns and service pages effortless for our team.',
            'author'  => 'David Mensah',
            'role'    => 'Head of Digital, Luxe Curated Stays',
            'project' => 'Booking & Media Portal',
        ],
    ],

    // =========================================================================
    // FREQUENTLY ASKED QUESTIONS
    // =========================================================================
    'faqs' => [
        [
            'q' => 'How modular is this PHP architecture for future pages and updates?',
            'a' => 'Every header, footer, configuration token, content block, and API handler is separated cleanly. Adding your upcoming About, Services, Blog, or custom client portals drops directly into the existing layout without rewriting core markup.',
        ],
        [
            'q' => 'What happens when a visitor submits the project inquiry or estimate form?',
            'a' => 'Requests are validated server-side with CSRF token verification in PHP and persisted reliably to a structured SQLite database (with automatic JSON fallback in protected storage), returning a unique tracking reference immediately.',
        ],
        [
            'q' => 'Can you customize colors, media reels, copy, and currency before launch?',
            'a' => 'Yes. All brand tokens, pricing displays, copy blocks, portfolio items, and visual media live in centralized configuration files so we can refine copy, add new pages, or introduce localized pricing seamlessly.',
        ],
        [
            'q' => 'How long does a typical DIGIMADI MEDIA flagship build take?',
            'a' => 'Focused launch websites ship in 2–3 weeks, comprehensive flagship builds take 4–6 weeks, and custom multi-device web or mobile platforms are milestone-scheduled across 6–10 weeks.',
        ],
    ],

    // =========================================================================
    // EXTENSIBLE SUBPAGE REGISTRY (READY FOR UPCOMING USER CONTENT)
    // =========================================================================
    'pages' => [
        'about' => [
            'title'       => 'About DIGIMADI MEDIA',
            'eyebrow'     => 'Studio Profile',
            'headline'    => 'Ready for Your Custom Brand Story & Studio Content.',
            'description' => 'This modular PHP subpage shell is already wired into the navigation and inherits your global header, footer, typography, and motion system. Send over your company story, team details, or layout references whenever you are ready to expand it.',
        ],
        'services' => [
            'title'       => 'Services — DIGIMADI MEDIA',
            'eyebrow'     => 'Capabilities Directory',
            'headline'    => 'Modular Services Page Ready for Expanded Specifications.',
            'description' => 'Ready to receive your custom service descriptions, industry verticals, and deliverables matrix.',
        ],
    ],
];
