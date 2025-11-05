
@extends('layouts.main')

@section('content')
 <!-- Back To Top Start -->
    <button id="back-top" class="back-to-top">
        <i class="fa-regular fa-arrow-up"></i>
    </button>

    <!-- Mouse Cursor -->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <main>
        <div class="container">
            <h1><?php echo $notification['judul']; ?></h1>
            <p><?php echo $notification['konten']; ?></p>
            <small>Posted on: <?php echo date('d F Y', strtotime($notification['created_at'])); ?></small>
        </div>
    </main>

    @endsection
