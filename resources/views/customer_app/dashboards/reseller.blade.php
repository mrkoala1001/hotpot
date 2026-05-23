@extends('layouts.customer_app')

@section('dashboard_content')
<!-- Main Card: Balance & Income -->
<div class="bg-white rounded-[2rem] p-6 shadow-xl border border-slate-100 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-full blur-2xl -mr-10 -mt-10"></div>
    
    <div class="relative z-10 flex justify-between items-center mb-6">
        <div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Total Saldo</p>
            <h2 class="text-3xl font-black tracking-tighter" style="color: #1e3c72;">Rp {{ number_format($customer->balance, 0, ',', '.') }}</h2>
        </div>
        <a href="{{ route('customer_app.topup.index') }}" class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-400 to-green-600 text-white flex items-center justify-center shadow-lg shadow-green-200 hover:scale-105 transition-transform text-lg">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <!-- Quick Stats in Card -->
    <div class="grid grid-cols-2 gap-4 border-t border-slate-100 pt-4">
        <div>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">Voucher Terjual</p>
            <p class="text-lg font-black text-slate-800">{{ number_format($totalSold) }} <span class="text-xs text-slate-400">Pcs</span></p>
        </div>
        <div>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pendapatan</p>
            <p class="text-lg font-black text-green-600">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<!-- Banner Swiper Section -->
<div class="swiper bannerSwiper w-full rounded-[2rem] overflow-hidden shadow-sm mt-6">
    <div class="swiper-wrapper">
        @if(isset($banners) && count($banners) > 0)
            @foreach($banners as $poster)
                <div class="swiper-slide cursor-pointer">
                    <img src="{{ str_starts_with($poster->image_url, 'http') ? $poster->image_url : asset('storage/' . $poster->image_url) }}" alt="{{ $poster->title }}" class="w-full h-36 md:h-48 object-cover" />
                </div>
            @endforeach
        @else
            <!-- Default Banner / Placeholder -->
            <div class="swiper-slide cursor-pointer">
                <div class="w-full h-36 md:h-48 flex flex-col justify-center items-center text-white" style="background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-bullhorn text-3xl mb-2 opacity-80"></i>
                    <h3 class="font-black text-sm uppercase tracking-widest">Nantikan Promo Kami</h3>
                    <p class="text-[10px] font-bold opacity-80 mt-1">Layanan internet cepat dan terpercaya</p>
                </div>
            </div>
            <div class="swiper-slide cursor-pointer">
                <div class="w-full h-36 md:h-48 flex flex-col justify-center items-center text-white" style="background: linear-gradient(to right, #fa709a 0%, #fee140 100%);">
                    <i class="fas fa-gift text-3xl mb-2 opacity-80"></i>
                    <h3 class="font-black text-sm uppercase tracking-widest">Paket Spesial</h3>
                    <p class="text-[10px] font-bold opacity-80 mt-1">Hubungi cabang terdekat Anda</p>
                </div>
            </div>
        @endif
    </div>
    <div class="swiper-pagination"></div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.bannerSwiper', {
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', dynamicBullets: true },
        });
    });
