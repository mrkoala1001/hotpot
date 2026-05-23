@extends('layouts.app')

@section('title', $title ?? 'Poster Iklan')
@section('header_title', 'Iklan Customer App')

@section('content')
<div x-data="{ showModal: false }">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-8 bg-blue-500 rounded-full"></div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">{{ $title ?? 'Poster Iklan' }}</h2>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">{{ $desc ?? 'Management Banner / Poster di Customer App' }}</p>
            </div>
        </div>
        <button @click="showModal = true" class="py-2.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-95 flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Baru
        </button>
    </div>

    @if(session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-100 p-4 rounded-xl flex items-center gap-3 text-emerald-600">
        <i class="fas fa-check-circle"></i>
        <p class="text-sm font-bold">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Table & List View -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($posters as $poster)
            <div class="border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition">
                <div class="h-40 bg-slate-100 relative group flex items-center justify-center">
                    <img src="{{ str_starts_with($poster->image_url, 'http') ? $poster->image_url : asset('storage/' . $poster->image_url) }}" alt="{{ $poster->title }}" class="w-full h-full object-cover">
                    <!-- Overlay action -->
                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <form action="{{ route('poster.destroy', $poster->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold shadow-lg hover:bg-red-600"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="p-4 bg-white">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-bold text-slate-800 text-sm truncate flex-1">{{ $poster->title }}</h4>
                        <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 ml-2 whitespace-nowrap">{{ $poster->type ?? 'banner' }}</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1 uppercase tracking-wider font-bold">{{ $poster->created_at->format('d M Y') }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center">
                <i class="fas fa-bullhorn text-5xl text-slate-300 mb-4"></i>
                <h3 class="text-lg font-bold text-slate-500">Belum ada Promosi</h3>
            </div>
            @endforelse
        </div>
        @if($posters->hasPages()) <div class="mt-6">{{ $posters->links() }}</div> @endif
    </div>

    <!-- Modal Form Tambah -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-cloak x-transition.opacity>
        <!-- Modal body: using max-h & overflow-y-auto so we can fit WYSIWYG editor -->
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 sticky top-0 z-10">
                <h3 class="font-black text-lg text-slate-800">Tambah Promo / Iklan Baru</h3>
                <button @click="showModal = false" type="button" class="text-slate-400 hover:text-red-500 transition"><i class="fas fa-times text-xl"></i></button>
            </div>
            
            <form action="{{ route('poster.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6 space-y-4">
                    <!-- Type Selection -->
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Jenis Promosi</label>
                        @if(isset($type) && in_array($type, ['banner', 'program', 'paket']))
                            <input type="text" readonly value="{{ strtoupper($type) }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl outline-none font-bold text-slate-500">
                            <input type="hidden" name="type" value="{{ $type }}">
                        @else
                            <select name="type" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-bold text-slate-700 transition">
                                <option value="banner">BANNER UTAMA</option>
                                <option value="program">PROGRAM LAYANAN (Kemitraan)</option>
                                <option value="paket">PAKET EKSKLUSIF</option>
                            </select>
                        @endif
                    </div>
                    
                    <!-- Title -->
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Judul / Promo</label>
                        <input type="text" name="title" required placeholder="Contoh: Promo Ramadhan" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-bold text-slate-700 transition">
                    </div>
                    
                    <!-- Image Upload -->
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Unggah Gambar Resolusi Tinggi</label>
                        <input type="file" name="image" accept="image/*" required class="w-full px-4 py-2 bg-white border border-slate-200 rounded-xl text-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @if(isset($type) && $type == 'banner')
                            <p class="text-[10px] text-orange-500 font-bold mt-1"><i class="fas fa-info-circle mr-1"></i>Dimensi Gambar: Rasio 16:9 (Contoh: 1280x720px atau 800x450px)</p>
                        @elseif(isset($type) && in_array($type, ['program', 'paket']))
                            <p class="text-[10px] text-orange-500 font-bold mt-1"><i class="fas fa-info-circle mr-1"></i>Dimensi Gambar: Rasio Persegi Panjang / Kotak (Contoh: 800x600px)</p>
                        @else
                            <p class="text-[10px] text-orange-500 font-bold mt-1"><i class="fas fa-info-circle mr-1"></i>Banner: 16:9 (1280x720). Program/Paket: Kotak/Landscape Kecil.</p>
                        @endif
                    </div>
                    
                    <!-- WYSIWYG Description (only for program/paket, but we can show for all and ignore in banner view) -->
                    @if(!isset($type) || $type != 'banner')
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Keterangan / Detail Lengkap</label>
                        <p class="text-[10px] text-slate-400 mb-2 font-medium leading-tight">Gunakan fitur cetak tebal (Bold), ukuran huruf, dan lainnya untuk menghias detail penawaran.</p>
                        <!-- Alpine logic to initialize Summernote Lite -->
                        <div>
                            <textarea id="summernote" name="description"></textarea>
                        </div>
                    </div>
                    @endif
                    
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 sticky bottom-0 z-10 w-full mt-auto">
                    <button type="button" @click="showModal = false" class="px-5 py-2.5 text-slate-600 hover:bg-slate-200 rounded-xl font-bold transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold tracking-wide shadow-lg shadow-blue-500/30 transition">Tayangkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Styles and Scripts for Summernote Lite -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor.note-frame {
        border-radius: 0.75rem;
        border-color: #e2e8f0;
        overflow: hidden;
    }
    .note-editor .note-toolbar {
        background-color: #f8fafc;
        border-bottom-color: #e2e8f0;
    }
    .note-modal-backdrop {
        z-index: 1040;
    }
    .note-modal {
        z-index: 1050;
    }
</style>
<!-- Load jQuery (required by Summernote) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        if ($('#summernote').length) {
            $('#summernote').summernote({
                placeholder: 'Ketik deskripsi lengkap promo di sini...',
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear', 'fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        }
    });
</script>
@endsection
