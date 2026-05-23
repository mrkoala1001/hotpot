@extends('layouts.app')

@section('title', 'Detail Batch Voucher')
@section('header_title', 'Detail Batch Voucher')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('voucher.distribution') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded inline-flex items-center shadow-sm transition-all hover:scale-105 active:scale-95">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
        <button onclick="syncBatch('{{ $batchId }}')" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-flex items-center shadow-md transition-all hover:scale-105 active:scale-95 ml-2 focus:outline-none">
            <i class="fas fa-sync-alt mr-2"></i> Sync ke MikroTik
        </button>
    </div>
    
    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-blue-500">
        <div class="p-4 bg-gray-50 border-b">
            <h3 class="text-lg font-bold text-gray-700"><i class="fas fa-list mr-2"></i>Detail Batch: {{ $batchId }}</h3>
            <div class="mt-2 text-sm text-gray-600">
                <p><strong>Reseller:</strong> {{ $batchInfo->reseller_name ?? 'Admin' }}</p>
                <p><strong>Profile:</strong> {{ $batchInfo->profile }}</p>
                <p><strong>Template:</strong> {{ $batchInfo->template_name ?? 'Default' }}</p>
                <p><strong>Generated:</strong> {{ \Carbon\Carbon::parse($batchInfo->generated_at)->format('d M Y H:i') }}</p>
                <p><strong>Total Vouchers:</strong> {{ $vouchers->count() }} pcs</p>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-xs leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">Username</th>
                        <th class="py-3 px-6 text-left">Password</th>
                        <th class="py-3 px-6 text-left">Profile</th>
                        <th class="py-3 px-6 text-right">Price</th>
                        <th class="py-3 px-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach($vouchers as $index => $voucher)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left">{{ $index + 1 }}</td>
                        <td class="py-3 px-6 text-left">
                            <span class="font-mono font-bold">{{ $voucher->username }}</span>
                        </td>
                        <td class="py-3 px-6 text-left">
                            <span class="font-mono">{{ $voucher->password }}</span>
                        </td>
                        <td class="py-3 px-6 text-left">
                            <span class="px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs font-bold">
                                {{ $voucher->profile }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-right font-bold">
                            Rp {{ number_format($voucher->price, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-6 text-center">
                            @if($voucher->printed_at)
                            <span class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">
                                <i class="fas fa-check"></i> Printed
                            </span>
                            @else
                            <span class="px-2 py-1 rounded bg-gray-100 text-gray-600 text-xs">
                                Not Printed
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 font-bold">
                        <td colspan="4" class="py-3 px-6 text-right">TOTAL:</td>
                        <td class="py-3 px-6 text-right text-green-600">
                            Rp {{ number_format($vouchers->sum('price'), 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
function syncBatch(batchId) {
    Swal.fire({
        title: 'Sinkronisasi ke MikroTik?',
        text: 'Data yang tidak terdaftar di MikroTik akan dikirim ulang. Data yang sudah ada tidak akan diubah.',
        icon: 'question',
        showCancelButton: true,
        confirmColor: '#10b981',
        cancelColor: '#64748b',
        confirmButtonText: '<i class="fas fa-sync-alt mr-2"></i> Ya, Sinkronkan!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-2xl' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Sedang Sinkronisasi...',
                text: 'Sistem sedang berkomunikasi dengan MikroTik.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });

            fetch(`/voucher/batch/${batchId}/sync`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                }
            })
            .catch(e => Swal.fire('Error!', e.toString(), 'error'));
        }
    });
}
</script>
@endsection
