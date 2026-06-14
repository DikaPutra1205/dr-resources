<div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden animate-fadeIn">
    <div class="bg-[#FAF5EA] px-4 py-3 border-b border-[#E8DDC9] flex justify-between items-center">
        <h3 class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-[#2BB673]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            Rencana Kontribusi Akun
        </h3>
        <span class="px-2 py-0.5 text-[10px] font-bold bg-[#2BB673]/10 text-[#2BB673] rounded-full">
            {{ count($results) }} Akun
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-[#FAF5EA]/50 border-b border-[#E8DDC9] text-[#6B8079] font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-2.5 px-3">Akun & Pemilik</th>
                    <th class="py-2.5 px-3 text-right">Food (Bersih)</th>
                    <th class="py-2.5 px-3 text-right">Wood (Bersih)</th>
                    <th class="py-2.5 px-3 text-right">Stone (Bersih)</th>
                    <th class="py-2.5 px-3 text-right">Gold (Bersih)</th>
                    <th class="py-2.5 px-3 text-center">Trip</th>
                    <th class="py-2.5 px-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8DDC9]/60">
                @forelse($results as $index => $resData)
                    @php
                        $acc = $resData['account'];
                        $taxRatePercent = round($resData['tax_rate'] * 100);
                        
                        $foodGross = $resData['resources']['food']['required_gross'] ?? 0;
                        $foodNet = $resData['resources']['food']['required_net'] ?? 0;
                        $woodGross = $resData['resources']['wood']['required_gross'] ?? 0;
                        $woodNet = $resData['resources']['wood']['required_net'] ?? 0;
                        $stoneGross = $resData['resources']['stone']['required_gross'] ?? 0;
                        $stoneNet = $resData['resources']['stone']['required_net'] ?? 0;
                        $goldGross = $resData['resources']['gold']['required_gross'] ?? 0;
                        $goldNet = $resData['resources']['gold']['required_net'] ?? 0;

                        $tripsFood = $resData['resources']['food']['trips'] ?? 0;
                        $tripsWood = $resData['resources']['wood']['trips'] ?? 0;
                        $tripsStone = $resData['resources']['stone']['trips'] ?? 0;
                        $tripsGold = $resData['resources']['gold']['trips'] ?? 0;
                        
                        $totalTrips = max($tripsFood, $tripsWood, $tripsStone, $tripsGold);

                        $tripBreakdown = \App\Models\TransactionContribution::calculateTripBreakdown(
                            $resData['capacity_per_trip'],
                            $resData['tax_rate'],
                            $foodGross,
                            $woodGross,
                            $stoneGross,
                            $goldGross
                        );
                    @endphp
                    <tr wire:key="results-row-{{ $mode }}-{{ $acc->id }}" class="hover:bg-[#FAF5EA]/20 transition-colors">
                        <td class="py-2.5 px-3">
                            <div class="font-bold text-[#0E3D40] text-xs">{{ $acc->name }}</div>
                            <div class="flex items-center gap-1.5 mt-0.5 text-[10px]">
                                <span class="px-1 py-0.1 rounded text-[8px] font-bold uppercase tracking-wider bg-[#0E3D40]/10 text-[#0E3D40]">
                                    {{ $acc->type }}
                                </span>
                                <span class="text-[#6B8079] font-medium">
                                    {{ $acc->user ? $acc->user->name : 'N/A' }}
                                </span>
                                <span class="text-[#E8DDC9]">|</span>
                                <span class="text-[#5C6E6E]">
                                    K: {{ $acc->kingdom ?: 'N/A' }}
                                </span>
                                <span class="text-[#E8DDC9]">|</span>
                                <span class="text-[#D9745A] font-bold">
                                    Pajak: {{ $taxRatePercent }}%
                                </span>
                            </div>
                        </td>
                        <!-- Food -->
                        <td class="py-2.5 px-3 text-right whitespace-nowrap font-medium font-mono">
                            @if($foodNet > 0)
                                <span class="text-emerald-700 font-bold block">{{ number_format($foodNet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-[#6B8079]/75 block">Gross: {{ number_format($foodGross, 0, ',', '.') }}</span>
                            @else
                                <span class="text-[#6B8079]/30">-</span>
                            @endif
                        </td>
                        <!-- Wood -->
                        <td class="py-2.5 px-3 text-right whitespace-nowrap font-medium font-mono">
                            @if($woodNet > 0)
                                <span class="text-amber-700 font-bold block">{{ number_format($woodNet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-[#6B8079]/75 block">Gross: {{ number_format($woodGross, 0, ',', '.') }}</span>
                            @else
                                <span class="text-[#6B8079]/30">-</span>
                            @endif
                        </td>
                        <!-- Stone -->
                        <td class="py-2.5 px-3 text-right whitespace-nowrap font-medium font-mono">
                            @if($stoneNet > 0)
                                <span class="text-slate-700 font-bold block">{{ number_format($stoneNet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-[#6B8079]/75 block">Gross: {{ number_format($stoneGross, 0, ',', '.') }}</span>
                            @else
                                <span class="text-[#6B8079]/30">-</span>
                            @endif
                        </td>
                        <!-- Gold -->
                        <td class="py-2.5 px-3 text-right whitespace-nowrap font-medium font-mono">
                            @if($goldNet > 0)
                                <span class="text-yellow-700 font-bold block">{{ number_format($goldNet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-[#6B8079]/75 block">Gross: {{ number_format($goldGross, 0, ',', '.') }}</span>
                            @else
                                <span class="text-[#6B8079]/30">-</span>
                            @endif
                        </td>
                        <!-- Trips -->
                        <td class="py-2.5 px-3 text-center whitespace-nowrap font-bold text-[#0E3D40]">
                            {{ $totalTrips }}
                        </td>
                        <!-- Details Modal Trigger -->
                        <td class="py-2.5 px-3 text-center">
                            @if($totalTrips > 0)
                                <button type="button" @click="activeTripDetails = @js($tripBreakdown); showTripModal = true" 
                                        class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded border border-[#E8DDC9] hover:bg-[#FAF5EA] text-[#0E3D40] font-bold text-[10px] transition-colors focus:outline-none">
                                    Detail Trip
                                </button>
                            @else
                                <span class="text-[#6B8079]/30">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-[#6B8079] font-medium text-xs">
                            Tidak ada data rencana kontribusi. Silakan isi target atau pilih pengirim/akun terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
