@extends('master.masterAdmin')
@section('title', 'Pengaduan Admin')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-5 sm:px-6 py-5 text-white">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <p class="text-white/75 text-xs font-medium uppercase tracking-wide">Dashboard Admin</p>
                        <h1 class="text-2xl sm:text-3xl font-bold mt-1">Pengaduan Pedagang</h1>
                        <p class="text-white/85 text-sm mt-2 max-w-2xl">Kelola keluhan pedagang dari satu tempat, beri respon, dan ubah status tindak lanjut.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-left">
                        <div class="rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3">
                            <p class="text-[11px] text-white/75 uppercase tracking-wide">Pengaduan Baru</p>
                            <p class="text-sm font-semibold mt-1">{{ $counts['baru'] ?? 0 }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3">
                            <p class="text-[11px] text-white/75 uppercase tracking-wide">Selesai</p>
                            <p class="text-sm font-semibold mt-1">{{ $counts['selesai'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-6 space-y-6">
                <div class="grid gap-4 md:grid-cols-4">
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500">Baru</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $counts['baru'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500">Diproses</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $counts['diproses'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500">Menunggu Info</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $counts['menunggu_info'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500">Selesai</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $counts['selesai'] ?? 0 }}</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-4 sm:p-5">
                    <form method="GET" class="grid gap-3 md:grid-cols-4">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau nama pedagang" class="rounded-xl border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                        <select name="status" class="rounded-xl border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                            <option value="">Semua status</option>
                            <option value="baru" @selected($status === 'baru')>Baru</option>
                            <option value="diproses" @selected($status === 'diproses')>Diproses</option>
                            <option value="menunggu_info" @selected($status === 'menunggu_info')>Menunggu Info</option>
                            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                        </select>
                        <select name="kategori" class="rounded-xl border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                            <option value="">Semua kategori</option>
                            <option value="lapak" @selected($kategori === 'lapak')>Lapak</option>
                            <option value="kehadiran" @selected($kategori === 'kehadiran')>Kehadiran</option>
                            <option value="iuran" @selected($kategori === 'iuran')>Iuran</option>
                            <option value="produk" @selected($kategori === 'produk')>Produk</option>
                            <option value="akun" @selected($kategori === 'akun')>Akun</option>
                            <option value="lainnya" @selected($kategori === 'lainnya')>Lainnya</option>
                        </select>
                        <button class="rounded-xl bg-[#b59356] px-4 py-2.5 text-white font-semibold hover:bg-[#a88445] transition shadow-sm">Filter</button>
                    </form>
                </div>

                <div class="grid lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-4">
                        @forelse ($pengaduans as $pengaduan)
                            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="text-lg font-bold text-slate-900">{{ $pengaduan->judul }}</h2>
                                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $pengaduan->status_badge_color }}">{{ $pengaduan->status_label }}</span>
                                        </div>
                                        <p class="text-sm text-slate-500 mt-1">{{ $pengaduan->user->name ?? '-' }} · {{ $pengaduan->lapak->nama_lapak ?? '-' }} · {{ ucfirst($pengaduan->kategori) }}</p>
                                    </div>
                                    <a href="{{ route('admin.pengaduan.show', $pengaduan) }}" class="text-sm font-semibold text-[#b59356] hover:underline">Buka detail</a>
                                </div>

                                <p class="text-sm text-slate-700 mt-4 line-clamp-3">{{ $pengaduan->deskripsi }}</p>
                            </div>
                        @empty
                            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-10 text-center text-slate-500">
                                Belum ada pengaduan masuk.
                            </div>
                        @endforelse

                        <div>
                            {{ $pengaduans->links() }}
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                            <h3 class="font-bold text-slate-900">Pengaduan Terbaru</h3>
                            <div class="mt-4 space-y-3">
                                @foreach ($recentPengaduans as $item)
                                    <a href="{{ route('admin.pengaduan.show', $item) }}" class="block rounded-xl border border-slate-200 p-3 hover:bg-slate-50 transition">
                                        <p class="text-sm font-semibold text-slate-900">{{ $item->judul }}</p>
                                        <p class="text-xs text-slate-500 mt-1">{{ $item->user->name ?? '-' }} · {{ $item->created_at?->diffForHumans() }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5 text-sm text-amber-900">
                            Admin bisa mengubah status menjadi diproses, menunggu info, selesai, atau ditolak, lalu menulis respon agar pengguna mendapat tindak lanjut yang jelas.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection