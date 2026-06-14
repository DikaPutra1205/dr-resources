<x-app-layout>
    <x-slot name="header">
        Manajemen Kingdom
    </x-slot>

    <div class="space-y-6">
        {{-- Success Flash --}}
        @if(session('success'))
            <div class="bg-[#2BB673]/10 border border-[#2BB673]/30 text-[#0E3D40] rounded-xl px-5 py-3 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
            <div class="flex justify-between items-center mb-6 border-b border-[#E8DDC9] pb-4">
                <div>
                    <h3 class="text-lg text-[#0E3D40] font-bold">Daftar Kingdom (Server)</h3>
                    <p class="text-xs text-[#5C6E6E] mt-0.5">Kingdom memisahkan akun game berdasarkan server. Akun dari kingdom berbeda tidak dapat saling bertransaksi.</p>
                </div>
                <a href="{{ route('admin.kingdoms.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-white btn-premium-primary rounded-lg shadow-sm transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7-7H5" />
                    </svg>
                    Tambah Kingdom
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F6F1E5]/50 text-[#5C6E6E] border-b border-[#E8DDC9]">
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Kingdom</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Warna</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Deskripsi</th>
                            <th class="py-3 px-4 font-bold uppercase tracking-wider text-xs text-center">Akun Game</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DDC9]/50">
                        @forelse($kingdoms as $kingdom)
                            <tr class="hover:bg-[#F6F1E5]/15 transition-colors">
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3.5 h-3.5 rounded-full border border-white shadow-sm flex-shrink-0"
                                              style="background-color: {{ $kingdom->color_hex }};"></span>
                                        <span class="font-bold text-[#0E3D40]">{{ $kingdom->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-mono text-[#5C6E6E]">
                                        <span class="w-5 h-5 rounded border border-[#E8DDC9]" style="background-color: {{ $kingdom->color_hex }};"></span>
                                        {{ $kingdom->color_hex }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-[#5C6E6E] text-xs max-w-xs truncate">
                                    {{ $kingdom->description ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-[#0E3D40]/10 text-[#0E3D40]">
                                        {{ $kingdom->game_accounts_count }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.kingdoms.edit', $kingdom->id) }}"
                                           class="text-xs font-bold text-[#2BB673] hover:text-[#22995e]">Edit</a>
                                        <form method="POST" action="{{ route('admin.kingdoms.destroy', $kingdom->id) }}"
                                              onsubmit="return confirm('Hapus kingdom \'{{ $kingdom->name }}\'? Akun yang terhubung tidak akan terhapus, tetapi kingdom_id mereka akan menjadi null.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-[#D9745A] hover:text-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#5C6E6E]">
                                    Belum ada kingdom yang terdaftar. Silakan tambahkan kingdom baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
