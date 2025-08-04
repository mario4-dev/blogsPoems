<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $metaTitle ?? 'Default Title' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Default description' }}">
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body class="bg-gray-50 text-gray-700 flex flex-col min-h-screen">
    <header class="shadow-lg bg-white">
        <x-navigation />
    </header>

    @session('status')
        <div class="max-w-2xl mx-auto mt-4 px-6 py-3 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 shadow">
            {{ $value }}
        </div>
    @endsession

    <main class="flex-1 max-w-4xl mx-auto w-full px-6 py-8">
        {{ $slot }}
    </main>

    @isset($sidebar)
    <aside id="sidebar" class="fixed right-0 top-20 w-72 bg-white border-l border-gray-200 shadow-lg px-6 py-6 rounded-l-xl z-40">
        <h3 class="text-lg font-semibold mb-3 text-gray-800">Sidebar</h3>
        <div>{{ $sidebar }}</div>
    </aside>
    @endisset

    <footer class="mt-auto py-6 bg-white border-t shadow text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Tu Sitio. Todos los derechos reservados.
    </footer>
</body>
</html>
