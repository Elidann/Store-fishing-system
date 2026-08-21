<nav class="bg-gray-800 text-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold flex items-center gap-2 whitespace-nowrap">
                    Eli fishing store
                </a>
                {{--desktop nav links, hidden sa mob (hidden md:flex ) --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Fishing materials
                    </a>
                    <a href="{{ route('customers.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('customers.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Customers
                    </a>
                    <a href="{{ route('sales.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('sales.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Sales
                    </a>

                    @if(auth()->user()->isAdmin())
                    <details class="relative">
                        <summary class="list-none cursor-pointer flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-700 hover:text-white select-none {{ request()->routeIs('admin.*') ? 'bg-blue-600 text-white' : '' }}">
                            Admin
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </summary>
                        <div class="absolute left-0 mt-1 w-44 bg-white text-gray-800 rounded-lg shadow-lg z-10 overflow-hidden">
                            <a href="{{ route('admin.users.index') }}" class="block px-4 py-2.5 hover:bg-gray-50 text-sm">Manage users</a>
                            <a href="{{ route('admin.settings') }}" class="block px-4 py-2.5 hover:bg-gray-50 text-sm">Overview</a>
                        </div>
                    </details>
                    @endif
                </div>
            </div>
                
            <div class="hidden md:block">
                <details class="relative">
                    <summary class="list-none cursor-pointer flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full bg-white/10 hover:bg-white/15 select-none">
                        <span class="w-7 h-7 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-medium text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="text-sm">{{ auth()->user()->name }}</span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ ucfirst(auth()->user()->role) }}</span>
                        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </summary>
                    <div class="absolute right-0 mt-1 w-40 bg-white text-gray-800 rounded-lg shadow-lg z-10 overflow-hidden">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 hover:bg-gray-50 text-sm">Logout</button>
                        </form>
                    </div>
                </details>
            </div>

            <button id="navToggle" aria-expanded="false" aria-controls="navMenu" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="navMenu" class="hidden md:hidden pb-4">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">Dashboard</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('products.*') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">Fishing materials</a>
            <a href="{{ route('customers.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('customers.*') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">Customers</a>
            <a href="{{ route('sales.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('sales.*') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">Sales</a>

            @if(auth()->user()->isAdmin())
            <details class="relative">
                <summary class="list-none cursor-pointer px-3 py-2 rounded hover:bg-gray-700 select-none">Admin ▾</summary>
                <div class="pl-4">
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 rounded">Manage users</a>
                    <a href="{{ route('admin.settings') }}" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 rounded">Overview</a>
                </div>
            </details>
            @endif

            <div class="mt-3 pt-3 border-t border-gray-700">
                <div class="px-3 flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-gray-700 text-sm">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- pang hamburger -->
<script>
    document.getElementById('navToggle').addEventListener('click', function () {
        const open = document.getElementById('navMenu').classList.toggle('hidden');
        document.getElementById('navToggle').setAttribute('aria-expanded', !open);
    });
</script>