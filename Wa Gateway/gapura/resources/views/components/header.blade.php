<!-- Top Navbar -->
<header class="sticky top-0 z-30 bg-white border-b border-gray-100">
    <div class="flex items-center justify-between px-5 py-3">
        <!-- Left: Mobile menu + Breadcrumb -->
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleSidebar()" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gray-50 text-gray-500 hover:bg-gray-100 transition-colors">
                <i class="ti ti-menu-2 text-lg"></i>
            </button>
            <div>
                <p class="text-[11px] uppercase tracking-wider text-gray-400 font-medium leading-tight">{{ __('Overview') }}</p>
                <p class="text-sm font-semibold text-gray-800 leading-tight tracking-tight" style="font-family: 'Poppins', sans-serif;">{{ $title ?? config('app.name', 'Gapura') }}</p>
            </div>
        </div>

        <!-- Center: Search (desktop) -->
        <div class="hidden md:flex items-center flex-1 max-w-md mx-8">
            <div class="relative w-full">
                <i class="ti ti-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" placeholder="Search anything..." class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-300 transition-all">
            </div>
        </div>

        <!-- Right: Actions + Profile -->
        <div class="flex items-center gap-2">
            <!-- Notification bell -->
            <button class="relative w-9 h-9 rounded-xl bg-gray-50 text-gray-500 hover:bg-gray-100 transition-colors inline-flex items-center justify-center">
                <i class="ti ti-bell text-lg"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Messages -->
            <button class="w-9 h-9 rounded-xl bg-gray-50 text-gray-500 hover:bg-gray-100 transition-colors inline-flex items-center justify-center">
                <i class="ti ti-mail text-lg"></i>
            </button>

            <!-- Divider -->
            <div class="hidden sm:block w-px h-7 bg-gray-200 mx-1"></div>

            <!-- Profile dropdown -->
            <div class="dropdown dropdown-user-setting">
                <button class="flex items-center gap-2.5 rounded-xl px-2.5 py-1.5 hover:bg-gray-50 transition-colors"
                    data-bs-toggle="dropdown">
                    <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center ring-2 ring-gray-100">
                        <i class="ti ti-user text-base text-gray-500"></i>
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-medium text-gray-800 leading-tight">{{ Auth::user()->username }}</p>
                        <p class="text-[11px] text-gray-400 capitalize leading-tight">{{ Auth::user()->level }}</p>
                    </div>
                    <i class="ti ti-chevron-down text-xs text-gray-400"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border border-gray-100 shadow-lg shadow-gray-200/50 rounded-xl p-1.5 text-sm min-w-[180px]">
                    <li class="px-3 py-2 border-b border-gray-100 mb-1">
                        <span class="font-medium text-gray-900 text-sm">{{ Auth::user()->username }}</span>
                        <span class="block text-[11px] text-gray-400 uppercase mt-0.5">{{ __(Auth::user()->level) }}</span>
                    </li>
                    <li>
                        <a class="dropdown-item flex items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-gray-50 text-gray-600 transition-colors"
                            href="{{ route('user.settings') }}">
                            <i class="ti ti-settings text-base text-gray-400"></i>
                            <span>{{ __('Setting') }}</span>
                        </a>
                    </li>
                    <li class="mt-1 pt-1 border-t border-gray-100">
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="dropdown-item flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-red-500 hover:bg-red-50 transition-colors"
                                type="submit">
                                <i class="ti ti-logout text-base"></i>
                                <span>{{ __('Logout') }}</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
