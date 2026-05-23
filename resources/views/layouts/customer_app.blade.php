<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - HOT POT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="theme-color" content="#4f46e5">
    <link rel="manifest" href="/manifest-reseller.json">
    
    <!-- Apple Mobile Web App Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="HotPot Reseller">
    <link rel="apple-touch-icon" href="/img/icon-512.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('SW Registered', reg))
                    .catch(err => console.log('SW Error', err));
            });
        }
    </script>
</head>
<body class="font-sans text-slate-800 antialiased pb-24" style="background-color: #f4f6f9;">
    
    <!-- Curved Header Style -->
    <div class="pt-6 {{ request()->routeIs('customer_app.dashboard') ? 'pb-20' : 'pb-6' }} px-6 rounded-b-[2.5rem] shadow-md relative z-10 w-full max-w-lg mx-auto" style="background: linear-gradient(to right, #1e3c72, #2a5298);">
        <!-- Top Navigation Bar -->
        <div class="flex justify-between items-center mb-2">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center relative overflow-hidden">
                    <i class="fas fa-user text-white text-xl z-10"></i>
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent"></div>
                </div>
                <div>
                    <h1 class="text-base font-black text-white truncate max-w-[150px] leading-tight">{{ $customer->name }}</h1>
                    <div class="flex items-center gap-1 mt-1 text-[10px] font-bold uppercase tracking-widest" style="color: #a8c0ff;">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                        {{ $customer->type }} CLIENT
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <form action="{{ route('customer_app.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-all shadow-sm">
                        <i class="fas fa-power-off"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <main class="px-5 relative z-20 max-w-lg mx-auto {{ request()->routeIs('customer_app.dashboard') ? '-mt-14' : 'mt-6' }} space-y-5">
        @yield('dashboard_content')
    </main>

    <!-- Bottom Navigation -->
    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 mx-auto w-full max-w-lg mb-4 px-4 z-50">
        <div class="bg-white/80 backdrop-blur-lg border border-slate-100 flex items-stretch py-3 px-2 rounded-[2rem] shadow-2xl shadow-indigo-200/50">
            <a href="{{ route('customer_app.dashboard') }}" class="flex-1 flex flex-col items-center justify-center gap-1 py-1 {{ request()->routeIs('customer_app.dashboard') ? 'text-indigo-600' : 'text-slate-400' }}">
                <div class="h-6 flex items-center justify-center">
                    <i class="fas fa-th-large text-lg"></i>
                </div>
                <span class="text-[7px] font-black uppercase tracking-tighter leading-none">Beranda</span>
            </a>
            <a href="{{ route('customer_app.reseller.transactions') }}" class="flex-1 flex flex-col items-center justify-center gap-1 py-1 {{ request()->routeIs('customer_app.reseller.transactions') ? 'text-indigo-600' : 'text-slate-400' }}">
                <div class="h-6 flex items-center justify-center">
                    <i class="fas fa-receipt text-lg"></i>
                </div>
                <span class="text-[7px] font-black uppercase tracking-tighter leading-none">Riwayat</span>
            </a>
            <a href="{{ route('customer_app.tickets') }}" class="flex-1 flex flex-col items-center justify-center gap-1 py-1 {{ request()->routeIs('customer_app.tickets*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <div class="h-6 flex items-center justify-center">
                    <i class="fas fa-headset text-lg"></i>
                </div>
                <span class="text-[7px] font-black uppercase tracking-tighter leading-none">Tiket</span>
            </a>
            <a href="{{ route('customer_app.reseller.profile') }}" class="flex-1 flex flex-col items-center justify-center gap-1 py-1 {{ request()->routeIs('customer_app.reseller.profile') ? 'text-indigo-600' : 'text-slate-400' }}">
                <div class="h-6 flex items-center justify-center">
                    <i class="fas fa-user-circle text-lg"></i>
                </div>
                <span class="text-[7px] font-black uppercase tracking-tighter leading-none">Profil</span>
            </a>
        </div>
    </nav>


</body>
</html>
