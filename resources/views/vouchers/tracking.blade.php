@extends('layouts.app')

@section('title', 'Tracking Voucher')
@section('header_title', 'Tracking Voucher')

@section('content')

@php
   if (!function_exists('calcExpiredDate')) {
       function calcExpiredDate($loginAt, $validityStr) {
           if(!$loginAt || !$validityStr || $validityStr == '-') return '-';
           preg_match_all('/(\d+)([wdhm])/', strtolower($validityStr), $matches);
           $seconds = 0;
           if (!empty($matches[0])) {
               foreach ($matches[1] as $index => $value) {
                   $unit = $matches[2][$index];
                   $val = (int)$value;
                   if ($unit == 'w') $seconds += $val * 604800;
                   elseif ($unit == 'd') $seconds += $val * 86400;
                   elseif ($unit == 'h') $seconds += $val * 3600;
                   elseif ($unit == 'm') $seconds += $val * 60;
               }
           }
           if ($seconds > 0) {
               return \Carbon\Carbon::parse($loginAt)->addSeconds($seconds)->format('d M Y H:i');
           }
           return '-';
       }
   }
@endphp

<div class="space-y-6">
    <!-- Search Form -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h2 class="text-lg font-bold text-slate-800 mb-4">Cari Batch Voucher</h2>
        <form action="{{ route('voucher.tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-barcode text-gray-400"></i>
                </div>
                <input type="text" name="batch_id" value="{{ $batchId }}" placeholder="Masukkan Batch ID (Contoh: BATCH-2026...)" 
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                <i class="fas fa-search"></i> Lacak
            </button>
        </form>
    </div>

    @if($batchId)
        @if($vouchers->count() > 0)
            <!-- Batch Header Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-4 rounded-2xl shadow-sm border border-slate-200 mb-6 gap-4">
                <h3 class="font-bold text-slate-800 text-lg">Manajemen Batch</h3>
                <div class="flex gap-2">
                    <button onclick="document.getElementById('editBatchModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md transition flex items-center justify-center">
                        <i class="fas fa-edit mr-2"></i> Edit Batch
                    </button>
                    <a href="{{ route('voucher.distribution') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Batch Summary / Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex items-center">
                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Batch ID</p>
                        <p class="text-xs font-mono font-bold text-slate-800 break-all">{{ $batchId }}</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex items-center">
                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-wifi text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Profile</p>
                        <p class="text-base font-bold text-slate-800">{{ $batchInfo->profile }}</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex items-center">
                    <div class="p-3 rounded-xl bg-orange-100 text-orange-600 mr-4">
                        <i class="fas fa-store text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Reseller</p>
                        <p class="text-base font-bold text-slate-800">{{ $batchInfo->reseller_name ?? 'Admin' }}</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex items-center">
                    <div class="p-3 rounded-xl bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Voucher</p>
                        @php
                            $terjual = $vouchers->whereNotNull('first_login_at')->count();
                            $total = $vouchers->count();
                        @endphp
                        <p class="text-base font-bold text-slate-800">{{ $total }} pcs <span class="text-xs text-green-600 ml-1">({{ $terjual }} Terjual)</span></p>
                    </div>
                </div>
            </div>

            <!-- Table section -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
                    <h2 class="text-lg font-bold text-slate-800">Detail Vouchers</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal text-sm">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 uppercase text-[10px] sm:text-xs leading-normal font-bold">
                                <th class="py-3 px-4 text-left">Kode / Username</th>
                                <th class="py-3 px-4 text-left">Password</th>
                                <th class="py-3 px-4 text-left">Profile</th>
                                <th class="py-3 px-4 text-left">Validity</th>
                                <th class="py-3 px-4 text-left">Time Limit</th>
                                <th class="py-3 px-4 text-left">Reseller</th>
                                <th class="py-3 px-4 text-left">Dibuat</th>
                                <th class="py-3 px-4 text-left">Tgl Login</th>
                                <th class="py-3 px-4 text-left">Expired</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Harga (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-600 text-sm font-medium">
                            @foreach($vouchers as $v)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-3 px-4 text-left">
                                        <span class="font-mono font-bold text-blue-700 bg-blue-50 px-2 py-1 rounded">
                                            {{ $v->username }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-left">
                                        @if($v->password == $v->username)
                                            <span class="text-slate-400 text-xs italic">Sama dgn kode</span>
                                        @else
                                            <span class="font-mono text-slate-800">{{ $v->password }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-left">
                                        <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-bold">
                                            {{ $v->profile }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-left text-xs font-bold text-slate-600">
                                        {{ $v->validity ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-left text-xs font-bold text-slate-600">
                                        {{ $v->timelimit ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-left">
                                        <span class="text-slate-700">{{ $v->reseller_name ?? 'Admin' }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-left text-xs text-slate-500">
                                        {{ \Carbon\Carbon::parse($v->generated_at)->format('d M Y H:i') }}
                                    </td>
                                    
                                    @if($v->first_login_at)
                                        <td class="py-3 px-4 text-left text-xs font-bold text-indigo-600">
                                            {{ \Carbon\Carbon::parse($v->first_login_at)->format('d M Y H:i') }}
                                        </td>
                                        <td class="py-3 px-4 text-left text-xs font-bold text-red-500">
                                            {{ calcExpiredDate($v->first_login_at, $v->validity) }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-bold">
                                                <i class="fas fa-check-circle"></i> Terjual
                                            </span>
                                        </td>
                                    @else
                                        <td class="py-3 px-4 text-left text-slate-400 text-xs">-</td>
                                        <td class="py-3 px-4 text-left text-slate-400 text-xs">-</td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-full text-xs font-bold">
                                                <i class="fas fa-clock"></i> Belum
                                            </span>
                                        </td>
                                    @endif
                                    
                                    <td class="py-3 px-4 text-right font-bold text-emerald-600">
                                        {{ number_format($v->actual_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- No results -->
            <div class="bg-white p-10 rounded-2xl shadow-sm border border-slate-200 text-center">
                <div class="w-20 h-20 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Batch Tidak Ditemukan</h3>
                <p class="text-slate-500 max-w-md mx-auto">Kami tidak dapat menemukan batch dengan ID <span class="font-mono font-bold text-slate-700 bg-slate-100 px-1">{{ $batchId }}</span>. Silakan periksa kembali ID yang Anda masukkan.</p>
            </div>
        @endif

        <!-- Edit Batch Modal -->
        <div id="editBatchModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm shadow-xl hidden flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden transform transition-all shadow-2xl">
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800"><i class="fas fa-edit text-indigo-500 mr-2"></i> Edit Batch Voucher</h3>
                    <button onclick="document.getElementById('editBatchModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500 focus:outline-none transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="p-4 bg-amber-50 border-b border-amber-100 text-xs text-amber-700">
                    <i class="fas fa-info-circle mr-1"></i> Perubahan di bawah ini akan diterapkan ke Database dan Router MikroTik untuk semua voucher dalam batch ini.
                </div>

                <div class="border-b border-slate-100">
                    <nav class="flex">
                        <button onclick="switchTab('limit')" id="tab-limit" class="flex-1 py-3 px-4 text-center text-sm font-bold border-b-2 border-indigo-600 text-indigo-600">Edit Limit</button>
                        <button onclick="switchTab('profile')" id="tab-profile" class="flex-1 py-3 px-4 text-center text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition">Ubah Profil</button>
                    </nav>
                </div>

                <!-- Tab: Limit -->
                <form id="form-limit" action="{{ route('voucher.batch.updateLimit', ['batchId' => $batchId]) }}" method="POST" class="p-6" onsubmit="return showUpdateLoading(this, 'limit');">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Time Limit (Baru)</label>
                            <input type="text" name="timelimit" placeholder="Contoh: 8h, 1d" 
                                   class="w-full px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                            <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah time limit.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Data Limit (Baru)</label>
                            <input type="text" name="datalimit" placeholder="Contoh: 1G, 500M" 
                                   class="w-full px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                            <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah data limit.</p>
                        </div>

                        <div class="pt-2 border-t border-slate-100 mt-2">
                            <label class="flex items-start space-x-3 cursor-pointer group p-2 rounded hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                                <div class="flex items-start mt-0.5">
                                    <input type="checkbox" name="update_active" value="1" class="w-5 h-5 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 focus:ring-2 cursor-pointer transition">
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-700 group-hover:text-red-600 transition">Update juga Voucher Terjual (DANGER)</span>
                                    <span class="text-[10px] text-slate-500 mt-0.5 leading-relaxed">Jika dicentang, voucher yang sudah login di MikroTik juga akan diubah limitnya.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" onclick="document.getElementById('editBatchModal').classList.add('hidden')" 
                                class="px-5 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2.5 rounded-xl font-bold bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-md hover:shadow-lg flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i> Simpan Limit
                        </button>
                    </div>
                </form>

                <!-- Tab: Profile -->
                <form id="form-profile" action="{{ route('voucher.batch.updateProfile', ['batchId' => $batchId]) }}" method="POST" class="p-6 hidden" onsubmit="return showUpdateLoading(this, 'profile');">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Profil Baru</label>
                            <select name="profile" class="w-full px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition bg-white">
                                <option value="">-- Pilih Profil MikroTik --</option>
                                @foreach($profiles as $p)
                                    @if(isset($p['name']))
                                        <option value="{{ $p['name'] }}" {{ $batchInfo->profile == $p['name'] ? 'selected' : '' }}>
                                            {{ $p['name'] }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <p class="text-xs text-slate-500 mt-1">Mengubah profil akan mengupdate harga dan masa aktif di Billing sesuai profil baru.</p>
                        </div>

                        <div class="pt-2 border-t border-slate-100 mt-2">
                            <label class="flex items-start space-x-3 cursor-pointer group p-2 rounded hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                                <div class="flex items-start mt-0.5">
                                    <input type="checkbox" name="update_active" value="1" class="w-5 h-5 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 focus:ring-2 cursor-pointer transition">
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-700 group-hover:text-red-600 transition">Update juga Voucher Terjual (DANGER)</span>
                                    <span class="text-[10px] text-slate-500 mt-0.5 leading-relaxed">Peringatan: Jika dipindah ke profil dengan masa aktif berbeda, perhitungan expired akan ikut berubah.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" onclick="document.getElementById('editBatchModal').classList.add('hidden')" 
                                class="px-5 py-2.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2.5 rounded-xl font-bold bg-blue-600 text-white hover:bg-blue-700 transition shadow-md hover:shadow-lg flex items-center justify-center">
                            <i class="fas fa-exchange-alt mr-2"></i> Ubah Profil Batch
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    function switchTab(tab) {
        if (tab === 'limit') {
            document.getElementById('form-limit').classList.remove('hidden');
            document.getElementById('form-profile').classList.add('hidden');
            document.getElementById('tab-limit').classList.add('border-indigo-600', 'text-indigo-600');
            document.getElementById('tab-limit').classList.remove('border-transparent', 'text-slate-500');
            document.getElementById('tab-profile').classList.remove('border-indigo-600', 'text-indigo-600');
            document.getElementById('tab-profile').classList.add('border-transparent', 'text-slate-500');
        } else {
            document.getElementById('form-limit').classList.add('hidden');
            document.getElementById('form-profile').classList.remove('hidden');
            document.getElementById('tab-profile').classList.add('border-indigo-600', 'text-indigo-600');
            document.getElementById('tab-profile').classList.remove('border-transparent', 'text-slate-500');
            document.getElementById('tab-limit').classList.remove('border-indigo-600', 'text-indigo-600');
            document.getElementById('tab-limit').classList.add('border-transparent', 'text-slate-500');
        }
    }

    function showUpdateLoading(form, mode) {
        if (mode === 'limit') {
            let time = form.timelimit.value.trim();
            let data = form.datalimit.value.trim();
            
            if (time === '' && data === '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Data Kosong',
                    text: 'Silakan isi setidaknya salah satu kolom (Time Limit atau Data Limit) untuk divalidasi.',
                    confirmButtonColor: '#4f46e5'
                });
                return false;
            }
        } else {
            let profile = form.profile.value;
            if (!profile) {
                Swal.fire({
                    icon: 'error',
                    title: 'Profil Belum Dipilih',
                    text: 'Silakan pilih profil baru dari daftar yang tersedia.',
                    confirmButtonColor: '#4f46e5'
                });
                return false;
            }
        }

        document.getElementById('editBatchModal').classList.add('hidden');
        
        Swal.fire({
            title: mode === 'limit' ? 'Menyimpan Limit...' : 'Mengubah Profil...',
            html: `Sistem sedang melakukan sinkronisasi ke Router MikroTik Anda.<br><br>
                   <span class="text-[11px] text-blue-600 font-bold bg-blue-50 px-3 py-2 rounded-lg inline-block border border-blue-100 mt-2">
                       <i class="fas fa-shield-alt mr-1"></i> Menunggu balasan dari Router. Jangan muat ulang!
                   </span>`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        return true;
    }
</script>

@endsection
