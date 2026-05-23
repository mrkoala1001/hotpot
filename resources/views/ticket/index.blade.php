@extends('layouts.app')

@section('title', 'Manajemen Tiket Komplain')
@section('header_title', 'Manajemen Tiket Customer')

@section('content')
<div x-data="{ showModal: false, showStatusModal: false, editTicketId: null, editStatus: '' }">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-8 bg-blue-500 rounded-full"></div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Manajemen Tiket</h2>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">Layanan Komplain Pelanggan / Teknisi</p>
            </div>
        </div>
        <button @click="showModal = true" class="py-2.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex items-center gap-2">
            <i class="fas fa-plus"></i> Buat Tiket CS
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px] font-black">
                    <tr>
                        <th class="px-6 py-4">Pelanggan / Tiket</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Status & Prioritas</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-800 block">{{ $ticket->subject }}</span>
                            <span class="text-xs text-slate-500">CS: {{ $ticket->customer_name ?? 'Anonim' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-normal min-w-[300px]">
                            <p class="text-xs text-slate-600 leading-snug">{{ Str::limit($ticket->description, 80) }}</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $ticket->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'Open' => 'bg-yellow-100 text-yellow-700',
                                    'In Progress' => 'bg-blue-100 text-blue-700',
                                    'Resolved' => 'bg-green-100 text-green-700',
                                    'Closed' => 'bg-slate-200 text-slate-600',
                                ];
                                $color = $statusColors[$ticket->status] ?? 'bg-slate-100 text-slate-700';
                            @endphp
                            <button @click="editTicketId = {{ $ticket->id }}; editStatus = '{{ $ticket->status }}'; showStatusModal = true" class="px-2 py-1 text-[10px] font-bold rounded {{ $color }} hover:opacity-80 transition cursor-pointer" title="Ubah Status">
                                {{ $ticket->status }} <i class="fas fa-caret-down ml-1"></i>
                            </button>
                            <span class="px-2 py-1 text-[10px] font-bold rounded bg-slate-100 text-slate-500 ml-1">{{ strtoupper($ticket->priority) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('ticket.destroy', $ticket->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tiket ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center inline-flex" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400 font-bold">Belum ada komplain atau tiket aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages()) <div class="p-4 border-t border-slate-100">{{ $tickets->links() }}</div> @endif
    </div>

    <!-- Modal Form Tambah Tiket -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-cloak x-transition.opacity>
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-black text-lg text-slate-800">Buat Tiket Baru</h3>
                <button @click="showModal = false" type="button" class="text-slate-400 hover:text-red-500 transition"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form action="{{ route('ticket.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Nama Customer (Opsional)</label>
                        <input type="text" name="customer_name" placeholder="Siapa yang melapor?" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-bold text-slate-700">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Judul / Kendala (Wajib)</label>
                        <input type="text" name="subject" required placeholder="Contoh: Koneksi Putus di Blok A" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-bold text-slate-700">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Deskripsi Lengkap (Wajib)</label>
                        <textarea name="description" rows="4" required placeholder="Jelaskan detail komplain atau order kepada teknisi..." class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-slate-700"></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-5 py-2.5 text-slate-600 hover:bg-slate-200 rounded-xl font-bold transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold tracking-wide shadow-lg shadow-blue-500/30 transition">Submit Tiket</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Status -->
    <div x-show="showStatusModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-cloak x-transition.opacity>
        <div @click.away="showStatusModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden transform transition-all">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-black text-lg text-slate-800">Ubah Status Tiket</h3>
            </div>
            <!-- Dynamic action URL using Alpine -->
            <form :action="'{{ route('ticket.index') }}/' + editTicketId + '/status'" method="POST">
                @csrf
                <div class="p-6">
                    <select name="status" x-model="editStatus" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-bold text-slate-700 bg-white">
                        <option value="Open">Open</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3">
                    <button type="button" @click="showStatusModal = false" class="px-4 py-2 text-slate-600 bg-slate-200 rounded-lg font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
