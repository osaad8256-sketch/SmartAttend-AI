<aside class="w-64 sidebar-gradient border-l border-[var(--border-color)] flex flex-col h-screen sticky top-0 z-40 shadow-[1px_0_15px_rgba(0,0,0,0.02)] transition-all duration-300"
       :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full md:translate-x-0 md:w-20'">

    <!-- Brand Area -->
    <div class="h-16 flex items-center px-6 border-b border-[var(--border-color)]">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="bg-gradient-to-br from-[#5267E8] to-[#8B6CE8] p-2 rounded-xl text-white shadow-sm shrink-0">
                <i data-lucide="fingerprint" class="w-5 h-5"></i>
            </div>
            <div class="whitespace-nowrap transition-opacity duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 hidden md:block'">
                <h1 class="text-lg font-bold text-[var(--text-main)]">SmartAttend</h1>
                <p class="text-[10px] text-[var(--text-muted)] font-medium">AI Platform</p>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1 custom-scrollbar">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('dashboard') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Overview</span>
        </a>

        <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('students.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('students.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Students</span>
        </a>

        <a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('courses.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="book-open" class="w-5 h-5 {{ request()->routeIs('courses.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Courses</span>
        </a>

        <a href="{{ route('lectures.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('lectures.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="presentation" class="w-5 h-5 {{ request()->routeIs('lectures.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Lectures</span>
        </a>

        <a href="{{ route('face.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('face.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="scan-face" class="w-5 h-5 {{ request()->routeIs('face.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Face Enrollment</span>
        </a>

        <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('reports.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="file-text" class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Reports</span>
        </a>

        <a href="{{ route('security.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('security.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="shield" class="w-5 h-5 {{ request()->routeIs('security.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Security Center</span>
        </a>

        <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('settings.*') ? 'bg-[#E8F0FF] text-[#5267E8] font-semibold' : 'text-[var(--text-muted)] hover:bg-gray-50 hover:text-[var(--text-main)]' }}">
            <i data-lucide="settings" class="w-5 h-5 {{ request()->routeIs('settings.*') ? 'text-[#5267E8]' : 'text-gray-400 group-hover:text-[#5267E8]' }}"></i>
            <span class="whitespace-nowrap" :class="sidebarOpen ? 'block' : 'hidden md:block'">Settings</span>
        </a>
    </nav>

    <!-- Footer / System Status -->
    <div class="p-4 border-t border-[var(--border-color)]">
        <div class="bg-[#DDF8EC] rounded-xl p-3 flex items-center justify-between text-sm">
            <span class="text-[#16A779] font-medium flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#16A779] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#16A779]"></span>
                </span>
                AI Online
            </span>
        </div>
    </div>
</aside>
