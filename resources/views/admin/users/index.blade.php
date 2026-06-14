<x-app-layout>
    <x-slot name="header">
        Kelola User Management
    </x-slot>

    <div class="card-premium overflow-hidden">
        <div class="p-6 border-b border-[#E8DDC9] flex justify-between items-center bg-[#F6F1E5]/30">
            <div>
                <h3 class="text-lg text-[#0E3D40] font-bold">Daftar Pengguna</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Daftar administrator dan pengguna standar sistem DR.Resources.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-white btn-premium-primary rounded-xl shadow transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7-7H5" />
                </svg>
                Tambah User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F6F1E5]/50 text-[#5C6E6E] border-b border-[#E8DDC9]">
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Nama</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Email</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Peran (Role)</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Dibuat Pada</th>
                        <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DDC9]/50">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#F6F1E5]/10 transition-colors">
                            <td class="py-4 px-6 font-bold text-[#0E3D40]">{{ $user->name }}</td>
                            <td class="py-4 px-6 text-[#5C6E6E] font-medium">{{ $user->email }}</td>
                            <td class="py-4 px-6">
                                @if($user->role === 'admin')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#0E3D40] text-[#FAF5EA]">
                                        ADMIN
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#2BB673]/10 text-[#2BB673]">
                                        USER
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-[#5C6E6E] text-xs font-semibold">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-4">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                                       class="text-[#2BB673] hover:text-[#22995e] font-bold text-xs">
                                        Edit
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[#D9745A] hover:text-red-700 font-bold text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-300 font-bold text-xs cursor-not-allowed" title="Anda sedang login dengan akun ini">
                                            Hapus
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#5C6E6E]">
                                Belum ada user terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-6 border-t border-[#E8DDC9]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
