@extends('layouts.app')

@section('title', 'Voucher Online')
@section('header_title', 'Voucher Online')

@section('content')
<script>
    window.hotspotData = {!! json_encode($activeUsers ?? [], JSON_UNESCAPED_UNICODE) ?: '[]' !!};
</script>

<div class="max-w-7xl mx-auto" x-data="{
    search: '',
    users: window.hotspotData || [],
    viewModalOpen: false,
    viewData: {},
    
    // Pagination
    page: 1,
    perPage: 25,
    get totalPages() {
        return Math.ceil(this.filteredUsers.length / this.perPage) || 1;
    },
    get paginatedUsers() {
        let start = (this.page - 1) * this.perPage;
        return this.filteredUsers.slice(start, start + this.perPage);
    },

    get filteredUsers() {
        if (this.search === '') return this.users;
        const q = this.search.toLowerCase();
        return this.users.filter(u => 
            (u.user && u.user.toLowerCase().includes(q)) || 
            (u.address && u.address.toLowerCase().includes(q)) ||
            (u['mac-address'] && u['mac-address'].toLowerCase().includes(q)) ||
            (u.profile && u.profile.toLowerCase().includes(q)) ||
            (u.comment && u.comment.toLowerCase().includes(q)) ||
            (u.server && u.server.toLowerCase().includes(q))
        );
    },
    init() {
        this.$watch('search', () => this.page = 1);
        if (typeof Echo !== 'undefined') {
            Echo.channel('hotspot-monitoring.{{ auth()->id() }}')
                .listen('HotspotDataUpdated', (e) => {
                    this.users = e.users;
                });
        }
    }
}">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight mb-2">Hotspot Active Users</h2>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-50 rounded-lg border border-emerald-100">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-xs font-black text-emerald-700 uppercase tracking-widest">Total Online: <span class="text-emerald-900 ml-1" x-text="users.length"></span> User</span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto mt-4 md:mt-0">
                <div class="relative w-full md:w-80">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" x-model="search" placeholder="Cari user, ip, mac, comment..." 
                           class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                </div>
                <a href="{{ route('voucher.online') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 px-6 rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center justify-center shrink-0">
                    <i class="fas fa-sync-alt mr-2"></i> REFRESH
                </a>
            </div>
        </div>
    </div>
    
    @if ($routerStatus == 'Connected')
    <!-- Table Container -->
    <div class="bg-white shadow-xl shadow-slate-200/40 rounded-3xl overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 w-10">#</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">User / Comment</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Server</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400">Address (IP/MAC)</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 text-right">Uptime / Idle</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 text-right">Traffic (Rx/Tx)</th>
                        <th class="px-6 py-5 text-[10px] font-black tracking-widest uppercase text-slate-400 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(u, index) in paginatedUsers" :key="u['.id']">
                        <tr class="hover:bg-indigo-50/40 transition-colors duration-200 group">
                            <!-- Index -->
                            <td class="px-6 py-5 text-slate-400 font-black text-xs" x-text="((page - 1) * perPage) + index + 1"></td>
                            
                            <!-- User & Comment (Combined) -->
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-200">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-800 text-sm tracking-tight" x-text="u.user"></span>
                                        <template x-if="u.comment && u.comment.trim() !== ''">
                                            <span class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest flex items-center">
                                                <i class="fas fa-comment-dots opacity-50 mr-1.5"></i> <span x-text="u.comment"></span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </td>

                            <!-- Server -->
                            <td class="px-6 py-5">
                                <span class="inline-flex px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 font-black text-[10px] uppercase tracking-widest border border-slate-200 shadow-sm" x-text="u.server || '-'"></span>
                            </td>

                            <!-- Address (IP & MAC) -->
                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <div class="font-mono font-bold text-slate-700 text-xs mb-1" x-text="u.address"></div>
                                    <template x-if="u['mac-address']">
                                        <div class="text-[10px] font-mono text-purple-500 font-bold bg-purple-50 px-2 py-0.5 rounded border border-purple-100 inline-block w-max" x-text="u['mac-address']"></div>
                                    </template>
                                </div>
                            </td>

                            <!-- Uptime & Idle -->
                            <td class="px-6 py-5 text-right">
                                <div class="flex flex-col items-end">
                                    <div class="font-mono font-black text-emerald-600 text-xs mb-1 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100" x-text="u.uptime || '0s'"></div>
                                    <div class="text-[10px] font-mono text-slate-400 font-bold" x-show="u['idle-time'] && u['idle-time'] !== '0s'">
                                        Idle: <span x-text="u['idle-time']"></span>
                                    </div>
                                </div>
                            </td>

                            <!-- Traffic -->
                            <td class="px-6 py-5 text-right font-mono text-[11px] font-bold">
                                <div class="flex flex-col items-end gap-1">
                                    <span class="text-blue-600"><i class="fas fa-arrow-down text-[9px] mr-1 opacity-70"></i> <span x-text="formatBytes(u['bytes-in']) || '0 B'"></span></span>
                                    <span class="text-amber-600"><i class="fas fa-arrow-up text-[9px] mr-1 opacity-70"></i> <span x-text="formatBytes(u['bytes-out']) || '0 B'"></span></span>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="viewData = u; viewModalOpen = true" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition" title="View Details">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    <a :href="'{{ route('voucher.kick') }}?id=' + encodeURIComponent(u['.id'])" 
                                       onclick="return confirm('Yakin ingin memutuskan sesi user ini?')"
                                       class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-500 text-red-500 hover:text-white flex items-center justify-center transition border border-red-100 hover:border-red-500" 
                                       title="Putuskan Koneksi (Kick)">
                                        <i class="fas fa-sign-out-alt text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Controls -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4" x-show="totalPages > 1">
            <div class="text-[11px] font-black uppercase tracking-widest text-slate-500">
                Halaman <span class="bg-white px-2 py-1 rounded border border-slate-200 text-indigo-600 mx-1" x-text="page"></span> dari <span class="text-slate-700" x-text="totalPages"></span>
            </div>
            <div class="flex gap-2">
                <button @click="page--" :disabled="page <= 1" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-black tracking-wide text-slate-600 hover:bg-slate-50 hover:text-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-sm">
                    <i class="fas fa-chevron-left mr-1"></i> SEBELUMNYA
                </button>
                <button @click="page++" :disabled="page >= totalPages" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-black tracking-wide text-slate-600 hover:bg-slate-50 hover:text-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-sm">
                    SELANJUTNYA <i class="fas fa-chevron-right ml-1"></i>
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <template x-if="filteredUsers.length === 0">
            <div class="px-6 py-24 text-center">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-200 shadow-sm relative">
                    <i class="fas fa-users-slash text-4xl text-slate-300"></i>
                    <div class="absolute -bottom-2 -right-2">
                        <span class="relative flex h-6 w-6">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-6 w-6 bg-red-500 border-2 border-white"></span>
                        </span>
                    </div>
                </div>
                <h4 class="text-xl font-black text-slate-700 mb-2">Tidak Ada User Online</h4>
                <p class="text-sm text-slate-500 font-medium">
                    <span x-show="search === ''">Saat ini tidak ada perangkat atau user yang sedang login.</span>
                    <span x-show="search !== ''">Tidak ada user yang cocok dengan kata kunci '<span x-text="search" class="font-bold"></span>'.</span>
                </p>
            </div>
        </template>
    </div>
    @else
    <!-- Error State -->
    <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-2xl shadow-sm">
        <div class="flex items-start">
            <div class="mt-0.5 text-red-500">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-black text-red-800">Koneksi Router Terputus</h3>
                <p class="text-sm text-red-600 mt-1">Sistem saat ini tidak dapat berkomunikasi dengan router MikroTik. Silakan periksa pengaturan API atau jaringan router Anda.</p>
                <div class="mt-3 bg-white/50 inline-block px-3 py-1.5 rounded-lg border border-red-100 text-xs font-bold text-red-800 font-mono">
                    STATUS: {{ $routerStatus }}
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- View Data Modal -->
    <div x-show="viewModalOpen" class="fixed inset-0 z-[100] overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Overlay -->
            <div x-show="viewModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 @click="viewModalOpen = false" 
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
            
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            
            <!-- Modal Box -->
            <div x-show="viewModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-slate-100">
                
                <!-- Modal Header -->
                <div class="bg-indigo-600 px-6 py-5 flex justify-between items-center relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10 mt-[-20px] mr-[-20px]">
                        <i class="fas fa-wifi text-9xl text-white"></i>
                    </div>
                    <div class="relative z-10 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white backdrop-blur-md">
                            <i class="fas fa-info"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-white leading-tight">Detail Sesi Aktif</h3>
                            <p class="text-[10px] uppercase tracking-widest text-indigo-200 font-bold mt-0.5">Live MikroTik Data</p>
                        </div>
                    </div>
                    <button @click="viewModalOpen = false" class="relative z-10 text-indigo-200 hover:text-white transition cursor-pointer p-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="px-6 py-6 bg-white">
                    <div class="border border-slate-100 rounded-2xl p-5 bg-slate-50/50 space-y-4 text-sm">
                        <!-- Stat Row -->
                        <div class="grid grid-cols-3 gap-2 pb-3 border-b border-slate-100/70">
                            <span class="font-bold text-slate-400 text-xs uppercase tracking-widest flex items-center"><i class="fas fa-user mr-2 opacity-50"></i> User Target</span>
                            <span class="col-span-2 text-indigo-600 font-black text-base" x-text="viewData.user"></span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2 pb-3 border-b border-slate-100/70">
                            <span class="font-bold text-slate-400 text-xs uppercase tracking-widest flex items-center"><i class="fas fa-server mr-2 opacity-50"></i> Dari Server</span>
                            <span class="col-span-2 font-black text-slate-700 bg-white px-2 py-0.5 rounded border border-slate-200 inline-block w-max" x-text="viewData.server || '-'"></span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2 pb-3 border-b border-slate-100/70">
                            <span class="font-bold text-slate-400 text-xs uppercase tracking-widest flex items-center"><i class="fas fa-network-wired mr-2 opacity-50"></i> IP Address</span>
                            <span class="col-span-2 font-mono font-bold text-slate-800" x-text="viewData.address"></span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2 pb-3 border-b border-slate-100/70">
                            <span class="font-bold text-slate-400 text-xs uppercase tracking-widest flex items-center"><i class="fas fa-laptop mr-2 opacity-50"></i> MAC Addr</span>
                            <span class="col-span-2 font-mono font-bold text-purple-600" x-text="viewData['mac-address'] || '-'"></span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2 pb-3 border-b border-slate-100/70">
                            <span class="font-bold text-slate-400 text-xs uppercase tracking-widest flex items-center"><i class="fas fa-cog mr-2 opacity-50"></i> User Profile</span>
                            <span class="col-span-2 font-black text-slate-700" x-text="viewData.profile || '-'"></span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm top-0 text-center relative overflow-hidden group">
                                <i class="fas fa-clock text-4xl text-slate-100 absolute -right-2 -bottom-2 group-hover:scale-110 transition-transform"></i>
                                <div class="relative z-10">
                                    <div class="text-[10px] font-black uppercase text-emerald-600 tracking-widest mb-1 pointer-events-none">Waktu Aktif</div>
                                    <div class="font-mono text-xl font-bold text-emerald-700" x-text="viewData.uptime || '0s'"></div>
                                </div>
                            </div>
                            
                            <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm top-0 text-center relative overflow-hidden group">
                                <i class="fas fa-bed text-4xl text-slate-100 absolute -right-2 -bottom-2 group-hover:scale-110 transition-transform"></i>
                                <div class="relative z-10">
                                    <div class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 pointer-events-none">Status Idle</div>
                                    <div class="font-mono text-xl font-bold text-slate-600" x-text="viewData['idle-time'] || '0s'"></div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <div class="bg-blue-50/50 p-2 rounded-lg border border-blue-100 text-center">
                                <div class="text-[9px] font-black uppercase text-blue-500 tracking-widest mb-0.5"><i class="fas fa-arrow-down mr-1"></i> Data Masuk (Rx)</div>
                                <div class="font-mono text-xs font-bold text-blue-700" x-text="formatBytes(viewData['bytes-in'])"></div>
                            </div>
                            <div class="bg-amber-50/50 p-2 rounded-lg border border-amber-100 text-center">
                                <div class="text-[9px] font-black uppercase text-amber-500 tracking-widest mb-0.5"><i class="fas fa-arrow-up mr-1"></i> Data Keluar (Tx)</div>
                                <div class="font-mono text-xs font-bold text-amber-700" x-text="formatBytes(viewData['bytes-out'])"></div>
                            </div>
                        </div>
                        
                        <template x-if="viewData.comment">
                            <div class="mt-4 bg-yellow-50 p-3 rounded-xl border border-yellow-200">
                                <span class="block font-bold text-yellow-600 text-[10px] uppercase tracking-widest mb-1 flex items-center"><i class="fas fa-comment-dots mr-1"></i> Catatan/Komentar:</span>
                                <span class="text-yellow-800 font-bold italic font-mono text-sm leading-relaxed" x-text="viewData.comment"></span>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="bg-slate-50 px-6 py-5 border-t border-slate-100 sm:flex sm:flex-row-reverse sm:gap-3">
                    <button @click="viewModalOpen = false" type="button" class="w-full sm:w-auto inline-flex justify-center items-center rounded-xl px-6 py-3 bg-slate-800 text-sm font-black text-white hover:bg-slate-900 focus:outline-none transition-colors shadow-lg shadow-slate-800/30 tracking-wide">
                        TUTUP DETAIL
                    </button>
                    <a :href="'{{ route('voucher.kick') }}?id=' + encodeURIComponent(viewData['.id'])" 
                       onclick="return confirm('Yakin ingin memutuskan sesi user ini?')"
                       class="w-full sm:w-auto mt-3 sm:mt-0 inline-flex justify-center items-center rounded-xl px-6 py-3 bg-red-100 text-sm font-black text-red-600 hover:bg-red-200 hover:text-red-700 focus:outline-none transition-colors tracking-wide">
                        <i class="fas fa-sign-out-alt mr-2"></i> PUTUSKAN (KICK)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk format bytes (Client-Side)
function formatBytes(bytes) {
    if (bytes === null || bytes === undefined || bytes === '') return '0 B';
    const num = typeof bytes === 'string' ? parseInt(bytes, 10) : bytes;
    if (isNaN(num) || num < 0) return '0 B';
    if (num === 0) return '0 B';
    
    const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(num) / Math.log(1024));
    return parseFloat((num / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>
@endsection
