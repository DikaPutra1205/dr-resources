<x-app-layout>
    <x-slot name="header">
        Edit Kingdom: {{ $kingdom->name }}
    </x-slot>

    <div class="max-w-lg mx-auto bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
        <div class="mb-6 border-b border-[#E8DDC9] pb-3">
            <h3 class="text-lg text-[#0E3D40] font-bold">Edit Kingdom</h3>
            <p class="text-xs text-[#5C6E6E] mt-0.5">Perbarui informasi kingdom. Akun game yang sudah terhubung akan tetap terhubung.</p>
        </div>

        <form action="{{ route('admin.kingdoms.update', $kingdom->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label for="name" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Nama Kingdom</label>
                <input type="text" name="name" id="name" value="{{ old('name', $kingdom->name) }}" required
                       placeholder="Contoh: Kingdom 1234"
                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#F6F1E5]/50 text-sm @error('name') border-red-400 @enderror">
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Color --}}
            <div x-data="{ color: '{{ old('color_hex', $kingdom->color_hex) }}' }">
                <label for="color_hex" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Warna Badge</label>
                <div class="flex items-center gap-3">
                    <input type="color" id="color_picker" x-model="color"
                           class="w-10 h-10 rounded-lg border border-[#E8DDC9] cursor-pointer p-0.5 bg-white">
                    <input type="text" name="color_hex" id="color_hex" x-model="color"
                           placeholder="#2BB673" maxlength="7"
                           class="flex-1 rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#F6F1E5]/50 text-sm font-mono @error('color_hex') border-red-400 @enderror">
                </div>
                <div class="mt-2 flex gap-2">
                    @foreach(['#2BB673','#0E3D40','#D9745A','#6366F1','#F59E0B','#EC4899','#06B6D4','#8B5CF6'] as $preset)
                        <button type="button" x-on:click="color = '{{ $preset }}'"
                                class="w-6 h-6 rounded-full border-2 border-white shadow-sm transition-transform hover:scale-110"
                                style="background-color: {{ $preset }};" title="{{ $preset }}"></button>
                    @endforeach
                </div>
                @error('color_hex')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="3"
                          placeholder="Contoh: Server Asia Tenggara, KvK aktif..."
                          class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#F6F1E5]/50 text-sm">{{ old('description', $kingdom->description) }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex justify-between items-center pt-4 border-t border-[#E8DDC9]">
                <a href="{{ route('admin.kingdoms.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors">
                    Kembali
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2 text-sm font-bold text-white btn-premium-primary rounded-xl shadow-sm transition-colors">
                    Perbarui Kingdom
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
