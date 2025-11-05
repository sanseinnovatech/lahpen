@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ $notification->judul }}</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Pemberitahuan</li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>{{ $notification->judul }}</li>
            </ul>
        </div>
    </div>
</div>

<!-- Pemberitahuan Detail Section -->
<section class="blog-detail-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="blog-detail-card bg-white p-6 rounded-lg shadow-lg">
                    <img src="{{ $notification->thumbnail ? asset('storage/' . $notification->thumbnail) : asset('assets/img/blog/default.jpg') }}"
                         alt="{{ $notification->judul }}"
                         class="w-full rounded-lg shadow-lg mb-4">
                    <h2 class="text-3xl font-bold text-gray-800">{{ $notification->judul }}</h2>
                    <p class="text-gray-500 mt-2">
                        Dipublikasikan pada {{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y') }}
                    </p>
                    <p class="text-gray-600 mt-4">{{ $notification->konten }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
