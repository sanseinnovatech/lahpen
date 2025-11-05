@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Promo</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Promo</li>
            </ul>
        </div>
    </div>
</div>

<!-- Promo Section -->
<section class="promo-section section-padding">
    <div class="container">
        <div id="popupSlider" class="swiper">
            <div class="swiper-wrapper">
                @foreach ($popupCards as $popupCard)
                    <div class="swiper-slide text-center">
                        <img src="{{ asset('storage/' . $popupCard->image_path) }}"
                             alt="{{ $popupCard->name }}"
                             class="rounded-lg mb-4 w-full max-h-64 object-cover custom-image-size">
                        <h2 class="text-2xl font-bold mb-2">{{ $popupCard->name }}</h2>
                        <p class="text-gray-600 mb-4">{{ $popupCard->detail }}</p>
                        <a href="{{ route('frontend.promo.detail', $popupCard->promo_id) }}"
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Selengkapnya
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>

@endsection
