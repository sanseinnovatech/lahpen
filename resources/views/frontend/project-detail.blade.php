@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ $project->name }}</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li><a href="{{ route('frontend.projects.index') }}">Project</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>{{ $project->name }}</li>
            </ul>
        </div>
    </div>
</div>

<!-- Project Detail Section -->
<section class="project-detail-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="project-detail-card bg-white p-6 rounded-lg shadow-lg">
                    @if($project->images->count() > 0)
                        <div class="project-gallery">
                            @foreach($project->images as $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $project->name }}"
                                     class="w-full rounded-lg shadow-lg mb-4">
                            @endforeach
                        </div>
                    @endif
                    <h2 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h2>
                    <p class="text-gray-600 mt-4">{{ $project->description }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
