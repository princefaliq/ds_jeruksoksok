<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ setting('site_name', config('app.name', 'Laravel')) }}</title>
    <meta name="description" content="@yield('description', setting('meta_description') ?? setting('site_description', 'Portal resmi ' . setting('site_name', config('app.name', 'Laravel'))))">
    <meta name="theme-color" content="#0f172a">
    <meta name="thumbnailUrl" content="{{ asset('storage/' . setting('site_logo', 'favicon.png')) }}" itemprop="thumbnailUrl" />
    <link rel="canonical" href="{{ url()->current() }}">
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/' . setting('site_logo', 'favicon.png')) }}">
    
    @php
        // Cek jika halaman mengirimkan $ogImage (misal dari halaman detail event)
        // Jika tidak, gunakan gambar default dari pengaturan
        $ogImagePath = isset($ogImage) ? $ogImage : setting('og_image', 'og-default.jpg');
        $ogImageUrl  = \Illuminate\Support\Str::startsWith($ogImagePath, 'http')
                        ? $ogImagePath
                        : asset('storage/' . $ogImagePath);
    @endphp

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Beranda') — {{ setting('site_name', config('app.name', 'Laravel')) }}">
    <meta property="og:description" content="@yield('description', setting('meta_description', ''))">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="600">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">
    <!-- Panggil public.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('css')
    @vite(['resources/css/public.css'])
    @vite(['resources/css/public.css', 'resources/js/public.js'])
    
</head>
<body class="h-full bg-[#0b2b4b] text-slate-800 antialiased font-sans flex flex-col min-h-screen">

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col relative">
        @yield('content')
    </main>

    <!-- FAB & Modals -->
    @include('partials.fab')
    @include('partials.modals')

    <!-- Script Publik -->
    @stack('js')
    
</body>
</html>