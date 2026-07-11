<!--start sidebar -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-[260px] flex flex-col transition-transform duration-300 md:translate-x-0 -translate-x-full" style="background-color: #075E54;">

    <!-- Brand -->
    <div class="px-5 py-5 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-white/20">
            <i class="ti ti-brand-whatsapp text-white text-lg"></i>
        </div>
        <span class="text-white text-lg font-semibold tracking-tight" style="font-family: 'Poppins', sans-serif;">Gapura</span>
    </div>

    <!-- Search -->
    <div class="px-4 mb-4">
        <div class="relative">
            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-white/50 text-sm"></i>
            <input type="text" placeholder="Search..." class="w-full bg-white/10 border-0 rounded-xl pl-9 pr-3 py-2 text-sm text-white placeholder-white/50 focus:outline-none focus:ring-1 focus:ring-white/30">
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-4" style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.1) transparent;">

        <!-- Main Navigation -->
        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-white/50">Main Navigation</p>
        <ul class="space-y-0.5 mb-5">
            {{-- dashboard --}}
            <li>
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition-all duration-200
                    {{ request()->routeIs('home') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="ti ti-layout-dashboard text-base {{ request()->routeIs('home') ? 'text-[#25D366]' : '' }}"></i>
                    <span>{{ __('Dashboard') }}</span>
                    @if(request()->routeIs('home'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                    @endif
                </a>
            </li>
        </ul>

    </nav>

    <!-- User info at bottom -->
    <div class="px-4 py-4 border-t border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center">
                <i class="ti ti-user text-base text-white/70"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ Auth::user()->username }}</p>
                <p class="text-[11px] text-white/50 truncate capitalize">{{ Auth::user()->level }}</p>
            </div>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="text-white/50 hover:text-red-300 transition-colors" title="Logout">
                    <i class="ti ti-logout text-base"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>
<!--end sidebar -->
