@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Blog Grid</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Blog Grid</li>
            </ul>
        </div>
    </div>
</div>

<!-- Blog Grid Section -->
<section class="blog-section section-padding">
    <div class="container">
        <div class="row">
            @foreach ($blogs as $blog)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="blog-card">
                        <img src="{{ $blog->thumbnail_path ? asset('storage/' . $blog->thumbnail_path) : asset('assets/img/blog/default.jpg') }}"
                             alt="{{ $blog->judul }}"
                             class="w-full rounded-lg shadow-lg">
                        <div class="blog-content">
                            <h3 class="text-xl font-bold mt-3">{{ $blog->judul }}</h3>
                            <p class="text-gray-600">{{ Str::limit(strip_tags($blog->konten), 100) }}</p>
                            <a href="{{ route('frontend.blog.detail', $blog->slug) }}" class="text-blue-500 font-semibold">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
</section>

@endsection
