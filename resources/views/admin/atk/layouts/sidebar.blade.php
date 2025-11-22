<aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white/90 backdrop-blur border-r border-slate-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
    <div class="h-16 flex items-center px-6 border-b border-slate-200">
        <span class="text-lg font-semibold text-slate-900">ATK Panel</span>
    </div>
    <nav class="p-4 space-y-2">
        <a href="{{ route('atk.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-100 text-slate-700 {{ request()->routeIs('atk.dashboard') ? 'bg-violet-50 text-violet-700 border-l-4 border-violet-600' : '' }}" aria-current="{{ request()->routeIs('atk.dashboard') ? 'page' : 'false' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 3.22l6 4.5V17a1 1 0 01-1 1h-3v-4H8v4H5a1 1 0 01-1-1V7.72l6-4.5z" />
            </svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('atk.jenis.index') }}" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-100 text-slate-700 {{ request()->routeIs('atk.jenis.*') ? 'bg-violet-50 text-violet-700 border-l-4 border-violet-600' : '' }}" aria-current="{{ request()->routeIs('atk.jenis.*') ? 'page' : 'false' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v1h4a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h4V4a1 1 0 011-1zm-4 5v8h10V8H6z" clip-rule="evenodd" />
            </svg>
            <span>Master Jenis</span>
        </a>
        <a href="{{ route('atk.master.index') }}" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-100 text-slate-700 {{ request()->routeIs('atk.master.*') ? 'bg-violet-50 text-violet-700 border-l-4 border-violet-600' : '' }}" aria-current="{{ request()->routeIs('atk.master.*') ? 'page' : 'false' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M2 4a2 2 0 012-2h5a2 2 0 012 2v3h5a2 2 0 012 2v5a2 2 0 01-2 2H9a2 2 0 01-2-2v-3H4a2 2 0 01-2-2V4zm5 3V4H4v3h3zm2 2v5h7V9H9z" clip-rule="evenodd" />
            </svg>
            <span>Master Barang</span>
        </a>
    </nav>
</aside>
