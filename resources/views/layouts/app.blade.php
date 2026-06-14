<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DR.Resources') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <!-- Custom Premium Theme Styling -->
        <style>
            :root {
                --bg-main: #FAF5EA; /* Logo Krem Background */
                --bg-card: #FFFFFF;
                --bg-card-light: #F6F1E5;
                --border-color: #E8DDC9;
                --text-main: #0E3D40; /* Logo Teal Text */
                --text-muted: #5C6E6E;
                --color-primary: #2BB673; /* Logo Leaf Green */
                --color-primary-dark: #22995e;
                --color-secondary: #9ECBB0;
                --color-warning: #D9745A;
            }

            body {
                background-color: var(--bg-main);
                color: var(--text-main);
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            h1, h2, h3, h4, h5, h6, .font-heading {
                font-family: 'Outfit', sans-serif;
                font-weight: 700;
                letter-spacing: -0.02em;
            }

            /* Custom Premium Classes */
            .card-premium {
                background: var(--bg-card);
                border: 1px solid var(--border-color);
                border-radius: 16px;
                box-shadow: 0 4px 20px -2px rgba(14, 61, 64, 0.04), 0 2px 6px -1px rgba(14, 61, 64, 0.03);
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .card-premium:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 30px -4px rgba(14, 61, 64, 0.08), 0 4px 12px -2px rgba(14, 61, 64, 0.04);
            }

            .btn-premium-primary {
                background: linear-gradient(135deg, #2BB673 0%, #22995e 100%);
                color: #FFFFFF;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(43, 182, 115, 0.2);
                transition: all 0.2s ease;
            }

            .btn-premium-primary:hover {
                opacity: 0.95;
                transform: translateY(-1px);
                box-shadow: 0 6px 16px rgba(43, 182, 115, 0.3);
            }

            .btn-premium-outline {
                background-color: transparent;
                border: 1px solid var(--border-color);
                color: var(--text-main);
                font-weight: 600;
                transition: all 0.2s ease;
            }

            .btn-premium-outline:hover {
                background-color: var(--bg-card-light);
                border-color: var(--text-main);
                transform: translateY(-1px);
            }

            /* Resource Pills */
            .res-food { background: linear-gradient(135deg, #E6F4EA 0%, #CEEAD6 100%); color: #137333; }
            .res-wood { background: linear-gradient(135deg, #FEF7E0 0%, #FFEFC2 100%); color: #B06000; }
            .res-stone { background: linear-gradient(135deg, #F1F3F4 0%, #E8EAED 100%); color: #3C4043; }
            .res-gold { background: linear-gradient(135deg, #FCE8E6 0%, #FAD2CF 100%); color: #C5221F; }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: #DDD5C7;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #C4B9A6;
            }
        </style>
    </head>
    <body class="antialiased min-h-screen flex selection:bg-[#2BB673]/20 selection:text-[#0E3D40]">
        <!-- Sidebar -->
        <aside class="w-60 bg-[#FFFFFF] border-r border-[#E8DDC9] flex flex-col fixed inset-y-0 left-0 z-20 shadow-sm">
            <!-- Brand Header -->
            <div class="h-16 flex items-center px-6 border-b border-[#E8DDC9] bg-[#F6F1E5]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('drrs.jpeg') }}" alt="Logo" class="w-9 h-9 rounded-xl object-cover shadow-sm">
                    <span class="font-heading text-[#0E3D40] text-base uppercase tracking-wider">DR.Resources</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-7">
                <!-- Main Navigation -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-[#5C6E6E] uppercase tracking-widest">Main Menu</p>
                    <nav class="mt-3 space-y-1">
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                            Dashboard
                        </a>

                        <!-- Game Accounts (now public menu, visible to all users) -->
                        <a href="{{ route('game-accounts.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('game-accounts.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            {{ auth()->user()->role === 'admin' ? 'Game Accounts' : 'Akun Saya' }}
                        </a>

                        <!-- Net Stock (Stok Bersih) -->
                        <a href="{{ route('net-stock') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('net-stock') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                            Stok Bersih
                        </a>

                        <a href="{{ route('calculator.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('calculator.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-3-3.675v3.675m-3-3v3m-3-3.375v3.375M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                            </svg>
                            Kalkulator Stok
                        </a>

                        <a href="{{ route('transactions.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                            Transaksi
                        </a>
                    </nav>
                </div>

                <!-- Admin Navigation -->
                @if(auth()->user()->isAdmin())
                <div>
                    <p class="px-3 text-[10px] font-bold text-[#5C6E6E] uppercase tracking-widest">Admin Panel</p>
                    <nav class="mt-3 space-y-1">
                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                            User Management
                        </a>

                        <a href="{{ route('admin.prices.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.prices.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.756 12 12 12c-.756 0-1.536-.219-2.121-.659-1.172-.879-1.172-2.303 0-3.182 1.172-.879 3.07-.879 4.242 0M9 6.241h8.5" />
                            </svg>
                            Harga Resource
                        </a>

                        <a href="{{ route('admin.kingdoms.index') }}" 
                           class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.kingdoms.*') ? 'bg-[#2BB673]/10 text-[#2BB673]' : 'text-[#0E3D40] hover:bg-[#FAF5EA] hover:translate-x-1' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                            </svg>
                            Kingdoms
                        </a>
                    </nav>
                </div>
                @endif
            </div>

            <!-- User Info & Logout -->
            <div class="border-t border-[#E8DDC9] p-4 bg-[#F6F1E5]">
                <div class="flex items-center gap-3 px-3 py-2 mb-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0E3D40] to-[#1F5458] text-[#FAF5EA] flex items-center justify-center font-bold text-sm shadow">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-[#0E3D40] truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-block text-[9px] font-bold px-2 py-0.5 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-[#0E3D40] text-[#FAF5EA]' : 'bg-[#2BB673]/20 text-[#2BB673]' }}">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center gap-3 px-3.5 py-2 text-sm font-semibold text-[#D9745A] hover:bg-[#D9745A]/10 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 pl-60 flex flex-col min-h-screen">
            <!-- Topbar -->
            <header class="h-16 bg-[#FFFFFF] border-b border-[#E8DDC9] flex items-center justify-between px-8 sticky top-0 z-10 shadow-sm">
                <div>
                    @isset($header)
                        <h2 class="text-[#0E3D40] text-lg font-bold font-heading">{{ $header }}</h2>
                    @else
                        <h2 class="text-[#0E3D40] text-lg font-bold font-heading">DR.Resources Store</h2>
                    @endisset
                </div>
                <div class="text-[#5C6E6E] text-xs font-semibold">
                    Waktu Server: <span class="text-[#0E3D40]">{{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                </div>
            </header>

            <!-- Main Page Slot -->
            <main class="flex-grow p-8">
                <!-- Alerts / Flash Messages -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-[#2BB673]/10 border border-[#2BB673] text-[#0E3D40] flex items-center gap-3 shadow-sm transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#2BB673]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] flex items-center gap-3 shadow-sm transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#D9745A]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-5 rounded-xl bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] shadow-sm">
                        <div class="flex items-center gap-3 mb-2 font-bold text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#D9745A]">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <span>Terdapat kesalahan pengisian data:</span>
                        </div>
                        <ul class="list-disc pl-8 space-y-1 text-xs text-[#5C6E6E] font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>
