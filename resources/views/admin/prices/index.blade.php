<x-app-layout>
    <x-slot name="header">
        Kelola Harga Resource
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-5">

        {{-- Kingdom Scope Selector --}}
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="p-4 border-b border-[#E8DDC9] bg-[#FAF5EA]">
                <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider">Pilih Scope Harga</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Pilih <strong>Global</strong> untuk harga default semua kingdom, atau pilih kingdom tertentu untuk harga spesifik.</p>
            </div>
            <div class="p-4 flex flex-wrap gap-2">
                {{-- Global Tab --}}
                <a href="{{ route('admin.prices.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-lg border transition-all
                          {{ is_null($selectedKingdomId) ? 'bg-[#0E3D40] text-white border-[#0E3D40]' : 'bg-white text-[#0E3D40] border-[#E8DDC9] hover:bg-[#FAF5EA]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5a17.92 17.92 0 01-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                    Global (Default)
                </a>
                {{-- Per-Kingdom Tabs --}}
                @foreach($kingdoms as $kd)
                    <a href="{{ route('admin.prices.index', ['kingdom_id' => $kd->id]) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-lg border transition-all
                              {{ $selectedKingdomId === $kd->id ? 'text-white border-transparent' : 'bg-white text-[#0E3D40] border-[#E8DDC9] hover:bg-[#FAF5EA]' }}"
                       @if($selectedKingdomId === $kd->id)
                           style="background-color: {{ $kd->color_hex }}; border-color: {{ $kd->color_hex }};"
                       @endif>
                        <span class="w-2 h-2 rounded-full inline-block" style="background-color: {{ $kd->color_hex }}"></span>
                        {{ $kd->name }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Price Form --}}
        <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
            <div class="mb-6 border-b border-[#E8DDC9] pb-3">
                <div class="flex items-center gap-2.5">
                    @if($selectedKingdom)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold text-white shadow-sm" style="background-color: {{ $selectedKingdom->color_hex }}">
                            {{ $selectedKingdom->name }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#0E3D40] text-white">
                            Global
                        </span>
                    @endif
                    <h3 class="text-lg text-[#0E3D40] font-bold">Pengaturan Harga Pasar</h3>
                </div>
                <p class="text-xs text-[#6B8079] mt-1.5">
                    @if($selectedKingdom)
                        Harga khusus untuk <strong>{{ $selectedKingdom->name }}</strong>. Jika tidak diset, kalkulator otomatis menggunakan harga <strong>Global</strong>.
                    @else
                        Harga <strong>Global</strong> — digunakan sebagai default untuk semua kingdom yang tidak memiliki harga sendiri.
                    @endif
                    Nilai IDR per <strong>1.000.000 (1 Juta)</strong> unit resource.
                </p>
            </div>

            <form action="{{ route('admin.prices.update') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="kingdom_id" value="{{ $selectedKingdomId ?? '' }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Food Price --}}
                    <div class="p-4 bg-emerald-50/20 rounded-xl border border-[#E8DDC9] space-y-2">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 inline-block"></span>
                            <label for="price_food" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Food (Makanan)</label>
                        </div>
                        <div class="relative rounded-lg shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm font-bold text-[#6B8079]">Rp</div>
                            <input type="number" name="food" id="price_food" step="0.01" min="0" value="{{ old('food', $prices['food'] ?? 0) }}" required
                                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-sm py-2 pl-9 pr-24 font-semibold">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[10px] font-bold text-[#6B8079]">/ 1 Juta RSS</div>
                        </div>
                        @error('food')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Wood Price --}}
                    <div class="p-4 bg-amber-50/10 rounded-xl border border-[#E8DDC9] space-y-2">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-3.5 h-3.5 rounded-full bg-amber-500 inline-block"></span>
                            <label for="price_wood" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Wood (Kayu)</label>
                        </div>
                        <div class="relative rounded-lg shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm font-bold text-[#6B8079]">Rp</div>
                            <input type="number" name="wood" id="price_wood" step="0.01" min="0" value="{{ old('wood', $prices['wood'] ?? 0) }}" required
                                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-sm py-2 pl-9 pr-24 font-semibold">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[10px] font-bold text-[#6B8079]">/ 1 Juta RSS</div>
                        </div>
                        @error('wood')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stone Price --}}
                    <div class="p-4 bg-slate-50/30 rounded-xl border border-[#E8DDC9] space-y-2">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-3.5 h-3.5 rounded-full bg-slate-500 inline-block"></span>
                            <label for="price_stone" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Stone (Batu)</label>
                        </div>
                        <div class="relative rounded-lg shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm font-bold text-[#6B8079]">Rp</div>
                            <input type="number" name="stone" id="price_stone" step="0.01" min="0" value="{{ old('stone', $prices['stone'] ?? 0) }}" required
                                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-sm py-2 pl-9 pr-24 font-semibold">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[10px] font-bold text-[#6B8079]">/ 1 Juta RSS</div>
                        </div>
                        @error('stone')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gold Price --}}
                    <div class="p-4 bg-yellow-50/10 rounded-xl border border-[#E8DDC9] space-y-2">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-3.5 h-3.5 rounded-full bg-yellow-500 inline-block"></span>
                            <label for="price_gold" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Gold (Emas)</label>
                        </div>
                        <div class="relative rounded-lg shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm font-bold text-[#6B8079]">Rp</div>
                            <input type="number" name="gold" id="price_gold" step="0.01" min="0" value="{{ old('gold', $prices['gold'] ?? 0) }}" required
                                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-sm py-2 pl-9 pr-24 font-semibold">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[10px] font-bold text-[#6B8079]">/ 1 Juta RSS</div>
                        </div>
                        @error('gold')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex justify-between items-center pt-4 border-t border-[#E8DDC9]">
                    @if($selectedKingdom)
                        <p class="text-[10px] text-[#5C6E6E]">
                            💡 Kosongkan field atau isi 0 jika ingin mengikuti harga Global.
                        </p>
                    @else
                        <p class="text-[10px] text-[#5C6E6E]">
                            💡 Harga Global digunakan ketika suatu kingdom tidak memiliki harga spesifik.
                        </p>
                    @endif
                    <button type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold text-white bg-[#2BB673] hover:bg-[#23945d] rounded-lg shadow-sm transition-colors focus:outline-none">
                        Simpan Harga
                    </button>
                </div>
            </form>
        </div>

        {{-- Overview Table: all kingdoms side-by-side --}}
        @if($kingdoms->isNotEmpty())
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="p-4 border-b border-[#E8DDC9] bg-[#FAF5EA]">
                <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider">Ringkasan Harga Semua Kingdom</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Perbandingan harga yang aktif (sudah termasuk fallback ke Global).</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAF5EA] border-b border-[#E8DDC9] text-[#5C6E6E] font-bold uppercase tracking-wider">
                            <th class="py-3 px-4">Resource</th>
                            <th class="py-3 px-4 text-right">
                                <span class="inline-flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-[#0E3D40]"></span> Global
                                </span>
                            </th>
                            @foreach($kingdoms as $kd)
                            <th class="py-3 px-4 text-right">
                                <span class="inline-flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $kd->color_hex }}"></span>
                                    {{ $kd->name }}
                                </span>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DDC9]/50">
                        @php
                            $resLabels = ['food' => '🌾 Food', 'wood' => '🪵 Wood', 'stone' => '🪨 Stone', 'gold' => '✨ Gold'];
                        @endphp
                        @foreach($resLabels as $resKey => $resLabel)
                        <tr class="hover:bg-[#FAF5EA]/35">
                            <td class="py-3 px-4 font-bold text-[#0E3D40]">{{ $resLabel }}</td>
                            {{-- Global price --}}
                            @php $globalPrice = \App\Models\ResourcePrice::getPrice($resKey, null); @endphp
                            <td class="py-3 px-4 text-right font-semibold text-[#0E3D40]">
                                Rp {{ number_format($globalPrice, 0, ',', '.') }}
                            </td>
                            {{-- Per-kingdom prices with fallback indicator --}}
                            @foreach($kingdoms as $kd)
                                @php
                                    $specificRow = \App\Models\ResourcePrice::where('resource', $resKey)->where('kingdom_id', $kd->id)->first();
                                    $effectivePrice = $specificRow ? (float)$specificRow->price_per_million : $globalPrice;
                                    $isCustom = $specificRow !== null;
                                @endphp
                                <td class="py-3 px-4 text-right">
                                    <span class="font-semibold {{ $isCustom ? 'text-[#0E3D40]' : 'text-[#5C6E6E] italic' }}">
                                        Rp {{ number_format($effectivePrice, 0, ',', '.') }}
                                    </span>
                                    @if(!$isCustom)
                                        <span class="text-[9px] text-[#9ECBB0] block">↳ pakai global</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</x-app-layout>
