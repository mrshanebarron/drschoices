<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Dr's Choices") — Dr's Choices Insurance</title>
    <meta name="description" content="@yield('meta_description', 'Disability insurance, life insurance, and group health coverage for physicians. Independent brokers serving doctors nationwide.')">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50: '#f0f4f8',
                            100: '#d9e2ec',
                            200: '#bcccdc',
                            300: '#9fb3c8',
                            400: '#829ab1',
                            500: '#627d98',
                            600: '#486581',
                            700: '#334e68',
                            800: '#243b53',
                            900: '#102a43',
                            950: '#0a1929',
                        },
                        gold: {
                            50: '#fff8e1',
                            100: '#ffecb3',
                            200: '#ffe082',
                            300: '#ffd54f',
                            400: '#ffca28',
                            500: '#c9a227',
                            600: '#b08d1e',
                            700: '#8d6e15',
                        },
                    },
                    fontFamily: {
                        serif: ['Merriweather', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="font-sans text-navy-900 antialiased">

{{-- Top Bar --}}
<div class="bg-navy-900 text-white text-xs py-2 px-6 hidden md:block">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <span>Nationwide Coverage &middot; Independent Brokers &middot; Free Consultations</span>
        <div class="flex items-center gap-4">
            <a href="tel:+18005551234" class="hover:text-gold-400 transition-colors">Call: (800) 555-1234</a>
            <a href="{{ route('schedule') }}" class="bg-gold-500 text-navy-900 font-semibold px-3 py-1 rounded hover:bg-gold-400 transition-colors">Schedule Consultation</a>
        </div>
    </div>
</div>

{{-- Navigation --}}
<header class="bg-white border-b border-navy-100 sticky top-0 z-50" x-data="{ open: false }">
    <nav class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <div class="w-8 h-8 bg-navy-900 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
            </div>
            <div>
                <span class="font-serif font-bold text-navy-900 text-lg leading-none">Dr's Choices</span>
                <span class="block text-[10px] text-navy-500 uppercase tracking-wider font-medium leading-none">Insurance Brokerage</span>
            </div>
        </a>

        {{-- Desktop Nav --}}
        <div class="hidden lg:flex items-center gap-8">
            <div class="relative group" x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false">
                <a href="{{ route('disability') }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 transition-colors flex items-center gap-1">
                    Disability Insurance
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                </a>
                <div x-show="hover" x-cloak x-transition class="absolute top-full left-0 mt-2 w-64 bg-white border border-navy-100 rounded-lg shadow-lg py-2 z-50">
                    <a href="{{ route('disability') }}" class="block px-4 py-2 text-sm text-navy-700 hover:bg-navy-50">Overview</a>
                    <a href="{{ route('service', 'disability-insurance-physicians') }}" class="block px-4 py-2 text-sm text-navy-700 hover:bg-navy-50">For Attending Physicians</a>
                    <a href="{{ route('service', 'residents-fellows-disability') }}" class="block px-4 py-2 text-sm text-navy-700 hover:bg-navy-50">For Residents & Fellows</a>
                </div>
            </div>
            <a href="{{ route('life') }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 transition-colors">Life Insurance</a>
            <a href="{{ route('group-health') }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 transition-colors">Group Health</a>
            <a href="{{ route('blog') }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 transition-colors">Resources</a>
            <a href="{{ route('about') }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 transition-colors">About</a>
        </div>

        <div class="hidden lg:flex items-center gap-4">
            <a href="tel:+18005551234" class="text-sm text-navy-600 hover:text-navy-900 font-medium">(800) 555-1234</a>
            <a href="{{ route('schedule') }}" class="px-5 py-2.5 bg-navy-900 text-white text-sm font-semibold rounded-lg hover:bg-navy-800 transition-colors">Free Consultation</a>
        </div>

        {{-- Mobile Toggle --}}
        <button @click="open = !open" class="lg:hidden">
            <svg class="w-6 h-6 text-navy-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </nav>

    {{-- Mobile Menu --}}
    <div x-show="open" x-cloak x-transition class="lg:hidden border-t border-navy-100 bg-white px-6 py-4 space-y-3">
        <a href="{{ route('disability') }}" class="block text-sm font-medium text-navy-700 py-2">Disability Insurance</a>
        <a href="{{ route('life') }}" class="block text-sm font-medium text-navy-700 py-2">Life Insurance</a>
        <a href="{{ route('group-health') }}" class="block text-sm font-medium text-navy-700 py-2">Group Health</a>
        <a href="{{ route('blog') }}" class="block text-sm font-medium text-navy-700 py-2">Resources</a>
        <a href="{{ route('about') }}" class="block text-sm font-medium text-navy-700 py-2">About</a>
        <a href="{{ route('contact') }}" class="block text-sm font-medium text-navy-700 py-2">Contact</a>
        <a href="{{ route('schedule') }}" class="block w-full text-center py-3 bg-navy-900 text-white font-semibold rounded-lg mt-2">Schedule Consultation</a>
    </div>
</header>

<main>
    @yield('content')
</main>

{{-- Sticky Mobile CTA --}}
<div class="fixed bottom-0 left-0 right-0 bg-navy-900 text-white px-4 py-3 flex items-center justify-between lg:hidden z-50">
    <a href="tel:+18005551234" class="flex items-center gap-2 text-sm font-medium">
        <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
        Call Now
    </a>
    <a href="{{ route('schedule') }}" class="px-5 py-2 bg-gold-500 text-navy-900 font-semibold text-sm rounded-lg">Schedule Consultation</a>
</div>

{{-- Footer --}}
<footer class="bg-navy-950 text-white pt-16 pb-24 lg:pb-16 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-navy-800 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    </div>
                    <span class="font-serif font-bold text-lg">Dr's Choices</span>
                </div>
                <p class="text-navy-400 text-sm leading-relaxed">Independent insurance brokerage specializing in disability and life insurance for physicians. Serving doctors nationwide.</p>
            </div>
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-navy-300 mb-4">Services</h4>
                <ul class="space-y-2 text-sm text-navy-400">
                    <li><a href="{{ route('disability') }}" class="hover:text-white transition-colors">Disability Insurance</a></li>
                    <li><a href="{{ route('life') }}" class="hover:text-white transition-colors">Life Insurance</a></li>
                    <li><a href="{{ route('group-health') }}" class="hover:text-white transition-colors">Group Health Insurance</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-navy-300 mb-4">Company</h4>
                <ul class="space-y-2 text-sm text-navy-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Resources & Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="{{ route('schedule') }}" class="hover:text-white transition-colors">Schedule Consultation</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-navy-300 mb-4">Contact</h4>
                <ul class="space-y-2 text-sm text-navy-400">
                    <li>Los Angeles, California</li>
                    <li><a href="tel:+18005551234" class="hover:text-white transition-colors">(800) 555-1234</a></li>
                    <li>Licensed in all 50 states</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-navy-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-navy-500">
            <p>&copy; {{ date('Y') }} Dr's Choices Insurance Brokerage. All rights reserved.</p>
            <p>Insurance products are not deposits, not FDIC insured, not guaranteed by any bank, and may lose value.</p>
        </div>
    </div>
</footer>

</body>
</html>
