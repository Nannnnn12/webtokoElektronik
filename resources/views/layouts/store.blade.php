<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- WAJIB untuk fetch --}}
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
</head>
<style>
    @keyframes slide-down {
        0% {
            opacity: 0;
            transform: translateY(-20px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-down {
        animation: slide-down 0.3s ease-out;
    }

    #mainHeader {
        will-change: transform;
    }
</style>


<body class="bg-gray-50 overflow-x-hidden">

    {{-- Navbar --}}
    @include('components.store.header')

    {{-- Konten halaman --}}
    @yield('content')

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    </script>
</body>

</html>
