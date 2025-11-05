@extends('layouts.main')

@section('content')

   <!-- Breadcrumb Section Start -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="left-shape">
        <img src="{{ asset('tema/assets/img/breadcrumb-shape.png') }}" alt="img">
    </div>
    <div class="right-shape">
        <img src="{{ asset('tema/assets/img/breadcrumb-shape-2.png') }}" alt="img">
    </div>
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title">
                <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ $notification->judul }}</h1>
            </div>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li>
                    <i class="fa-solid fa-chevron-right"></i>
                </li>
                <li>{{ $notification->judul }}</li>
            </ul>
        </div>
    </div>
</div>

<!-- News Details Section Start -->
<section class="news-details-section section-padding">
    <div class="container">
        <div class="news-details-wrapper">
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="news-post-details">
                        <div class="single-news-post">
                            <div class="post-featured-thumb">
                            <img src="{{ $notification->thumbnail_url }}" alt="{{ $notification->judul }}" class="w-32 h-32 object-cover rounded shadow-lg">

                            </div>
                            <div class="post-content">
                                <ul class="post-list d-flex align-items-center">
                                    <li>
                                        <i class="fa-regular fa-user"></i>
                                        By Admin
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y') }}
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-tag"></i>
                                        {{ $notification->kategori }}
                                    </li>
                                </ul>
                                <h3>{{ $notification->judul }}</h3>
                                <p class="mb-3">{!! $notification->konten !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="main-sidebar sticky-style">
                        <!-- Recent Blogs Sidebar -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title">
                                <h3>Recent Posts</h3>
                            </div>
                            <div class="recent-post-area">
                                @foreach ($blogs as $recentBlog)
                                <div class="recent-items">
                                    <div class="recent-thumb">
                                        <img src="{{ asset('storage/' . $recentBlog->thumbnail_path) }}" alt="{{ $recentBlog->judul }}">
                                    </div>
                                    <div class="recent-content">
                                        <ul>
                                            <li>
                                                <i class="fa-solid fa-calendar-days"></i>
                                                {{ \Carbon\Carbon::parse($recentBlog->created_at)->translatedFormat('d F Y') }}
                                            </li>
                                        </ul>
                                        <h6>
                                            <a href="{{ route('blogs.show', $recentBlog->id) }}">
                                                {{ $recentBlog->judul }}
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tags Sidebar -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title">
                                <h4>Tags</h4>
                            </div>
                            <div class="news-widget-categories">
                                <div class="tagcloud">
                                    <a href="#">Technology</a>
                                    <a href="#">Innovation</a>
                                    <a href="#">Business</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
