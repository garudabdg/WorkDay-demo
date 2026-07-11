<x-layout-auth>
    @slot('title', 'Register')
    <main class="w-full h-screen flex flex-col items-center justify-center p-4 relative overflow-hidden" style="background-color: #023425;">
        <!-- Header / Logo -->
        <div class="absolute top-0 left-0 w-full p-6 flex justify-between items-center z-10">
            <h1 class="font-bold text-2xl tracking-tighter" style="color: #25D366; font-family: 'Poppins', sans-serif;">Gapura</h1>
            
            <div class="text-white text-sm">
                Already have an account? <a href="{{ route('login') }}" class="font-semibold hover:underline border-b border-white pb-0.5">Sign in</a>
            </div>
        </div>

        <!-- Geometric Background Elements -->
        <div class="absolute inset-x-0 bottom-0 pointer-events-none">
           <svg viewBox="0 0 1440 320" class="opacity-10 w-full">
               <path fill="#C4F82B" fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,250.7C960,235,1056,181,1152,165.3C1248,149,1344,171,1392,181.3L1440,192V320H1392C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320H0Z"></path>
           </svg>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-[460px] p-8 md:p-12 z-20 mx-4 h-auto max-h-[90vh] overflow-y-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2 font-sans tracking-tight">Create account</h2>
                <p class="text-gray-500">Get started with Gapura today.</p>
            </div>

             <form class="space-y-4" action="{{ route('register') }}" method="POST">
                @csrf
                
                @if (session()->has('alert'))
                <div class="bg-red-50 border-1 border-red-200 text-red-600 rounded-lg p-3 text-sm flex items-center mb-4">
                     <i class="bi bi-exclamation-circle-fill mr-2"></i> {{ session('alert')['msg'] ?? 'Error' }}
                </div>
                @endif

                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                    <input type="text" id="username" name="username" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-black focus:ring-0 transition-colors bg-white {{ $errors->has('username') ? 'border-red-500' : '' }}" placeholder="Enter username" value="{{ old('username') }}" required autofocus>
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email address</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-black focus:ring-0 transition-colors bg-white {{ $errors->has('email') ? 'border-red-500' : '' }}" placeholder="Enter email" value="{{ old('email') }}" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-black focus:ring-0 transition-colors bg-white pr-10" placeholder="Create password" required>
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                             <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-black text-white font-bold py-3.5 rounded-full hover:bg-gray-800 transition-colors shadow-lg">
                        Create Account
                    </button>
                </div>

                <p class="text-xs text-center text-gray-400 mt-6">
                    By clicking "Create Account", you agree to our Terms of Service and Privacy Policy.
                </p>
            </form>
        </div>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        }
    </script>
</x-layout-auth>
