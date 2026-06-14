<x-app-layout>
    <x-slot name="header">
        Stok Bersih Resource (Aman & Siap Kirim)
    </x-slot>

    <div x-data="{
        activeKingdom: 'all',
        prices: @js($pricesJson),
        accounts: @js($accountsJson),
        searchQuery: '',

        get filteredAccounts() {
            let list = this.accounts;
            if (this.activeKingdom !== 'all') {
                list = list.filter(acc => acc.kingdom === this.activeKingdom);
            }
            if (this.searchQuery.trim() !== '') {
                let q = this.searchQuery.toLowerCase();
                list = list.filter(acc => 
                    acc.name.toLowerCase().includes(q) || 
                    (acc.owner_name && acc.owner_name.toLowerCase().includes(q))
                );
            }
            return list;
        },

        get totalFoodNet() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.food_net), 0);
        },
        get totalWoodNet() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.wood_net), 0);
        },
        get totalStoneNet() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.stone_net), 0);
        },
        get totalGoldNet() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.gold_net), 0);
        },

        getAccountPrice(acc, resource) {
            let kid = acc.kingdom_id;
            if (kid && this.prices.kingdoms && this.prices.kingdoms[kid]) {
                return this.prices.kingdoms[kid][resource];
            }
            return this.prices.global[resource];
        },

        getAccountNetValue(acc) {
            let val = 0;
            val += (acc.food_net * this.getAccountPrice(acc, 'food')) / 1000000;
            val += (acc.wood_net * this.getAccountPrice(acc, 'wood')) / 1000000;
            val += (acc.stone_net * this.getAccountPrice(acc, 'stone')) / 1000000;
            val += (acc.gold_net * this.getAccountPrice(acc, 'gold')) / 1000000;
            return val;
        },

        get totalFoodValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.food_net * this.getAccountPrice(acc, 'food')) / 1000000, 0);
        },
        get totalWoodValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.wood_net * this.getAccountPrice(acc, 'wood')) / 1000000, 0);
        },
        get totalStoneValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.stone_net * this.getAccountPrice(acc, 'stone')) / 1000000, 0);
        },
        get totalGoldValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.gold_net * this.getAccountPrice(acc, 'gold')) / 1000000, 0);
        },
        get grandTotalValue() {
            return this.totalFoodValue + this.totalWoodValue + this.totalStoneValue + this.totalGoldValue;
        },

        formatRp(val) {
            return 'Rp ' + Math.round(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        formatNumber(val) {
            if (val === '' || val === null || isNaN(val)) return '0';
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    }" class="space-y-6">

        <!-- Info Alert explaining calculations -->
        <div class="p-4 bg-[#0E3D40]/5 border border-[#E8DDC9] text-[#0E3D40] rounded-xl flex items-start gap-3 text-xs shadow-sm animate-fadeIn">
            <svg class="w-5 h-5 text-[#2BB673] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.083 1.083l-.042.02a.75.75 0 01-1.083-1.083zM12 8.25a.75.75 0 100-1.5.75.75 0 000 1.5zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="space-y-1">
                <span class="font-bold text-sm block">Tentang Rumus Stok Bersih</span>
                <p class="text-[#5C6E6E] leading-relaxed">
                    Halaman ini menampilkan jumlah resource yang **aman untuk dikirim dan sudah dikurangi pajak**.
                    Perhitungannya adalah: <code class="bg-white/80 border border-[#E8DDC9] px-1 py-0.5 rounded font-mono font-bold text-[#0E3D40]">Stok Bersih = (Stok Saat Ini - Proteksi Storehouse) / (1 + Rate Pajak Trading Post)</code>.
                    Resource di bawah kapasitas proteksi Storehouse tidak dapat ditransfer dan disimpan untuk keamanan akun.
                </p>
            </div>
        </div>

        <!-- Admin Owner Filter -->
        @if(auth()->user()->isAdmin())
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#0E3D40]/10 flex items-center justify-center text-[#0E3D40]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-[#0E3D40]">Filter Pemilik Akun (Admin Only)</h4>
                        <p class="text-[10px] text-[#5C6E6E]">Tampilkan data statistik stok bersih berdasarkan pemilik game account.</p>
                    </div>
                </div>
                <form action="{{ route('net-stock') }}" method="GET" class="flex gap-3 items-center">
                    <select name="user_id" onchange="this.form.submit()" 
                            class="rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-1.5 px-3">
                        <option value="">Semua Pengguna</option>
                        @foreach($usersList as $usr)
                            <option value="{{ $usr->id }}" {{ $filterUserId == $usr->id ? 'selected' : '' }}>
                                {{ $usr->name }} ({{ $usr->email }})
                            </option>
                        @endforeach
                    </select>
                    @if($filterUserId)
                        <a href="{{ route('net-stock') }}" class="text-xs text-[#D9745A] font-bold hover:underline">Reset</a>
                    @endif
                </form>
            </div>
        @endif

        <!-- Tab Navigation Per Kingdom -->
        <div class="flex flex-wrap gap-2 border-b border-[#E8DDC9] pb-3">
            <button type="button" @click="activeKingdom = 'all'"
                    :class="activeKingdom === 'all' ? 'bg-[#0E3D40] text-white' : 'bg-white text-[#5C6E6E] hover:bg-[#FAF5EA]/50'"
                    class="px-4 py-2 rounded-lg text-xs font-bold border border-[#E8DDC9] shadow-sm transition-all">
                Semua Kingdom
            </button>
            @foreach($kingdomTabs as $kTab)
                <button type="button" @click="activeKingdom = '{{ $kTab }}'"
                        :class="activeKingdom === '{{ $kTab }}' ? 'bg-[#0E3D40] text-white' : 'bg-white text-[#5C6E6E] hover:bg-[#FAF5EA]/50'"
                        class="px-4 py-2 rounded-lg text-xs font-bold border border-[#E8DDC9] shadow-sm transition-all">
                    Kingdom {{ $kTab }}
                </button>
            @endforeach
        </div>

        <!-- 5 Summary Boxes for Net Stocks -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Food Net -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Food (Bersih)
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalFoodNet)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalFoodValue)"></span>
            </div>

            <!-- Wood Net -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Wood (Bersih)
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalWoodNet)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalWoodValue)"></span>
            </div>

            <!-- Stone Net -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-500"></span> Stone (Bersih)
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalStoneNet)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalStoneValue)"></span>
            </div>

            <!-- Gold Net -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Gold (Bersih)
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalGoldNet)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalGoldValue)"></span>
            </div>

            <!-- Sage Green Grand Total -->
            <div class="bg-[#2BB673]/10 p-4 rounded-xl border border-[#2BB673]/30 flex flex-col justify-between">
                <span class="block text-[10px] font-bold text-[#0E3D40] uppercase tracking-wider">ESTIMASI TOTAL BERSIH</span>
                <span class="text-xl font-bold text-[#0E3D40] mt-1" x-text="formatRp(grandTotalValue)"></span>
                <span class="text-[9px] text-[#5C6E6E] mt-1 block">Gabungan nilai bersih yang dapat dikirim</span>
            </div>
        </div>

        <!-- Net Stock Table -->
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E8DDC9] flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#FAF5EA]/30 gap-4">
                <div>
                    <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider">Persediaan Stok Bersih</h3>
                    <p class="text-xs text-[#5C6E6E] mt-0.5">Daftar stok siap kirim setelah dikurangi proteksi Storehouse dan rate pajak Trading Post.</p>
                </div>
                <div class="relative w-full sm:w-64">
                    <input type="text" x-model="searchQuery" placeholder="Cari nama akun/pemilik..." 
                           class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-xs py-1.5 pl-8 pr-3 font-semibold shadow-inner">
                    <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[#5C6E6E]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FAF5EA] text-[#5C6E6E] border-b border-[#E8DDC9] font-bold">
                            <th class="py-3 px-4 uppercase tracking-wider w-1/5 whitespace-nowrap">Akun</th>
                            <th class="py-3 px-3 uppercase tracking-wider w-1/12 whitespace-nowrap">Pemilik</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">Tipe</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">Kingdom</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[12%] whitespace-nowrap">TP/SH (Pajak)</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-[11%] whitespace-nowrap">Food (Bersih)</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-[11%] whitespace-nowrap">Wood (Bersih)</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-[11%] whitespace-nowrap">Stone (Bersih)</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-[11%] whitespace-nowrap">Gold (Bersih)</th>
                            <th class="py-3 px-4 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Nilai Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DDC9]/50">
                        <template x-for="acc in filteredAccounts" :key="acc.id">
                            <tr class="hover:bg-[#FAF5EA]/20 transition-colors">
                                <!-- Account Name -->
                                <td class="py-3 px-4 font-bold text-[#0E3D40] whitespace-nowrap" x-text="acc.name"></td>
                                
                                <!-- Owner -->
                                <td class="py-3 px-3 text-[#5C6E6E] whitespace-nowrap" x-text="acc.owner_name"></td>
 
                                <!-- Type -->
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span :class="acc.type === 'main' ? 'bg-[#0E3D40]/10 text-[#0E3D40]' : 'bg-[#2BB673]/10 text-[#2BB673]'"
                                          class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-bold uppercase"
                                          x-text="acc.type">
                                    </span>
                                </td>
 
                                <!-- Kingdom -->
                                <td class="py-3 px-3 text-center font-semibold text-[#0E3D40] whitespace-nowrap" x-text="acc.kingdom"></td>
 
                                <!-- TP/SH levels (with tax rate) -->
                                <td class="py-3 px-3 text-center text-[#5C6E6E] font-medium whitespace-nowrap">
                                    <span x-text="'Lvl ' + acc.trading_post_level + '/' + acc.storehouse_level"></span>
                                    <span class="text-[9px] font-bold text-[#D9745A] block" x-text="'Pajak: ' + Math.round(acc.tax_rate * 100) + '%'"></span>
                                </td>

                                <!-- Food stock net -->
                                <td class="py-3 px-3 text-right bg-emerald-50/5 relative transition-colors whitespace-nowrap">
                                    <div class="font-bold text-emerald-800 font-mono" x-text="formatNumber(acc.food_net)"></div>
                                    <div class="text-[9px] text-[#6B8079]/70 font-mono block">
                                        Stok: <span x-text="formatNumber(acc.food)"></span> / Prot: <span x-text="formatNumber(acc.food_protection)"></span>
                                    </div>
                                </td>

                                <!-- Wood stock net -->
                                <td class="py-3 px-3 text-right bg-amber-50/5 relative transition-colors whitespace-nowrap">
                                    <div class="font-bold text-amber-800 font-mono" x-text="formatNumber(acc.wood_net)"></div>
                                    <div class="text-[9px] text-[#6B8079]/70 font-mono block">
                                        Stok: <span x-text="formatNumber(acc.wood)"></span> / Prot: <span x-text="formatNumber(acc.wood_protection)"></span>
                                    </div>
                                </td>

                                <!-- Stone stock net -->
                                <td class="py-3 px-3 text-right bg-slate-50/5 relative transition-colors whitespace-nowrap">
                                    <div class="font-bold text-slate-800 font-mono" x-text="formatNumber(acc.stone_net)"></div>
                                    <div class="text-[9px] text-[#6B8079]/70 font-mono block">
                                        Stok: <span x-text="formatNumber(acc.stone)"></span> / Prot: <span x-text="formatNumber(acc.stone_protection)"></span>
                                    </div>
                                </td>

                                <!-- Gold stock net -->
                                <td class="py-3 px-3 text-right bg-yellow-50/5 relative transition-colors whitespace-nowrap">
                                    <div class="font-bold text-yellow-700 font-mono" x-text="formatNumber(acc.gold_net)"></div>
                                    <div class="text-[9px] text-[#6B8079]/70 font-mono block">
                                        Stok: <span x-text="formatNumber(acc.gold)"></span> / Prot: <span x-text="formatNumber(acc.gold_protection)"></span>
                                    </div>
                                </td>

                                <!-- Estimated net value -->
                                <td class="py-3 px-4 text-right font-bold text-[#0E3D40] whitespace-nowrap" x-text="formatRp(getAccountNetValue(acc))"></td>
                            </tr>
                        </template>

                        <!-- Empty state -->
                        <tr x-show="filteredAccounts.length === 0" style="display: none;">
                            <td colspan="10" class="py-8 text-center text-[#5C6E6E] font-medium">
                                Tidak ada akun game yang cocok dengan pencarian atau terdaftar pada kingdom ini.
                            </td>
                        </tr>
                    </tbody>

                    <!-- Sticky Totals Row -->
                    <tfoot>
                        <tr class="bg-[#FAF5EA]/50 font-bold border-t-2 border-[#E8DDC9] text-[#0E3D40]">
                            <td colspan="5" class="py-3 px-4 text-left font-bold uppercase tracking-wider text-[10px] whitespace-nowrap">TOTAL BERSIH SEBENARNYA</td>
                            <td class="py-3 px-3 text-right font-bold bg-emerald-50/10 text-emerald-800 whitespace-nowrap" x-text="formatNumber(totalFoodNet)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-amber-50/10 text-amber-900" x-text="formatNumber(totalWoodNet)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-slate-50/10 text-slate-800 whitespace-nowrap" x-text="formatNumber(totalStoneNet)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-yellow-50/10 text-yellow-800 whitespace-nowrap" x-text="formatNumber(totalGoldNet)"></td>
                            <td class="py-3 px-4 text-right font-bold bg-[#FAF5EA] text-[#0E3D40] text-sm whitespace-nowrap" x-text="formatRp(grandTotalValue)"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
