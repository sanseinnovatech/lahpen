<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Gramentheme">
    <meta name="description" content="s - Digital Marketing Agency Html Template">
    <!-- ======== Page title ============ -->
    <title>{{ $title ?? 'Home' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('tema/assets/img/favicon.svg') }}">
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('tema/assets/css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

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
    <style>
        .whatsapp-widget {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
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
                                <a href="index.html">
                                    <img src="assets/img/logo/black-logo.svg" alt="logo-img">
                                </a>
                            </div>
                            <div class="offcanvas__close">
                                <button>
                                <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text d-none d-xl-block">
                            Nullam dignissim, ante scelerisque the  is euismod fermentum odio sem semper the is erat, a feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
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
                                        <a target="_blank" href="#">Main Street, Melbourne, Australia</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a href="mailto:info@example.com"><span class="mailto:info@example.com">info@example.com</span></a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="fal fa-clock"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a target="_blank" href="#">Mod-friday, 09am -05pm</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center">
                                    <div class="offcanvas__contact-icon mr-15">
                                        <i class="far fa-phone"></i>
                                    </div>
                                    <div class="offcanvas__contact-text">
                                        <a href="tel:+11002345909">+11002345909</a>
                                    </div>
                                </li>
                            </ul>
                            <div class="header-button mt-4">

                            </div>
                            <div class="main-button">
                                <a href="contact.html"> <span class="theme-btn"> Get Started </span><span class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                            </div>
                            <div class="social-icon d-flex align-items-center">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas__overlay"></div>

        <!-- Header Section Start -->
        <header id="header-sticky" class="header-1 style-2">
            <div class="container-fluid">
                <div class="mega-menu-wrapper">
                    <div class="header-main">
                        <div class="logo">
                            <a href="index.html" class="header-logo-3">
                                <img src="assets/img/logo/black-logo.svg" alt="logo-img">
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
                                        <li class="has-dropdown">
                                        <a href="{{ route('about') }}">About Us</a>
                                        <li>
                                            <a href="service-details.html">
                                                Coverage
                                            </a>
                                            <li>
                                                <a href="{{ route('frontend.internet-packages.index') }}">Package</a>
                                            </li>
                                       <li>
                                            <!-- <a href="news-details.html"> -->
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
                                <a href=""> <span class="theme-btn"> Get Started </span><span class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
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

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>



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
                                    <img src="assets/img/logo/white-logo.svg" alt="img">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p>
                                    {{-- {!! $generalSettings->about !!} --}}
                                    <p>{!! Str::limit($generalSettings->about ?? 'No information available.', 220) !!}</p>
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
