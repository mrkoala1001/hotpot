@extends('layouts.app')

@section('title', 'History Voucher')
@section('header_title', 'History Voucher Terjual')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{
    search: '',
}">
    <!-- Header & Stats Summary -->
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight mb-6">History Voucher Terjual</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 {{ ($startDate && $endDate) ? 'md:grid-cols-4' : 'md:grid-cols-3' }} gap-4">
            <!-- Statistik Hari Ini -->
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-5 rounded-2xl border border-emerald-200 shadow-sm relative overflow-hidden">
                <div class="absolute right-0 top-0 opacity-10 mt-[-10px] mr-[-10px]">
                    <i class="fas fa-calendar-day text-7xl text-emerald-600"></i>
                </div>
                <div class="relative z-10">
                    <span class="block text-[10px] font-black uppercase tracking-widest text-emerald-600 mb-1">Hari Ini (Live)</span>
                    <span class="text-2xl font-black text-emerald-800">Rp {{ number_format($salesToday ?? 0, 0, ',', '.') }}</span>
                    <span class="text-xs font-bold text-emerald-600/80 block mt-1"><i class="fas fa-ticket-alt mr-1"></i> {{ $countToday ?? 0 }} Terjual</span>
                </div>
            </div>
            
            <!-- Statistik Bulan Ini -->
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-5 rounded-2xl border border-indigo-200 shadow-sm relative overflow-hidden">
                <div class="absolute right-0 top-0 opacity-10 mt-[-10px] mr-[-10px]">
                    <i class="fas fa-calendar-alt text-7xl text-indigo-600"></i>
                </div>
                <div class="relative z-10">
                    <span class="block text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-1">Bulan Ini (Live)</span>
                    <span class="text-2xl font-black text-indigo-800">Rp {{ number_format($salesMonth ?? 0, 0, ',', '.') }}</span>
                    <span class="text-xs font-bold text-indigo-600/80 block mt-1"><i class="fas fa-ticket-alt mr-1"></i> {{ $countMonth ?? 0 }} Terjual</span>
                </div>
            </div>

            @if($startDate && $endDate)
            <!-- Total Periode (Filter Result) -->
            <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-5 rounded-2xl border border-amber-200 shadow-sm relative overflow-hidden">
                <div class="absolute right-0 top-0 opacity-10 mt-[-10px] mr-[-10px]">
                    <i class="fas fa-filter text-7xl text-amber-600"></i>
                </div>
                <div class="relative z-10">
                    <span class="block text-[10px] font-black uppercase tracking-widest text-amber-600 mb-1">Periode Filter</span>
                    <span class="text-2xl font-black text-amber-800">Rp {{ number_format($filteredTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="text-xs font-bold text-amber-600/80 block mt-1"><i class="fas fa-list-ol mr-1"></i> {{ count($vouchers) }} Data Tampil</span>
                </div>
            </div>
            @endif
            
            <!-- Total DB -->
            <div class="bg-gradient-to-br from-slate-100 to-slate-200 p-5 rounded-2xl border border-slate-300 shadow-sm relative overflow-hidden">
                <div class="absolute right-0 top-0 opacity-10 mt-[-10px] mr-[-10px]">
                    <i class="fas fa-database text-7xl text-slate-600"></i>
                </div>
                <div class="relative z-10">
                    <span class="block text-[10px] font-black uppercase tracking-widest text-slate-600 mb-1">Total (All-Time)</span>
                    <span class="text-2xl font-black text-slate-800">Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="text-xs font-bold text-slate-600/80 block mt-1"><i class="fas fa-history mr-1"></i> Seluruh Riwayat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Board -->
    <div class="bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100 mb-8">
        <div class="flex flex-col lg:flex-row gap-6 justify-between items-end">
            
            <!-- Date Filter Form -->
            <form action="{{ route('voucher.sold') }}" method="GET" class="w-full lg:w-auto flex flex-col sm:flex-row gap-4 flex-grow">
                <input type="hidden" name="search" value="{{ $search ?? '' }}">
                
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[10px] font-black tracking-widest text-slate-400 mb-2 uppercase"><i class="far fa-calendar-alt mr-1 text-indigo-400"></i> Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                </div>
                
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[10px] font-black tracking-widest text-slate-400 mb-2 uppercase"><i class="far fa-calendar-check mr-1 text-indigo-400"></i> Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                </div>
                
                <div class="flex gap-2 items-end pb-[2px]">
                    <button type="submit" class="bg-indigo-600 text-white px-5 py-3 rounded-xl text-sm font-black tracking-wide hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/30 flex items-center h-[46px]">
                        <i class="fas fa-filter mr-2"></i> FILTER
                    </button>
                    @if($startDate && $endDate)
                    <a href="{{ route('voucher.sold.export', ['start_date' => $startDate, 'end_date' => $endDate, 'search' => $search ?? '']) }}" class="bg-emerald-500 text-white px-5 py-3 rounded-xl text-sm font-black tracking-wide hover:bg-emerald-600 transition shadow-lg shadow-emerald-500/30 flex items-center h-[46px]">
                        <i class="fas fa-file-excel mr-2"></i> EXCEL
                    </a>
                    @endif
                    @if($startDate || $endDate)
                    <a href="{{ route('voucher.sold', ['search' => $search ?? '']) }}" class="bg-slate-200 text-slate-600 px-4 py-3 rounded-xl text-sm font-black tracking-wide hover:bg-slate-300 transition flex items-center h-[46px]" title="Reset Filter">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                    @endif
                </div>
            </form>

            <!-- Search Form -->
            <form action="{{ route('voucher.sold') }}" method="GET" class="w-full lg:w-96 flex flex-col sm:flex-row gap-2">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                
                <div class="flex-grow relative">
                    <label class="block text-[10px] font-black tracking-widest text-slate-400 mb-2 uppercase"><i class="fas fa-search mr-1 text-slate-400"></i> Pencarian</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Ketik Reseller, User..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl pl-11 pr-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                    </div>
                </div>
                <div class="flex gap-2 items-end pb-[2px]">
                    <button type="submit" class="bg-slate-800 text-white px-5 py-3 rounded-xl text-sm font-black tracking-wide hover:bg-slate-900 transition shadow-lg shadow-slate-800/30 flex items-center justify-center h-[46px]">
                        CARI
                    </button>
                    @if(!empty($search))
                    <a href="{{ route('voucher.sold', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="bg-red-100 text-red-500 px-4 py-3 rounded-xl text-sm font-black hover:bg-red-200 transition flex items-center justify-center h-[46px]" title="Hapus Pencarian">
                        <i class="fas fa-times"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    
    <!-- Table Container -->
    <div class="bg-white shadow-xl shadow-slate-200/40 rounded-3xl overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Waktu Mulai Login</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Estimasi Berakhir</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Reseller / Penjual</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 text-center">Profil / Paket</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Kode & Batch</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 text-right">Harga Voucher</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($vouchers as $v)
                    <tr class="hover:bg-indigo-50/40 transition-colors duration-200 group cursor-pointer">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                                    <i class="fas fa-sign-in-alt text-xs"></i>
                                </div>
                                <div>
                                    <div class="font-black text-slate-700 text-sm tracking-tight">{{ \Carbon\Carbon::parse($v->first_login_at)->format('d M y') }}</div>
                                    <div class="text-[11px] text-slate-400 font-bold mt-0.5"><i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($v->first_login_at)->format('H:i') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $expiry = null;
                                if ($v->first_login_at && $v->timelimit) {
                                    try {
                                        $date = \Carbon\Carbon::parse($v->first_login_at);
                                        if (preg_match('/(\d+)([dhms])/', $v->timelimit, $matches)) {
                                            $val = (int)$matches[1];
                                            $unit = $matches[2];
                                            if ($unit == 'd') $date->addDays($val);
                                            elseif ($unit == 'h') $date->addHours($val);
                                            elseif ($unit == 'm') $date->addMinutes($val);
                                            elseif ($unit == 's') $date->addSeconds($val);
                                            $expiry = $date;
                                        }
                                    } catch (\Exception $e) {}
                                }
                            @endphp
                            @if($expiry)
                            <div class="flex items-center gap-2">
                                <div class="w-1 h-8 rounded-full bg-amber-400 shrink-0"></div>
                                <div>
                                    <div class="font-black text-slate-700 text-sm tracking-tight">{{ $expiry->format('d M y') }}</div>
                                    <div class="text-[11px] text-slate-400 font-bold mt-0.5 text-amber-600"><i class="far fa-clock mr-1"></i>{{ $expiry->format('H:i') }}</div>
                                </div>
                            </div>
                            @else
                                <span class="bg-slate-100 px-3 py-1 rounded-full text-xs font-bold text-slate-400">UNLIMITED</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 text-slate-700 font-black text-xs border border-slate-200">
                                <i class="fas fa-user-circle text-indigo-400 text-base"></i>
                                {{ $v->reseller_name ?? 'Kantor / Owner' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-black text-xs border border-indigo-200">
                                <i class="fas fa-wifi mr-1.5 opacity-50"></i> {{ $v->profile }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-mono font-black text-slate-700 bg-slate-100 px-3 py-1.5 rounded-lg inline-block text-[13px] border border-slate-200 shadow-sm tracking-widest mb-1">
                                {{ $v->password }}
                            </div>
                            @if($v->batch_id)
                            <div>
                                <button type="button" 
                                        onclick="navigator.clipboard.writeText('{{ $v->batch_id }}'); Swal.fire({toast:true, position:'top-end', icon:'success', title:'Batch ID {{ substr($v->batch_id, 0, 8) }} tersalin!', showConfirmButton:false, timer:2000})" 
                                        class="text-[9px] text-indigo-500 font-black uppercase tracking-widest hover:text-indigo-700 hover:bg-indigo-50 px-1.5 py-1 rounded transition-colors inline-flex items-center">
                                    <i class="fas fa-copy mr-1"></i> SALIN BATCH ID
                                </button>
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="font-black text-emerald-600 text-base">
                                Rp {{ number_format($v->current_meta_price ?? $v->price, 0, ',', '.') }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-24 text-center">
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-200 shadow-sm">
                                <i class="fas fa-receipt text-4xl text-slate-300"></i>
                            </div>
                            <h4 class="text-xl font-black text-slate-700 mb-2">Tidak Ada Data Terjual</h4>
                            <p class="text-sm text-slate-500 font-medium">Berdasarkan filter tanggal/pencarian yang dipilih, belum ada voucher yang terpakai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vouchers->hasPages())
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-100">
            {{ $vouchers->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
