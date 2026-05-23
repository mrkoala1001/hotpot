@extends('layouts.customer_app')

@section('dashboard_content')
<div class="space-y-6 pb-20">
    <!-- Header Page with Back Button -->
    <div class="flex items-center gap-4 mb-6 relative z-20 px-2 pt-2">
        <a href="{{ route('customer_app.dashboard') }}" class="w-10 h-10 bg-white/80 backdrop-blur text-slate-600 rounded-full flex items-center justify-center shadow-sm hover:shadow-md hover:bg-white active:scale-95 transition-all outline-none">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-xl font-black text-slate-800 tracking-tight leading-tight">Detail Penawaran</h2>
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">{{ ucfirst($promo->type) }}</p>
        </div>
    </div>

    <!-- Promo Card Details -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden relative group animate-in slide-in-from-bottom-8 duration-700">
        <!-- Hero Image -->
        <div class="h-56 sm:h-72 w-full relative bg-slate-100 overflow-hidden">
            <img src="{{ str_starts_with($promo->image_url, 'http') ? $promo->image_url : asset('storage/' . $promo->image_url) }}" alt="{{ $promo->title }}" class="w-full h-full object-cover">
            
            <!-- Type Badge Overlaid -->
            <div class="absolute top-4 right-4 bg-black/40 backdrop-blur-md text-white text-[9px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full border border-white/10 shadow-lg">
                {{ $promo->type == 'program' ? 'Program Kemitraan' : 'Paket Eksklusif' }}
            </div>
            
            <!-- Soft Gradient for text blending -->
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
        </div>

        <div class="p-6 md:p-8 relative z-10 -mt-2">
            <!-- Title and Date -->
            <div class="mb-6">
                <h1 class="text-2xl md:text-3xl font-black tracking-tight text-slate-800 leading-tight mb-2">
                    {{ $promo->title }}
                </h1>
                <div class="flex items-center text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <i class="far fa-calendar-alt mr-1.5 opacity-70"></i> Dipublikasikan pada {{ $promo->created_at->format('d M Y') }}
                </div>
            </div>
            
            <!-- Divider -->
            <hr class="border-slate-100 mb-6">
            
            <!-- Long Description Content from Editor -->
            <div class="prose prose-sm md:prose-base max-w-none text-slate-600 font-medium leading-relaxed prose-headings:font-black prose-headings:text-slate-800 prose-a:text-blue-600 prose-a:font-bold prose-img:rounded-2xl prose-img:shadow-sm">
                @if(trim($promo->description) == '')
                    <div class="p-6 bg-slate-50 text-center rounded-2xl border border-slate-100 border-dashed">
                        <i class="far fa-file-alt text-3xl text-slate-300 mb-3 block"></i>
                        <p class="text-slate-500 font-bold text-sm">Tidak ada penjelasan tambahan untuk promo ini.</p>
                    </div>
                @else
                    {!! $promo->description !!}
                @endif
            </div>

            <!-- Action Area / Call to Action -->
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('customer_app.dashboard') }}" class="flex-1 py-4 px-6 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest flex justify-center items-center shadow-sm active:scale-95 transition-all text-center">
                    <i class="fas fa-home mr-2 text-slate-400"></i> Buka Beranda
                </a>
                
                @if($promo->type == 'paket' && isset($customer) && $customer->type === 'RESELLER')
                <a href="{{ route('customer_app.reseller.vouchers') }}" class="flex-1 py-4 px-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest flex justify-center items-center shadow-lg shadow-indigo-600/30 active:scale-95 transition-all text-center">
                    Cek Harga <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
