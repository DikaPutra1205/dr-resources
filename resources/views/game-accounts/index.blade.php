<x-app-layout>
    <x-slot name="header">
        {{ auth()->user()->role === 'admin' ? 'Kelola Seluruh Akun Game' : 'Akun Game Saya' }}
    </x-slot>

    <div class="card-premium overflow-hidden">
        <div class="p-6 border-b border-[#E8DDC9] flex justify-between items-center bg-[#F6F1E5]/30">
            <div>
                <h3 class="text-lg text-[#0E3D40] font-bold">Daftar Akun Game</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Daftar akun utama (main) dan pertanian (farm) untuk pengiriman resource.</p>
            </div>
            <a href="{{ route('game-accounts.create') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-white btn-premium-primary rounded-xl shadow transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7-7H5" />
                </svg>
                Tambah Akun
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F6F1E5]/50 text-[#5C6E6E] border-b border-[#E8DDC9]">
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Nama Akun</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Tipe</th>
                        @if(auth()->user()->isAdmin())
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Pemilik</th>
                        @endif
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Trading Post</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Storehouse</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Catatan</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DDC9]/50">
                    @forelse($accounts as $acc)
                        <tr class="hover:bg-[#F6F1E5]/10 transition-colors">
                            <td class="py-4 px-6 font-bold text-[#0E3D40]">{{ $acc->name }}</td>
                            <td class="py-4 px-6">
                                @if($acc->type === 'main')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#0E3D40]/10 text-[#0E3D40]">
                                        MAIN
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#2BB673]/10 text-[#2BB673]">
                                        FARM
                                    </span>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="py-4 px-6 text-[#0E3D40] font-semibold text-xs">
                                    {{ $acc->user ? $acc->user->name : 'N/A' }}
                                </td>
                            @endif
                            <td class="py-4 px-6 text-[#0E3D40] font-semibold">Lvl {{ $acc->trading_post_level }}</td>
                            <td class="py-4 px-6 text-[#0E3D40] font-semibold">Lvl {{ $acc->storehouse_level }}</td>
                            <td class="py-4 px-6 text-[#5C6E6E] max-w-xs truncate">{{ $acc->notes ?? '-' }}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-4">
                                    <a href="{{ route('game-accounts.edit', $acc->id) }}" 
                                       class="text-[#2BB673] hover:text-[#22995e] font-bold text-xs">
                                        Edit
                                    </a>
                                    <form action="{{ route('game-accounts.destroy', $acc->id) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun game ini? Semua data stok terkait akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#D9745A] hover:text-red-700 font-bold text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="py-8 text-center text-[#5C6E6E]">
                                Belum ada akun game yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($accounts->hasPages())
            <div class="p-6 border-t border-[#E8DDC9]">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
