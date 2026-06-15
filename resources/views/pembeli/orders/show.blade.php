@extends('master.masterPembeli')

@section('title', 'Detail Pesanan - PKL Subuh Berkah')

@section('content')
	@php
		$statusBadge = [
			'pending' => 'bg-yellow-100 text-yellow-700',
			'dikonfirmasi' => 'bg-blue-100 text-blue-700',
			'siap' => 'bg-emerald-100 text-emerald-700',
			'selesai' => 'bg-gray-100 text-gray-700',
			'dibatalkan' => 'bg-red-100 text-red-700',
			'canceled' => 'bg-red-100 text-red-700',
		][$order->status ?? 'pending'] ?? 'bg-slate-100 text-slate-700';

		$paymentBadge = [
			'pending' => 'bg-yellow-100 text-yellow-700',
			'paid' => 'bg-emerald-100 text-emerald-700',
			'settlement' => 'bg-emerald-100 text-emerald-700',
			'capture' => 'bg-emerald-100 text-emerald-700',
			'challenge' => 'bg-orange-100 text-orange-700',
			'deny' => 'bg-red-100 text-red-700',
			'cancel' => 'bg-red-100 text-red-700',
			'expire' => 'bg-red-100 text-red-700',
		][$order->payment_status ?? 'pending'] ?? 'bg-slate-100 text-slate-700';

		$orderStatus = $order->status ?? 'pending';
		$paymentStatus = $order->payment_status ?? 'pending';
	@endphp

	<div class="min-h-screen bg-slate-100 pb-16">
		<div class="max-w-6xl mx-auto px-4 pt-5 sm:pt-6 pb-6">
			<div class="bg-white rounded-2xl shadow-sm border border-slate-200 px-4 sm:px-6 py-4 sm:py-5 mb-5">
				<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
					<div class="flex items-start gap-3">
						<a href="{{ route('pembeli.orders.index') }}" class="mt-0.5 text-[#b59356] hover:text-[#a88445] transition flex-shrink-0">
							<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
							</svg>
						</a>
						<div class="min-w-0">
							<p class="text-xs uppercase tracking-wide text-gray-500">Riwayat Pesanan</p>
							<h1 class="text-xl sm:text-2xl font-bold text-slate-900 truncate">Detail Pesanan</h1>
							<p class="text-sm text-gray-500 mt-1 break-all">{{ $order->order_number }}</p>
						</div>
					</div>
					<div class="text-left sm:text-right text-xs sm:text-sm text-gray-500">
						<div>{{ $order->tanggal_order?->format('d M Y') ?? '-' }}</div>
						<div class="break-all">{{ $order->payment_reference ?? '-' }}</div>
					</div>
				</div>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
				<div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
					<div class="flex flex-wrap items-center gap-2 mb-4">
						<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">
							{{ $order->status_label ?? ucfirst(str_replace('_', ' ', $orderStatus)) }}
						</span>
						<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $paymentBadge }}">
							{{ $order->payment_status_label ?? ucfirst($paymentStatus) }}
						</span>
						@if (!empty($order->waktu_ambil))
							<span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
								Ambil: {{ \Carbon\Carbon::parse($order->waktu_ambil)->format('H:i') }}
							</span>
						@endif
					</div>

					<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
						<div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
							<p class="text-xs text-slate-500">Pedagang</p>
							<p class="mt-1 font-semibold text-slate-900">{{ $order->pedagang?->name ?? $order->pedagang?->nama ?? '-' }}</p>
						</div>
						<div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
							<p class="text-xs text-slate-500">Lapak</p>
							<p class="mt-1 font-semibold text-slate-900">{{ $order->lapak?->nama_lapak ?? '-' }}</p>
						</div>
						<div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
							<p class="text-xs text-slate-500">Tanggal Order</p>
							<p class="mt-1 font-semibold text-slate-900">{{ $order->tanggal_order?->format('d M Y') ?? '-' }}</p>
						</div>
						<div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
							<p class="text-xs text-slate-500">Referensi Pembayaran</p>
							<p class="mt-1 font-semibold text-slate-900 break-all">{{ $order->payment_reference ?? '-' }}</p>
						</div>
					</div>

					@if (!empty($order->catatan_pembeli))
						<div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
							<p class="text-xs font-semibold text-amber-700 mb-1">Catatan Pembeli</p>
							<p class="text-sm text-amber-800">{{ $order->catatan_pembeli }}</p>
						</div>
					@endif

					@if (!empty($order->alasan_batal))
						<div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
							<p class="text-xs font-semibold text-red-700 mb-1">Alasan Batal</p>
							<p class="text-sm text-red-800">{{ $order->alasan_batal }}</p>
						</div>
					@endif
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
					<p class="text-sm text-slate-500">Total Pesanan</p>
					<p class="mt-1 text-3xl font-bold text-[#b59356]">{{ $order->total_harga_format }}</p>

					<div class="mt-5 space-y-2">
						@if ($orderStatus === 'pending')
							<form action="{{ route('pembeli.orders.cancel', $order->order_id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
								@csrf
								@method('PATCH')
								<button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 transition font-semibold">
									Batalkan Pesanan
								</button>
							</form>
						@endif

						<a href="{{ route('pembeli.orders.index') }}" class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition font-semibold">
							Kembali ke Riwayat
						</a>
					</div>
				</div>
			</div>

			<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
				<div class="px-5 py-4 border-b border-slate-100 bg-slate-50/80">
					<h2 class="font-semibold text-slate-800">Item Pesanan</h2>
				</div>

				<div class="overflow-x-auto">
					<table class="min-w-full text-sm">
						<thead class="bg-slate-100 text-slate-700">
							<tr>
								<th class="px-5 py-3 text-left">Produk</th>
								<th class="px-5 py-3 text-right">Harga</th>
								<th class="px-5 py-3 text-center">Jumlah</th>
								<th class="px-5 py-3 text-right">Subtotal</th>
								<th class="px-5 py-3 text-left">Catatan</th>
							</tr>
						</thead>
						<tbody class="divide-y divide-slate-100">
							@forelse(($order->orderItems ?? collect()) as $item)
								<tr>
									<td class="px-5 py-3 font-medium text-slate-900">
										{{ $item->nama_produk ?? ($item->produk->nama_produk ?? '-') }}
									</td>
									<td class="px-5 py-3 text-right">Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
									<td class="px-5 py-3 text-center font-semibold">{{ $item->jumlah ?? 0 }}</td>
									<td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
									<td class="px-5 py-3 text-slate-600">{{ $item->catatan ?: '-' }}</td>
								</tr>
							@empty
								<tr>
									<td colspan="5" class="px-5 py-10 text-center text-slate-500">Item pesanan tidak ditemukan.</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection
