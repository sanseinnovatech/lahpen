<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-500 to-indigo-600 flex flex-col justify-center items-center px-4 relative overflow-hidden">
        <!-- Particle Effect -->
        <div class="absolute inset-0 z-0">
            <canvas id="particles"></canvas>
        </div>

        <!-- Logo -->
        <div class="mb-6 z-10">
            <x-authentication-card-logo />
        </div>

        <!-- Authentication Card -->
        <div class="bg-white shadow-lg rounded-lg w-full max-w-sm md:max-w-md p-6 md:p-8 z-10">
            <!-- Validation Errors -->
            <x-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Input -->
                <div class="mb-4">
                    <x-label for="email" value="{{ __('Email') }}" class="text-gray-700 font-medium" />
                    <x-input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="block mt-2 w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-300" />
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <x-label for="password" value="{{ __('Password') }}" class="text-gray-700 font-medium" />
                    <x-input id="password" type="password" name="password" required autocomplete="current-password"
                        class="block mt-2 w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-300" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-4">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-700 transition duration-300">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg py-3 transition transform hover:scale-105 duration-300">
                        {{ __('Log in') }}
                    </x-button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <footer class="mt-8 text-white text-sm text-center z-10">
            &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
        </footer>
    </div>

    <!-- Particle Animation Script -->
    <script>
        const canvas = document.getElementById('particles');
        const ctx = canvas.getContext('2d');
        let particlesArray = [];

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 5 + 1;
                this.speedX = Math.random() * 3 - 1.5;
                this.speedY = Math.random() * 3 - 1.5;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                if (this.size > 0.2) this.size -= 0.1;
            }

            draw() {
                ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            for (let i = 0; i < 100; i++) {
                particlesArray.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particlesArray.forEach((particle, index) => {
                particle.update();
                particle.draw();

                if (particle.size <= 0.2) {
                    particlesArray.splice(index, 1);
                    particlesArray.push(new Particle());
                }
            });

            requestAnimationFrame(animateParticles);
        }

        initParticles();
        animateParticles();
    </script>
</x-guest-layout>
