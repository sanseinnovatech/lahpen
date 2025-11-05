@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Daftar Project</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Project</li>
            </ul>
        </div>
    </div>
</div>

<!-- Project List Section -->
<section class="projects-section section-padding">
    <div class="container">
        <form method="GET" class="mb-6">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Project..."
                   class="border border-gray-300 rounded-lg p-2 w-full">
        </form>

        <div class="row">
            @foreach ($projects as $project)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="project-card bg-white p-6 rounded-lg shadow-lg">
                        @if($project->images->count() > 0)
                            <img src="{{ asset('storage/' . $project->images->first()->image_path) }}"
                                 alt="{{ $project->name }}"
                                 class="w-full rounded-lg shadow-lg mb-4">
                        @endif
                        <h2 class="text-2xl font-bold text-gray-800">{{ $project->name }}</h2>
                        <p class="text-gray-600 mt-2">{{ Str::limit(strip_tags($project->description), 100) }}</p>
                        <a href="{{ route('frontend.projects.detail', $project->id) }}"
                           class="text-blue-500 font-semibold">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $projects->links('vendor.pagination.tailwind') }}
        </div>
    </div>
</section>

@endsection
