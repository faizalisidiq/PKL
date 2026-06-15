@extends('master.masterAdmin')
@section('title', 'Detail Pengaduan')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-5 sm:px-6 py-5 text-white">
                <p class="text-white/75 text-xs font-medium uppercase tracking-wide">Detail Pengaduan</p>
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mt-1">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">{{ $pengaduan->judul }}</h1>
                        <p class="text-white/90 text-sm mt-2">{{ $pengaduan->user->name ?? '-' }} · {{ ucfirst($pengaduan->kategori) }} · {{ $pengaduan->created_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold border border-white/20">{{ $pengaduan->status_label }}</span>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                <div class="grid lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 rounded-2xl bg-slate-50 border border-slate-200 shadow-sm p-5 space-y-5">
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="rounded-xl bg-white border border-slate-200 p-4">
                                <p class="text-slate-500">Lapak</p>
                                <p class="font-semibold text-slate-900 mt-1">{{ $pengaduan->lapak->nama_lapak ?? '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200 p-4">
                                <p class="text-slate-500">Rombong</p>
                                <p class="font-semibold text-slate-900 mt-1">{{ $pengaduan->rombong->nama_jualan ?? '-' }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-slate-700 mb-2">Deskripsi</p>
                            <div class="rounded-xl bg-white border border-slate-200 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $pengaduan->deskripsi }}</div>
                        </div>

                        @if ($pengaduan->lampiran)
                            <div>
                                <p class="text-sm font-semibold text-slate-700 mb-2">Lampiran</p>
                                <img src="{{ asset('storage/' . $pengaduan->lampiran) }}" alt="Lampiran pengaduan" class="max-h-96 rounded-2xl border border-slate-200 object-cover">
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                            <h3 class="font-bold text-slate-900">Respon Admin</h3>

                            <form action="{{ route('admin.pengaduan.update', $pengaduan) }}" method="POST" class="mt-4 space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                                    <select name="status" class="w-full rounded-xl border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                                        <option value="baru" @selected($pengaduan->status === 'baru')>Baru</option>
                                        <option value="diproses" @selected($pengaduan->status === 'diproses')>Diproses</option>
                                        <option value="menunggu_info" @selected($pengaduan->status === 'menunggu_info')>Menunggu Info</option>
                                        <option value="selesai" @selected($pengaduan->status === 'selesai')>Selesai</option>
                                        <option value="ditolak" @selected($pengaduan->status === 'ditolak')>Ditolak</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tindak Lanjut</label>
                                    <textarea name="respon_admin" rows="6" class="w-full rounded-xl border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]" placeholder="Tulis respon, solusi, atau permintaan informasi tambahan...">{{ old('respon_admin', $pengaduan->respon_admin) }}</textarea>
                                </div>

                                <button type="submit" class="w-full rounded-xl bg-[#b59356] px-4 py-3 text-white font-semibold hover:bg-[#a88445] transition shadow-sm">
                                    Simpan Respon
                                </button>
                            </form>
                        </div>

                        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 text-sm">
                            <p class="font-semibold text-slate-900">Informasi Pengguna</p>
                            <div class="mt-3 space-y-2 text-slate-600">
                                <p>Nama: {{ $pengaduan->user->name ?? '-' }}</p>
                                <p>Telepon: {{ $pengaduan->user->no_telp ?? '-' }}</p>
                                <p>Email: {{ $pengaduan->user->email ?? '-' }}</p>
                                <p>Admin penangan: {{ $pengaduan->admin->name ?? '-' }}</p>
                                <p>Waktu respon: {{ $pengaduan->respon_at_format }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection