<x-app-layout>
    <x-slot name="header">
        Catat Transaksi Manual
    </x-slot>

    <div class="max-w-6xl mx-auto py-6 px-4" x-data="{
        accounts: @js($accountsJson),
        prices: @js($pricesJson),
        toName: '{{ old('to_name', '') }}',
        sentAt: '{{ old('sent_at', now()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}',
        notes: '{{ old('notes', '') }}',
        selectedKingdom: '{{ old('kingdom', '') }}',
        searchQuery: '',
        
        selectedAccounts: {},
        resources: {},

        init() {
            this.accounts.forEach(acc => {
                this.selectedAccounts[acc.id] = false;
                this.resources[acc.id] = {
                    food: 0,
                    wood: 0,
                    stone: 0,
                    gold: 0
                };
            });

            @if(old('selected_accounts'))
                @foreach(old('selected_accounts') as $accId)
                    this.selectedAccounts[{{ $accId }}] = true;
                @endforeach
            @endif

            @if(old('resources'))
                @foreach(old('resources') as $accId => $res)
                    this.resources[{{ $accId }}] = {
                        food: {{ $res['food'] ?? 0 }},
                        wood: {{ $res['wood'] ?? 0 }},
                        stone: {{ $res['stone'] ?? 0 }},
                        gold: {{ $res['gold'] ?? 0 }}
                    };
                @endforeach
            @endif
        },

        get totalFood() {
            let sum = 0;
            this.accounts.forEach(acc => {
                if (this.selectedAccounts[acc.id]) {
                    sum += parseInt(this.resources[acc.id].food) || 0;
                }
            });
            return sum;
        },
        get totalWood() {
            let sum = 0;
            this.accounts.forEach(acc => {
                if (this.selectedAccounts[acc.id]) {
                    sum += parseInt(this.resources[acc.id].wood) || 0;
                }
            });
            return sum;
        },
        get totalStone() {
            let sum = 0;
            this.accounts.forEach(acc => {
                if (this.selectedAccounts[acc.id]) {
                    sum += parseInt(this.resources[acc.id].stone) || 0;
                }
            });
            return sum;
        },
        get totalGold() {
            let sum = 0;
            this.accounts.forEach(acc => {
                if (this.selectedAccounts[acc.id]) {
                    sum += parseInt(this.resources[acc.id].gold) || 0;
                }
            });
            return sum;
        },

        getAccountPrice(acc, res) {
            let kid = acc.kingdom_id;
            if (kid && this.prices.kingdoms && this.prices.kingdoms[kid]) {
                return this.prices.kingdoms[kid][res];
            }
            return this.prices.global[res];
        },

        getAccountValue(acc) {
            if (!this.selectedAccounts[acc.id]) return 0;
            let val = 0;
            let res = this.resources[acc.id];
            val += ((parseInt(res.food) || 0) / 1000000) * this.getAccountPrice(acc, 'food');
            val += ((parseInt(res.wood) || 0) / 1000000) * this.getAccountPrice(acc, 'wood');
            val += ((parseInt(res.stone) || 0) / 1000000) * this.getAccountPrice(acc, 'stone');
            val += ((parseInt(res.gold) || 0) / 1000000) * this.getAccountPrice(acc, 'gold');
            return Math.round(val);
        },

        get estimatedValue() {
            let val = 0;
            this.accounts.forEach(acc => {
                if (this.selectedAccounts[acc.id]) {
                    val += this.getAccountValue(acc);
                }
            });
            return val;
        },

        formatRp(val) {
            return 'Rp ' + Math.round(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        formatNumber(val) {
            if (val === '' || val === null || isNaN(val)) return '0';
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        shouldShowAccount(accId) {
            let acc = this.accounts.find(a => a.id === accId);
            if (!acc) return false;
            
            // Filter by kingdom
            if (this.selectedKingdom !== '' && acc.kingdom !== this.selectedKingdom) {
                return false;
            }
            // Filter by search query
            if (this.searchQuery.trim() !== '') {
                let q = this.searchQuery.toLowerCase();
                let matchName = acc.name.toLowerCase().includes(q);
                let matchOwner = acc.owner_name ? acc.owner_name.toLowerCase().includes(q) : false;
                if (!matchName && !matchOwner) {
                    return false;
                }
            }
            return true;
        },

        shouldShowOwner(accIds) {
            return accIds.some(id => this.shouldShowAccount(id));
        },

        selectAll() {
            this.accounts.forEach(acc => {
                if (this.shouldShowAccount(acc.id)) {
                    this.selectedAccounts[acc.id] = true;
                }
            });
        },

        deselectAll() {
            this.accounts.forEach(acc => {
                if (this.shouldShowAccount(acc.id)) {
                    this.selectedAccounts[acc.id] = false;
                }
            });
        }
    }">
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="bg-[#FAF5EA] px-6 py-4 border-b border-[#E8DDC9]">
                <h3 class="text-base font-bold text-[#0E3D40] uppercase tracking-wider flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#2BB673]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pencatatan Transaksi Manual (Multi-Akun)
                </h3>
                <p class="text-xs text-[#6B8079] mt-1">Catat transaksi pengiriman resource Net (Bersih) dari banyak akun game (bisa lintas pemilik) sekaligus.</p>
            </div>

            <form action="{{ route('transactions.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Upper Section: Metadata -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label for="to_name" class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-2">Nama Akun Penerima</label>
                        <input type="text" name="to_name" id="to_name" x-model="toName" required placeholder="Contoh: INDO-1 / Akun Utama"
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                        @error('to_name')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kingdom Filter / Input -->
                    <div>
                        <label for="kingdom" class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-2">Kingdom Penerima / Transaksi</label>
                        <select name="kingdom" id="kingdom" x-model="selectedKingdom"
                                class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                            <option value="">Semua Kingdom</option>
                            @foreach($kingdomsList as $kdName)
                                <option value="{{ $kdName }}">
                                    Kingdom {{ $kdName }}
                                </option>
                            @endforeach
                        </select>
                        @error('kingdom')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sent_at" class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-2">Tanggal & Waktu Pengiriman</label>
                        <input type="datetime-local" name="sent_at" id="sent_at" x-model="sentAt" required
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
                        @error('sent_at')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" x-model="notes" rows="1" placeholder="Catatan tambahan..."
                                  class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold py-2 px-3"></textarea>
                        @error('notes')
                            <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Lower Section: Accounts Checklist & Inputs -->
                <div class="border-t border-[#E8DDC9] pt-6 space-y-4">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h4 class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Pilih Akun Game & Input Resource Bersih</h4>
                        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                            <!-- Search box -->
                            <div class="relative w-full sm:w-64">
                                <input type="text" x-model="searchQuery" placeholder="Cari akun/pemilik..." 
                                       class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-xs py-1.5 pl-8 pr-3 font-semibold shadow-inner">
                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[#5C6E6E]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </span>
                            </div>
                            <!-- Centang/Hapus Centang -->
                            <div class="flex gap-2 text-xs font-semibold whitespace-nowrap">
                                <button type="button" @click="selectAll()"
                                        class="text-[10px] text-[#2BB673] hover:underline font-bold uppercase">Centang Semua</button>
                                <span class="text-[#E8DDC9]">|</span>
                                <button type="button" @click="deselectAll()"
                                        class="text-[10px] text-[#D9745A] hover:underline font-bold uppercase">Hapus Centang</button>
                            </div>
                        </div>
                    </div>
                    
                    @error('selected_accounts')
                        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-xs font-medium">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="overflow-hidden rounded-xl border border-[#E8DDC9] shadow-sm">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#FAF5EA] text-[#6B8079] border-b border-[#E8DDC9] font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-4 text-center w-12">Pilih</th>
                                    <th class="py-3 px-3 w-1/4">Nama Akun</th>
                                    <th class="py-3 px-3 text-right">Food Bersih</th>
                                    <th class="py-3 px-3 text-right">Wood Bersih</th>
                                    <th class="py-3 px-3 text-right">Stone Bersih</th>
                                    <th class="py-3 px-3 text-right">Gold Bersih</th>
                                    <th class="py-3 px-4 text-right">Estimasi Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E8DDC9]/50">
                                @foreach($groupedAccounts as $ownerName => $accounts)
                                    <tr x-show="shouldShowOwner([{{ implode(',', $accounts->pluck('id')->toArray()) }}])" class="bg-[#FAF5EA]/55 text-[#0E3D40] font-bold border-b border-[#E8DDC9]/70" x-cloak>
                                        <td colspan="7" class="py-2 px-4 uppercase tracking-wider text-[9px] text-[#6B8079]">
                                            Pemilik: {{ $ownerName }}
                                        </td>
                                    </tr>
                                    @foreach($accounts as $acc)
                                        <tr x-show="shouldShowAccount({{ $acc->id }})" class="hover:bg-[#FAF5EA]/20 transition-colors" :class="selectedAccounts[{{ $acc->id }}] ? 'bg-[#2BB673]/5' : ''" x-cloak>
                                            <!-- Checkbox -->
                                            <td class="py-2.5 px-4 text-center">
                                                <input type="checkbox" name="selected_accounts[]" value="{{ $acc->id }}"
                                                       x-model="selectedAccounts[{{ $acc->id }}]"
                                                       class="rounded border-[#E8DDC9] text-[#2BB673] focus:ring-[#2BB673]/20">
                                            </td>
                                            
                                            <!-- Account Info -->
                                            <td class="py-2.5 px-3">
                                                <div class="font-bold text-[#0E3D40]">{{ $acc->name }}</div>
                                                <div class="flex items-center gap-1.5 mt-0.5 text-[9px] text-[#6B8079] font-semibold uppercase">
                                                    <span>{{ $acc->type }}</span>
                                                    <span>•</span>
                                                    <span>K: {{ $acc->kingdom ?: 'N/A' }}</span>
                                                </div>
                                            </td>

                                            <!-- Food Net -->
                                            <td class="py-2.5 px-3">
                                                <div x-data="{
                                                    displayVal: '',
                                                    init() {
                                                        this.displayVal = resources[{{ $acc->id }}].food > 0 ? resources[{{ $acc->id }}].food.toLocaleString('id-ID') : '';
                                                        this.$watch('resources[{{ $acc->id }}].food', (v) => { this.displayVal = v > 0 ? v.toLocaleString('id-ID') : ''; });
                                                    }
                                                }">
                                                    <input type="text" placeholder="0" x-model="displayVal"
                                                           :disabled="!selectedAccounts[{{ $acc->id }}]"
                                                           @focus="displayVal = resources[{{ $acc->id }}].food > 0 ? resources[{{ $acc->id }}].food.toString() : ''"
                                                           @blur="resources[{{ $acc->id }}].food = displayVal.replace(/\D/g, '') === '' ? 0 : parseInt(displayVal.replace(/\D/g, '')); displayVal = resources[{{ $acc->id }}].food > 0 ? resources[{{ $acc->id }}].food.toLocaleString('id-ID') : ''"
                                                           class="w-full text-xs font-semibold rounded text-right border-[#E8DDC9] focus:border-[#2BB673] focus:ring-[#2BB673]/20 py-1 px-2 disabled:opacity-50 disabled:bg-gray-50 disabled:cursor-not-allowed">
                                                    <input type="hidden" name="resources[{{ $acc->id }}][food]" :value="resources[{{ $acc->id }}].food" :disabled="!selectedAccounts[{{ $acc->id }}]">
                                                </div>
                                                @error("resources.{$acc->id}.food")
                                                    <p class="text-[10px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                                                @enderror
                                            </td>

                                            <!-- Wood Net -->
                                            <td class="py-2.5 px-3">
                                                <div x-data="{
                                                    displayVal: '',
                                                    init() {
                                                        this.displayVal = resources[{{ $acc->id }}].wood > 0 ? resources[{{ $acc->id }}].wood.toLocaleString('id-ID') : '';
                                                        this.$watch('resources[{{ $acc->id }}].wood', (v) => { this.displayVal = v > 0 ? v.toLocaleString('id-ID') : ''; });
                                                    }
                                                }">
                                                    <input type="text" placeholder="0" x-model="displayVal"
                                                           :disabled="!selectedAccounts[{{ $acc->id }}]"
                                                           @focus="displayVal = resources[{{ $acc->id }}].wood > 0 ? resources[{{ $acc->id }}].wood.toString() : ''"
                                                           @blur="resources[{{ $acc->id }}].wood = displayVal.replace(/\D/g, '') === '' ? 0 : parseInt(displayVal.replace(/\D/g, '')); displayVal = resources[{{ $acc->id }}].wood > 0 ? resources[{{ $acc->id }}].wood.toLocaleString('id-ID') : ''"
                                                           class="w-full text-xs font-semibold rounded text-right border-[#E8DDC9] focus:border-[#2BB673] focus:ring-[#2BB673]/20 py-1 px-2 disabled:opacity-50 disabled:bg-gray-50 disabled:cursor-not-allowed">
                                                    <input type="hidden" name="resources[{{ $acc->id }}][wood]" :value="resources[{{ $acc->id }}].wood" :disabled="!selectedAccounts[{{ $acc->id }}]">
                                                </div>
                                                @error("resources.{$acc->id}.wood")
                                                    <p class="text-[10px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                                                @enderror
                                            </td>

                                            <!-- Stone Net -->
                                            <td class="py-2.5 px-3">
                                                <div x-data="{
                                                    displayVal: '',
                                                    init() {
                                                        this.displayVal = resources[{{ $acc->id }}].stone > 0 ? resources[{{ $acc->id }}].stone.toLocaleString('id-ID') : '';
                                                        this.$watch('resources[{{ $acc->id }}].stone', (v) => { this.displayVal = v > 0 ? v.toLocaleString('id-ID') : ''; });
                                                    }
                                                }">
                                                    <input type="text" placeholder="0" x-model="displayVal"
                                                           :disabled="!selectedAccounts[{{ $acc->id }}]"
                                                           @focus="displayVal = resources[{{ $acc->id }}].stone > 0 ? resources[{{ $acc->id }}].stone.toString() : ''"
                                                           @blur="resources[{{ $acc->id }}].stone = displayVal.replace(/\D/g, '') === '' ? 0 : parseInt(displayVal.replace(/\D/g, '')); displayVal = resources[{{ $acc->id }}].stone > 0 ? resources[{{ $acc->id }}].stone.toLocaleString('id-ID') : ''"
                                                           class="w-full text-xs font-semibold rounded text-right border-[#E8DDC9] focus:border-[#2BB673] focus:ring-[#2BB673]/20 py-1 px-2 disabled:opacity-50 disabled:bg-gray-50 disabled:cursor-not-allowed">
                                                    <input type="hidden" name="resources[{{ $acc->id }}][stone]" :value="resources[{{ $acc->id }}].stone" :disabled="!selectedAccounts[{{ $acc->id }}]">
                                                </div>
                                                @error("resources.{$acc->id}.stone")
                                                    <p class="text-[10px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                                                @enderror
                                            </td>

                                            <!-- Gold Net -->
                                            <td class="py-2.5 px-3">
                                                <div x-data="{
                                                    displayVal: '',
                                                    init() {
                                                        this.displayVal = resources[{{ $acc->id }}].gold > 0 ? resources[{{ $acc->id }}].gold.toLocaleString('id-ID') : '';
                                                        this.$watch('resources[{{ $acc->id }}].gold', (v) => { this.displayVal = v > 0 ? v.toLocaleString('id-ID') : ''; });
                                                    }
                                                }">
                                                    <input type="text" placeholder="0" x-model="displayVal"
                                                           :disabled="!selectedAccounts[{{ $acc->id }}]"
                                                           @focus="displayVal = resources[{{ $acc->id }}].gold > 0 ? resources[{{ $acc->id }}].gold.toString() : ''"
                                                           @blur="resources[{{ $acc->id }}].gold = displayVal.replace(/\D/g, '') === '' ? 0 : parseInt(displayVal.replace(/\D/g, '')); displayVal = resources[{{ $acc->id }}].gold > 0 ? resources[{{ $acc->id }}].gold.toLocaleString('id-ID') : ''"
                                                           class="w-full text-xs font-semibold rounded text-right border-[#E8DDC9] focus:border-[#2BB673] focus:ring-[#2BB673]/20 py-1 px-2 disabled:opacity-50 disabled:bg-gray-50 disabled:cursor-not-allowed">
                                                    <input type="hidden" name="resources[{{ $acc->id }}][gold]" :value="resources[{{ $acc->id }}].gold" :disabled="!selectedAccounts[{{ $acc->id }}]">
                                                </div>
                                                @error("resources.{$acc->id}.gold")
                                                    <p class="text-[10px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                                                @enderror
                                            </td>

                                            <!-- Estimated value per account -->
                                            <td class="py-2.5 px-4 text-right font-bold text-[#0E3D40] whitespace-nowrap"
                                                x-text="formatRp(getAccountValue({{ json_encode($acc) }}))">
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Summary Panel reaktif di bagian bawah -->
                <div class="border-t border-[#E8DDC9] pt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-5 rounded-xl border border-[#E8DDC9] shadow-sm space-y-4">
                        <h4 class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#2BB673]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Total Bersih yang Dikirim
                        </h4>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                                <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Total Food</span>
                                <div class="font-extrabold text-emerald-800 text-sm font-mono" x-text="formatNumber(totalFood)"></div>
                            </div>
                            <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                                <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Total Wood</span>
                                <div class="font-extrabold text-amber-800 text-sm font-mono" x-text="formatNumber(totalWood)"></div>
                            </div>
                            <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                                <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Total Stone</span>
                                <div class="font-extrabold text-slate-800 text-sm font-mono" x-text="formatNumber(totalStone)"></div>
                            </div>
                            <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                                <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Total Gold</span>
                                <div class="font-extrabold text-yellow-700 text-sm font-mono" x-text="formatNumber(totalGold)"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between">
                        <!-- Valuation Card -->
                        <div class="p-5 bg-[#7A9A95]/15 border border-[#7A9A95] rounded-xl flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-[#4E6763] uppercase tracking-wider block mb-0.5">Estimasi Nilai Total</span>
                                <span class="text-[10px] text-[#6B8079] font-medium">Gabungan seluruh akun terpilih</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xl font-extrabold text-[#234E49] font-mono whitespace-nowrap" x-text="formatRp(estimatedValue)"></span>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-between items-center mt-6">
                            <a href="{{ route('transactions.index') }}" 
                               class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center justify-center px-5 py-2.5 text-xs font-extrabold text-white bg-[#2BB673] hover:bg-[#23945d] rounded-xl shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-[#2BB673]/50">
                                Simpan Transaksi
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
