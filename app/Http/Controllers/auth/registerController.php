<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Lapak;
use App\Models\registrasi_pertanyaan;
use App\Models\rombong;
use App\Models\User;
use App\Models\WaitingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class registerController extends Controller
{
    public function index()
    {
        // Ambil semua lapak
        $lapaks = \App\Models\Lapak::all()->toArray();
        
        // Urutkan: Hanya Space yang diurutkan berdasarkan nomor, sisanya tetap di posisi asli
        usort($lapaks, function($a, $b) {
            $namaA = $a['nama_lapak'];
            $namaB = $b['nama_lapak'];
            
            // Cek apakah nama mengandung pattern "Space #XX" atau "Space XX" (case insensitive)
            preg_match('/^space\s*#?(\d+)$/i', $namaA, $matchA);
            preg_match('/^space\s*#?(\d+)$/i', $namaB, $matchB);
            
            $isSpaceA = !empty($matchA);
            $isSpaceB = !empty($matchB);
            
            // Jika keduanya adalah Space, urutkan berdasarkan nomor
            if ($isSpaceA && $isSpaceB) {
                $numA = (int)$matchA[1];
                $numB = (int)$matchB[1];
                return $numA - $numB;
            }
            
            // Jika salah satu atau keduanya bukan Space, pertahankan urutan asli
            return 0;
        });
        
        // Convert kembali ke collection untuk compatibility dengan view
        $lapaks = collect($lapaks);
        
        return view('user.register', compact('lapaks'));
    }

    public function createUser(Request $request)
    {
        return $this->store($request);
    }

    public function store(Request $request)
    {
        // Debug: Log semua data request yang diterima PERTAMA KALI
        \Log::info('=== REGISTRATION START ===', [
            'method' => $request->method(),
            'url' => $request->url(),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip()
        ]);
        
        \Log::info('Raw request data:', [
            'pertanyaan2' => $request->input('pertanyaan2'),
            'pertanyaan2_custom' => $request->input('pertanyaan2_custom'),
            'has_pertanyaan2' => $request->has('pertanyaan2'),
            'has_foto' => $request->hasFile('foto_rombong'),
            'lapak_id_pilihan' => $request->input('lapak_id_pilihan'),
            'all_except_passwords' => $request->except(['password', 'password_confirmation', 'foto_rombong']),
            'all_keys' => array_keys($request->all())
        ]);

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|min:2',
                'email' => [
                    'nullable',
                    'string',
                    'email',
                    'max:50',
                    \Illuminate\Validation\Rule::unique('users', 'email')->whereNotNull('email')
                ],
                'password' => [
                    'required',
                    'confirmed',
                    'min:6',
                ],
                'alamat' => 'required|string|max:255|min:5',
                'no_telp' => [
                    'required',
                    'string',
                    'regex:/^62[0-9]{9,13}$/',
                    'unique:users,no_telp'
                ],
                'pertanyaan1' => 'nullable|array',
                'pertanyaan1.*' => 'string|max:50',
                'pertanyaan1_custom' => 'nullable|string|max:50',
                'pertanyaan2' => 'required|string|in:5000', // Hanya boleh 5000 atau null
                'mulai_jual' => 'required|date|before_or_equal:today',
                'penjaga_stand' => 'required|string|in:Saya Sendiri,Karyawan',
                
                // Validasi lapak dan foto
                'lapak_id_pilihan' => 'required|exists:lapaks,lapak_id',
                'foto_ktp' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'foto_rombong' => 'required|image|mimes:jpeg,jpg,png|max:2048',
                'nama_jualan' => 'required|string|max:255|min:3', // TAMBAHKAN INI

            ], [
                // Custom error messages
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 2 karakter.',
                'password.required' => 'Password wajib diisi.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.min' => 'Password minimal 6 karakter.',
                'alamat.required' => 'Alamat wajib diisi.',
                'alamat.min' => 'Alamat minimal 5 karakter.',
                'no_telp.required' => 'Nomor WhatsApp wajib diisi.',
                'no_telp.regex' => 'Format nomor WhatsApp harus dimulai dengan 62 dan diikuti 9-13 digit angka. Contoh: 6281234567890',
                'no_telp.unique' => 'Nomor WhatsApp sudah terdaftar.',
                'pertanyaan2.required' => 'Anda WAJIB menyetujui iuran harian sebesar Rp 5.000.',
                'pertanyaan2.in' => 'Nilai persetujuan iuran tidak valid.',
                'mulai_jual.required' => 'Tanggal mulai berjualan wajib diisi.',
                'mulai_jual.before_or_equal' => 'Tanggal mulai berjualan tidak boleh di masa depan.',
                'penjaga_stand.required' => 'Penjaga lapak wajib dipilih.',
                'penjaga_stand.in' => 'Pilihan penjaga lapak tidak valid.',
                'lapak_id_pilihan.required' => 'Lapak harus dipilih.',
                'lapak_id_pilihan.exists' => 'Lapak yang dipilih tidak valid.',
                // 'foto_ktp.image' => 'File KTP harus berupa gambar.',
                // 'foto_ktp.mimes' => 'Format foto KTP harus JPEG, JPG, atau PNG.',
                // 'foto_ktp.max' => 'Ukuran foto KTP maksimal 2MB.',
                'foto_rombong.required' => 'Foto toko/rombong wajib diupload.',
                'foto_rombong.image' => 'File harus berupa gambar.',
                'foto_rombong.mimes' => 'Format foto harus JPEG, JPG, atau PNG.',
                'foto_rombong.max' => 'Ukuran foto maksimal 2MB.',
                'nama_jualan.required' => 'Nama jualan wajib diisi.',
                'nama_jualan.min' => 'Nama jualan minimal 3 karakter.',
                'nama_jualan.max' => 'Nama jualan maksimal 255 karakter.',
            ]);
            
            // ✅ VALIDASI KAPASITAS LAPAK - HARDCODE MAX = 3
            $lapakDipilih = Lapak::findOrFail($validated['lapak_id_pilihan']);
            $kapasitasMax = 3; // Hardcode tanpa kolom database
            
            $currentCount = \App\Models\rombong::where('lapak_id', $lapakDipilih->lapak_id)
                                               ->where('jenis', 'tetap')
                                               ->count();
            $pendingCount = \App\Models\WaitingList::where('lapak_id', $lapakDipilih->lapak_id)
                                                    ->where('status', 'pending')
                                                    ->count();
            
            $totalTerisi = $currentCount + $pendingCount;
            $sisaKuota = $kapasitasMax - $totalTerisi;
            
            \Log::info('Kapasitas lapak check:', [
                'lapak_id' => $lapakDipilih->lapak_id,
                'nama_lapak' => $lapakDipilih->nama_lapak,
                'kapasitas_max' => $kapasitasMax,
                'current_count' => $currentCount,
                'pending_count' => $pendingCount,
                'total_terisi' => $totalTerisi,
                'sisa_kuota' => $sisaKuota
            ]);
            
            // Validasi: Jika sisa kuota < 1, berarti sudah penuh
            if ($sisaKuota < 1) {
                throw ValidationException::withMessages([
                    'lapak_id_pilihan' => "Maaf, lapak \"{$lapakDipilih->nama_lapak}\" sudah penuh (kapasitas: {$kapasitasMax} pedagang). Silakan pilih lapak lain yang masih tersedia."
                ]);
            }

            // Validasi tambahan untuk pertanyaan
            if (empty($validated['pertanyaan1']) && empty($validated['pertanyaan1_custom'])) {
                throw ValidationException::withMessages([
                    'pertanyaan1' => 'Pilih minimal satu opsi atau isi kolom lainnya untuk pertanyaan tentang ilmu yang ingin dipelajari.'
                ]);
            }

            // ✅ PERBAIKAN: Pertanyaan2 (iuran)
            $pertanyaan2Value = $request->input('pertanyaan2');
            
            \Log::info('Pertanyaan2 (iuran) check:', [
                'pertanyaan2Value' => $pertanyaan2Value,
                'is_checked' => !empty($pertanyaan2Value),
            ]);

            // Normalisasi jawaban
            $p1 = $validated['pertanyaan1'] ?? [];
            if (!empty($validated['pertanyaan1_custom'])) {
                $p1[] = $validated['pertanyaan1_custom'];
            }
            
            // ✅ PERBAIKAN: Set iuran value
            // Jika checkbox dicentang = '5000', jika tidak = null atau '0'
            $p2_enum = null;
            $p2_custom = null;
            
            if ($pertanyaan2Value === '5000') {
                // User setuju iuran Rp 5.000
                $p2_enum = '5000';
                $p2_custom = null;
            } else {
                // User tidak setuju atau tidak centang
                $p2_enum = '0';
                $p2_custom = null;
            }

            // Validasi nomor telepon WhatsApp lebih detail
            if (!preg_match('/^628[0-9]{8,12}$/', $validated['no_telp'])) {
                throw ValidationException::withMessages([
                    'no_telp' => 'Format nomor WhatsApp tidak valid. Harus dimulai dengan 628 dan diikuti 8-12 digit angka.'
                ]);
            }

            // Simpan data ke database
            DB::beginTransaction();
            
            try {
                // PERBAIKAN: Handle upload foto KTP - simpan ke public folder
                $fotoKTPPath = null;
                if ($request->hasFile('foto_ktp')) {
                    $fileKTP = $request->file('foto_ktp');
                    $fileNameKTP = time() . '_ktp_' . uniqid() . '.' . $fileKTP->getClientOriginalExtension();
                    
                    // Simpan ke public/foto_ktp
                    $fileKTP->move(public_path('foto_ktp'), $fileNameKTP);
                    $fotoKTPPath = 'foto_ktp/' . $fileNameKTP;
                    
                    \Log::info('Foto KTP uploaded to public:', ['path' => $fotoKTPPath]);
                }

                // PERBAIKAN: Handle upload foto Rombong - simpan ke public folder
                $fotoPath = null;
                if ($request->hasFile('foto_rombong')) {
                    $file = $request->file('foto_rombong');
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    
                    // Simpan ke public/foto_rombong
                    $file->move(public_path('foto_rombong'), $fileName);
                    $fotoPath = 'foto_rombong/' . $fileName;
                    
                    \Log::info('Foto rombong uploaded to public:', ['path' => $fotoPath]);
                }

                // Prepare email value
                $emailValue = null;
                if (!empty($validated['email'])) {
                    $emailValue = strtolower(trim($validated['email']));
                }

                // Buat user dulu
                $user = User::create([
                    'name'     => trim($validated['name']),
                    'email'    => $emailValue,
                    'password' => Hash::make($validated['password']),
                    'alamat'   => trim($validated['alamat']),
                    'no_telp'  => $validated['no_telp'],
                    'foto_ktp' => $fotoKTPPath,
                    'role'     => 'user',
                    'status'   => 'pending',
                ]);

                \Log::info('User created:', ['user_id' => $user->user_id]);

                // Buat data pertanyaan
                registrasi_pertanyaan::create([
                    'user_id'            => $user->user_id,
                    'pertanyaan1'        => json_encode($p1),
                    'pertanyaan1_custom' => $validated['pertanyaan1_custom'] ?? null,
                    'pertanyaan2'        => $p2_enum,
                    'pertanyaan2_custom' => $p2_custom,
                    'mulai_jual'         => $validated['mulai_jual'],
                    'penjaga_stand'      => $validated['penjaga_stand'],
                ]);

                \Log::info('Pertanyaan created');

                // Buat rombong dengan foto, lapak_id, dan nama_jualan
                $rombong = Rombong::create([
                    'user_id'        => $user->user_id,
                    'lapak_id'       => null, // UBAH INI - Jangan langsung assign lapak
                    'lapak_asli_id'  => null,
                    'foto_rombong'   => $fotoPath,
                    'jenis'          => 'sementara', // Default sementara dulu
                    'nama_jualan'    => trim($validated['nama_jualan']),
                ]);

                \Log::info('Rombong created without lapak:', [
                    'rombong_id' => $rombong->rombong_id,
                    'nama_jualan' => $validated['nama_jualan']
                ]);

                // Buat waiting list - PERBAIKAN DI SINI
                WaitingList::create([
                    'user_id'           => $user->user_id,
                    'lapak_id'          => $validated['lapak_id_pilihan'],
                    'tanggal pengajuan' => now()->toDateString(), // Format: YYYY-MM-DD
                    'status'            => 'pending', // Gunakan 'pending' sesuai ENUM
                ]);

                \Log::info('Waiting list created:', [
                    'user_id' => $user->user_id,
                    'lapak_id' => $validated['lapak_id_pilihan']
                ]);

                \Log::info('New user registered successfully', [
                    'user_id' => $user->user_id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->no_telp
                ]);

                DB::commit();

                return redirect()->route('user.login')
                    ->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu persetujuan admin. Silakan Cek WhatsApp untuk update status.');

            } catch (\Exception $dbError) {
                DB::rollback();
                
                // PERBAIKAN: Hapus foto KTP jika ada error - gunakan file_exists
                if ($fotoKTPPath && file_exists(public_path($fotoKTPPath))) {
                    unlink(public_path($fotoKTPPath));
                    \Log::info('Foto KTP deleted due to error');
                }
                
                // PERBAIKAN: Hapus foto rombong jika ada error - gunakan file_exists
                if ($fotoPath && file_exists(public_path($fotoPath))) {
                    unlink(public_path($fotoPath));
                    \Log::info('Foto rombong deleted due to error');
                }
                
                \Log::error('Database error during user registration: ' . $dbError->getMessage(), [
                    'user_data' => $validated,
                    'trace' => $dbError->getTraceAsString()
                ]);
                throw $dbError;
            }

        } catch (ValidationException $e) {
            \Log::info('Validation failed during registration', [
                'errors' => $e->errors(),
                'request_data' => $request->except(['password', 'password_confirmation'])
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('General error during user registration: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['password', 'password_confirmation'])
            ]);
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.');
        }
    }

    // Method untuk register admin (tanpa pertanyaan)
    public function adminIndex()
    {
        return view('admin.register');
    }

    public function adminStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|min:2',
                'email' => [
                    'nullable',
                    'string',
                    'email',
                    'max:50',
                    \Illuminate\Validation\Rule::unique('users', 'email')->whereNotNull('email')
                ],
                'password' => 'required|min:6',
                'alamat' => 'required|string|max:255|min:5',
                'no_telp' => [
                    'required',
                    'string',
                    'regex:/^62[0-9]{9,13}$/',
                    'unique:users,no_telp'
                ],
            ], [
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 2 karakter.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
                'alamat.required' => 'Alamat wajib diisi.',
                'alamat.min' => 'Alamat minimal 5 karakter.',
                'no_telp.required' => 'Nomor WhatsApp wajib diisi.',
                'no_telp.regex' => 'Format nomor WhatsApp harus dimulai dengan 62 dan diikuti 9-13 digit angka. Contoh: 6281234567890',
                'no_telp.unique' => 'Nomor WhatsApp sudah terdaftar.',
            ]);

            // Validasi nomor telepon WhatsApp lebih detail
            if (!preg_match('/^628[0-9]{8,12}$/', $validated['no_telp'])) {
                throw ValidationException::withMessages([
                    'no_telp' => 'Format nomor WhatsApp tidak valid. Harus dimulai dengan 628 dan diikuti 8-12 digit angka.'
                ]);
            }

            // Simpan admin ke database (tanpa pertanyaan dan waiting list)
            DB::beginTransaction();
            
            try {
                $emailValue = null;
                if (!empty($validated['email'])) {
                    $emailValue = strtolower(trim($validated['email']));
                }

                $admin = User::create([
                    'name'     => trim($validated['name']),
                    'email'    => $emailValue,
                    'password' => Hash::make($validated['password']),
                    'alamat'   => trim($validated['alamat']),
                    'no_telp'  => $validated['no_telp'],
                    'role'     => 'admin',
                    'status'   => 'approve',
                ]);

                \Log::info('New admin registered successfully', [
                    'user_id' => $admin->user_id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'phone' => $admin->no_telp
                ]);

                DB::commit();

                return redirect()->route('admin.login')
                    ->with('success', 'Registrasi admin berhasil! Silakan login.');

            } catch (\Exception $dbError) {
                DB::rollback();
                \Log::error('Database error during admin registration: ' . $dbError->getMessage());
                throw $dbError;
            }

        } catch (ValidationException $e) {
            \Log::info('Validation failed during admin registration', [
                'errors' => $e->errors()
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('General error during admin registration: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.');
        }
    }

    public function pembeliIndex()
    {
        return view('pembeli.auth.register_pembeli');
    }

    public function pembeliStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|min:2',
                'email' => [
                    'nullable',
                    'string',
                    'email',
                    'max:50',
                    \Illuminate\Validation\Rule::unique('users', 'email')->whereNotNull('email')
                ],
                'password' => [
                    'required',
                    'confirmed',
                    'min:6',
                ],
                'alamat' => 'required|string|max:255|min:5',
                'no_telp' => [
                    'required',
                    'string',
                    'regex:/^62[0-9]{9,13}$/',
                    'unique:users,no_telp'
                ],
            ], [
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 2 karakter.',
                'password.required' => 'Password wajib diisi.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.min' => 'Password minimal 6 karakter.',
                'alamat.required' => 'Alamat wajib diisi.',
                'alamat.min' => 'Alamat minimal 5 karakter.',
                'no_telp.required' => 'Nomor WhatsApp wajib diisi.',
                'no_telp.regex' => 'Format nomor WhatsApp harus dimulai dengan 62 dan diikuti 9-13 digit angka. Contoh: 6281234567890',
                'no_telp.unique' => 'Nomor WhatsApp sudah terdaftar.',
            ]);

            // Validasi nomor telepon WhatsApp lebih detail
            if (!preg_match('/^628[0-9]{8,12}$/', $validated['no_telp'])) {
                throw ValidationException::withMessages([
                    'no_telp' => 'Format nomor WhatsApp tidak valid. Harus dimulai dengan 628 dan diikuti 8-12 digit angka.'
                ]);
            }

            DB::beginTransaction();
            
            try {
                // Prepare email value
                $emailValue = null;
                if (!empty($validated['email'])) {
                    $emailValue = strtolower(trim($validated['email']));
                }

                // Buat user pembeli - langsung approve, tanpa foto, tanpa pertanyaan
                $pembeli = User::create([
                    'name'     => trim($validated['name']),
                    'email'    => $emailValue,
                    'password' => Hash::make($validated['password']),
                    'alamat'   => trim($validated['alamat']),
                    'no_telp'  => $validated['no_telp'],
                    'foto_ktp' => null, // Pembeli tidak perlu foto KTP
                    'role'     => 'pembeli',
                    'status'   => 'approve', // Langsung approve, tidak perlu waiting list
                ]);

                \Log::info('New pembeli registered successfully', [
                    'user_id' => $pembeli->user_id,
                    'name' => $pembeli->name,
                    'email' => $pembeli->email,
                    'phone' => $pembeli->no_telp
                ]);

                DB::commit();

                return redirect()->route('pembeli.login')
                    ->with('success', 'Registrasi berhasil! Silakan login untuk mulai berbelanja.');

            } catch (\Exception $dbError) {
                DB::rollback();
                \Log::error('Database error during pembeli registration: ' . $dbError->getMessage());
                throw $dbError;
            }

        } catch (ValidationException $e) {
            \Log::info('Validation failed during pembeli registration', [
                'errors' => $e->errors()
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('General error during pembeli registration: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.');
        }
    }
}