@extends('master.masterUser')
@section('title', 'Detail Pengaduan')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 pb-24">
        <div class="rounded-2xl bg-white shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-5 sm:px-6 py-5 text-white">
                <p class="text-white/75 text-xs font-medium uppercase tracking-wide">Riwayat Pengaduan</p>
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mt-1">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">{{ $pengaduan->judul }}</h1>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-white/90">
                            <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-1 font-semibold border border-white/20">{{ $pengaduan->status_label }}</span>
                            <span>{{ ucfirst($pengaduan->kategori) }}</span>
                            <span>{{ $pengaduan->created_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-slate-500">Lapak</p>
                        <p class="font-semibold text-slate-900 mt-1">{{ $pengaduan->lapak->nama_lapak ?? '-' }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-slate-500">Rombong</p>
                        <p class="font-semibold text-slate-900 mt-1">{{ $pengaduan->rombong->nama_jualan ?? '-' }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-700 mb-2">Deskripsi</p>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $pengaduan->deskripsi }}</div>
                </div>

                @if ($pengaduan->lampiran)
                    <div>
                        <p class="text-sm font-semibold text-slate-700 mb-2">Lampiran</p>
                        <img src="{{ asset('storage/' . $pengaduan->lampiran) }}" alt="Lampiran pengaduan" class="max-h-80 rounded-2xl border border-slate-200 object-cover">
                    </div>
                @endif

                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-900">Tindak lanjut admin</p>
                    <p class="mt-2 text-sm text-amber-800 whitespace-pre-line">{{ $pengaduan->respon_admin ?? 'Belum ada tindak lanjut dari admin.' }}</p>
                    <p class="mt-3 text-xs text-amber-700">Diperbarui: {{ $pengaduan->respon_at_format }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection