@extends('master.masterUser')
@section('title', 'Pengaduan')

@section('content')
    <div class="min-h-screen bg-slate-100 pb-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 space-y-6">
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali form:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl bg-white shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-5 sm:px-6 py-5 text-white">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <p class="text-white/75 text-xs font-medium uppercase tracking-wide">Menu Pedagang</p>
                            <h1 class="text-2xl sm:text-3xl font-bold mt-1">Pengaduan</h1>
                            <p class="text-white/85 text-sm mt-2 max-w-2xl">Sampaikan kendala lapak, iuran, kehadiran, atau masalah lain. Admin akan menindaklanjuti langsung dari dashboard.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-left">
                            <div class="rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3">
                                <p class="text-[11px] text-white/75 uppercase tracking-wide">Lapak Aktif</p>
                                <p class="text-sm font-semibold mt-1">{{ optional($rombongAktif?->lapak)->nama_lapak ?? 'Belum ada' }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3">
                                <p class="text-[11px] text-white/75 uppercase tracking-wide">Rombong</p>
                                <p class="text-sm font-semibold mt-1">{{ optional($rombongAktif)->nama_jualan ?? 'Belum ada' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6 space-y-6">
                    <div class="grid lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-1 space-y-4">
                            <div class="rounded-2xl bg-slate-50 border border-slate-200 shadow-sm p-5">
                                <h2 class="text-lg font-bold text-slate-900">Panduan Singkat</h2>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    <li class="flex gap-2"><span class="text-[#b59356]">•</span> Tulis kendala secara jelas dan singkat.</li>
                                    <li class="flex gap-2"><span class="text-[#b59356]">•</span> Tambahkan foto jika masalah perlu bukti visual.</li>
                                    <li class="flex gap-2"><span class="text-[#b59356]">•</span> Pantau status pengaduan di bagian riwayat.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-sm p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-3 mb-5">
                                <div>
                                    <h2 class="text-xl font-bold text-slate-900">Form Pengaduan</h2>
                                    <p class="text-sm text-slate-500 mt-1">Isi data di bawah untuk mengirim laporan ke admin.</p>
                                </div>
                                <div class="hidden sm:flex items-center gap-2 rounded-full bg-[#b59356]/10 px-3 py-1.5 text-[#b59356] text-xs font-semibold">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                    Pengaduan Aktif
                                </div>
                            </div>

                            <form action="{{ route('user.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                                    <select name="kategori" class="w-full rounded-xl border border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                                        <option value="">Pilih kategori</option>
                                        <option value="lapak" @selected(old('kategori') === 'lapak')>Lapak</option>
                                        <option value="kehadiran" @selected(old('kategori') === 'kehadiran')>Kehadiran</option>
                                        <option value="iuran" @selected(old('kategori') === 'iuran')>Iuran</option>
                                        <option value="produk" @selected(old('kategori') === 'produk')>Produk</option>
                                        <option value="akun" @selected(old('kategori') === 'akun')>Akun</option>
                                        <option value="lainnya" @selected(old('kategori') === 'lainnya')>Lainnya</option>
                                    </select>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Lapak Terkait</label>
                                        <select name="lapak_id" class="w-full rounded-xl border border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                                            <option value="">Gunakan lapak aktif</option>
                                            @if ($rombongAktif && $rombongAktif->lapak)
                                                <option value="{{ $rombongAktif->lapak->lapak_id }}" @selected(old('lapak_id', optional($rombongAktif->lapak)->lapak_id) == optional($rombongAktif->lapak)->lapak_id)>
                                                    {{ $rombongAktif->lapak->nama_lapak }}
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Rombong Terkait</label>
                                        <select name="rombong_id" class="w-full rounded-xl border border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                                            <option value="">Gunakan rombong aktif</option>
                                            @if ($rombongAktif)
                                                <option value="{{ $rombongAktif->rombong_id }}" @selected(old('rombong_id', $rombongAktif->rombong_id) == $rombongAktif->rombong_id)>
                                                    {{ $rombongAktif->nama_jualan }}
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Pengaduan</label>
                                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Listrik lapak mati sejak pagi"
                                        class="w-full rounded-xl border border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Kendala</label>
                                    <textarea name="deskripsi" rows="6" placeholder="Jelaskan kendala secara rinci, kapan mulai terjadi, dan apa dampaknya..."
                                        class="w-full rounded-xl border border-slate-300 focus:border-[#b59356] focus:ring-[#b59356]">{{ old('deskripsi') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Lampiran Foto</label>
                                    <input type="file" name="lampiran" accept="image/*" class="block w-full text-sm text-slate-600 border border-slate-300 rounded-xl file:mr-4 file:rounded-xl file:border-0 file:bg-[#b59356] file:px-4 file:py-2 file:text-white hover:file:bg-[#a88445]">
                                    <p class="mt-2 text-xs text-slate-500">Opsional, maks 3MB.</p>
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#b59356] px-5 py-3 text-white font-semibold hover:bg-[#a88445] transition shadow-sm">
                                        Kirim Pengaduan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Riwayat Pengaduan</h2>
                                <p class="text-sm text-slate-500">Pantau status semua laporan yang pernah Anda kirim.</p>
                            </div>
                            <span class="text-xs font-semibold text-slate-500">{{ $pengaduans->count() }} laporan</span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($pengaduans as $pengaduan)
                                <a href="{{ route('user.pengaduan.show', $pengaduan) }}" class="block px-5 py-4 hover:bg-slate-50 transition">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h3 class="font-semibold text-slate-900">{{ $pengaduan->judul }}</h3>
                                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $pengaduan->status_badge_color }}">{{ $pengaduan->status_label }}</span>
                                            </div>
                                            <p class="text-sm text-slate-500 mt-1">{{ ucfirst($pengaduan->kategori) }} · {{ $pengaduan->lapak->nama_lapak ?? 'Tanpa lapak' }}</p>
                                        </div>
                                        <div class="text-sm text-slate-500">{{ $pengaduan->created_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-5 py-10 text-center text-slate-500 text-sm">
                                    Belum ada pengaduan yang dikirim.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection