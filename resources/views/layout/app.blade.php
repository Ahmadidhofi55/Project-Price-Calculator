<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Project Calculator</title>
    <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

{{-- DEFINISI STATE GLOBAL: Sidebar & Logout Modal --}}

<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false, logoutModalOpen: false }">

    <div class="flex h-screen overflow-hidden">

        {{-- ================= SIDEBAR NAVIGATION ================= --}}
        <aside
            class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transition-transform duration-300 transform md:relative md:translate-x-0 flex flex-col shadow-2xl border-r border-slate-800"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- A. Header --}}
            <div class="h-16 flex items-center gap-3 px-6 bg-slate-950 border-b border-slate-800">
                <div
                    class="h-8 w-8 bg-brand-600 rounded-lg flex items-center justify-center shadow-lg shadow-brand-500/30">
                    <i class="fa-solid fa-calculator text-white text-sm"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg tracking-wide leading-none text-slate-100">Project Calculator</h1>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider font-medium">Panel Admin</span>
                </div>
            </div>

            {{-- B. Menu Links --}}
            <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all mb-6 {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-home w-5 text-center"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                {{-- GROUP 1: PROJECT MANAGEMENT --}}
                <p class="px-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Project & Finance</p>

                <a href="{{ route('projects.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('projects*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-folder-open w-5 text-center"></i>
                    <span class="font-medium text-sm">Projects / Quotes</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all text-slate-300 hover:bg-slate-800 hover:text-white group">
                    <i
                        class="fa-solid fa-file-invoice-dollar w-5 text-center group-hover:text-green-400 transition"></i>
                    <span class="font-medium text-sm">Transactions</span>
                </a>

                <div class="my-6 border-t border-slate-800 mx-3"></div>

                {{-- GROUP 2: MASTER DATA --}}
                <p class="px-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Master Data</p>

                <a href="{{ route('clients.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('clients*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span class="font-medium text-sm">Clients </span>
                </a>

                <a href="{{ route('categories.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('categories*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-list w-5 text-center"></i>
                    <span class="font-medium text-sm">Services Category</span>
                </a>

                <a href="{{ route('services.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('services*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-tags w-5 text-center"></i>
                    <span class="font-medium text-sm">Services</span>
                </a>

                <a href="{{ route('payment-methods.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('patment_methods*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-id-card w-5 text-center"></i>
                    <span class="font-medium text-sm">Payment Method</span>
                </a>

                <p class="px-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Aplication Settings
                </p>

                <a href="{{ route('activity-logs.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('activity_logs*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-box w-5 text-center"></i>
                    <span class="font-medium text-sm">Activity</span>
                </a>

                <a href="{{ route('settings.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('settings*') ? 'bg-slate-800 text-brand-400 border-l-2 border-brand-500' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-screwdriver-wrench w-5 text-center"></i>
                    <span class="font-medium text-sm">Settings</span>
                </a>
            </nav>

            {{-- Sidebar Footer Profile --}}
            <div class="p-4 bg-slate-950 border-t border-slate-800 flex items-center gap-3">
                <div
                    class="h-9 w-9 rounded-full bg-gradient-to-tr from-brand-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</p>

                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <p class="text-xs text-slate-500 truncate">Online</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50">

            <header
                class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-20 px-6 flex items-center justify-between">

                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="md:hidden text-slate-500 hover:text-brand-600 transition">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-lg font-bold text-slate-800 tracking-tight">@yield('header_title', 'Overview')</h2>
                </div>

                <div class="flex items-center gap-4">

                    <div x-data="{
                        date: new Date(),
                        init() {
                            setInterval(() => { this.date = new Date(); }, 1000);
                        }
                    }" class="hidden md:flex flex-col items-end text-right">

                        <span class="text-sm font-bold text-slate-700 font-mono tracking-tight"
                            x-text="date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false })">
                        </span>

                        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-wider"
                            x-text="date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })">
                        </span>
                    </div>
                    <div class="h-6 w-px bg-slate-200"></div>

                    {{-- Profile Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-2 focus:outline-none group">
                            <span
                                class="text-sm font-semibold text-slate-600 group-hover:text-brand-600 transition hidden md:block">Account</span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-xl py-2 border border-slate-100 z-50">

                            <div class="px-4 py-2 border-b border-slate-50">
                                <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Manage</p>
                            </div>

                            <a href="{{ route('profile.edit', Auth::user()->id) }}"
                                class="block px-4 py-2 text-sm text-slate-600 hover:bg-brand-50 hover:text-brand-600 transition">
                                <i class="fa-regular fa-user mr-2 text-slate-400"></i> Profile
                            </a>

                            {{-- TRIGGER LOGOUT MODAL --}}
                            <button @click="logoutModalOpen = true; open = false"
                                class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                <i class="fa-solid fa-power-off mr-2"></i> Logout
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            {{-- B. Main Content --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-8 relative">
                @yield('content')

                {{-- C. Footer --}}
                <footer class="mt-12 pt-6 border-t border-slate-200 text-center">
                    <p class="text-sm text-slate-500">
                        &copy; {{ date('Y') }} <span class="font-semibold text-brand-600">Ornot Group</span>. All
                        rights reserved.
                    </p>
                    <p class="text-xs text-slate-400 mt-1">Project Calculator Application v1.0</p>
                </footer>
            </main>
        </div>

        {{-- Mobile Overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
            class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm md:hidden"></div>

    </div>

    {{-- ================= LOGOUT CONFIRMATION MODAL ================= --}}
    <div x-show="logoutModalOpen" x-cloak
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div @click.away="logoutModalOpen = false"
            class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 transform transition-all"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                    <i class="fa-solid fa-right-from-bracket text-xl text-red-600"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Logout Confirmation</h3>
                <p class="text-sm text-slate-500 mt-2">
                    Are you sure you want to log out of the system? Your current session will be ended.
                </p>
            </div>

            <div class="mt-6 flex gap-3">
                <button @click="logoutModalOpen = false"
                    class="w-full px-4 py-2.5 bg-white text-slate-700 border border-slate-300 rounded-xl hover:bg-slate-50 font-medium transition focus:ring-2 focus:ring-slate-200">
                    Cancel
                </button>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium transition shadow-lg shadow-red-600/30 focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Yes, Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
