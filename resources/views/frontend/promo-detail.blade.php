@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ $promo->title }}</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li><a href="{{ route('frontend.promo.index') }}">Promo</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>{{ $promo->title }}</li>
            </ul>
        </div>
    </div>
</div>

<!-- Promo Detail Section -->
<section class="promo-detail-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="promo-detail-card bg-white p-6 rounded-lg shadow-lg">
                    <img src="{{ asset('storage/' . $promo->image_path) }}"
                         alt="{{ $promo->title }}"
                         class="w-full rounded-lg shadow-lg mb-4">
                    <h2 class="text-3xl font-bold text-gray-800">{{ $promo->title }}</h2>
                    <p class="text-gray-500 mt-2">
                        Berlaku hingga {{ \Carbon\Carbon::parse($promo->valid_until)->translatedFormat('d F Y') }}
                    </p>
                    <p class="text-gray-600 mt-4">{{ $promo->description }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
