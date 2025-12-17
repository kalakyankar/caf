<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafexplore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="shortcut icon" href="resources/pics/icon.png" type="image/x-icon">
    @livewireStyles
</head>
<style>
  body {
    font-family: 'Poppins', sans-serif !important;
  }
</style>
<body class="bg-gray-50">

<!-- nav -->
    @include('components.navbar')

<!-- isiy -->
    <main class="min-h-screen">
        {{ $slot }}
    </main>

<!-- fewternyaw -->
    @include('components.footer')

    @livewireScripts
    @if (session()->has('message'))
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50"
        >
            {{ session('message') }}
        </div>
    @endif

     @stack('scripts')
</body>
</html>