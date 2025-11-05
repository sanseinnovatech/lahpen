@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Pemberitahuan</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Pemberitahuan</li>
            </ul>
        </div>
    </div>
</div>

<!-- Pemberitahuan List Section -->
<section class="pemberitahuan-section section-padding">
    <div class="container">
        @if(isset($pemberitahuan) && $pemberitahuan->count() > 0)
            <div class="row">
                @foreach ($pemberitahuan as $item)
                    <div class="col-lg-6 col-md-12 mb-4">
                        <div class="pemberitahuan-card bg-white p-6 rounded-lg shadow-lg">
                            <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('assets/img/blog/default.jpg') }}"
                                 alt="{{ $item->judul }}"
                                 class="w-full rounded-lg shadow-lg mb-4">
                            <h2 class="text-2xl font-bold text-gray-800">{{ $item->judul }}</h2>
                            <p class="text-gray-600 mt-4">{{ Str::limit(strip_tags($item->konten), 100) }}</p>
                            <a href="{{ route('frontend.pemberitahuan.detail', $item->id) }}" class="text-blue-500 font-semibold">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                {{ $pemberitahuan->links('vendor.pagination.tailwind') }}
            </div>
        @else
            <p class="text-center text-gray-500">Tidak ada pemberitahuan yang tersedia.</p>
        @endif
    </div>
</section>

@endsection
