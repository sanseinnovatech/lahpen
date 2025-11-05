<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Gramentheme">
    <meta name="description" content="Digtek - Digital Marketing Agency Html Template">
    <!-- ======== Page title ============ -->
    <title>{{ $title ?? 'Home' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('tema/assets/img/favicon.svg') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('tema/assets/css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- Other CSS Files -->
    <link rel="stylesheet" href="{{ asset('tema/assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/color.css') }}">
    <link rel="stylesheet" href="{{ asset('tema/assets/css/main.css') }}">
    @php
        $customCss = \App\Models\CustomAsset::where('type', 'css')->get();
    @endphp

    @foreach ($customCss as $css)
        <link rel="stylesheet" href="{{ asset('storage/' . $css->path) }}">
    @endforeach

    <style>
        .whatsapp-widget {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
        }

        .case-studies-card-items .content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .case-studies-card-items .title-and-icon {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            /* Space between the title and icon */
        }

        .case-studies-card-items .title h3 {
            margin: 0;
            font-size: 1rem;
            line-height: 1.4;
            /* Ensure good spacing for longer titles */
            flex: 1;
            /* Allow the title to take available space */
            word-wrap: break-word;
            /* Prevent text overflow */
        }

        .case-studies-card-items .icon {
            font-size: 1.2rem;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            /* Prevent the icon from shrinking */
            padding: 13px;
            border-radius: 50%;
            background-color: #f5f5f5;
            /* Optional background for better visibility */
            color: #333;
        }

        .case-studies-card-items .icon i {
            display: block;
        }

        .whatsapp-button {
            width: 60px;
            height: 60px;
            background-color: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .whatsapp-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
        }

        .whatsapp-card {
            display: none;
            position: absolute;
            bottom: 80px;
            right: 100;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 250px;
            padding: 15px;
            text-align: center;
        }

        .whatsapp-card h4 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #333;
        }

        .whatsapp-card p {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .whatsapp-chat-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #25d366;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .whatsapp-chat-link:hover {
            background: #1ebc57;
        }
    </style>

</head>

<body>

    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="H" class="letters-loading">
                    H
                </span>
                <span data-text-preloader="E" class="letters-loading">
                    E
                </span>
                <span data-text-preloader="P" class="letters-loading">
                    P
                </span>
                <span data-text-preloader="I" class="letters-loading">
                    I
                </span>
                <span data-text-preloader="K" class="letters-loading">
                    K
                </span>
                <span data-text-preloader="U" class="letters-loading">
                    U
                </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>



    <!-- Back To Top Start -->
    <button id="back-top" class="back-to-top">
        <i class="fa-regular fa-arrow-up"></i>
    </button>

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('tema/assets/img/logo/black-logo.svg') }}" alt="logo-img">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">
                        {{ $description ?? 'Welcome to our platform. We provide exceptional services tailored to your needs.' }}
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank"
                                        href="#">{{ $address ?? 'Main Street, Melbourne, Australia' }}</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:{{ $email ?? 'info@example.com' }}">
                                        {{ $email ?? 'info@example.com' }}
                                    </a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank"
                                        href="#">{{ $workingHours ?? 'Mod-Friday, 09am -05pm' }}</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:{{ $phone ?? '+11002345909' }}">
                                        {{ $phone ?? '+11002345909' }}
                                    </a>
                                </div>
                            </li>
                        </ul>
                        <div class="main-button">
                            <a href="{{ url('contact') }}">
                                <span class="theme-btn"> Get Started </span>
                                <span class="arrow-btn">
                                    <i class="fa-regular fa-arrow-up-right"></i>
                                </span>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            @if (!empty($socialLinks))
                                @foreach ($socialLinks as $link)
                                    <a href="{{ $link['url'] }}" target="_blank">
                                        <i class="{{ $link['icon'] }}"></i>
                                    </a>
                                @endforeach
                            @else
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="logo">
                        <a href="index.html" class="header-logo">
                            <img src="{{ asset('tema/assets/img/logo/white-logo.svg') }}" alt="logo-img">
                        </a>
                        <a href="index.html" class="header-logo-2">
                            <img src="{{ asset('tema/assets/img/logo/black-logo.svg') }}" alt="logo-img">
                        </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="has-dropdown active menu-thumb">
                                        <a href="/">
                                            Home

                                        </a>

                                    </li>
                                    <li class="has-dropdown active d-xl-none">
                                        <a href="team.html" class="border-none">
                                            Home
                                        </a>

                                    </li>
                                    <li>
                                        <a href="{{ route('about') }}">About Us</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.coverage.index') }}">Coverage</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.internet-packages.index') }}">Package</a>
                                    </li>
                                    <li>
                                        <a>
                                            Blog
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('frontend.blog.grid') }}">Blog Grid</a></li>
                                            <li><a href="{{ route('frontend.pemberitahuan.index') }}">Pemberitahuan</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.promo.index') }}">Promo</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('frontend.projects.index') }}">Project</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                     <div class="header-right d-flex justify-content-end align-items-center">
                        <div class="main-button">
                            <a href=""> <span class="theme-btn"> Get Started </span><span
                                    class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle">
                                <i class="fas fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>



    <!-- Hero Section Start -->
    <section class="hero-section fix hero-1 bg-cover"
        style="background-image: url('{{ asset('tema/assets/img/hero/hero-bg.jpg') }}');">
        <div class="mike-shape">
            <img src="{{ asset('tema/assets/img/hero/mike-shape.png') }}" alt="mike-shape">
        </div>
        <div class="arrow-shape">
            <img src="{{ asset('tema/assets/img/hero/arrow-shape.png') }}" alt="arrow-shape">
        </div>
        <div class="arrow-shape-2">
            <img src="{{ asset('tema/assets/img/hero/arrow-shape.png') }}" alt="arrow-shape">
        </div>
        <div class="energy-shape float-bob-y">
            <img src="{{ asset('tema/assets/img/hero/energy-shape.png') }}" alt="energy-shape">
        </div>
        <div class="rocket-shape">
            <img src="{{ asset('tema/assets/img/hero/rocket.png') }}" alt="rocket" class="float-bob-y">
        </div>
        <div class="container-fluid">
            <div class="hero-title wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                <img src="{{ asset('tema/assets/img/hero/hero-text2.png') }}" alt="hero-text">
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="hero-content">
                        <span class="wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">
                            {{ $heroSubtitle ?? 'Solusi Internet Cepat dan Stabil' }}
                        </span>
                        <h1 class="wow img-custom-anim-right" data-wow-duration="1.5s" data-wow-delay="0.2s">
                            {{ $heroTitle ?? 'Koneksi Internet Tanpa Hambatan' }}
                        </h1>
                        <p class="wow fadeInUp" data-wow-delay=".3s">
                            {{ $heroDescription ?? 'Kami menyediakan layanan internet cepat, stabil, dan terjangkau untuk kebutuhan rumah dan bisnis Anda. Hubungkan dunia Anda tanpa batas.' }}
                        </p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6">
                    <div class="hero-image">
                        <img src="{{ asset('tema/assets/img/hero/hero-image.png') }}" alt="hero-image"
                            class="wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="bg-shape">
                            <img src="{{ asset('tema/assets/img/hero/bg-shape.png') }}" alt="bg-shape">
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <div class="video-right">
                        <a href="{{ $heroVideoUrl ?? 'https://www.youtube.com/watch?v=Cn4G2lZ_g2I' }}"
                            class="video-btn video-popup wow fadeInUp" data-wow-delay=".3s">
                            <i class="fa-duotone fa-play"></i>
                            <img src="{{ asset('tema/assets/img/hero/text-circle.png') }}" alt="text-circle">
                        </a>
                        <p class="wow fadeInUp" data-wow-delay=".5s">
                            {{ $heroClientReview ?? 'Lihat bagaimana pelanggan kami menikmati layanan internet terbaik untuk kebutuhan sehari-hari mereka.' }}
                        </p>
                        <div class="client-items wow fadeInUp" data-wow-delay=".7s">
                            <div class="client-logo">
                                <img src="{{ asset('tema/assets/img/hero/logo.png') }}" alt="logo">
                            </div>
                            <div class="client-img">
                                <img src="{{ asset('tema/assets/img/hero/client.png') }}" alt="client">
                                <div class="star-icon">
                                    <div class="star">
                                        {!! $heroStars ??
                                            '<i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>' !!}
                                    </div>
                                    <span>{{ $heroReviews ?? '450+ ulasan' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Modal for Popup Card -->
    @if ($popupCards->isNotEmpty())
        <div id="popupCardModal"
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
            <div class="bg-white rounded-lg shadow-lg p-6 relative max-w-lg w-full">
                <!-- Close Button -->
                <button id="closePopupCard" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-2xl">
                    &times;
                </button>

                <!-- Slider Content -->
                <div id="popupSlider" class="swiper">
                    <div class="swiper-wrapper">
                        @foreach ($popupCards as $popupCard)
                            <div class="swiper-slide text-center">
                                <img src="{{ asset('storage/' . $popupCard->image_path) }}"
                                    alt="{{ $popupCard->name }}"
                                    class="rounded-lg mb-4 w-full max-h-64 object-cover custom-image-size">
                                <h2 class="text-2xl font-bold mb-2">{{ $popupCard->name }}</h2>
                                <p class="text-gray-600 mb-4">{{ $popupCard->detail }}</p>
                                <a href="{{ route('diskons.show', $popupCard->promo_id) }}"
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                    Selengkapnya
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Slider Navigation -->
                    {{-- <div class="swiper-pagination"></div> --}}
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </div>
    @endif



    <!-- Marque Section Start -->
    <div class="marquee-section-1">
        <div class="mycustom-marque style-2">
            <div class="scrolling-wrap">
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
            </div>
        </div>
        <div class="mycustom-marque style-3">
            <div class="scrolling-wrap">
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST SOLUTION &nbsp;
                    </div>
                    <div class="cmn-textslide">&nbsp;<img src="{{ asset('tema/assets/img/star.png') }}"
                            alt="img">BEST INTERNET&nbsp;
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Service Section Start -->
    <section class="service-section fix section-padding">
        <div class="left-shape float-bob-y">
            <img src="{{ asset('tema/assets/img/service/left-shape.png') }}" alt="left-shape">
        </div>
        <div class="right-shape">
            <img src="{{ asset('tema/assets/img/service/right-shape.png') }}" alt="right-shape">
        </div>
        <div class="bg-shape">
            <img src="{{ asset('tema/assets/img/service/bg-shape.png') }}" alt="bg-shape">
        </div>
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <div class="sub-title wow fadeInUp">
                        <span>Paket Internet Kami</span>
                    </div>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">
                        Internet Cepat <br> untuk Semua Kebutuhan
                    </h2>
                </div>
                <p class="wow fadeInUp" data-wow-delay=".5s">
                    Temukan berbagai pilihan paket internet <br> yang sesuai dengan kebutuhan Anda.
                </p>
            </div>
            <div class="row">
                @foreach ($internetPackages as $package)
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp"
                        data-wow-delay=".{{ $loop->iteration * 2 }}s">
                        <div class="service-box-items">
                            <div class="icon">
                                <!-- Gambar disesuaikan agar ukuran sama -->
                                <div style="width: 100%; height: 250px; overflow: hidden; border-radius: 8px;">
                                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </div>
                            <div class="content">
                                <h4><a
                                        href="{{ route('internet-packages.show', $package->id) }}">{{ $package->name }}</a>
                                </h4>
                                <p>Kecepatan: {{ $package->speed }} Mbps</p>
                                <p>Harga: Rp.{{ number_format($package->price, 0, ',', '.') }}</p>
                                <p>{{ Str::limit($package->description, 100, '...') }}</p>
                                <a href="{{ route('internet-packages.show', $package->id) }}" class="link-btn">
                                    Selengkapnya <i class="fa-regular fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



    <section class="about-section fix section-padding"
        style="background-image: url('tema/assets/img/about/about-bg.png');">
        <div class="left-shape float-bob-y">
            <img src="{{ asset('tema/assets/img/about/left-shape.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="brand-wrapper">
                <h4 class="brand-title">1k + Brands Trust Us</h4>
                <div class="swiper brand-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src=" {{ asset('tema/assets/img/brand/01.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="{{ asset('tema/assets/img/brand//02.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="{{ asset('tema/assets/img/brand/03.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="{{ asset('tema/assets/img/brand//04.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="about-image">
                            <img src="{{ asset('tema/assets/img/about/01.png') }}" alt="img"
                                class="wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <div class="bg-shape">
                                <img src="{{ asset('tema/assets/img/about/bg-shape.png') }}" alt="img">
                            </div>
                            <div class="grap-shape float-bob-x">
                                <img src="{{ asset('tema/assets/img/about/grap.png') }}" alt="img">
                            </div>
                            <div class="box-shape float-bob-y">
                                <img src="{{ asset('tema/assets/img/about/box-shape.png') }}" alt="img">
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-title">
                                <div class="sub-title bg-color-2 wow fadeInUp">
                                    <span>Tentang {{ $generalSettings->name ?? 'Default Company Name' }}</span>
                                </div>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    {{ $generalSettings->name ?? 'Default Company Name' }}
                                </h2>
                            </div>
                            <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                                {!! $generalSettings->about !!}
                            </p>
                            <br>
                            <div class="main-button wow fadeInUp" data-wow-delay=".3s">
                                <a href="#about">
                                    <span class="theme-btn"> LEARN MORE </span>
                                    <span class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Case Study Section Start -->
    <section class="case-studies-section-3 fix section-padding">
        <div class="container">
            <div class="section-title text-center">
                <div class="sub-title wow fadeInUp">
                    <span>Blog Kami</span>
                </div>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    Jelajahi Pembaruan dan Cerita Terbaru

                </h2>
            </div>
        </div>
        <div class="container-fluid">
            <div class="swiper project-slider">
                <div class="swiper-wrapper">
                    @foreach ($blogs as $blog)
                        <div class="swiper-slide">
                            <div class="case-studies-card-items">
                                <div class="thumb">
                                    <img src="{{ asset('storage/' . $blog->thumbnail_path) }}" alt="img">
                                </div>
                                <div class="content">
                                    <div class="title-and-icon">
                                        <div class="title">
                                            <h3>
                                                <a href="{{ route('frontend.berita', ['blog' => $blog->slug]) }}">
                                                    {{ $blog->judul }}
                                                </a>
                                            </h3>
                                            <p>{!! Str::limit($blog->konten, 100, '...') !!}</p>
                                        </div>
                                        <a href="{{ route('frontend.berita', $blog->slug) }}" class="icon">
                                            <i class="fa-regular fa-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </section>

    <!-- Audience Section Start -->
    <section class="audience-section fix section-padding bg-cover"
        style="background-image: url('{{ asset('tema/assets/img/audience-bg.jpg') }}');">
        <div class="container">
            <div class="audience-wrapper">
                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-4">
                        <div class="audience-content">
                            <div class="section-title">
                                <div class="sub-title bg-color-3 wow fadeInUp">
                                    <span class="wow fadeInUp">Cerita Sukses</span>
                                </div>
                                <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">
                                    Kecepatan dan Konektivitas yang Anda Percayai
                                </h2>
                            </div>

                        </div>
                    </div>
                    <!-- Right Column -->
                    <div class="col-lg-8">
                        <div class="audience-right">
                            <div class="audience-img wow fadeInUp" data-wow-delay=".3s">
                                <img src="{{ asset('tema/assets/img/audience-img.jpg') }}" alt="ISP Coverage">
                            </div>
                            <div class="counter-box-area">
                                <!-- Counter Box 1 -->
                                {{-- <div class="counter-box wow fadeInUp" data-wow-delay=".5s">
                                        <h2>
                                            <span class="count">1000</span>+
                                        </h2>
                                        <div class="content">
                                            <h4>Pelanggan Puas</h4>
                                            <p>Kami telah melayani lebih dari 1000 pelanggan dengan koneksi internet cepat dan stabil.</p>
                                        </div>
                                    </div> --}}
                                <!-- Counter Box 2 -->
                                <div class="counter-box wow fadeInUp" data-wow-delay=".7s">
                                    <h2>
                                        <span class="count">500</span>+
                                    </h2>
                                    <div class="content">
                                        <h4>Area Tercakup</h4>
                                        <p>Layanan kami telah menjangkau lebih dari 500 wilayah di seluruh Indonesia.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Team Section Start -->
    <section class="team-section fix section-padding">
        <div class="container">
            <div class="team-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="team-image">
                            <img src="{{ asset('tema/assets/img/team/01.png') }}" alt="img"
                                class="wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <div class="shape-image">
                                <img src="{{ asset('tema/assets/img/team/shape-img.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="team-content">
                            <div class="section-title">
                                <div class="sub-title wow fadeInUp">
                                    <span>OUR EXPERT TEAM</span>
                                </div>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Let’s make something awesome together
                                </h2>
                            </div>
                            <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                                Every pleasure is to be welcomed and every pain avoided. certain circumstances and owing
                                to the claims welcomed and every pain avoided certain circumstances
                            </p>
                            <div class="list-items wow fadeInUp" data-wow-delay=".3s">
                                <ul>
                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 16 16" fill="none">
                                            <path
                                                d="M7.38397 14.1797C7.34153 14.1797 7.29954 14.171 7.26066 14.1539C7.22178 14.1369 7.18683 14.1121 7.15803 14.0809L1.06612 7.49119C1.02551 7.44726 0.99859 7.39244 0.988651 7.33344C0.978712 7.27445 0.986187 7.21384 1.01016 7.15902C1.03414 7.10421 1.07357 7.05758 1.12364 7.02483C1.17371 6.99208 1.23223 6.97464 1.29206 6.97464H4.22437C4.26839 6.97464 4.31191 6.98409 4.35197 7.00234C4.39204 7.0206 4.42772 7.04723 4.45661 7.08045L6.49255 9.42273C6.71258 8.95239 7.13852 8.16925 7.88597 7.21497C8.99095 5.8042 11.0463 3.7294 14.5627 1.85642C14.6307 1.82023 14.7097 1.81083 14.7843 1.83009C14.8588 1.84936 14.9235 1.89587 14.9654 1.96046C15.0073 2.02504 15.0235 2.103 15.0108 2.17894C14.998 2.25488 14.9573 2.32328 14.8966 2.37064C14.8831 2.38113 13.5273 3.44882 11.967 5.40448C10.5309 7.20417 8.62191 10.1469 7.68255 13.946C7.66605 14.0128 7.62767 14.0721 7.57354 14.1144C7.5194 14.1568 7.45263 14.1799 7.38388 14.1799L7.38397 14.1797Z"
                                                fill="#6A47ED" />
                                        </svg>
                                        30-day money back guarantee
                                    </li>
                                    <!-- Repeat items -->
                                </ul>
                            </div>
                            <div class="main-button wow fadeInUp" data-wow-delay=".5s">
                                <a href="team.html"> <span class="theme-btn"> EXPLORE MORE </span><span
                                        class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Testimonial Section Start -->
    <section class="testimonial-section fix section-padding">
        <div class="container">
            <div class="testimonial-wrapper">
                <div class="section-title-area">
                    <div class="section-title">
                        <div class="sub-title bg-color-2 wow fadeInUp">
                            <span>TESTIMONIALS</span>
                        </div>
                        <h2 class="wow fadeInUp" data-wow-delay=".3s">
                            Apa Kata Pelanggan Kami yang Luar Biasa
                        </h2>
                    </div>
                    <p class="wow fadeInUp" data-wow-delay=".5s">
                        Kami memahami pentingnya koneksi internet yang cepat dan stabil <br>
                        untuk mendukung aktivitas sehari-hari Anda. Temukan pengalaman <br>
                        terbaik bersama layanan internet kami.
                    </p>

                </div>
                <div class="row">

                    <div class="col-xl-10 col-lg-8">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                @foreach ($testimonials as $testimonial)
                                    <div class="swiper-slide">
                                        <div class="testimonial-box-items">
                                            <div class="icon">
                                                <img src="{{ asset('tema/assets/img/testimonial/icon.png') }}"
                                                    alt="img">
                                            </div>
                                            <div class="testimonial-img">
                                                @if ($testimonial->photo)
                                                    <img src="{{ asset('storage/' . $testimonial->photo) }}"
                                                        alt="{{ $testimonial->name }}"
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                                                @else
                                                    <img src="{{ asset('tema/assets/img/testimonial/default.png') }}"
                                                        alt="Default"
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                                                @endif
                                                <div class="shape-img">
                                                    <img src="{{ asset('tema/assets/img/testimonial/shape.png') }}"
                                                        alt="Shape">
                                                </div>
                                            </div>

                                            <div class="content">
                                                <div class="client-info">
                                                    <div class="star">
                                                        @for ($i = 0; $i < $testimonial->rating; $i++)
                                                            <i class="fa-solid fa-star"></i>
                                                        @endfor
                                                        @for ($i = $testimonial->rating; $i < 5; $i++)
                                                            <i class="fa-regular fa-star"></i>
                                                        @endfor
                                                    </div>
                                                    <h5>{{ $testimonial->name }}</h5>
                                                </div>
                                                <p>{{ $testimonial->testimony }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section Start -->
    {{-- <section class="contact-section fix section-padding">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <div class="sub-title bg-color-3 wow fadeInUp">
                        <span class="wow fadeInUp">Contact us</span>
                    </div>
                    <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">
                        How can we help you today?
                    </h2>
                </div>
                <p class="white-text wow fadeInUp" data-wow-delay=".5s">
                    The a long established fact that a reader will be <br> distracted the readable content of page when
                    <br> looking at layout the point.
                </p>
            </div>
            <div class="contact-wrapper">
                <div class="row g-4">
                    <div class="col-xl-6">
                        <div class="contact-form-area">
                            <h3>Get in Touch</h3>
                            <form action="{{ route('contact.form.submit') }}" id="contact-form" method="POST">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-lg-6">
                                        <input type="text" name="name" id="name" placeholder="Full Name" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="email" name="email" id="email" placeholder="Email Address" required>
                                    </div>
                                    <div class="col-12">
                                        <textarea name="message" id="message" placeholder="Messages" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site') }}"></div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="theme-btn">
                                            Submit Now
                                            <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd"
                                style="border:0;" allowfullscreen="" loading="lazy"></iframe>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}


    <!-- News Section Start -->
    <section class="news-section section-padding section-bg">
        <div class="left-shape">
            {{-- <img src="{{ asset('assets/img/news/left-shape.png') }}" alt="img"> --}}
        </div>
        <div class="container">
            <div class="section-title text-center">
                <div class="sub-title bg-color-2 wow fadeInUp">
                    <span>BERITA & PEMBERITAHUAN</span>
                </div>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    Tetap Terhubung dengan Update Terbaru
                </h2>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                @foreach ($notifications as $notification)
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="news-box-items">
                            <div class="news-image wow img-custom-anim-top" data-wow-duration="1.5s"
                                data-wow-delay=".{{ $loop->index * 2 }}s">
                                <img src="{{ asset('storage/' . $notification->thumbnail) }}"
                                    alt="{{ $notification->judul }}"
                                    style="width: 100%; height: 200px; object-fit: cover;">

                            </div>
                            <div class="news-content">
                                <ul class="post-cat">
                                    <li class="post-date">
                                        {{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y') }}
                                    </li>


                                </ul>
                                <p>{{ $notification->judul }}</p>
                                <h5>
                                    <a
                                        href="{{ route('notifications.show', $notification->id) }}">{{ $notification->title }}</a>
                                </h5>
                                <div class="news-btn">
                                    <a href="{{ route('notifications.show', $notification->id) }}"
                                        class="link-btn">Baca Selengkapnya <i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Cta Section Start -->
    <section class="cta-section section-bg section-padding pb-0">
        <div class="rokect-shape float-bob-y">
            <img src="{{ asset('tema/assets/img/rokect.png') }}" alt="Rocket">
        </div>
        <div class="container">
            <div class="cta-wrapper bg-cover"
                style="background-image: url('{{ asset('tema/assets/img/cta-bg.jpg') }}');">
                <div class="cta-img wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <img src="{{ asset('tema/assets/img/cta-img.png') }}" alt="CTA Image">
                </div>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    Tetap Terhubung Dengan <br> Teknologi Terdepan
                </h2>
                <div class="main-button wow fadeInUp" data-wow-delay=".5s">
                    <a href="{{ url('/contact') }}">
                        <span class="theme-btn"> Hubungi Spesialis </span>
                        <span class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer Section Start -->
    <section class="footer-section footer-bg fix">
        <div class="container">
            <div class="footer-widgets-wrapper">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <a href="index.html">
                                    <img src="{{ asset('tema/assets/img/logo/white-logo.svg') }}" alt="img">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p>
                                    {{-- {!! $generalSettings->about !!} --}}
                                    {!! Str::limit($generalSettings->about, 220) !!}
                                </p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Quick Links</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="about.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Digtek About
                                    </a>
                                </li>
                                <li>
                                    <a href="service.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Our Services
                                    </a>
                                </li>
                                <li>
                                    <a href="news.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Our Blogs
                                    </a>
                                </li>
                                <li>
                                    <a href="faq.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        FAQ’S
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Contact Us
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Recent Posts</h3>
                            </div>
                            <div class="recent-post-area">
                                <!-- Latest Notification -->
                                @if ($notifications->isNotEmpty())
                                    @php
                                        $latestNotification = $notifications->first();
                                    @endphp
                                    <div class="recent-post-items">
                                        <div class="thumb">
                                            <img src="{{ asset('storage/' . $latestNotification->thumbnail) }}"
                                                alt="Notification Thumbnail">
                                        </div>
                                        <div class="content">
                                            <ul class="post-date">
                                                <li>
                                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                                    {{ \Carbon\Carbon::parse($latestNotification->created_at)->translatedFormat('d F Y') }}
                                                </li>
                                            </ul>
                                            <h6>
                                                <a href="{{ route('notifications.show', $latestNotification->id) }}">
                                                    {{ $latestNotification->judul }}
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                @endif

                                <!-- Latest Blog -->
                                @if ($blogs->isNotEmpty())
                                    @php
                                        $latestBlog = $blogs->first();
                                    @endphp
                                    <div class="recent-post-items mb-0">
                                        <div class="thumb">
                                            <img src="{{ asset('storage/' . $latestBlog->thumbnail_path) }}"
                                                alt="Blog Thumbnail">
                                        </div>
                                        <div class="content">
                                            <ul class="post-date">
                                                <li>
                                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                                    {{ \Carbon\Carbon::parse($latestBlog->created_at)->translatedFormat('d F Y') }}
                                                </li>
                                            </ul>
                                            <h6>
                                                <a href="{{ route('blogs.show', $latestBlog->id) }}">
                                                    {{ $latestBlog->judul }}
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-6 ps-xl-5 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Contact Us</h3>
                            </div>
                            <div class="footer-content">
                                <ul class="contact-info">
                                    <li>
                                        <i class="fa-regular fa-envelope"></i>
                                        <a
                                            href="mailto:{{ $generalSettings->email }}">{{ $generalSettings->email }}</a>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-phone-volume"></i>
                                        <a href="tel:2086660112">{{ $generalSettings->phone }}</a>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper d-flex align-items-center justify-content-between">
                    <p class="wow fadeInLeft color-2" data-wow-delay=".3s">
                        © All Copyright 2024 by Hepiku
                    </p>
                    <ul class="footer-menu wow fadeInRight" data-wow-delay=".5s">
                        <li>
                            <a href="contact.html">
                                Terms & Condition
                            </a>
                        </li>
                        <li>
                            <a href="contact.html">
                                Privacy Policy
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <a href="#" id="scrollUp" class="scroll-icon">
                <i class="far fa-arrow-up"></i>
            </a>
        </div>
    </section>

    {{-- wa --}}
    <div class="whatsapp-widget">
        <div class="whatsapp-button" onclick="toggleWhatsAppCard()">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div class="whatsapp-card" id="whatsapp-card">
            <h4>Chat dengan kami di WhatsApp</h4>
            <p>Halo! Ada yang bisa kami bantu?</p>
            <a href="https://wa.me/1234567890" target="_blank" class="whatsapp-chat-link">
                <i class="fab fa-whatsapp"></i> Mulai Chat
            </a>
        </div>
    </div>
    @php
        $customJs = \App\Models\CustomAsset::where('type', 'js')->get();
    @endphp

    @foreach ($customJs as $js)
        <script src="{{ asset('storage/' . $js->path) }}"></script>
    @endforeach

    <!--<< All JS Plugins >>-->
    <script src="{{ asset('tema/assets/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Viewport Js -->
    <script src="{{ asset('tema/assets/js/viewport.jquery.js') }}"></script>
    <!-- Bootstrap Js -->
    <script src="{{ asset('tema/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Nice Select Js -->
    <script src="{{ asset('tema/assets/js/jquery.nice-select.min.js') }}"></script>
    <!-- Waypoints Js -->
    <script src="{{ asset('tema/assets/js/jquery.waypoints.js') }}"></script>
    <!-- Counterup Js -->
    <script src="{{ asset('tema/assets/js/jquery.counterup.min.js') }}"></script>
    <!-- Swiper Slider Js -->
    <script src="{{ asset('tema/assets/js/swiper-bundle.min.js') }}"></script>
    <!-- MeanMenu Js -->
    <script src="{{ asset('tema/assets/js/jquery.meanmenu.min.js') }}"></script>
    <!-- Magnific Popup Js -->
    <script src="{{ asset('tema/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- Wow Animation Js -->
    <script src="{{ asset('tema/assets/js/wow.min.js') }}"></script>
    <!-- Circle Progress Js -->
    <script src="{{ asset('tema/assets/js/circle-progress.js') }}"></script>
    <!-- Main.js -->
    <script src="{{ asset('tema/assets/js/main.js') }}"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        function toggleWhatsAppCard() {
            const card = document.getElementById('whatsapp-card');
            card.style.display = card.style.display === 'block' ? 'none' : 'block';
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('popupCardModal');
            const closeBtn = document.getElementById('closePopupCard');

            if (modal) {
                // Check if modal has been shown before using localStorage
                const modalShown = localStorage.getItem('popupCardShown');

                if (!modalShown) {
                    // Show the modal after 3 seconds
                    setTimeout(() => {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    }, 3000); // 3000ms = 3 seconds

                    // Set localStorage to track modal has been shown
                    localStorage.setItem('popupCardShown', 'true');
                }

                // Close the modal
                closeBtn.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });

                // Close modal when clicking outside the modal content
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                });

                // Initialize Swiper slider
                new Swiper('#popupSlider', {
                    loop: true,
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });
            }
        });
    </script>

</body>

</html>
