<header class="bg-white shadow p-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
        <button class="md:hidden p-2 rounded bg-gray-100" x-on:click="$dispatch('toggle-sidebar')">☰</button>
        <h1 class="text-xl font-semibold text-blue-600">Candidate Helper</h1>
    </div>
    <div class="flex items-center space-x-4">
        <form action="#" method="GET">
            <input type="text" name="q" placeholder="Search..." class="border rounded px-3 py-1" />
        </form>
        <div class="text-sm text-gray-600">Welcome, <strong>{{ Auth::user()->name ?? 'Guest' }}</strong></div>
    </div>
</header>
