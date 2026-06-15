<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;


class UserController extends Controller
{
    // Tampilkan semua user
    public function index(Request $request)
    {
        $name = $request->input('name');
        $nama_jualan = $request->input('nama_jualan');
        $jenisUser = $request->input('jenis_user');

        $allUsers = User::with('rombong')
            ->where('role', 'user')
            ->when($name, function ($query, $name) {
                $query->where('name', 'like', "%{$name}%");
            })
            ->when($nama_jualan, function ($query, $nama_jualan) {
                $query->whereHas('rombong', function ($q) use ($nama_jualan) {
                    $q->where('nama_jualan', 'like', "%{$nama_jualan}%");
                });
            })
            ->when($jenisUser === 'pedagang', function ($query) {
                $query->whereHas('rombong');
            })
            ->when($jenisUser === 'pembeli', function ($query) {
                $query->whereDoesntHave('rombong');
            })
            ->orderBy('user_id', 'desc')
            ->get();

        return view('admin.user.index', compact('allUsers', 'name', 'nama_jualan', 'jenisUser'));
    }

    // Form tambah user
    public function create()
    {
        return view('admin.user.create');
    }

    // Simpan user baru
    public function store(Request $request)
    {
        // Debug log
        \Log::info('=== ADMIN CREATE USER START ===', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'ip' => $request->ip()
        ]);

