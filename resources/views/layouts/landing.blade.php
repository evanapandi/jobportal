<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Temukan lowongan pekerjaan yang sesuai dengan karir impian Anda. Bergabunglah dengan tim kami.' }}">
    <title>{{ $title ?? 'Lowongan Kerja' }} — {{ config('app.name', 'MedCareer') }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo/icon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo/icon.ico') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Overlock:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .font-overlock {
            font-family: 'Overlock', cursive;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Styling untuk job list yang profesional */
        .job-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem 0;
        }
        .job-list li {
            position: relative;
            padding-left: 1.6rem;            /* indent lebih rapih */
            padding-bottom: 0.5rem;          /* jarak antar bullet lebih tight */
            padding-top: 0.125rem;
            line-height: 1.5;                /* line-height lebih profesional */
            color: #374151;
            font-size: 0.9375rem;
        }
        .job-list li:before {
            content: "▸";
            position: absolute;
            left: 0.25rem;
            top: 0.35rem;
            color: #3b82f6;
            font-weight: bold;
            font-size: 0.875rem;
        }
        .job-list li:last-child {
            padding-bottom: 0;
        }
        /* Typography halus untuk konten deskripsi/persyaratan */
        .job-content p {
            margin: 0 0 0.75rem 0;
            line-height: 1.6;
        }
        .job-content p:last-child {
            margin-bottom: 0;
        }
        .job-content ul.job-list,
        .job-content ol.job-list {
            margin-top: 0.25rem;
        }
        /* Hover effect untuk readability */
        .job-list li:hover {
            color: #1f2937;
        }
        /* Dotted pattern for hero decoration */
        .dotted-pattern {
            background-image: radial-gradient(circle, rgb(59 130 246 / 0.35) 1.5px, transparent 1.5px);
            background-size: 10px 10px;
        }
        /* Subtle noise overlay for unique hero feel */
        .hero-noise {
            background-image:
                radial-gradient(circle at 20% 10%, rgba(59, 130, 246, 0.1) 0 2px, transparent 3px),
                radial-gradient(circle at 80% 30%, rgba(96, 165, 250, 0.08) 0 2px, transparent 3px),
                radial-gradient(circle at 40% 80%, rgba(59, 130, 246, 0.06) 0 2px, transparent 3px),
                radial-gradient(circle at 70% 70%, rgba(96, 165, 250, 0.06) 0 2px, transparent 3px);
            background-size: 180px 180px;
            mix-blend-mode: multiply;
        }
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        /* Fade in animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }
        /* Navbar shadow saat scroll */
        #site-header.navbar-scrolled {
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.08), 0 2px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900">
    @yield('content')
    <script>
        (function() {
            var header = document.getElementById('site-header');
            if (!header) return;
            function onScroll() {
                header.classList.toggle('navbar-scrolled', window.scrollY > 10);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
    @stack('scripts')
</body>
</html>
