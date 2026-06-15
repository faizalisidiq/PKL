@extends('master.masterUser')
@section('title', 'Iuran Pedagang')

@section('content')
    <div class="page-content min-h-screen bg-gray-100 flex flex-col pb-20 md:pb-6">
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-black/5"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

            <div class="relative z-10 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <a href="{{ route('user.dashboard') }}"
                           class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center flex-shrink-0 hover:bg-white/15 transition">
                            <x-heroicon-o-arrow-left class="w-5 h-5 sm:w-6 sm:h-6" />
                        </a>
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg border border-white/20 flex-shrink-0">
                            <x-heroicon-o-banknotes class="w-6 h-6 sm:w-8 sm:h-8 text-white" />
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-xl font-semibold tracking-tight text-white truncate">Iuran Pedagang</h1>
                            <p class="text-white/80 text-xs sm:text-sm font-medium mt-0.5 truncate">Bayar iuran mingguan Anda melalui Midtrans dengan aman dan cepat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-3 sm:p-4 md:p-5 lg:p-6">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Iuran Tetap</p>
                        <p class="mt-2 text-2xl font-bold text-[#b59356]">{{ $jumlahHutang }}</p>
                        <p class="text-sm text-gray-600 mt-1">Tagihan bulanan yang belum lunas</p>
                    </div>
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Total Tetap</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-1">Nominal iuran mingguan yang masih tertunda</p>
                    </div>
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Operasional Tercatat</p>
                        <p class="mt-2 text-2xl font-bold text-blue-700">{{ $operasionalTercatat->count() }}</p>
                        <p class="text-sm text-gray-600 mt-1">Riwayat penggunaan slot sementara</p>
                    </div>
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Total Operasional</p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">Rp {{ number_format($operasionalBelumBayar->sum('nominal') + $operasionalLunas->sum('nominal'), 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-1">Akumulasi iuran operasional terdata</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Tagihan Iuran</h2>
                                    <p class="text-sm text-gray-500 mt-1">Daftar iuran yang belum dibayar dan riwayat pembayaran Anda.</p>
                                </div>
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#b59356]/10 text-[#b59356] text-xs sm:text-sm font-semibold w-fit">
                                    <x-heroicon-o-receipt-percent class="h-4 w-4" />
                                    Pembayaran Midtrans
                                </span>
                            </div>
                        </div>

                        @forelse($iuranBelumBayar as $iuran)
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                                <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white px-4 sm:px-6 py-4 sm:py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <h3 class="font-bold text-base sm:text-lg md:text-xl">Iuran {{ $iuran->tanggal_sabtu?->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</h3>
                                        <p class="text-sm sm:text-base opacity-90 mt-1">Nominal yang harus dibayarkan</p>
                                    </div>
                                    <div class="text-left sm:text-right flex-shrink-0">
                                        <p class="text-sm sm:text-base opacity-90">Tagihan</p>
                                        <p class="font-bold text-xl sm:text-2xl md:text-3xl whitespace-nowrap">Rp {{ number_format($iuran->nominal, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <div class="p-5 sm:p-7 space-y-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 sm:p-4">
                                            <p class="text-xs text-gray-500">Status Pembayaran</p>
                                            <p class="font-semibold text-gray-900 mt-1">
                                                @if($iuran->isPaidViaMidtrans())
                                                    Lunas
                                                @elseif($iuran->isPendingPayment())
                                                    Menunggu Pembayaran
                                                @else
                                                    Belum Bayar
                                                @endif
                                            </p>
                                        </div>
                                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 sm:p-4">
                                            <p class="text-xs text-gray-500">Referensi</p>
                                            <p class="font-semibold text-gray-900 break-all text-sm mt-1">{{ $iuran->payment_reference ?? '-' }}</p>
                                        </div>
                                    </div>

                                    @if($iuran->keterangan)
                                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-3 text-sm text-amber-900">
                                            {{ $iuran->keterangan }}
                                        </div>
                                    @endif

                                    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-1">
                                        <div>
                                            <p class="text-sm font-medium text-gray-700">Pembayaran via Midtrans Snap</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Klik tombol di bawah untuk membuka popup pembayaran.</p>
                                        </div>
                                        <button type="button"
                                            onclick="payIuran({{ $iuran->iuran_id }})"
                                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#b59356] text-white font-semibold hover:bg-[#a88445] transition shadow-sm">
                                            <x-heroicon-o-banknotes class="w-5 h-5" />
                                            Bayar Sekarang
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-10 text-center text-gray-500">
                                <x-heroicon-o-check-badge class="w-12 h-12 mx-auto text-emerald-500 mb-3" />
                                <p class="font-semibold text-gray-700">Tidak ada iuran yang belum dibayar.</p>
                                <p class="text-sm text-gray-500 mt-1">Semua tagihan Anda sudah lunas.</p>
                            </div>
                        @endforelse

                        @if($iuranLunas->count() > 0)
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                                <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between gap-3">
                                    <h2 class="font-semibold text-gray-800">Riwayat Iuran Lunas</h2>
                                    <p class="text-xs text-gray-500">{{ $iuranLunas->count() }} data terbaru</p>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach($iuranLunas as $iuran)
                                        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $iuran->tanggal_sabtu?->locale('id')->isoFormat('D MMMM YYYY') }}</p>
                                                <p class="text-sm text-gray-500">Dibayar: {{ optional($iuran->tanggal_bayar)->format('d M Y H:i') ?? '-' }}</p>
                                            </div>
                                            <div class="text-left sm:text-right">
                                                <p class="font-bold text-emerald-600">Rp {{ number_format($iuran->nominal, 0, ',', '.') }}</p>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 mt-1">Lunas</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                            <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between gap-3">
                                <div>
                                    <h2 class="font-semibold text-gray-800">Iuran Operasional</h2>
                                    <p class="text-xs text-gray-500 mt-1">Catatan Rp 3.000 untuk penggunaan slot sementara, tercatat otomatis saat perpindahan terjadi.</p>
                                </div>
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Rp 3.000 / transaksi</span>
                            </div>

                            <div class="divide-y divide-gray-100">
                                @forelse($operasionalTercatat as $operasional)
                                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <h3 class="font-semibold text-gray-900">{{ $operasional->tanggal_operasional?->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</h3>
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $operasional->isPaidViaMidtrans() ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                    {{ $operasional->isPaidViaMidtrans() ? 'Lunas' : 'Belum Bayar' }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 truncate">
                                                {{ $operasional->rombong->nama_jualan ?? '-' }} · {{ $operasional->rombong->lapak->nama_lapak ?? '-' }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $operasional->keterangan ?? 'Iuran operasional anggota sementara' }}</p>
                                            <p class="text-xs text-gray-400 mt-1 break-all">Ref: {{ $operasional->payment_reference ?? '-' }}</p>
                                        </div>
                                        <div class="text-left sm:text-right flex-shrink-0 space-y-2">
                                            <p class="font-bold text-blue-700">Rp {{ number_format($operasional->nominal, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-500">Dicatat otomatis</p>
                                            @if($operasional->isPendingPayment() && isset($operasionalSnapTokens[$operasional->iuran_operasional_id]))
                                                <button type="button"
                                                    onclick="payOperasional({{ $operasional->iuran_operasional_id }})"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#b59356] text-white font-semibold hover:bg-[#a88445] transition shadow-sm">
                                                    <x-heroicon-o-banknotes class="w-5 h-5" />
                                                    Bayar Sekarang
                                                </button>
                                            @elseif($operasional->isPaidViaMidtrans())
                                                <span class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 font-semibold">
                                                    Lunas via Midtrans
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-6 text-center text-gray-500">
                                        Belum ada catatan iuran operasional.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 sticky top-20">
                            <div class="flex items-center gap-2 mb-4">
                                <x-heroicon-o-receipt-percent class="h-5 w-5 text-[#b59356]" />
                                <h3 class="text-lg sm:text-xl font-bold text-gray-800">Ringkasan Iuran</h3>
                            </div>

                            <div class="mb-4 rounded-2xl border border-[#b59356]/20 bg-gradient-to-r from-[#b59356]/10 to-[#CFB47D]/10 p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-white text-[#b59356] flex items-center justify-center shadow-sm flex-shrink-0">
                                        <x-heroicon-o-building-office-2 class="w-5 h-5" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs uppercase tracking-wide text-gray-500">Merchant Midtrans</p>
                                        <p class="font-bold text-gray-800 truncate">{{ $midtransMerchantName }}</p>
                                        <p class="text-xs text-gray-500 mt-1">Popup Midtrans akan muncul saat tombol bayar diklik.</p>
                                        <p class="text-xs text-gray-500 mt-1">Tagihan yang ditampilkan adalah iuran untuk Sabtu terdekat: <span class="font-semibold text-gray-700">{{ $nextSabtu->locale('id')->isoFormat('D MMMM YYYY') }}</span>.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center">
                                    <p class="text-xs text-gray-500">Belum Bayar</p>
                                    <p class="text-2xl font-bold text-red-600">{{ $jumlahHutang }}</p>
                                </div>
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center">
                                    <p class="text-xs text-gray-500">Total Tagihan</p>
                                    <p class="text-lg font-bold text-gray-900">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center">
                                    <p class="text-xs text-gray-500">Operasional</p>
                                    <p class="text-2xl font-bold text-blue-700">{{ $operasionalBelumBayar->count() }}</p>
                                </div>
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center">
                                    <p class="text-xs text-gray-500">Lunas Operasional</p>
                                    <p class="text-2xl font-bold text-emerald-600">{{ $operasionalLunas->count() }}</p>
                                </div>
                            </div>

                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-800 space-y-2">
                                <p>Iuran tetap dibayar via Midtrans sesuai jadwal Sabtu terdekat.</p>
                                <p>Iuran operasional sebesar Rp 3.000 untuk pedagang sementara yang berjualan di lapak lain. Pembayaran dapat dilakukan via QRIS atau tunai kepada pengurus di hari yang sama saat berjualan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
@if(!empty($snapTokens))
<script src="{{ $midtransIsProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
@endif
<script>
    const snapTokens = @json($snapTokens ?? []);
    const operasionalSnapTokens = @json($operasionalSnapTokens ?? []);

    function payIuran(iuranId) {
        const token = snapTokens[iuranId];

        if (!token || typeof window.snap === 'undefined') {
            alert('Token pembayaran belum tersedia. Silakan muat ulang halaman atau coba lagi.');
            return;
        }

        window.snap.pay(token, {
            onSuccess: function () {
                window.location.reload();
            },
            onPending: function () {
                window.location.reload();
            },
            onError: function () {
                alert('Pembayaran gagal diproses.');
            },
            onClose: function () {
                console.log('Popup pembayaran ditutup');
            }
        });
    }

    function payOperasional(iuranOperasionalId) {
        const token = operasionalSnapTokens[iuranOperasionalId];

        if (!token || typeof window.snap === 'undefined') {
            alert('Token pembayaran operasional belum tersedia. Silakan muat ulang halaman atau coba lagi.');
            return;
        }

        window.snap.pay(token, {
            onSuccess: function () {
                window.location.reload();
            },
            onPending: function () {
                window.location.reload();
            },
            onError: function () {
                alert('Pembayaran operasional gagal diproses.');
            },
            onClose: function () {
                console.log('Popup pembayaran operasional ditutup');
            }
        });
    }
</script>
@endsection
