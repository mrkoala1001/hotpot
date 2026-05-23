@extends('layouts.app')

@section('title', 'Map Pelanggan')
@section('header_title', 'Map Pelanggan')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div class="flex items-center gap-3">
        <div class="w-1.5 h-8 bg-blue-500 rounded-full"></div>
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Map Pelanggan</h2>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">Pemetaan lokasi pelanggan aktif</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 min-h-[600px] flex items-center justify-center">
    <div class="text-center">
        <i class="fas fa-map text-6xl text-slate-300 mb-4"></i>
        <h3 class="text-xl font-bold text-slate-600">Fitur Sedang Dalam Pengembangan</h3>
        <p class="text-sm text-slate-500 mt-2">Peta lokasi pelanggan akan segera hadir (Coming Soon).</p>
    </div>
</div>
@endsection
