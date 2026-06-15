@extends('master.masterAdmin')

@section('title', 'Laporan Admin')

@section('content')
    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Laporan Admin</h1>
                    <p class="text-sm text-gray-500">Rekap keuangan, pesanan, kehadiran, dan iuran dalam satu halaman</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="lg:hidden bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                    ← Kembali
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                    <div>
                        <label class="text-xs text-gray-500">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDateInput }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ $endDateInput }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                    </div>
                    <div class="md:col-span-3 flex gap-2">
                        <button type="submit" class="bg-[#b59356] text-white px-4 py-2 rounded-lg hover:bg-[#a38346] transition">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('admin.laporan.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                            Reset
                        </a>
                        <a href="{{ route('admin.laporan.export', ['start_date' => $startDateInput, 'end_date' => $endDateInput]) }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Unduh CSV
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500">Saldo Bersih</p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-amber-500">
                    <p class="text-sm text-gray-500">Total Omzet Pesanan</p>
                    <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-gray-500">Total Pesanan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalOrders, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-gray-500">Total Kehadiran</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalKehadiran, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-gray-500">Iuran Lunas</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($iuranLunas, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-gray-500">Iuran Belum Bayar</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($iuranBelumBayar, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50">
                        <h2 class="font-semibold text-gray-800">Status Pesanan</h2>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-yellow-50 p-3">
                            <p class="text-gray-500">Pending</p>
                            <p class="text-xl font-bold text-yellow-700">{{ $ordersByStatus['pending'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-lg bg-blue-50 p-3">
                            <p class="text-gray-500">Dikonfirmasi</p>
                            <p class="text-xl font-bold text-blue-700">{{ $ordersByStatus['dikonfirmasi'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-lg bg-green-50 p-3">
                            <p class="text-gray-500">Siap</p>
                            <p class="text-xl font-bold text-green-700">{{ $ordersByStatus['siap'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-gray-500">Selesai</p>
                            <p class="text-xl font-bold text-gray-700">{{ $ordersByStatus['selesai'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-lg bg-red-50 p-3 col-span-2">
                            <p class="text-gray-500">Dibatalkan</p>
                            <p class="text-xl font-bold text-red-700">{{ ($ordersByStatus['dibatalkan'] ?? 0) + ($ordersByStatus['canceled'] ?? 0) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50">
                        <h2 class="font-semibold text-gray-800">Status Kehadiran</h2>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-green-50 p-3">
                            <p class="text-gray-500">Masuk</p>
                            <p class="text-xl font-bold text-green-700">{{ $kehadiranByStatus['masuk'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-gray-500">Libur</p>
                            <p class="text-xl font-bold text-gray-700">{{ $kehadiranByStatus['libur'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50">
                        <h2 class="font-semibold text-gray-800">Iuran</h2>
                    </div>
                    <div class="p-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Terkumpul</span>
                            <span class="font-semibold text-green-700">Rp {{ number_format($iuranTerkumpul, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Estimasi Tagihan</span>
                            <span class="font-semibold text-amber-700">Rp {{ number_format($iuranTagihan, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50">
                        <h2 class="font-semibold text-gray-800">Top Pedagang</h2>
                    </div>
                    <div class="p-4 space-y-3 text-sm">
                        @forelse ($topPedagang as $pedagang)
                            <div class="flex items-center justify-between gap-3 border-b last:border-b-0 pb-2 last:pb-0">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $pedagang->nama }}</p>
                                    <p class="text-xs text-gray-500">Rp {{ number_format($pedagang->total_harga, 0, ',', '.') }}</p>
                                </div>
                                <span class="font-bold text-[#b59356]">{{ number_format($pedagang->total_orders, 0, ',', '.') }} pesanan</span>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada data pedagang pada periode ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-800">Pesanan Terbaru</h2>
                        <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#b59356] hover:underline">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left">Order</th>
                                    <th class="px-4 py-3 text-left">Pembeli</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($orderTerbaru as $order)
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $order->order_number }}</td>
                                        <td class="px-4 py-3">{{ $order->pembeli_nama }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-700">{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada data pesanan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-800">Keuangan Terbaru</h2>
                        <a href="{{ route('admin.keuangan.index') }}" class="text-xs text-[#b59356] hover:underline">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">Jenis</th>
                                    <th class="px-4 py-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($keuanganTerbaru as $item)
                                    <tr>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">{{ ucfirst($item->jenis) }}</td>
                                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Belum ada data keuangan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-800">Kehadiran Terbaru</h2>
                        <a href="{{ route('admin.dashboard') }}" class="text-xs text-[#b59356] hover:underline">Dashboard</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">User</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($kehadiranTerbaru as $item)
                                    <tr>
                                        <td class="px-4 py-3">{{ optional($item->tanggal)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">{{ $item->user->name ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ ucfirst($item->status) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Belum ada data kehadiran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="px-4 py-3 border-b bg-gray-50 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-800">Iuran Terbaru</h2>
                        <a href="{{ route('admin.iuran.index') }}" class="text-xs text-[#b59356] hover:underline">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left">Tanggal Sabtu</th>
                                    <th class="px-4 py-3 text-left">User</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($iuranTerbaru as $item)
                                    <tr>
                                        <td class="px-4 py-3">{{ optional($item->tanggal_sabtu)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">{{ $item->user->name ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada data iuran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection