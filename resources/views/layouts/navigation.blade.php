<nav class="bg-white border-b border-[var(--border-color)] px-6 py-3 flex items-center justify-between sticky top-0 z-30 shadow-sm">

    <!-- Left: Page Title / Breadcrumb -->
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-[var(--primary)] transition-colors p-2 rounded-lg hover:bg-gray-50">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <h2 class="text-lg font-semibold text-[var(--text-main)]">
            @if(request()->routeIs('dashboard')) Overview
            @elseif(request()->routeIs('students.*')) Students
            @elseif(request()->routeIs('courses.*')) Courses
            @elseif(request()->routeIs('lectures.*')) Lectures
            @elseif(request()->routeIs('face.*')) Face Enrollment
            @elseif(request()->routeIs('reports.*')) Reports
            @elseif(request()->routeIs('security.*')) Security Center
            @else Dashboard @endif
        </h2>
    </div>

    <!-- Right: Search, Notifications, Profile -->
    <div class="flex items-center gap-4">
        <!-- Search -->
        <div class="relative hidden md:block">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute right-3 top-2.5"></i>
            <input type="text" placeholder="Search..." class="bg-gray-50 border border-gray-200 text-sm rounded-full pr-10 pl-4 py-2 focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] text-[var(--text-main)] w-64 transition-all">
        </div>

        <!-- Notifications -->
        <button class="relative text-gray-400 hover:text-[var(--primary)] transition-colors p-2 rounded-full hover:bg-gray-50">
            <i data-lucide="bell" class="w-5 h-5"></i>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#E96B75] rounded-full border-2 border-white"></span>
        </button>

        <!-- Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-[var(--text-main)] hover:text-[var(--primary)] transition-colors">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#E8F0FF] to-[#EEEAFE] flex items-center justify-center border border-gray-200">
                    <span class="text-[var(--primary)] font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <span class="hidden md:block">{{ Auth::user()->name }}</span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
            </button>

            <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-48 bg-white border border-[var(--border-color)] rounded-xl shadow-lg py-1 z-50">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[var(--text-main)] hover:bg-gray-50">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-right px-4 py-2 text-sm text-[#E96B75] hover:bg-gray-50">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
