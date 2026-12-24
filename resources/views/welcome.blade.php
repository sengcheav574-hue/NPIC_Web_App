
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bean & Brew | Coffee Management</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #f8f5ef;
            --white: #ffffff;
            --brown: #3c2418;
            --brown-light: #684832;
            --caramel: #b98250;
            --muted: #8b8178;
            --border: #e9e1d7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--brown);
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            padding: 20px 0;
            background: rgba(248, 245, 239, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--brown);
        }

        .navbar-brand span {
            color: var(--caramel);
        }

        .nav-link {
            color: var(--brown-light);
            font-size: 14px;
            font-weight: 600;
            margin: 0 12px;
            transition: .3s;
        }

        .nav-link:hover {
            color: var(--caramel);
        }

        .nav-btn {
            background: var(--brown);
            color: white;
            padding: 12px 24px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .nav-btn:hover {
            background: var(--caramel);
            color: white;
        }

        /* HERO */

        .hero {
            padding: 85px 0 100px;
            position: relative;
            overflow: hidden;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--caramel);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .hero-label::before {
            content: "";
            width: 35px;
            height: 1px;
            background: var(--caramel);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 5.5vw, 76px);
            line-height: 1.12;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--brown);
        }

        .hero h1 span {
            color: var(--caramel);
            font-style: italic;
        }

        .hero-description {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
            max-width: 490px;
            margin-bottom: 35px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--brown);
            color: white;
            padding: 16px 27px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 5px;
            transition: .3s;
        }

        .primary-btn:hover {
            background: var(--caramel);
            color: white;
            transform: translateY(-3px);
        }

        .secondary-btn {
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            padding: 15px 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .hero-image-wrapper {
            position: relative;
            padding: 0 15px 20px 0;
        }

        .hero-image {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border-radius: 4px;
        }

        .image-tag {
            position: absolute;
            bottom: 0;
            left: -20px;
            background: var(--white);
            padding: 18px 25px;
            box-shadow: 0 10px 35px rgba(60, 36, 24, .1);
        }

        .image-tag small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .image-tag strong {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        /* INTRO */

        .intro-section {
            background: var(--brown);
            color: white;
            padding: 32px 0;
        }

        .intro-item {
            text-align: center;
            padding: 10px;
            border-right: 1px solid rgba(255,255,255,.15);
        }

        .intro-item:last-child {
            border: none;
        }

        .intro-item i {
            color: #d6a777;
            font-size: 23px;
            margin-right: 10px;
        }

        .intro-item span {
            font-size: 13px;
            font-weight: 600;
        }

        /* SECTION TITLES */

        .section {
            padding: 100px 0;
        }

        .section-label {
            color: var(--caramel);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 46px);
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
        }

        /* ABOUT */

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 430px;
            object-fit: cover;
        }

        .about-content {
            padding-left: 40px;
        }

        .about-content p {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
        }

        .about-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }

        .about-list li {
            margin-bottom: 17px;
            font-size: 14px;
            font-weight: 600;
        }

        .about-list i {
            color: var(--caramel);
            margin-right: 12px;
        }

        /* FEATURES */

        .features-section {
            background: #f0ebe3;
        }

        .feature-card {
            background: white;
            padding: 35px 30px;
            height: 100%;
            border: 1px solid transparent;
            transition: .35s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: #d9c2a9;
            box-shadow: 0 15px 35px rgba(60,36,24,.08);
        }

        .feature-number {
            color: #c7a78b;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .feature-icon {
            font-size: 32px;
            color: var(--caramel);
            margin-bottom: 25px;
        }

        .feature-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        /* COFFEE SHOWCASE */

        .showcase-section {
            background: var(--cream);
        }

        .product-card {
            background: white;
            overflow: hidden;
            height: 100%;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(60,36,24,.1);
        }

        .product-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            transition: .5s;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .product-image {
            overflow: hidden;
        }

        .product-info {
            padding: 23px;
        }

        .product-info h5 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
        }

        .product-info p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .product-icon {
            color: var(--caramel);
            font-size: 20px;
        }

        /* CTA */

        .cta-section {
            background: var(--brown);
            color: white;
            padding: 90px 20px;
            text-align: center;
        }

        .cta-section .section-title {
            color: white;
            max-width: 650px;
            margin: 0 auto 20px;
        }

        .cta-section p {
            color: #c7b7aa;
            max-width: 550px;
            margin: 0 auto 30px;
            line-height: 1.9;
        }

        .cta-btn {
            display: inline-block;
            padding: 15px 30px;
            background: #c18a5b;
            color: white;
            font-size: 13px;
            font-weight: 700;
            border-radius: 4px;
            transition: .3s;
        }

        .cta-btn:hover {
            background: white;
            color: var(--brown);
        }

        /* FOOTER */

        footer {
            background: #281910;
            color: white;
            padding: 55px 0 25px;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
        }

        .footer-brand span {
            color: #c18a5b;
        }

        .footer-description {
            color: #a99a8e;
            font-size: 13px;
            line-height: 1.9;
            max-width: 350px;
        }

        .footer-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 13px;
        }

        .footer-links a {
            color: #a99a8e;
            font-size: 13px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .social-links a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 38px;
            height: 38px;
            border: 1px solid #604838;
            color: white;
            margin-right: 8px;
            border-radius: 50%;
            transition: .3s;
        }

        .social-links a:hover {
            background: var(--caramel);
            border-color: var(--caramel);
        }

        .copyright {
            border-top: 1px solid #493326;
            margin-top: 40px;
            padding-top: 22px;
            text-align: center;
            color: #a99a8e;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 991px) {
            .hero {
                padding: 60px 0;
            }

            .hero-image-wrapper {
                margin-top: 45px;
                padding-left: 15px;
            }

            .about-content {
                padding: 0;
                margin-top: 35px;
            }

            .intro-item {
                border: none;
            }
        }

        @media(max-width: 576px) {
            .hero h1 {
                font-size: 45px;
            }

            .hero-image {
                height: 320px;
            }

            .image-tag {
                left: 0;
            }

            .section {
                padding: 70px 0;
            }

            .about-image img {
                height: 300px;
            }

            .product-card img {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand" href="#">
                <i class="bi bi-cup-hot-fill"></i>
                Bean<span>&</span>Brew.
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#products">Our Coffee</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>

                <!-- No Laravel routes -->
                <a href="#contact" class="nav-btn">
                    Get Started <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="hero-label">
                        Coffee Shop Management
                    </div>

                    <h1>
                        Great Coffee.
                        <span>Better Business.</span>
                    </h1>

                    <p class="hero-description">
                        Every great coffee shop deserves a great
                        management system. Simplify your daily
                        operations, manage your products, track sales
                        and grow your business with confidence.
                    </p>

                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        <a href="#features" class="primary-btn">
                            Explore Our System
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#about" class="secondary-btn">
                            Discover More
                            <i class="bi bi-play-circle"></i>
                        </a>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="hero-image-wrapper">

                        <img
                            class="hero-image"
                            src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1200"
                            alt="Premium Coffee Shop">

                        <div class="image-tag">
                            <small>Made with passion</small>
                            <strong>Every cup tells a story.</strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- INTRO STRIP -->
    <section class="intro-section">

        <div class="container">

            <div class="row">

                <div class="col-md-4 intro-item">
                    <i class="bi bi-cup-hot"></i>
                    <span>Premium Coffee Experience</span>
                </div>

                <div class="col-md-4 intro-item">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Smart Business Management</span>
                </div>

                <div class="col-md-4 intro-item">
                    <i class="bi bi-stars"></i>
                    <span>Simple & Modern Technology</span>
                </div>

            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->
    <section class="section" id="about">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="about-image">

                        <img
                            src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1000"
                            alt="Coffee preparation">

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="about-content">

                        <div class="section-label">
                            About Our System
                        </div>

                        <h2 class="section-title">
                            More Than Coffee.
                            It's About Better Management.
                        </h2>

                        <p>
                            Bean & Brew is a modern Coffee Management
                            System designed to make daily shop
                            operations easier, faster and more organized.
                        </p>

                        <p>
                            From managing products and inventory
                            to handling sales and generating reports,
                            everything can be managed in one place.
                        </p>

                        <ul class="about-list">

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Easy product and category management
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Fast sales and order processing
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Smart inventory tracking
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                Detailed sales reporting
                            </li>

                        </ul>

                        <a href="#features" class="primary-btn">
                            Learn About Features
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FEATURES SECTION -->
    <section class="section features-section" id="features">

        <div class="container">

            <div class="text-center mb-5">

                <div class="section-label">
                    What We Provide
                </div>

                <h2 class="section-title">
                    Everything Your Business Needs.
                </h2>

                <p class="section-description">
                    Powerful tools to help you manage every
                    part of your coffee shop efficiently.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">01 / PRODUCTS</div>

                        <div class="feature-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h5>Product Management</h5>

                        <p>
                            Manage products, categories, prices
                            and product information with ease.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">02 / SALES</div>

                        <div class="feature-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>

                        <h5>Sales Management</h5>

                        <p>
                            Process orders, manage transactions
                            and organize daily sales activities.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">03 / INVENTORY</div>

                        <div class="feature-icon">
                            <i class="bi bi-clipboard-data"></i>
                        </div>

                        <h5>Inventory Control</h5>

                        <p>
                            Monitor stock quantities, suppliers
                            and product availability.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">04 / CUSTOMERS</div>

                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h5>Customer Management</h5>

                        <p>
                            Organize customer records and
                            build better customer relationships.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">05 / REPORTS</div>

                        <div class="feature-icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>

                        <h5>Reports & Analytics</h5>

                        <p>
                            Review sales performance and
                            understand your business results.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-number">06 / SECURITY</div>

                        <div class="feature-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <h5>User Management</h5>

                        <p>
                            Organize employees and manage
                            system access securely.
                        </p>

                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- COFFEE SHOWCASE -->
    <section class="section showcase-section" id="products">

        <div class="container">

            <div class="row align-items-end mb-5">

                <div class="col-md-8">

                    <div class="section-label">
                        Coffee Inspiration
                    </div>

                    <h2 class="section-title mb-0">
                        Crafted For Coffee Lovers.
                    </h2>

                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <p class="section-description">
                        Discover the beauty of every coffee moment.
                    </p>

                </div>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="product-card">

                        <div class="product-image">
                            <img
                                src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=800"
                                alt="Cappuccino">
                        </div>

                        <div class="product-info">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5>Cappuccino</h5>

                                <i class="bi bi-cup-hot product-icon"></i>

                            </div>

                            <p>Rich espresso with smooth milk foam.</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="product-card">

                        <div class="product-image">
                            <img
                                src="https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=800"
                                alt="Iced Coffee">
                        </div>

                        <div class="product-info">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5>Iced Coffee</h5>

                                <i class="bi bi-cup-straw product-icon"></i>

                            </div>

                            <p>Refreshing coffee for every day.</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="product-card">

                        <div class="product-image">
                            <img
                                src="https://images.unsplash.com/photo-1497515114629-f71d768fd07c?w=800"
                                alt="Coffee Beans">
                        </div>

                        <div class="product-info">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5>Fresh Coffee</h5>

                                <i class="bi bi-cup-hot product-icon"></i>

                            </div>

                            <p>Freshly prepared coffee with quality beans.</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->
    <section class="cta-section" id="contact">

        <div class="container">

            <div class="section-label">
                Start Your Journey
            </div>

            <h2 class="section-title">
                Make Your Coffee Business
                Work Smarter.
            </h2>

            <p>
                Bring your coffee shop operations together
                with a simple and modern management system.
                Your business deserves better.
            </p>

            <a href="#home" class="cta-btn">
                Explore Our Platform
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5">

                    <div class="footer-brand mb-3">
                        <i class="bi bi-cup-hot-fill"></i>
                        Bean<span>&</span>Brew.
                    </div>

                    <p class="footer-description">
                        A modern coffee shop management solution.
                        Making business operations simpler,
                        smarter and more efficient.
                    </p>

                    <div class="social-links mt-4">

                        <a href="#" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#" aria-label="Telegram">
                            <i class="bi bi-telegram"></i>
                        </a>

                    </div>

                </div>

                <div class="col-6 col-lg-3">

                    <h6 class="footer-title">Quick Links</h6>

                    <ul class="footer-links">

                        <li><a href="#">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#products">Our Coffee</a></li>

                    </ul>

                </div>

                <div class="col-6 col-lg-4">

                    <h6 class="footer-title">Contact Information</h6>

                    <ul class="footer-links">

                        <li>
                            <i class="bi bi-envelope me-2"></i>
                            <a href="mailto:hello@example.com">
                                hello@example.com
                            </a>
                        </li>

                        <li>
                            <i class="bi bi-telephone me-2"></i>
                            <a href="tel:+85512345678">
                                +855 12 345 678
                            </a>
                        </li>

                        <li>
                            <i class="bi bi-geo-alt me-2"></i>
                            <span class="text-secondary">
                                Phnom Penh, Cambodia
                            </span>
                        </li>

                    </ul>

                </div>

            </div>

            <div class="copyright">

                &copy; {{ date('Y') }} Bean & Brew.
                All Rights Reserved.

            </div>

        </div>

    </footer>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
