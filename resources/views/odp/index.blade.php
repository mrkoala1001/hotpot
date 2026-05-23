@extends('layouts.app')

@section('title', 'List ODP')
@section('header_title', 'List ODP')

@section('content')
<div x-data="{ showModal: false }">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-8 bg-blue-500 rounded-full"></div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">List ODP</h2>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">Manajemen Data Optical Distribution Point</p>
            </div>
        </div>
        <button @click="showModal = true" class="py-2.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah ODP
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-black">
                    <tr>
                        <th class="px-6 py-4">Nama ODP</th>
                        <th class="px-6 py-4">Port (Dipakai/Total)</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($odps as $odp)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $odp->name }}<br><span class="text-xs text-slate-400 font-normal">{{ $odp->address ?? '-' }}</span></td>
                        <td class="px-6 py-4 font-black text-slate-700">{{ $odp->port_used }} / {{ $odp->port_total }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-1 text-[10px] font-bold rounded {{ $odp->status == 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $odp->status }}</span></td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('odp.destroy', $odp->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ODP ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center inline-flex" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400 font-bold">Belum ada data ODP.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($odps->hasPages()) <div class="p-4 border-t border-slate-100">{{ $odps->links() }}</div> @endif
    </div>

    <!-- Modal Form Tambah -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-cloak x-transition.opacity>
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-black text-lg text-slate-800">Tambah ODP Baru</h3>
                <button @click="showModal = false" type="button" class="text-slate-400 hover:text-red-500 transition"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form action="{{ route('odp.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Nama ODP</label>
                        <input type="text" name="name" required placeholder="Contoh: ODP-01-A" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-bold text-slate-700 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Total Port</label>
                        <input type="number" name="port_total" value="8" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-bold text-slate-700 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="3" placeholder="Lokasi tiang / area" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-slate-700 transition"></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-5 py-2.5 text-slate-600 hover:bg-slate-200 rounded-xl font-bold transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold tracking-wide shadow-lg shadow-blue-500/30 transition">Simpan ODP</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
