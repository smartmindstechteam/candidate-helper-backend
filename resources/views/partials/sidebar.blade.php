<aside class="w-64 bg-white border-r min-h-screen hidden md:block">
    <div class="p-4">
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-semibold' : '' }}">Dashboard</a>
            <a href="{{ route('candidates.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('candidates.*') ? 'bg-gray-100 font-semibold' : '' }}">Candidates</a>
            <a href="{{ route('profile') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('profile') ? 'bg-gray-100 font-semibold' : '' }}">Profile</a>
            <a href="{{ route('settings') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('settings') ? 'bg-gray-100 font-semibold' : '' }}">Settings</a>
        </nav>
    </div>
</aside>
