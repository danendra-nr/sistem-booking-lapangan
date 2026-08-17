<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ $appName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Top Navigation Header -->
    <header class="bg-white border-b border-slate-100 flex items-center justify-between px-4 py-3 md:hidden sticky top-0 z-40 w-full shrink-0">
        <div class="flex items-center gap-2">
            <span class="bg-orange-600 text-white p-2 rounded-lg font-bold text-sm tracking-wider">
                {{ strtoupper(substr($appName, 0, 3)) }}
            </span>
            <span class="font-bold text-base text-slate-900">{{ $appName }}</span>
        </div>
        <button id="mobile-sidebar-toggle" class="text-slate-500 hover:text-slate-700 focus:outline-none p-1 text-xl cursor-pointer">
            <i class="fa-solid fa-bars"></i>
        </button>
    </header>

    <!-- Sidebar Wrapper -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 md:h-screen md:w-64 md:shrink-0 transition-transform duration-300 ease-in-out flex flex-col border-r border-slate-800">
        <!-- Sidebar Brand Header -->
        <div class="p-5 flex items-center justify-between border-b border-slate-800 bg-slate-950">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="bg-orange-600 text-white p-2 rounded-lg font-bold text-sm tracking-wider">
                    {{ strtoupper(substr($appName, 0, 3)) }}
                </span>
                <span class="font-bold text-base text-white">{{ $appName }}</span>
            </a>
            <!-- Mobile Close Button -->
            <button id="mobile-sidebar-close" class="text-slate-400 hover:text-white md:hidden p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">
            @auth
                @if(auth()->user()->role === 'admin')
                    <!-- ADMIN MENU -->
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Menu Admin</div>
                    
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'admin.dashboard' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                        <span>Verifikasi Booking</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'admin.users.index' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center"></i>
                        <span>Kelola Pengguna</span>
                    </a>

                    <a href="{{ route('admin.fields') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'admin.fields' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-layer-group w-5 text-center"></i>
                        <span>Kelola Lapangan</span>
                    </a>

                    <a href="{{ route('admin.payments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'admin.payments' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-credit-card w-5 text-center"></i>
                        <span>Metode Pembayaran</span>
                    </a>

                    <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'admin.settings' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-gears w-5 text-center"></i>
                        <span>Pengaturan Global</span>
                    </a>
                @else
                    <!-- USER MENU -->
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Menu Member</div>

                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'user.dashboard' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-ticket w-5 text-center"></i>
                        <span>Dashboard Saya</span>
                    </a>
                @endif

                <!-- SHARED ACCONT SETTINGS -->
                <div class="pt-4 mt-4 border-t border-slate-800">
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Akun</div>

                    <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'user.profile' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-user w-5 text-center"></i>
                        <span>Edit Profil</span>
                    </a>

                    <a href="{{ route('user.password') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ Route::currentRouteName() === 'user.password' ? 'bg-orange-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-key w-5 text-center"></i>
                        <span>Ganti Password</span>
                    </a>
                </div>
            @endauth
        </nav>

        <!-- Sidebar User Profile Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-950 flex items-center justify-between">
            <div class="flex items-center gap-2 overflow-hidden">
                <div class="bg-orange-600 text-white font-bold h-9 w-9 rounded-full flex items-center justify-center shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex flex-col truncate">
                    <span class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'User' }}</span>
                    <span class="text-[10px] text-slate-400 capitalize truncate">{{ auth()->user()->role ?? 'member' }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-red-400 p-1.5 transition cursor-pointer" title="Keluar">
                    <i class="fa-solid fa-power-off text-lg"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay Background (for Mobile when Sidebar is open) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 hidden md:hidden"></div>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-h-screen overflow-x-hidden md:h-screen md:overflow-y-auto">
        <!-- Top Bar Navigation (Desktop Only) -->
        <header class="bg-white border-b border-slate-100 h-16 hidden md:flex items-center justify-between px-8 z-30 w-full shrink-0">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold text-slate-400">Panel {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Dashboard' }}</span>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-orange-600 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-house"></i>
                    <span>Kembali ke Home</span>
                </a>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <main class="flex-grow p-6 md:p-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
        </footer>
    </div>

    <!-- Mobile Menu Script Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('mobile-sidebar-toggle');
            const closeBtn = document.getElementById('mobile-sidebar-close');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);
        });
    </script>
</body>

</html>
