<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Candidate Helper' }}</title>
    <!-- Vite / Mix: ensure your Laravel setup compiles Tailwind to resources/css/app.css -->
    @if(app()->environment('local'))
        {{-- Using Vite --}}
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">
    <div class="flex">
        @include('partials.sidebar')
        <div class="flex-1">
            @include('partials.header')
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>
