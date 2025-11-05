<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <style>
        @media (max-width: 768px) {

            /* Styling untuk memastikan map berada di bawah menu pada mobile */
            #map {
                position: relative;
                z-index: 1;
                /* Map memiliki z-index rendah */
            }

            /* Styling untuk menu melayang */
            nav {
                position: fixed;
                z-index: 10;
                /* Menu melayang dengan z-index lebih tinggi */
            }

            /* Pastikan interaksi tetap dengan pointer-events */
            nav {
                pointer-events: auto;
            }
        }

        main {
            padding-bottom: 80px;
            /* Tinggi dari nav bar float */
        }
    </style>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<!-- Styles -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex lg:gap-4 flex-col lg:flex-row">
        <!-- Sidebar for Desktop -->
        <aside
            class="w-64 bg-gradient-to-br from-blue-500 to-blue-900 text-white shadow-lg rounded-r-3xl hidden lg:block">
            <!-- Branding -->
            <div class="p-6">
                <h2 class="text-2xl font-bold flex items-center space-x-2">
                    <i class="fas fa-leaf"></i>&nbsp;
                    {{ config('app.name') }}
                </h2>
            </div>

            <!-- Navigation -->
            <nav class="mt-4 space-y-2 px-4">
                <a href="{{ route('dashboard') }}"
                    class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                          {{ Route::is('dashboard') ? 'bg-white text-blue-600' : ' text-white hover:bg-blue-700' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <div x-data="{ open: {{ request()->routeIs('coverage_areas.index', 'internet_packages.index', 'promo.index', 'partners.index', 'projects.index', 'popup_cards.index', 'testimonials.index', 'users.index') ? 'true' : 'false' }} }" class="space-y-2">
                    <button @click="open = !open"
                        class="block w-full text-left px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg hover:bg-blue-700 transition duration-300"
                        :class="open ? 'bg-blue-700' : ''">
                        <i class="fas fa-folder"></i>
                        <span>Master</span>
                        <i :class="open ? 'fas fa-chevron-up ml-auto' : 'fas fa-chevron-down ml-auto'"></i>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95" class="pl-6 space-y-2 origin-top">
                        <a href="{{ route('coverage_areas.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                                 {{ Route::is('coverage_areas.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-map"></i>
                            <span>Coverage</span>
                        </a>
                        <a href="{{ route('internet_packages.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                                 {{ Route::is('internet_packages.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-wifi"></i>
                            <span>Paket Internet</span>
                        </a>
                        <a href="{{ route('promo.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                                 {{ Route::is('promo.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-ticket"></i>
                            <span>Promo</span>
                        </a>
                        <a href="{{ route('partners.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                                 {{ Route::is('partners.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-handshake"></i>
                            <span>Partners</span>
                        </a>
                        <a href="{{ route('projects.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                             {{ Route::is('projects.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-handshake"></i>
                            <span>Projects</span>
                        </a>
                        <a href="{{ route('popup_cards.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                             {{ Route::is('popup_cards.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Pop Up Cards</span>
                        </a>
                        <a href="{{ route('testimonials.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                             {{ Route::is('testimonials.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Testimoni</span>
                        </a>
                        <a href="{{ route('users.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                                 {{ Route::is('users.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-user"></i>
                            <span>Users</span>
                        </a>
                        <a href="{{ route('wilayah.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                             {{ Route::is('wilayah.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-map"></i>
                            <span>Wilayah</span>
                        </a>
                    </div>
                </div>

                <!-- Collapsible Group -->
                <div x-data="{ open: {{ request()->routeIs('blogs.index', 'pemberitahuan.index') ? 'true' : 'false' }} }" class="space-y-2">
                    <button @click="open = !open"
                        class="block w-full text-left px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg hover:bg-blue-700"
                        :class="open ? 'bg-blue-700' : ''">
                        <i class="fas fa-folder"></i>
                        <span>Media</span>
                        <i :class="open ? 'fas fa-chevron-up ml-auto' : 'fas fa-chevron-down ml-auto'"></i>
                    </button>
                    <div x-show="open" class="pl-6 space-y-2">
                        <a href="{{ route('blogs.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                              {{ Route::is('blogs.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-newspaper"></i>
                            <span>Blogs</span>
                        </a>
                        <a href="{{ route('pemberitahuan.index') }}"
                            class="block px-4 py-3 text-lg font-medium flex items-center space-x-2 rounded-lg
                              {{ Route::is('pemberitahuan.index') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                            <i class="fas fa-bell"></i>
                            <span>Pemberitahuan</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- User Profile & Logout -->
            <div class="mt-auto p-6 border-t border-blue-400">

                <nav class="mt-4 space-y-2">
                    <a href="{{ route('profile.show') }}"
                        class="block px-4 py-3 flex items-center space-x-2 text-white bg-white-700 rounded-lg shadow hover:bg-blue-800  {{ Route::is('profile.show') ? 'bg-white text-blue-600' : 'text-white hover:bg-blue-700' }}">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 flex items-center space-x-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>


        <!-- Main Content -->
        <div class="flex-1">
            <!-- Header -->
            <header class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-900 shadow-lg rounded-b-3xl">
                <div
                    class="max-w-7xl mx-auto py-6 px-4 sm:px-6 flex flex-col sm:flex-row items-center sm:justify-between gap-4">
                    <!-- Title -->
                    <h1 class="text-xl sm:text-2xl font-bold text-white text-center sm:text-left">
                        {{ $header ?? 'Dashboard' }}
                    </h1>

                    <!-- Buttons -->
                    <div class="flex flex-wrap justify-center sm:justify-end gap-2">
                        <a href="/admin/general-settings"
                            class="px-4 py-2 bg-white text-blue-600 text-sm font-semibold rounded-lg shadow hover:bg-gray-100 transition">
                            Settings
                        </a>
                        <a href="/"
                            class="px-4 py-2 bg-white text-blue-600 text-sm font-semibold rounded-lg shadow hover:bg-gray-100 transition">
                            WEB
                        </a>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="p-4 sm:p-6 lg:p-8 bg-gray-50 min-h-screen">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
            <footer
                class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-900 text-white py-4 mt-8 rounded-3xl shadow-2xl relative z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row justify-between items-center">
                        <!-- Footer Branding -->
                        <div class="text-center sm:text-left">
                            <h4 class="font-semibold text-lg">{{ config('app.name') }}</h4>
                            <p class="text-sm mt-1">Connecting People with Internet Everywhere.</p>
                        </div>
                    </div>

                    <!-- Footer Bottom -->
                    <div class="text-center text-xs mt-4">
                        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    </div>
                </div>
            </footer>


        </div>

        <!-- Bottom Navigation for Mobile -->
        <nav
            class="bg-blue-600 shadow-lg fixed inset-x-4 bottom-4 lg:hidden flex flex-col items-center p-2 border-t rounded-full gap-2 z-40">

            <!-- Menu Utama -->
            <div class="flex justify-around w-full">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="flex flex-col items-center {{ Route::is('dashboard') ? 'text-white' : 'text-blue-200 hover:text-white' }}">
                    <i class="fas fa-tachometer-alt text-xl"></i>
                </a>

                <!-- Profile -->
                <a href="{{ route('profile.show') }}"
                    class="flex flex-col items-center {{ Route::is('profile.show') ? 'text-white' : 'text-blue-200 hover:text-white' }}">
                    <i class="fas fa-user text-xl"></i>
                </a>

                <!-- Master Dropdown -->
                <div x-data="{ openMaster: false }" class="relative">
                    <button @click="openMaster = !openMaster"
                        class="text-blue-200 hover:text-white focus:outline-none">
                        <i class="fas fa-folder text-xl"></i>
                    </button>
                    <div x-show="openMaster" x-transition @click.away="openMaster = false"
                        class="absolute bottom-12 left-1/2 transform -translate-x-1/2 bg-white rounded-lg shadow-lg p-2 flex flex-col gap-2">
                        <!-- Coverage -->
                        <a href="{{ route('coverage_areas.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-book mr-2"></i>
                            Coverage
                        </a>
                        <!-- Paket Internet -->
                        <a href="{{ route('internet_packages.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-wifi mr-2"></i>
                            Paket Internet
                        </a>
                        <!-- Promo -->
                        <a href="{{ route('promo.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-ticket mr-2"></i>
                            Promo
                        </a>
                        <!-- Partner -->
                        <a href="{{ route('partners.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-handshake mr-2"></i>
                            Partners
                        </a>
                        <!-- Projects -->
                        <a href="{{ route('projects.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-handshake mr-2"></i>
                            Projects
                        </a>
                        <!-- Users -->
                        <a href="{{ route('users.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            Users
                        </a>
                    </div>
                </div>

                <!-- Media Dropdown -->
                <div x-data="{ openMedia: false }" class="relative">
                    <button @click="openMedia = !openMedia" class="text-blue-200 hover:text-white focus:outline-none">
                        <i class="fas fa-photo-video text-xl"></i>
                    </button>
                    <div x-show="openMedia" x-transition @click.away="openMedia = false"
                        class="absolute bottom-12 left-1/2 transform -translate-x-1/2 bg-white rounded-lg shadow-lg p-2 flex flex-col gap-2">
                        <!-- Blogs -->
                        <a href="{{ route('blogs.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-newspaper mr-2"></i>
                            Blogs
                        </a>
                        <!-- Pemberitahuan -->
                        <a href="{{ route('pemberitahuan.index') }}"
                            class="text-blue-600 hover:text-blue-800 flex items-center">
                            <i class="fas fa-bell mr-2"></i>
                            Pemberitahuan
                        </a>
                    </div>
                </div>

                <!-- Logout -->
                <button type="button" onclick="confirmLogout()"
                    class="flex flex-col items-center text-red-400 hover:text-white focus:outline-none">
                    <i class="fas fa-sign-out-alt text-xl"></i>
                </button>
                <!-- Logout -->
                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                    @csrf
                </form>
            </div>
        </nav>



    </div>

    @livewireScripts
</body>
<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of your account.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Logout',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    }
</script>

</html>
