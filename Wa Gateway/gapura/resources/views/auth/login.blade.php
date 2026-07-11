<x-layout-auth>
    @slot('title', 'Login')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <div class="min-h-screen flex items-center justify-center bg-[#f0f2f5]" style="font-family: 'Poppins', sans-serif;">
        <div class="flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden m-4 min-h-[600px]">
            
            <!-- Sisi Kiri: Formulir Login -->
            <div class="w-full md:w-1/2 p-10 md:p-14 flex flex-col justify-between">
                <div>
                    <!-- Branding: Gapura -->
                    <div class="flex items-center gap-3 mb-10">
                        <div class="w-10 h-10 bg-[#25D366] rounded-xl flex items-center justify-center shadow-lg shadow-[#25D366]/20">
                            <i class="bi bi-whatsapp text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-semibold tracking-tight text-gray-900">Gapura</span>
                    </div>

                    <div class="mb-8">
                        <h1 class="text-3xl font-medium tracking-tight text-gray-900 mb-2">Log in to your Account</h1>
                        <p class="text-gray-500">Welcome back! Please enter your details.</p>
                    </div>



                    <!-- Formulir Login Utama -->
                    <form class="space-y-5" action="{{ route('login') }}" method="POST">
                        @csrf
                        
                        @if (session()->has('alert'))
                        <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 text-sm">
                            {{ session('alert')['msg'] ?? 'Login failed. Please try again.' }}
                        </div>
                        @endif

                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
                            <input type="text" id="username" name="username" class="block w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#25D366] focus:border-[#25D366] outline-none transition-all text-gray-900" placeholder="Enter your email" value="admin" required autofocus>
                            @error('username')
                                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                                <a href="#" class="text-sm font-medium text-[#128C7E] hover:text-[#075E54]">Forgot password?</a>
                            </div>
                            <div class="relative">
                                <input type="password" id="password" name="password" class="block w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#25D366] focus:border-[#25D366] outline-none transition-all text-gray-900" placeholder="••••••••" required>
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="remember" class="w-4 h-4 text-[#25D366] border-gray-300 rounded focus:ring-[#25D366]">
                            <label for="remember" class="ml-2 block text-sm text-gray-600">Keep me logged in</label>
                        </div>

                        <button type="submit" class="w-full bg-[#128C7E] text-white font-medium py-3 rounded-lg hover:bg-[#075E54] transition-all shadow-md">
                            Log In
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sisi Kanan: Visual Branding (Hijau WhatsApp yang lebih kalem) -->
            <div class="hidden md:flex md:w-1/2 bg-[#128C7E] p-12 flex-col items-center justify-center text-center text-white relative">
                <!-- Pola latar belakang tipis (Opsional untuk tekstur) -->
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
                
                <div class="z-10 max-w-sm">
                    <!-- Icon Keamanan Sederhana namun Elegan -->
                    <div class="mb-10 inline-flex items-center justify-center w-24 h-24 bg-white/15 rounded-[2rem] border border-white/20 backdrop-blur-md shadow-2xl">
                        <i class="bi bi-whatsapp text-6xl text-white"></i>
                    </div>

                    <h2 class="text-3xl font-semibold tracking-tight mb-4 leading-tight">Fastest WhatsApp Gateway</h2>
                    <p class="text-white/90 text-lg font-light leading-relaxed mb-10">
                        Powerful, reliable, and secure WhatsApp API integration for your business communication.
                    </p>

                    <!-- Indikator Carousel -->
                    <div class="flex justify-center gap-1.5">
                        <div class="w-2 h-2 rounded-full bg-white/30"></div>
                        <div class="w-6 h-2 rounded-full bg-white"></div>
                        <div class="w-2 h-2 rounded-full bg-white/30"></div>
                    </div>
                </div>

                <!-- Footer tipis di sisi kanan -->
                <div class="absolute bottom-8 text-white/50 text-xs font-normal uppercase tracking-[0.2em]">
                    Enterprise Solutions &bull; 2024
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</x-layout-auth>

