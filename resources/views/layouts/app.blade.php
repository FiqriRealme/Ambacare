<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- DYNAMIC TITLE: Judul akan berubah sesuai halaman --}}
    <title>{{ config('app.name', 'AmbaCare') }} - @yield('title', 'Inventory System')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F4F7FE; color: #2B3674; }
        .fade-in-up { animation: fadeInUp 0.4s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .glass-sidebar { background: linear-gradient(180deg, #2563EB 0%, #1E40AF 100%); }
        .glass-profile { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
        .main-content-scroll { height: calc(100vh - 112px); overflow-y: auto; }
    </style>
</head>
<body class="flex h-screen overflow-hidden antialiased" x-data="{ showNotify: true }">

    {{-- SIDEBAR --}}
    <aside class="w-72 glass-sidebar flex flex-col shrink-0 shadow-[20px_0_40px_rgba(0,0,0,0.05)] z-30 h-full relative">
        <div class="p-10 mb-2">
            <h2 class="text-3xl font-black text-white italic tracking-tighter leading-none group cursor-pointer">
                AMBA<span class="block text-sm not-italic font-medium opacity-60 tracking-[0.4em] mt-1 group-hover:translate-x-1 transition-transform">CARE</span>
            </h2>
        </div>
        
        <nav class="flex-1 px-6 space-y-2">
            <p class="px-4 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] mb-4 opacity-50">Main Control</p>
            
            {{-- Nav Link: Dashboard --}}
            <a href="{{ route('dashboard') }}" 
               class="group flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-white text-[#2563EB] shadow-xl translate-x-2' : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
                <span class="text-xl group-hover:scale-110 transition-transform">📊</span> 
                <span class="font-bold tracking-tight">Dashboard</span>
            </a>

            {{-- Nav Link: Inventory (Obat) --}}
            <a href="{{ route('obat.index') }}" 
               class="group flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('obat*') ? 'bg-white text-[#2563EB] shadow-xl translate-x-2' : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
                <span class="text-xl group-hover:rotate-12 transition-transform">💊</span> 
                <span class="font-bold tracking-tight">Inventory</span>
            </a>

            {{-- Nav Link: Shipping --}}
            @if(Route::has('shipping.index'))
            <a href="{{ route('shipping.index') }}" 
               class="group flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->routeIs('shipping*') ? 'bg-white text-[#2563EB] shadow-xl translate-x-2' : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
                <span class="text-xl group-hover:bounce transition-transform">📦</span> 
                <span class="font-bold tracking-tight">Shipping</span>
            </a>
            @endif
        </nav>

        {{-- USER PROFILE SECTION --}}
        <div class="p-6">
            <div class="glass-profile p-4 rounded-[2.5rem] flex items-center gap-3 transition-all hover:bg-white/20">
                <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center text-[#2563EB] text-xl font-black shadow-inner">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-black text-white truncate uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                        <p class="text-[8px] text-blue-100 font-bold uppercase tracking-widest">Online</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-500/20 text-white hover:bg-red-500 hover:shadow-lg hover:shadow-red-500/40 transition-all group">
                        <span class="group-hover:scale-110">🚪</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden bg-[#F4F7FE]">
        {{-- HEADER --}}
        <header class="h-28 flex items-center justify-between px-12 shrink-0">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-1">AmbaCare Management</p>
                <h1 class="text-3xl font-black text-[#2B3674] tracking-tight">
                    @if(request()->routeIs('dashboard')) Performance Analytics 
                    @elseif(request()->routeIs('obat*')) Inventory System
                    @elseif(request()->routeIs('shipping*')) Logistic Tracking 
                    @else Control Panel @endif
                </h1>
            </div>
            
            <div class="flex items-center gap-4 bg-white p-2 rounded-3xl shadow-sm border border-white/50">
                <div class="relative flex items-center">
                    <span class="absolute left-4 opacity-30 text-sm">🔍</span>
                    <input type="text" placeholder="Global search..." 
                           class="w-64 bg-[#F4F7FE] border-none rounded-2xl py-2.5 pl-11 pr-4 text-xs font-bold text-[#2B3674] focus:ring-2 focus:ring-blue-500/20 transition-all outline-none">
                </div>
                <button class="w-10 h-10 rounded-2xl bg-[#F4F7FE] flex items-center justify-center text-slate-500 relative hover:bg-slate-100 transition-colors">
                    <span class="text-lg">🔔</span>
                    <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-blue-600 rounded-full border-2 border-white"></span>
                </button>
            </div>
        </header>

        {{-- SCROLLABLE SLOT --}}
        <div class="main-content-scroll px-12 pb-12 custom-scrollbar fade-in-up">
            
            {{-- NOTIFIKASI UPGRADE (Gaya Card) --}}
            @if (session('success'))
                <div x-show="showNotify" x-transition class="mb-6 p-4 rounded-2xl bg-white border-l-4 border-green-500 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div>
                        <p class="text-sm font-bold text-slate-700">{{ session('success') }}</p>
                    </div>
                    <button @click="showNotify = false" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>
            @endif

            @if (session('error'))
                <div x-show="showNotify" x-transition class="mb-6 p-4 rounded-2xl bg-white border-l-4 border-red-500 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">!</div>
                        <p class="text-sm font-bold text-slate-700">{{ session('error') }}</p>
                    </div>
                    <button @click="showNotify = false" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    {{-- Alpine.js dari CDN (Jika belum terinstall via Vite) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>