</script>
<style>
    .bannerSwiper .swiper-pagination-bullet-active { background-color: #1e3c72; }
</style>

<!-- Quick Menus (MyXL Style Grid) -->
<h3 class="text-xs font-black text-slate-800 mb-3 mt-6 ml-2">Layanan Cepat</h3>
<div class="grid grid-cols-4 gap-4 px-1">
    <a href="{{ route('customer_app.reseller.vouchers') }}" class="flex flex-col items-center justify-center gap-2 group cursor-pointer active:scale-95 transition-transform">
        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-[1.2rem] flex items-center justify-center text-xl shadow-sm border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
            <i class="fas fa-magic"></i>
        </div>
        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-tighter text-center">Buat<br>Voucher</span>
    </a>
    <a href="{{ route('customer_app.topup.index') }}" class="flex flex-col items-center justify-center gap-2 group cursor-pointer active:scale-95 transition-transform">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-[1.2rem] flex items-center justify-center text-xl shadow-sm border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
            <i class="fas fa-wallet"></i>
        </div>
        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-tighter text-center">Isi<br>Saldo</span>
    </a>
    <a href="{{ route('customer_app.reseller.balance_logs') }}" class="flex flex-col items-center justify-center gap-2 group cursor-pointer active:scale-95 transition-transform">
        <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-[1.2rem] flex items-center justify-center text-xl shadow-sm border border-orange-100 group-hover:bg-orange-600 group-hover:text-white transition-colors">
            <i class="fas fa-history"></i>
        </div>
        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-tighter text-center">Mutasi<br>Saldo</span>
    </a>
    <a href="{{ route('customer_app.reseller.distribution') }}" class="flex flex-col items-center justify-center gap-2 group cursor-pointer active:scale-95 transition-transform">
        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-[1.2rem] flex items-center justify-center text-xl shadow-sm border border-purple-100 group-hover:bg-purple-600 group-hover:text-white transition-colors">
            <i class="fas fa-share-alt"></i>
        </div>
        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-tighter text-center">Distribusi<br>Grosir</span>
    </a>
</div>

<!-- Produk Voucher Section -->
<div class="mt-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xs font-black text-slate-800 ml-2">Produk Voucher</h3>
        <span class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest mr-2">Pilihan Terbaik</span>
    </div>

    <!-- Voucher Cards (Horizontal Scroll) -->
    <div class="flex gap-4 overflow-x-auto pb-4 sidebar-scroll snap-x">
        @forelse($ownerProfiles as $profile)
        <div class="snap-start flex-shrink-0 w-44 bg-white rounded-[2rem] p-5 border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fas fa-ticket-alt text-4xl" style="color: #1e3c72;"></i>
            </div>
            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center mb-3" style="color: #1e3c72;">
                <i class="fas fa-wifi text-lg"></i>
            </div>
            <h4 class="text-xs font-black text-slate-800 tracking-tight leading-tight truncate">{{ $profile->profile_name }}</h4>
            <p class="text-[9px] font-bold text-slate-400 mt-0.5 mb-3">{{ $profile->validity ?? 'Unlimited' }}</p>
            <div class="flex items-center justify-between mt-auto border-t border-slate-50 pt-3">
                <p class="text-[11px] font-black" style="color: #2a5298;">Rp {{ number_format($profile->selling_price ?? $profile->price, 0, ',', '.') }}</p>
            </div>
        </div>
        @empty
        <div class="w-full h-24 bg-white border border-dashed border-slate-200 rounded-[2rem] flex items-center justify-center text-center shadow-sm">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Belum ada paket tersedia dari provider</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Program Layanan Section -->
<div class="mt-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xs font-black text-slate-800 ml-2">Program Layanan</h3>
        <span class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest mr-2">Kemitraan</span>
    </div>
    
    <div class="flex gap-4 overflow-x-auto pb-4 sidebar-scroll snap-x">
        @forelse($programs as $program)
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="{{ str_starts_with($program->image_url, 'http') ? $program->image_url : asset('storage/' . $program->image_url) }}" alt="{{ $program->title }}" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(30,60,114,0.95) 0%, rgba(30,60,114,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">{{ $program->title }}</h4>
                <!-- Only take the first line of text from Summernote HTML -->
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">{!! strip_tags($program->description ?? '') !!}</p>
                <a href="{{ route('customer_app.promo.show', $program->id) }}" class="inline-block text-[9px] font-black uppercase tracking-widest text-indigo-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        @empty
        <!-- Placeholder Card 1 -->
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Program" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(30,60,114,0.95) 0%, rgba(30,60,114,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">Promo Kemitraan</h4>
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">Dapatkan komisi ekstra dari setiap penjualan paket kuota bulanan.</p>
                <a href="#" class="inline-block text-[9px] font-black uppercase tracking-widest text-indigo-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        
        <!-- Placeholder Card 2 -->
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Program" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(30,60,114,0.95) 0%, rgba(30,60,114,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">Bonus 10% Saldo</h4>
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">Isi saldo sekarang minimum Rp100.000 dan dapatkan margin tambahan.</p>
                <a href="#" class="inline-block text-[9px] font-black uppercase tracking-widest text-indigo-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Paket Eksklusif Section -->
<div class="mt-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xs font-black text-slate-800 ml-2">Paket Eksklusif</h3>
        <span class="text-[9px] font-bold text-orange-500 uppercase tracking-widest mr-2">Penawaran Menarik</span>
    </div>
    
    <div class="flex gap-4 overflow-x-auto pb-4 sidebar-scroll snap-x">
        @forelse($pakets as $paket)
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="{{ str_starts_with($paket->image_url, 'http') ? $paket->image_url : asset('storage/' . $paket->image_url) }}" alt="{{ $paket->title }}" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(217,119,6,0.95) 0%, rgba(217,119,6,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">{{ $paket->title }}</h4>
                <!-- Only take the first line of text from Summernote HTML -->
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">{!! strip_tags($paket->description ?? '') !!}</p>
                <a href="{{ route('customer_app.promo.show', $paket->id) }}" class="inline-block text-[9px] font-black uppercase tracking-widest text-orange-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        @empty
        <!-- Placeholder Card 1 -->
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Paket" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(217,119,6,0.95) 0%, rgba(217,119,6,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">Gamer Pro VIP</h4>
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">Prioritas jaringan e-sports dengan latency rendah, stabil 99%.</p>
                <a href="#" class="inline-block text-[9px] font-black uppercase tracking-widest text-orange-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        
        <!-- Placeholder Card 2 -->
        <div class="snap-start flex-shrink-0 w-64 h-36 bg-white rounded-[2rem] shadow-sm relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-end">
            <div class="absolute inset-0 bg-slate-200">
                <img src="https://images.unsplash.com/photo-1627856013091-fed6e4e078c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Paket" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(220,38,38,0.95) 0%, rgba(220,38,38,0.2) 100%);"></div>
            </div>
            <div class="relative z-10 p-5 text-white">
                <h4 class="text-sm font-black tracking-tight leading-tight mb-1 shadow-sm">Streaming 4K Ultra</h4>
                <p class="text-[10px] font-medium text-white/80 line-clamp-2 mb-3">Bebas kuota akses khusus Netflix, YouTube Premium & Disney+.</p>
                <a href="#" class="inline-block text-[9px] font-black uppercase tracking-widest text-red-200 hover:text-white transition-colors">
                    Pelajari Lebih Lanjut <i class="fas fa-chevron-right text-[8px] ml-1"></i>
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Extra Settings/Features -->
<div class="mt-8 space-y-3">
    <a href="{{ route('customer_app.reseller.active') }}" class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-md transition-shadow">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-cyan-50 text-cyan-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h4 class="text-sm font-black text-slate-800 leading-tight">Pengguna Online</h4>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5 max-w-[200px] truncate">Cek voucher yang sedang aktif</p>
            </div>
        </div>
        <i class="fas fa-chevron-right text-slate-300 group-hover:translate-x-1 transition-transform"></i>
    </a>

    <a href="{{ route('customer_app.tickets.create') }}" class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-md transition-shadow">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fas fa-headset"></i>
            </div>
            <div>
                <h4 class="text-sm font-black text-slate-800 leading-tight">Bantuan & Tiket</h4>
                <p class="text-[10px] text-slate-400 font-bold mt-0.5 max-w-[200px] truncate">Hubungi customer service</p>
            </div>
        </div>
        <i class="fas fa-chevron-right text-slate-300 group-hover:translate-x-1 transition-transform"></i>
    </a>
</div>
@endsection
