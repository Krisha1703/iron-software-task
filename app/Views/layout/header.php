<!-- HEADER -->

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Required Meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta -->
    <title>Iron Task | PDF Solutions for Developers</title>
    <meta name="description" content="IronPDF for C++ - Generate, modify and process PDFs efficiently using modern C++ tools.">
    <meta name="keywords" content="IronPDF, C++, PDF generation, HTML to PDF, PDF processing">

    <!-- Open Graph -->
    <meta property="og:title" content="Iron Task">
    <meta property="og:description" content="Modern task and productivity solutions.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/assets/images/og-image.jpg">

    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico" type="image/x-icon">

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <!-- AOS CSS -->
    <link
        href="https://unpkg.com/aos@2.3.4/dist/aos.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/styles.css">

</head>

<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark pt-3" role="navigation" aria-label="Main navigation">
        <div class="container-fluid px-lg-5 px-1">

            <!-- Logo -->
            <a class="navbar-brand d-none d-lg-block" href="/" aria-label="Homepage">
                <img
                    src="/assets/images/navbar-logo.svg"
                    width="120"
                    alt="Iron Task logo"
                    loading="eager"
                    decoding="async"
                >
            </a>

            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse d-none d-lg-flex" id="navMenu">
                <ul class="navbar-nav align-items-center gap-3">

                    <li class="nav-item dropdown">
                        <a
                            class="nav-link text-white fw-bold nav-anim d-inline-flex align-items-center"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-haspopup="true"
                        >
                            PRODUCTS
                            <span class="ms-1 dropdown-caret" aria-hidden="true"></span>
                        </a>

                        <ul class="dropdown-menu dropdown-theme shadow" role="menu">
                            <li><a class="dropdown-item" href="#">Product 1</a></li>
                            <li><a class="dropdown-item" href="#">Product 2</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="#">ABOUT US</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="#">CAREER</a>
                    </li>

                </ul>
            </div>

            <!-- Mobile toggle -->
            <button
                class="navbar-toggler border-0 ms-0"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu"
                aria-controls="mobileMenu"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

        </div>
    </nav>
</header>

<!-- Offcanvas Mobile Menu -->
<div
    class="offcanvas offcanvas-start text-white py-4"
    tabindex="-1"
    id="mobileMenu"
    aria-labelledby="mobileMenuLabel"
>
    <div class="offcanvas-header">

        <a href="/" class="mb-0" aria-label="Homepage">
            <img
                src="/assets/images/navbar-logo.svg"
                width="180"
                alt="Iron Task logo"
                loading="lazy"
                decoding="async"
            >
        </a>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
            aria-label="Close menu"
        ></button>
    </div>

    <div class="offcanvas-body">
        <ul class="navbar-nav gap-3">

            <li class="nav-item dropdown">
                <a
                    class="nav-link dropdown-toggle text-white fw-bold"
                    data-bs-toggle="dropdown"
                    role="button"
                    aria-expanded="false"
                >
                    PRODUCTS
                </a>
                <ul class="dropdown-menu" role="menu">
                    <li><a class="dropdown-item" href="#">Product 1</a></li>
                    <li><a class="dropdown-item" href="#">Product 2</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white fw-bold" href="#">ABOUT US</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white fw-bold" href="#">CAREER</a>
            </li>

        </ul>
    </div>
</div>
