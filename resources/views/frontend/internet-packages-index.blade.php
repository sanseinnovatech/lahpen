@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Packages</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Package</li>
            </ul>
        </div>
    </div>
</div>

<!-- Paket Internet Section -->
<section class="internet-packages section-padding">
    <div class="container">
        <div class="row">
            @foreach ($packages as $package)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="package-card bg-white p-6 rounded-lg shadow-lg">
                        <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}"
                             class="w-full rounded-lg shadow-lg mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $package->name }}</h2>
                        <p class="text-gray-600 mt-2">Kecepatan: {{ $package->speed }}</p>
                        <p class="text-gray-600">Harga: Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                        <a href="{{ route('frontend.internet-packages.detail', $package->id) }}"
                           class="text-blue-500 font-semibold">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $packages->links('vendor.pagination.tailwind') }}
        </div>
    </div>
</section>

@endsection
