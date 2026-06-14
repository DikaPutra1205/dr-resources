<x-app-layout>
    <x-slot name="header">
        Edit User: {{ $user->name }}
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
        <div class="mb-6 border-b border-[#E8DDC9] pb-3">
            <h3 class="text-lg text-[#0E3D40] font-bold">Ubah Informasi Pengguna</h3>
            <p class="text-xs text-[#5C6E6E] mt-0.5">Biarkan kolom kata sandi kosong jika Anda tidak ingin mengubahnya.</p>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('name')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('email')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Peran (Role)</label>
                <select name="role" id="role" required
                        class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Pengguna Biasa)</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Administrator)</option>
                </select>
                @error('role')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" id="password"
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('password')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('password_confirmation')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-4 border-t border-[#E8DDC9]">
                <a href="{{ route('admin.users.index') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors focus:outline-none">
                    Kembali
                </a>
                <button type="submit" 
                        class="inline-flex items-center justify-center px-5 py-2 text-sm font-bold text-white bg-[#2BB673] hover:bg-[#23945d] rounded-xl shadow-sm transition-colors focus:outline-none">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
