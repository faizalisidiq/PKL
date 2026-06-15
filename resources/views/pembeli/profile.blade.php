@extends('master.masterPembeli')

@section('title', 'Profil Pembeli - PKL Subuh Berkah')

@section('content')
	<div class="container mx-auto px-4 py-6 sm:py-8">
		@php
			$profileImageUrl = !empty($user->profile_image)
				? asset('storage/' . $user->profile_image)
				: null;
		@endphp

		<div class="mb-6 sm:mb-8">
			<h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1">
				<i class="fas fa-user-circle mr-2 text-[#b59356]"></i>Profil Pembeli
			</h1>
			<p class="text-sm sm:text-base text-gray-600">Kelola informasi akun Anda.</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
			<div class="lg:col-span-1">
				<div class="bg-white rounded-xl shadow-md p-5 sm:p-6 sticky top-24">
					<div class="flex flex-col items-center text-center">
						@if ($profileImageUrl)
							<img src="{{ $profileImageUrl }}" alt="Foto Profil Pembeli"
								class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover shadow-md mb-4 border-2 border-[#CFB47D]/40"
								onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
							<div
								class="hidden w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white items-center justify-center text-2xl sm:text-3xl font-bold shadow-md mb-4">
								{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
							</div>
						@else
							<div
								class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white flex items-center justify-center text-2xl sm:text-3xl font-bold shadow-md mb-4">
								{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
							</div>
						@endif
						<h2 class="text-lg sm:text-xl font-bold text-gray-800">{{ $user->name ?? '-' }}</h2>
						<p class="text-sm text-gray-500 mt-1">Role: Pembeli</p>
						<div class="mt-4 w-full space-y-2 text-left">
							<div class="bg-gray-50 rounded-lg px-3 py-2">
								<p class="text-xs text-gray-500">Email</p>
								<p class="text-sm font-medium text-gray-700 break-all">{{ $user->email ?? '-' }}</p>
							</div>
							<div class="bg-gray-50 rounded-lg px-3 py-2">
								<p class="text-xs text-gray-500">No. Telepon</p>
								<p class="text-sm font-medium text-gray-700">{{ $user->no_telp ?? '-' }}</p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="lg:col-span-2 space-y-5 sm:space-y-6">
				<div class="bg-white rounded-xl shadow-md p-5 sm:p-6">
					<div class="mb-4">
						<h3 class="text-lg sm:text-xl font-semibold text-gray-800">Informasi Akun</h3>
						<p class="text-sm text-gray-500">Perbarui data profil utama Anda.</p>
					</div>

					<form action="{{ route('pembeli.profile.update') }}" method="POST" enctype="multipart/form-data"
						class="space-y-4">
						@csrf
						@method('PUT')

						<div>
							<label for="profile_image" class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
							<input type="file" id="profile_image" name="profile_image" accept="image/png,image/jpeg,image/jpg,image/webp"
								class="w-full rounded-lg border border-gray-300 px-3 py-2.5 file:mr-3 file:rounded-md file:border-0 file:bg-[#b59356] file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white hover:file:bg-[#a88445]">
							<p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto. Maksimal 2MB.</p>
							@error('profile_image')
								<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
							@enderror
						</div>

						<div>
							<label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
							<input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
								class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
								required>
							@error('name')
								<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
							@enderror
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<div>
								<label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
								<input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
									class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
									placeholder="contoh@email.com">
								@error('email')
									<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
								@enderror
							</div>

							<div>
								<label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
								<input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
									class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
									placeholder="08xxxxxxxxxx">
								@error('no_telp')
									<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
								@enderror
							</div>
						</div>

						<div>
							<label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
							<textarea id="alamat" name="alamat" rows="4"
								class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
								placeholder="Isi alamat lengkap Anda">{{ old('alamat', $user->alamat) }}</textarea>
							@error('alamat')
								<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
							@enderror
						</div>

						<div class="pt-2">
							<button type="submit"
								class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#b59356] text-white font-semibold hover:bg-[#a88445] transition">
								<i class="fas fa-save mr-2"></i>Simpan Perubahan
							</button>
						</div>
					</form>
				</div>

				<div class="bg-white rounded-xl shadow-md p-5 sm:p-6">
					<div class="mb-4">
						<h3 class="text-lg sm:text-xl font-semibold text-gray-800">Ubah Password</h3>
						<p class="text-sm text-gray-500">Gunakan password yang kuat untuk keamanan akun.</p>
					</div>

					<form action="{{ route('pembeli.profile.password') }}" method="POST" class="space-y-4">
						@csrf
						@method('PUT')

						<div>
							<label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
							<input type="password" id="current_password" name="current_password"
								class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
								required>
							@error('current_password')
								<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
							@enderror
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<div>
								<label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
								<input type="password" id="new_password" name="new_password"
									class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
									required>
								@error('new_password')
									<p class="text-xs text-red-600 mt-1">{{ $message }}</p>
								@enderror
							</div>

							<div>
								<label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
								<input type="password" id="new_password_confirmation" name="new_password_confirmation"
									class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356]"
									required>
							</div>
						</div>

						<div class="pt-2">
							<button type="submit"
								class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-gray-800 text-white font-semibold hover:bg-black transition">
								<i class="fas fa-lock mr-2"></i>Update Password
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection

