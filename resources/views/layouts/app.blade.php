<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Primary Meta Tags -->
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', config('seo.description'))">
    @hasSection('keywords')
    <meta name="keywords" content="@yield('keywords')">
    @endif

    <!-- Canonical -->
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', config('seo.description'))">
    <meta property="og:image" content="@yield('og_image', config('seo.og_image'))">
    <meta property="og:site_name" content="PDF Editor Online">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', config('app.name'))">
    <meta name="twitter:description" content="@yield('og_description', config('seo.description'))">
    <meta name="twitter:image" content="@yield('og_image', config('seo.og_image'))">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN (replace with compiled CSS in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' }
                    }
                }
            }
        }
    </script>

    <!-- Google Tag Manager -->
    @if(config('analytics.gtm_id'))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ config('analytics.gtm_id') }}');</script>
    @endif

    <!-- Schema Markup -->
    @stack('schema')

    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- GTM noscript -->
    @if(config('analytics.gtm_id'))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('analytics.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-primary-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/>
                        </svg>
                        <span class="text-xl font-bold text-gray-900">PDF<span class="text-primary-600">Editor</span></span>
                    </a>
                    <div class="hidden md:flex space-x-6">
                        <a href="{{ route('editor') }}" class="text-gray-600 hover:text-primary-600 font-medium text-sm">Editor</a>
                        <a href="{{ route('blog.index') }}" class="text-gray-600 hover:text-primary-600 font-medium text-sm">Blog</a>
                        <div class="relative group">
                            <button class="text-gray-600 hover:text-primary-600 font-medium text-sm flex items-center">
                                Tools <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="absolute top-full left-0 mt-1 w-56 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="/add-text-to-pdf" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Add Text to PDF</a>
                                <a href="/highlight-pdf-online" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Highlight PDF</a>
                                <a href="/sign-pdf-online" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Sign PDF Online</a>
                                <a href="/annotate-pdf-online" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Annotate PDF</a>
                                <a href="/draw-on-pdf" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Draw on PDF</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('editor') }}" class="bg-primary-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-primary-700 transition-colors">
                        Edit PDF Free
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-8 h-8 text-primary-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/>
                        </svg>
                        <span class="text-xl font-bold text-white">PDF<span class="text-primary-400">Editor</span> Online</span>
                    </div>
                    <p class="text-sm text-gray-400 max-w-sm">Free online PDF editor. Add text, highlight, draw, sign, and annotate PDF files directly in your browser. No registration required.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Tools</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/edit-pdf-online" class="hover:text-white transition-colors">Edit PDF Online</a></li>
                        <li><a href="/add-text-to-pdf" class="hover:text-white transition-colors">Add Text to PDF</a></li>
                        <li><a href="/highlight-pdf-online" class="hover:text-white transition-colors">Highlight PDF</a></li>
                        <li><a href="/sign-pdf-online" class="hover:text-white transition-colors">Sign PDF Online</a></li>
                        <li><a href="/annotate-pdf-online" class="hover:text-white transition-colors">Annotate PDF</a></li>
                        <li><a href="/draw-on-pdf" class="hover:text-white transition-colors">Draw on PDF</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Solutions</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/pdf-editor-for-students" class="hover:text-white transition-colors">For Students</a></li>
                        <li><a href="/pdf-editor-for-lawyers" class="hover:text-white transition-colors">For Lawyers</a></li>
                        <li><a href="/pdf-editor-for-teachers" class="hover:text-white transition-colors">For Teachers</a></li>
                        <li><a href="/pdf-editor-for-businesses" class="hover:text-white transition-colors">For Business</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
                <p>© {{ date('Y') }} PDF Editor Online. All rights reserved.</p>
                <p class="mt-2 sm:mt-0">Free PDF editor - No registration required</p>
            </div>
        </div>
    </footer>

    <!-- Google Analytics 4 -->
    @if(config('analytics.ga4_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('analytics.ga4_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ config('analytics.ga4_id') }}', { send_page_view: true });

        // Google Ads
        @if(config('analytics.ads_conversion_id'))
        gtag('config', '{{ config('analytics.ads_conversion_id') }}');
        @endif
    </script>
    @endif

    <!-- Alpine.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>

    @livewireScripts

    @stack('scripts')
</body>
</html>
