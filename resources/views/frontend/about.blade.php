@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Tentang Kami</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Tentang Kami</li>
            </ul>
        </div>
    </div>
</div>

<!-- About Section -->
<section class="about-section section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="{{ asset('tema/assets/img/about/01.jpg') }}" alt="About Us" class="w-full rounded-lg shadow-lg">
            </div>
            <div class="col-lg-6">
                <h2 class="text-3xl font-bold text-gray-800">Siapa Kami?</h2>
                <p class="text-gray-600 my-4">
                    Kami adalah penyedia layanan internet terbaik yang menawarkan kecepatan tinggi dengan harga terjangkau.
                    Dengan pengalaman bertahun-tahun, kami berkomitmen memberikan pelayanan terbaik untuk Anda.
                </p>
                <p class="text-gray-600">
                    Layanan kami mencakup berbagai paket internet yang bisa disesuaikan dengan kebutuhan pelanggan.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
