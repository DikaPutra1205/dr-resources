<x-app-layout>
    <x-slot name="header">
        Edit Akun Game: {{ $gameAccount->name }}
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
        <div class="mb-6 border-b border-[#E8DDC9] pb-3">
            <h3 class="text-lg text-[#0E3D40] font-bold">Ubah Rincian Akun</h3>
            <p class="text-xs text-[#5C6E6E] mt-0.5">Edit level trading post, perlindungan storehouse, atau pemilik akun.</p>
        </div>

        <form action="{{ route('game-accounts.update', $gameAccount->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Owner Selector (Admin Only) -->
            @if(auth()->user()->isAdmin())
            <div>
                <label for="user_id" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Pilih Pemilik Akun</label>
                <select name="user_id" id="user_id"
                        class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                    @foreach($users as $usr)
                        <option value="{{ $usr->id }}" {{ old('user_id', $gameAccount->user_id) == $usr->id ? 'selected' : '' }}>
                            {{ $usr->name }} ({{ $usr->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>
            @endif

            <!-- Kingdom ID Dropdown -->
            <div>
                <label for="kingdom_id" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Kingdom Pricing (Server Tarik)</label>
                <select name="kingdom_id" id="kingdom_id"
                        class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                    <option value="">-- Tanpa Server Kingdom --</option>
                    @foreach($kingdoms as $kd)
                        <option value="{{ $kd->id }}" {{ old('kingdom_id', $gameAccount->kingdom_id) == $kd->id ? 'selected' : '' }}
                                style="color: {{ $kd->color_hex }}">
                            {{ $kd->name }}
                        </option>
                    @endforeach
                </select>
                @error('kingdom_id')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-[#6B8079] mt-1">Gunakan untuk pricing dan konfigurasi pajak/kapasitas.</p>
            </div>

            <!-- Kingdom String (New Column for Dashboard Grouping) -->
            <div>
                <label for="kingdom" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Kelompok Kingdom (Dashboard Tab)</label>
                <input type="text" name="kingdom" id="kingdom" value="{{ old('kingdom', $gameAccount->kingdom) }}" placeholder="Contoh: 1234"
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('kingdom')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-[#6B8079] mt-1">Mengelompokkan akun game berdasarkan string kingdom di dashboard (misalnya "1234").</p>
            </div>

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Nama Akun</label>
                <input type="text" name="name" id="name" value="{{ old('name', $gameAccount->name) }}" required
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                @error('name')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type -->
            <div>
                <label for="type" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Tipe Akun</label>
                <select name="type" id="type" required
                        class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                    <option value="farm" {{ old('type', $gameAccount->type) === 'farm' ? 'selected' : '' }}>Farm (Pertanian)</option>
                    <option value="main" {{ old('type', $gameAccount->type) === 'main' ? 'selected' : '' }}>Main (Akun Utama)</option>
                </select>
                @error('type')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Levels -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="trading_post_level" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Level Trading Post (1-25)</label>
                    <select name="trading_post_level" id="trading_post_level" required
                            class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                        @for($i = 1; $i <= 25; $i++)
                            <option value="{{ $i }}" {{ old('trading_post_level', $gameAccount->trading_post_level) == $i ? 'selected' : '' }}>Level {{ $i }}</option>
                        @endfor
                    </select>
                    @error('trading_post_level')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="storehouse_level" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Level Storehouse (1-25)</label>
                    <select name="storehouse_level" id="storehouse_level" required
                            class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                        @for($i = 1; $i <= 25; $i++)
                            <option value="{{ $i }}" {{ old('storehouse_level', $gameAccount->storehouse_level) == $i ? 'selected' : '' }}>Level {{ $i }}</option>
                        @endfor
                    </select>
                    @error('storehouse_level')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">{{ old('notes', $gameAccount->notes) }}</textarea>
                @error('notes')
                    <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-4 border-t border-[#E8DDC9]">
                <a href="{{ route('game-accounts.index') }}" 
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
