<x-app-layout>
    <x-slot name="header">
        Riwayat Transaksi Pengiriman
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
            <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider mb-4 border-b border-[#E8DDC9] pb-3">Filter Transaksi</h3>
            
            <form action="{{ route('transactions.index') }}" method="GET" 
                  class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 items-end">
                
                <!-- Admin Only Filter Owner -->
                @if(auth()->user()->isAdmin())
                    <div>
                        <label for="user_id" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Pembuat Transaksi</label>
                        <select name="user_id" id="user_id"
                                class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                            <option value="">Semua User</option>
                            @foreach($usersList as $usr)
                                <option value="{{ $usr->id }}" {{ request('user_id') == $usr->id ? 'selected' : '' }}>
                                    {{ $usr->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
 
                <!-- Kingdom Filter -->
                <div>
                    <label for="kingdom" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Kingdom</label>
                    <select name="kingdom" id="kingdom"
                            class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                        <option value="">Semua Kingdom</option>
                        @foreach($kingdomsList as $kdName)
                            <option value="{{ $kdName }}" {{ request('kingdom') === (string)$kdName ? 'selected' : '' }}>
                                Kingdom {{ $kdName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Game Account Filter -->
                <div>
                    <label for="game_account_id" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Akun Game Pengirim</label>
                    <select name="game_account_id" id="game_account_id"
                            class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                        <option value="">Semua Akun</option>
                        @foreach($gameAccounts as $acc)
                            <option value="{{ $acc->id }}" {{ request('game_account_id') == $acc->id ? 'selected' : '' }}>
                                {{ $acc->name }} ({{ $acc->user?->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>
 
                <!-- Date From -->
                <div>
                    <label for="date_from" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Tanggal Mulai</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                           class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                </div>
 
                <!-- Date To -->
                <div>
                    <label for="date_to" class="block text-xs font-semibold text-[#5C6E6E] uppercase tracking-wider mb-2">Tanggal Akhir</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                           class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                </div>
 
                <!-- Form Action Buttons -->
                <div class="flex gap-2">
                    <button type="submit" 
                            class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-white bg-[#2BB673] hover:bg-[#23945d] rounded-lg shadow-sm transition-colors focus:outline-none">
                        Filter
                    </button>
                    <a href="{{ route('transactions.index') }}" 
                       class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors">
                       Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Valuation Card for Filtered Data -->
        <div class="bg-white p-5 rounded-xl border border-[#E8DDC9] shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Total Estimasi Nilai (Hasil Filter)</span>
                <span class="text-2xl font-bold text-[#0E3D40]">Rp {{ number_format($totalFilteredValue, 0, ',', '.') }}</span>
            </div>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('transactions.create') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-bold text-white bg-[#2BB673] hover:bg-[#23945d] rounded-lg shadow-sm transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7-7H5" />
                </svg>
                Catat Transaksi
            </a>
            @endif
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF5EA] text-[#5C6E6E] border-b border-[#E8DDC9]">
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Pengirim (Akun)</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Penerima</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Resource Bersih (Diterima)</th>
                            <th class="py-3 px-4 font-bold uppercase tracking-wider text-xs text-right">Nilai Rupiah</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs">Tanggal</th>
                            <th class="py-3 px-6 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                        </tr>
                    </thead>
                    @forelse($transactions as $tx)
                        <tbody x-data="{ expanded: false }" class="divide-y divide-[#E8DDC9]/50 border-b border-[#E8DDC9]/30">
                            <tr class="hover:bg-[#FAF5EA]/20 transition-colors">
                                <td class="py-3.5 px-6 font-bold text-[#0E3D40]">
                                    <div class="text-sm">{{ $tx->creator ? $tx->creator->name : 'N/A' }}</div>
                                    @if($tx->contributions->count() > 1)
                                        <div class="mt-1">
                                            <button @click="expanded = !expanded" type="button" 
                                                    class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-[#7A9A95]/20 text-[#234E49] border border-[#7A9A95]/30 hover:bg-[#7A9A95]/30 transition-colors focus:outline-none">
                                                Multi-Akun ({{ $tx->contributions->count() }} akun)
                                                <svg class="w-2.5 h-2.5 transform transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </div>
                                    @else
                                        @php $firstContrib = $tx->contributions->first(); @endphp
                                        <div class="text-[10px] text-[#6B8079] font-semibold mt-0.5 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            {{ $firstContrib && $firstContrib->gameAccount ? $firstContrib->gameAccount->name : 'N/A' }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 font-semibold text-[#0E3D40]">{{ $tx->to_name }}</td>
                                
                                <!-- Resource Diterima (Bersih) Badges -->
                                <td class="py-3.5 px-6 font-bold text-[#2BB673] text-xs">
                                    <div class="flex flex-col gap-1">
                                        @if($tx->total_food_received > 0)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-[#2BB673]/5 text-[#2BB673] border border-[#2BB673]/10 w-fit">
                                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                                Food: {{ number_format($tx->total_food_received, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        @if($tx->total_wood_received > 0)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-100 w-fit">
                                                <span class="w-1 h-1 rounded-full bg-amber-600"></span>
                                                Wood: {{ number_format($tx->total_wood_received, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        @if($tx->total_stone_received > 0)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-50 text-slate-700 border border-slate-100 w-fit">
                                                <span class="w-1 h-1 rounded-full bg-slate-500"></span>
                                                Stone: {{ number_format($tx->total_stone_received, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        @if($tx->total_gold_received > 0)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-yellow-50 text-yellow-700 border border-yellow-100 w-fit">
                                                <span class="w-1 h-1 rounded-full bg-yellow-500"></span>
                                                Gold: {{ number_format($tx->total_gold_received, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="py-3.5 px-4 text-right font-bold text-[#0E3D40] font-mono">
                                    Rp {{ number_format($tx->total_estimated_value, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6 text-[#5C6E6E] text-xs font-semibold">
                                    {{ $tx->sent_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5 px-6 text-center">
                                    <a href="{{ route('transactions.show', $tx->id) }}" 
                                       class="text-[#2BB673] hover:text-[#22995e] font-bold text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
 
                            <!-- Collapsible Multi-Account Contributions Breakdown -->
                            <tr x-show="expanded" x-cloak class="bg-[#FAF5EA]/30">
                                <td colspan="6" class="py-3.5 px-8 border-t border-b border-[#E8DDC9]/50">
                                    <div class="space-y-2.5">
                                        <div class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider">
                                            Rincian Kontribusi Akun
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            @foreach($tx->contributions as $contrib)
                                                @php $acc = $contrib->gameAccount; @endphp
                                                <div class="bg-white p-3 rounded-lg border border-[#E8DDC9]/70 shadow-2xs space-y-2">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <span class="font-bold text-[#0e3d40] text-xs">{{ $acc ? $acc->name : 'N/A' }}</span>
                                                            <span class="text-[9px] text-[#6b8079] font-semibold block uppercase">
                                                                {{ $acc ? $acc->type : 'N/A' }}
                                                            </span>
                                                        </div>
                                                        @if($acc && $acc->user)
                                                            <span class="text-[10px] bg-[#FAF5EA] text-[#6b8079] px-2 py-0.5 rounded font-semibold">
                                                                {{ $acc->user->name }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="grid grid-cols-4 gap-2 text-[10px] pt-1.5 border-t border-[#E8DDC9]/40">
                                                        @foreach(['food', 'wood', 'stone', 'gold'] as $res)
                                                            @php 
                                                                $rec = $contrib->{$res.'_received'};
                                                            @endphp
                                                            @if($rec > 0)
                                                                <div class="p-1 rounded bg-[#FAF5EA]/50 border border-[#E8DDC9]/30">
                                                                    <span class="block font-bold text-[#6B8079] uppercase text-[8px]">{{ $res }} Bersih</span>
                                                                    <span class="block font-bold text-[#2BB673] font-mono">{{ number_format($rec, 0, ',', '.') }}</span>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody class="divide-y divide-[#E8DDC9]/50">
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#5C6E6E] font-medium">
                                    Tidak ada data transaksi yang cocok dengan filter.
                                </td>
                            </tr>
                        </tbody>
                    @endforelse
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="p-6 border-t border-[#E8DDC9]">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
