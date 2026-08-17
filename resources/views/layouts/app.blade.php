<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Booking Lapangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <span class="bg-orange-600 text-white p-2 rounded-lg font-bold text-lg tracking-wider">
                            {{ strtoupper(substr($appName, 0, 3)) }}
                        </span>
                        <span class="font-bold text-lg text-slate-900">{{ $appName }}</span>
                    </a>
                </div>
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-4">
                    @if(!empty($contactPhone))
                    <a href="{{ route('home') }}#contact" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition">Hubungi Kami</a>
                    @endif
                    @auth
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Dashboard</a>
                        @else
                        <a href="{{ route('user.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Dashboard</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-slate-500 hover:text-red-600 transition cursor-pointer">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition cursor-pointer">Daftar</a>
                    @endauth
                </div>

                <!-- Hamburger Button (Mobile) -->
                <div class="flex items-center md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-slate-500 hover:text-slate-600 focus:outline-none cursor-pointer">
                        <i id="hamburger-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 bg-white px-4 pt-2 pb-4 space-y-3">
            @if(!empty($contactPhone))
            <a href="{{ route('home') }}#contact" onclick="toggleMobileMenu()" class="block text-sm font-semibold text-emerald-600 py-1">Hubungi Kami</a>
            @endif
            @auth
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" onclick="toggleMobileMenu()" class="block text-sm font-medium text-slate-600 py-1">Dashboard</a>
                @else
                <a href="{{ route('user.dashboard') }}" onclick="toggleMobileMenu()" class="block text-sm font-medium text-slate-600 py-1">Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="block pt-1 border-t border-slate-50">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-600 cursor-pointer w-full text-left">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" onclick="toggleMobileMenu()" class="block text-sm font-medium text-slate-600 py-1">Masuk</a>
                <a href="{{ route('register') }}" onclick="toggleMobileMenu()" class="block bg-orange-600 text-white text-center py-2 rounded-lg text-sm font-semibold">Daftar</a>
            @endauth
        </div>

        <script>
            function toggleMobileMenu() {
                const menu = document.getElementById('mobile-menu');
                const icon = document.getElementById('hamburger-icon');
                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden');
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                } else {
                    menu.classList.add('hidden');
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            }
        </script>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm text-slate-400">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>