        try {
            $validated = $request->validate([
                'name'          => 'required|string|max:255|min:2',
                'alamat'        => 'required|string|max:500|min:5',
                'email'         => [
                    'nullable',
                    'string',
                    'email',
                    'max:50',
                    \Illuminate\Validation\Rule::unique('users', 'email')->whereNotNull('email')
                ],
                'no_telp'       => [
                    'required',
                    'string',
                    'regex:/^62[0-9]{9,13}$/',
                    'unique:users,no_telp'
                ],
                'nama_jualan'   => 'required|string|max:255|min:3',
                'password'      => 'required|string|min:6|confirmed',
                'foto_rombong'  => 'required|image|mimes:jpeg,jpg,png|max:2048',
                'foto_ktp'      => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'lapak_asli_id' => 'required|exists:lapaks,lapak_id',
                'status'        => 'required|in:pending,approve,rejected',
            ], [
                'name.required'         => 'Nama wajib diisi.',
                'name.min'              => 'Nama minimal 2 karakter.',
                'alamat.required'       => 'Alamat wajib diisi.',
                'alamat.min'            => 'Alamat minimal 5 karakter.',
                'email.email'           => 'Format email tidak valid.',
                'email.unique'          => 'Email sudah terdaftar.',
                'no_telp.required'      => 'Nomor telepon wajib diisi.',
                'no_telp.regex'         => 'Format nomor telepon harus dimulai dengan 62 dan diikuti 9-13 digit angka. Contoh: 6281234567890',
                'no_telp.unique'        => 'Nomor telepon sudah terdaftar.',
                'nama_jualan.required'  => 'Nama usaha/jualan wajib diisi.',
                'nama_jualan.min'       => 'Nama jualan minimal 3 karakter.',
                'password.required'     => 'Password wajib diisi.',
                'password.min'          => 'Password minimal 6 karakter.',
                'password.confirmed'    => 'Konfirmasi password tidak cocok.',
                'foto_rombong.required' => 'Foto rombong wajib diupload.',
                'foto_rombong.image'    => 'File harus berupa gambar.',
                'foto_rombong.mimes'    => 'Format foto rombong harus JPEG, JPG, atau PNG.',
                'foto_rombong.max'      => 'Ukuran foto rombong maksimal 2MB.',
                'foto_ktp.image'        => 'File KTP harus berupa gambar.',
                'foto_ktp.mimes'        => 'Format foto KTP harus JPEG, JPG, atau PNG.',
                'foto_ktp.max'          => 'Ukuran foto KTP maksimal 2MB.',
                'lapak_asli_id.required'=> 'Lapak harus dipilih.',
                'lapak_asli_id.exists'  => 'Lapak yang dipilih tidak valid.',
                'status.required'       => 'Status harus dipilih.',
                'status.in'             => 'Status harus salah satu dari: pending, approve, rejected.',
            ]);

            // Validasi nomor telepon WhatsApp lebih detail
            if (!preg_match('/^628[0-9]{8,12}$/', $validated['no_telp'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'no_telp' => 'Format nomor WhatsApp tidak valid. Harus dimulai dengan 628 dan diikuti 8-12 digit angka.'
                ]);
            }

            // Validasi kapasitas lapak yang dipilih
            $lapak = \App\Models\Lapak::withCount([
                'rombongs' => function ($query) {
                    $query->whereHas('user', function ($q) {
                        $q->whereIn('status', ['approve', 'disetujui']);
                    });
                }
            ])->findOrFail($validated['lapak_asli_id']);

            $maxKuota = 3;
            $sisaKuota = $maxKuota - $lapak->rombongs_count;

            if ($validated['status'] === 'approve' && $sisaKuota <= 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'lapak_asli_id' => 'Lapak yang dipilih sudah penuh. Silakan pilih lapak lain atau ubah status menjadi pending.'
                ]);
            }

            DB::beginTransaction();

            try {
                // Handle upload foto KTP
                $fotoKTPPath = null;
                if ($request->hasFile('foto_ktp')) {
                    $fileKTP = $request->file('foto_ktp');
                    $fileNameKTP = time() . '_ktp_' . uniqid() . '.' . $fileKTP->getClientOriginalExtension();
                    $fotoKTPPath = $fileKTP->storeAs('foto_ktp', $fileNameKTP, 'public');
                    
                    \Log::info('Foto KTP uploaded by admin:', ['path' => $fotoKTPPath]);
                }

                // Handle upload foto Rombong
                $fotoRombongPath = null;
                if ($request->hasFile('foto_rombong')) {
                    $file = $request->file('foto_rombong');
                    $fileName = time() . '_rombong_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $fotoRombongPath = $file->storeAs('foto_rombong', $fileName, 'public');
                    
                    \Log::info('Foto rombong uploaded by admin:', ['path' => $fotoRombongPath]);
                }

                // Prepare email value
                $emailValue = null;
                if (!empty($validated['email'])) {
                    $emailValue = strtolower(trim($validated['email']));
                }

                // Buat user dengan role 'user' (security: admin tidak bisa membuat admin lain)
                $user = User::create([
                    'name'     => trim($validated['name']),
                    'email'    => $emailValue,
                    'password' => Hash::make($validated['password']),
                    'alamat'   => trim($validated['alamat']),
                    'no_telp'  => $validated['no_telp'],
                    'foto_ktp' => $fotoKTPPath,
                    'role'     => 'user', // Force role to user for security
                    'status'   => $validated['status'], // Admin bisa set status langsung
                ]);

                \Log::info('User created by admin:', [
                    'user_id' => $user->user_id,
                    'name' => $user->name,
                    'status' => $validated['status'],
                    'created_by_admin' => auth()->id()
                ]);

                // PERBEDAAN: Admin langsung assign lapak berdasarkan status
                if ($validated['status'] === 'approve') {
                    // Status APPROVE: Langsung assign lapak tetap
                    $rombong = \App\Models\Rombong::create([
                        'user_id'       => $user->user_id,
                        'lapak_id'      => $validated['lapak_asli_id'], // Langsung assign lapak
                        'lapak_asli_id' => $validated['lapak_asli_id'], // Lapak asli = lapak aktif
                        'foto_rombong'  => $fotoRombongPath,
                        'nama_jualan'   => trim($validated['nama_jualan']),
                        'jenis'         => 'tetap', // Langsung tetap
                        'berlaku_hingga'=> null, // Tidak ada batas waktu
                    ]);

                    \Log::info('Rombong created with PERMANENT lapak (admin approved):', [
                        'rombong_id' => $rombong->rombong_id,
                        'lapak_id' => $validated['lapak_asli_id'],
                        'lapak_name' => $lapak->nama_lapak
                    ]);

                    // Tidak perlu waiting list karena sudah langsung approved

                } elseif ($validated['status'] === 'pending') {
                    // Status PENDING: Belum assign lapak, masuk waiting list
                    $rombong = \App\Models\Rombong::create([
                        'user_id'       => $user->user_id,
                        'lapak_id'      => null, // Belum dapat lapak
                        'lapak_asli_id' => null,
                        'foto_rombong'  => $fotoRombongPath,
                        'nama_jualan'   => trim($validated['nama_jualan']),
                        'jenis'         => 'sementara', // Masih sementara
                    ]);

                    \Log::info('Rombong created without lapak (pending status):', [
                        'rombong_id' => $rombong->rombong_id
                    ]);

                    // Masukkan ke waiting list
                    \App\Models\WaitingList::create([
                        'user_id'           => $user->user_id,
                        'lapak_id'          => $validated['lapak_asli_id'],
                        'tanggal pengajuan' => now()->toDateString(),
                        'status'            => 'pending',
                    ]);

                    \Log::info('Added to waiting list by admin:', [
                        'user_id' => $user->user_id,
                        'lapak_id' => $validated['lapak_asli_id'],
                        'lapak_name' => $lapak->nama_lapak
                    ]);

                } else {
                    // Status REJECTED: Tidak assign lapak, tidak masuk waiting list
                    $rombong = \App\Models\Rombong::create([
                        'user_id'       => $user->user_id,
                        'lapak_id'      => null,
                        'lapak_asli_id' => null,
                        'foto_rombong'  => $fotoRombongPath,
                        'nama_jualan'   => trim($validated['nama_jualan']),
                        'jenis'         => 'sementara',
                    ]);

                    \Log::info('Rombong created (rejected status):', [
                        'rombong_id' => $rombong->rombong_id
                    ]);

                    // Tidak perlu waiting list untuk yang rejected
                }

                DB::commit();
                $this->clearDashboardCache();

                $statusMessage = [
                    'approve' => 'approved dan langsung mendapat lapak tetap',
                    'pending' => 'pending dan masuk waiting list',
                    'rejected' => 'rejected'
                ];

                \Log::info('User successfully created by admin', [
                    'user_id' => $user->user_id,
                    'status' => $validated['status'],
                    'has_lapak' => $validated['status'] === 'approve'
                ]);

                return redirect()->route('admin.user.index')
                    ->with('success', "User '{$user->name}' berhasil ditambahkan dengan status {$statusMessage[$validated['status']]}.");

            } catch (\Exception $dbError) {
                DB::rollback();
                
                // Hapus foto KTP jika ada error
                if ($fotoKTPPath && \Storage::disk('public')->exists($fotoKTPPath)) {
                    \Storage::disk('public')->delete($fotoKTPPath);
                    \Log::info('Foto KTP deleted due to error');
                }
                
                // Hapus foto rombong jika ada error
                if ($fotoRombongPath && \Storage::disk('public')->exists($fotoRombongPath)) {
                    \Storage::disk('public')->delete($fotoRombongPath);
                    \Log::info('Foto rombong deleted due to error');
                }
                
                \Log::error('Database error during user creation by admin', [
                    'error' => $dbError->getMessage(),
                    'validated_data' => $validated,
                    'trace' => $dbError->getTraceAsString()
                ]);
                
                throw $dbError;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::info('Validation failed during user creation by admin', [
                'errors' => $e->errors(),
                'request_data' => $request->except(['password', 'password_confirmation'])
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('General error during user creation by admin', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['password', 'password_confirmation'])
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // Form edit user
    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    // Update user
    // Update user
public function update(Request $request, User $user)
{
    // Cek apakah ini update kehadiran
    if ($request->has('update_type') && $request->update_type == 'kehadiran') {
        return $this->updateKehadiran($request, $user);
    }

    // Jika hanya update status dari dropdown (form tabel)
    if ($request->has('status') && count($request->all()) <= 3) { // status + _token + _method
        $request->validate([
            'status' => 'required|in:pending,approve,rejected,tetap,sementara',
        ]);
        
        DB::beginTransaction();
        try {
            $oldStatus = $user->status;
            $newStatus = $request->status;
            
            // ✅ JIKA STATUS BERUBAH DARI PENDING/REJECTED → APPROVE
            if ($newStatus === 'approve' && $oldStatus !== 'approve') {
                // Cek apakah user ada di waiting list
                $waitingList = \App\Models\WaitingList::where('user_id', $user->user_id)
                    ->where('status', 'pending')
                    ->first();
                
                if ($waitingList) {
                    // ✅ User ada di waiting list - Ambil lapak dari waiting list
                    $lapakId = $waitingList->lapak_id;
                    $lapak = \App\Models\Lapak::find($lapakId);
                    
                    // Validasi kapasitas lapak
                    $currentCount = \App\Models\Rombong::where('lapak_id', $lapakId)
                        ->whereHas('user', function($q) {
                            $q->where('status', 'approve');
                        })
                        ->count();
                    
                    if ($currentCount >= 3) {
                        DB::rollback();
                        return redirect()->back()
                            ->withErrors(['status' => "Lapak {$lapak->nama_lapak} sudah penuh! Maksimal 3 user."]);
                    }
                    
                    // Assign lapak ke rombong
                    $rombong = $user->rombong;
                    if ($rombong) {
                        $rombong->lapak_id = $lapakId;
                        $rombong->lapak_asli_id = $lapakId;
                        $rombong->jenis = 'tetap';
                        $rombong->berlaku_hingga = null;
                        $rombong->save();
                    }
                    
                    // Update user status
                    $user->status = 'approve';
                    $user->save();
                    
                    // Hapus dari waiting list
                    $waitingList->delete();
                    
                    // Kirim notifikasi WA
                    try {
                        if ($user->no_telp) {
                            $pesan = "🎉 *Selamat!*\n\n";
                            $pesan .= "Halo {$user->name},\n\n";
                            $pesan .= "Akun Anda telah *DISETUJUI* oleh admin!\n\n";
                            $pesan .= "📍 *Lapak:* {$lapak->nama_lapak}\n";
                            $pesan .= "🏪 *Nama Usaha:* {$rombong->nama_jualan}\n\n";
                            $pesan .= "Anda sekarang sudah bisa login dan melakukan konfirmasi kehadiran.\n\n";
                            $pesan .= "Silakan login menggunakan:\n";
                            $pesan .= "📧 Email: {$user->email}\n";
                            $pesan .= "📱 No. WhatsApp: {$user->no_telp}\n";
                            $pesan .= "🔐 Password: (yang Anda daftarkan)\n\n";
                            $pesan .= "Terima kasih! 🙏";
                            
                            \App\Services\NotifikasiKehadiran::kirimWAMessage($user->no_telp, $pesan);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Error sending approval notification: ' . $e->getMessage());
                    }
                    
                    DB::commit();
                    
                    \Log::info('User approved from waiting list:', [
                        'user_id' => $user->user_id,
                        'user_name' => $user->name,
                        'lapak_id' => $lapakId,
                        'lapak_name' => $lapak->nama_lapak,
                        'approved_by' => auth()->id()
                    ]);
                    
                    return redirect()->back()->with('success', "User {$user->name} berhasil di-approve dan ditempatkan di {$lapak->nama_lapak}!");
                    
                } else {
                    // ❌ User TIDAK ada di waiting list - Tidak bisa approve dari dropdown
                    DB::rollback();
                    return redirect()->back()
                        ->withErrors(['status' => 'User belum memilih lapak! Gunakan tombol Edit untuk memilih lapak terlebih dahulu.']);
                }
            }
            
            // Update status biasa (pending/rejected)
            $user->status = $newStatus;
            $user->save();
            
            DB::commit();
            return redirect()->back()->with('success', 'Status user berhasil diperbarui!');
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error updating user status: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui status.']);
        }
    }

    // Jika update full data user (dari form edit)
    $request->validate([
        'name'        => 'required|string|max:255',
        'alamat'      => 'required|string|max:500',
        'email'       => 'nullable|email|unique:users,email,' . $user->user_id . ',user_id',
        'no_telp'     => 'required|string|regex:/^62[0-9]{9,13}$/|max:15',
        'nama_jualan' => 'required|string|max:255',
        'foto_rombong'=> 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'      => 'required|in:pending,approve,rejected,tetap,sementara',
    ], [
        'no_telp.regex' => 'Nomor telepon harus dimulai dengan 62 dan diikuti 9-13 digit angka.',
        'status.in' => 'Status harus salah satu dari: pending, approved, rejected, tetap, sementara.',
    ]);

    try {
        // Update user data
        $userData = $request->only(['name','alamat','email','no_telp','status']);
        $user->update($userData);

        // Update atau create rombong data
        $rombong = $user->rombong ?: new \App\Models\rombong();
        $rombong->user_id = $user->user_id;
        $rombong->nama_jualan = $request->nama_jualan;

        if ($request->hasFile('foto_rombong')) {
            // Hapus foto lama jika ada
            if ($rombong->foto_rombong && file_exists(public_path($rombong->foto_rombong))) {
                unlink(public_path($rombong->foto_rombong));
            }

            // Simpan foto baru langsung ke public/foto_rombong
            $file = $request->file('foto_rombong');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_rombong'), $filename);

            // Simpan path relatif di DB
            $rombong->foto_rombong = 'foto_rombong/' . $filename;
        }

        $rombong->save();

        $this->clearDashboardCache();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diperbarui dengan aman.');

    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.']);
    }
}

// Method baru untuk update kehadiran
private function updateKehadiran(Request $request, User $user)
{
    $request->validate([
        'status_kehadiran' => 'required|in:masuk,libur',
    ], [
        'status_kehadiran.required' => 'Status kehadiran wajib dipilih.',
        'status_kehadiran.in' => 'Status kehadiran harus masuk atau libur.',
    ]);

    try {
        $today = now()->toDateString();

        // Cek apakah user sudah punya data kehadiran hari ini
        $kehadiran = \App\Models\kehadiran::where('user_id', $user->user_id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($kehadiran) {
            // Update data yang sudah ada
            $kehadiran->update([
                'status' => $request->status_kehadiran,
                'waktu_konfirmasi' => now(),
            ]);
            
            $message = 'Status kehadiran berhasil diperbarui menjadi ' . strtoupper($request->status_kehadiran);
            
            \Log::info('Kehadiran updated by admin:', [
                'user_id' => $user->user_id,
                'user_name' => $user->name,
                'status' => $request->status_kehadiran,
                'admin_id' => auth()->id()
            ]);
        } else {
            // Buat data baru kalau belum ada
            \App\Models\kehadiran::create([
                'user_id' => $user->user_id,
                'tanggal' => $today,
                'status' => $request->status_kehadiran,
                'waktu_konfirmasi' => now(),
            ]);
            
            $message = 'Status kehadiran berhasil ditambahkan sebagai ' . strtoupper($request->status_kehadiran);
            
            \Log::info('Kehadiran created by admin:', [
                'user_id' => $user->user_id,
                'user_name' => $user->name,
                'status' => $request->status_kehadiran,
                'admin_id' => auth()->id()
            ]);
        }

        return redirect()->back()->with('success', $message);

    } catch (\Exception $e) {
        \Log::error('Error updating kehadiran by admin:', [
            'error' => $e->getMessage(),
            'user_id' => $user->user_id,
            'admin_id' => auth()->id()
        ]);
        
        return redirect()->back()
            ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui status kehadiran: ' . $e->getMessage()]);
    }
}

    //Hapus User (Terbaru)
    public function destroy($id)
    {
        try {
            $user = User::where('user_id', $id)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan!'
                ], 404);
            }
            
            if ($user->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun admin!'
                ], 403);
            }
            
            // Hapus foto rombong jika ada
            if ($user->rombong && $user->rombong->foto_rombong) {
                \Storage::disk('public')->delete($user->rombong->foto_rombong);
            }
            
            // Hapus semua data terkait (tanpa anggotas)
            \DB::table('kehadirans')->where('user_id', $id)->delete();
            \DB::table('rombongs')->where('user_id', $id)->delete();
            \DB::table('registrasi_pertanyaans')->where('user_id', $id)->delete();
            \DB::table('waiting_lists')->where('user_id', $id)->delete();
            
            // Hapus user
            $user->delete();

            $this->clearDashboardCache();
            
            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus!'
            ]);
                
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }

    private function clearDashboardCache(): void
    {
        Cache::forget('admin.dashboard.metrics.' . now()->format('Y-m-d-H'));
    }

}
