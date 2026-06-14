<x-app-layout>
    <x-slot name="header">
        Ringkasan Dashboard
    </x-slot>

    <div x-data="{
        activeKingdom: 'all',
        prices: @js($pricesJson),
        accounts: @js($accountsJson),
        editing: { accId: null, resource: null },
        tempVal: '',
        saving: {},
        success: {},
        searchQuery: '',

        formatTempInput() {
            let clean = this.tempVal.replace(/\D/g, '');
            this.tempVal = clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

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

        get totalFood() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.food), 0);
        },
        get totalWood() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.wood), 0);
        },
        get totalStone() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.stone), 0);
        },
        get totalGold() {
            return this.filteredAccounts.reduce((sum, acc) => sum + parseInt(acc.gold), 0);
        },

        getAccountPrice(acc, resource) {
            let kid = acc.kingdom_id;
            if (kid && this.prices.kingdoms && this.prices.kingdoms[kid]) {
                return this.prices.kingdoms[kid][resource];
            }
            return this.prices.global[resource];
        },

        getAccountValue(acc) {
            let val = 0;
            val += (acc.food * this.getAccountPrice(acc, 'food')) / 1000000;
            val += (acc.wood * this.getAccountPrice(acc, 'wood')) / 1000000;
            val += (acc.stone * this.getAccountPrice(acc, 'stone')) / 1000000;
            val += (acc.gold * this.getAccountPrice(acc, 'gold')) / 1000000;
            return val;
        },

        get totalFoodValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.food * this.getAccountPrice(acc, 'food')) / 1000000, 0);
        },
        get totalWoodValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.wood * this.getAccountPrice(acc, 'wood')) / 1000000, 0);
        },
        get totalStoneValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.stone * this.getAccountPrice(acc, 'stone')) / 1000000, 0);
        },
        get totalGoldValue() {
            return this.filteredAccounts.reduce((sum, acc) => sum + (acc.gold * this.getAccountPrice(acc, 'gold')) / 1000000, 0);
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
        },

        startEdit(accId, resource, val) {
            let acc = this.accounts.find(a => a.id === accId);
            if (!acc || !acc.can_edit) return;
            this.editing = { accId, resource };
            this.tempVal = this.formatNumber(val);
            this.$nextTick(() => {
                let el = document.getElementById(`input-${accId}-${resource}`);
                if (el) {
                    el.focus();
                    el.select();
                }
            });
        },

        saveEdit(accId, resource) {
            if (this.editing.accId !== accId || this.editing.resource !== resource) return;
            
            let rawVal = parseInt(this.tempVal.replace(/\./g, '')) || 0;
            if (rawVal < 0) rawVal = 0;

            let acc = this.accounts.find(a => a.id === accId);
            if (acc[resource] === rawVal) {
                this.editing = { accId: null, resource: null };
                return;
            }

            let key = `${accId}-${resource}`;
            this.saving[key] = true;
            this.editing = { accId: null, resource: null };

            fetch(`/accounts/${accId}/stock/${resource}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ value: rawVal })
            })
            .then(res => res.json())
            .then(data => {
                this.saving[key] = false;
                if (data.success) {
                    acc[resource] = data.value;
                    this.success[key] = true;
                    setTimeout(() => {
                        this.success[key] = false;
                    }, 1500);
                } else {
                    alert(data.error || 'Terjadi kesalahan saat memperbarui stok.');
                }
            })
            .catch(err => {
                this.saving[key] = false;
                console.error(err);
                alert('Gagal menghubungi server.');
            });
        }
    }" class="space-y-6">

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
                        <p class="text-[10px] text-[#5C6E6E]">Tampilkan data statistik dan persediaan berdasarkan pemilik game account.</p>
                    </div>
                </div>
                <form action="{{ route('dashboard') }}" method="GET" class="flex gap-3 items-center">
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
                        <a href="{{ route('dashboard') }}" class="text-xs text-[#D9745A] font-bold hover:underline">Reset</a>
                    @endif
                </form>
            </div>
        @endif

        <!-- Tab Navigasi Per Kingdom -->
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

        <!-- Cards Statistik Akun atas tab aktif -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Jumlah Akun</span>
                    <span class="text-2xl font-bold text-[#0E3D40]" x-text="filteredAccounts.length"></span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#FAF5EA] flex items-center justify-center text-[#0E3D40]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 005.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Akun Main</span>
                    <span class="text-2xl font-bold text-[#0E3D40]" x-text="filteredAccounts.filter(acc => acc.type === 'main').length"></span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#FAF5EA] flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Akun Farm</span>
                    <span class="text-2xl font-bold text-[#0E3D40]" x-text="filteredAccounts.filter(acc => acc.type === 'farm').length"></span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#FAF5EA] flex items-center justify-center text-amber-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- 5 Kotak Ringkasan Total Resources per Kingdom Aktif -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Food -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Total Food
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalFood)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalFoodValue)"></span>
            </div>

            <!-- Wood -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Total Wood
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalWood)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalWoodValue)"></span>
            </div>

            <!-- Stone -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-slate-500"></span> Total Stone
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalStone)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalStoneValue)"></span>
            </div>

            <!-- Gold -->
            <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm">
                <span class="block text-[10px] font-bold text-[#5C6E6E] uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Total Gold
                </span>
                <span class="text-lg font-bold text-[#0E3D40] block" x-text="formatNumber(totalGold)"></span>
                <span class="text-xs text-[#5C6E6E] mt-1 block" x-text="formatRp(totalGoldValue)"></span>
            </div>

            <!-- Sage Green Grand Total -->
            <div class="bg-[#2BB673]/10 p-4 rounded-xl border border-[#2BB673]/30 flex flex-col justify-between">
                <span class="block text-[10px] font-bold text-[#0E3D40] uppercase tracking-wider">TOTAL KESELURUHAN</span>
                <span class="text-xl font-bold text-[#0E3D40] mt-1" x-text="formatRp(grandTotalValue)"></span>
                <span class="text-[9px] text-[#5C6E6E] mt-1 block">Gabungan nilai semua resource</span>
            </div>
        </div>

        <!-- Tabel Stok Resource (Full Width) -->
        <div class="bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E8DDC9] flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#FAF5EA]/30 gap-4">
                <div>
                    <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider">Stok Resource Akun Game</h3>
                    <p class="text-xs text-[#5C6E6E] mt-0.5">Klik pada cell angka untuk mengedit stok secara langsung (jika milik Anda/Admin).</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                    <div class="relative w-full sm:w-64">
                        <input type="text" x-model="searchQuery" placeholder="Cari nama akun/pemilik..." 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-white text-xs py-1.5 pl-8 pr-3 font-semibold shadow-inner">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[#5C6E6E]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>
                    <a href="{{ route('game-accounts.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white btn-premium-primary rounded-lg shadow-sm transition-colors whitespace-nowrap">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7-7H5" />
                        </svg>
                        Tambah Akun
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#FAF5EA] text-[#5C6E6E] border-b border-[#E8DDC9] font-bold">
                            <th class="py-3 px-4 uppercase tracking-wider w-1/6 whitespace-nowrap">Akun</th>
                            <th class="py-3 px-3 uppercase tracking-wider w-1/12 whitespace-nowrap">Pemilik</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">Tipe</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">Kingdom</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">TP/SH Lvl</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Food</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Wood</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Stone</th>
                            <th class="py-3 px-3 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Gold</th>
                            <th class="py-3 px-4 uppercase tracking-wider text-right w-1/12 whitespace-nowrap">Estimasi Nilai</th>
                            <th class="py-3 px-4 uppercase tracking-wider text-center w-[8%] whitespace-nowrap">Aksi</th>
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
 
                                <!-- TP/SH Levels -->
                                <td class="py-3 px-3 text-center text-[#5C6E6E] font-medium whitespace-nowrap" 
                                    x-text="'Lvl ' + acc.trading_post_level + '/' + acc.storehouse_level">
                                </td>
 
                                <!-- Food stock cell -->
                                <td @click="startEdit(acc.id, 'food', acc.food)" 
                                    :class="acc.can_edit ? 'cursor-pointer hover:bg-emerald-50/50' : ''"
                                    class="py-3 px-3 text-right font-medium text-emerald-700 bg-emerald-50/5 relative transition-colors whitespace-nowrap">
                                    
                                    <div class="flex items-center justify-end gap-1">
                                        <!-- Show spinner when saving -->
                                        <template x-if="saving[acc.id + '-food']">
                                            <svg class="animate-spin h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
 
                                        <!-- Edit mode -->
                                        <template x-if="editing.accId === acc.id && editing.resource === 'food'">
                                            <div class="flex items-center gap-1 w-full justify-end" @click.stop>
                                                <input :id="'input-' + acc.id + '-food'" 
                                                       type="text" 
                                                       x-model="tempVal"
                                                       @input="formatTempInput()"
                                                       @keydown.enter="saveEdit(acc.id, 'food')"
                                                       @keydown.escape="editing = { accId: null, resource: null }"
                                                       class="w-24 text-xs text-right font-semibold border-[#2BB673] focus:ring-[#2BB673]/20 py-0.5 px-1 rounded bg-white shadow-sm">
                                                <button type="button" @click.stop="saveEdit(acc.id, 'food')" class="p-0.5 text-emerald-600 hover:text-emerald-800 bg-emerald-50 rounded border border-emerald-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click.stop="editing = { accId: null, resource: null }" class="p-0.5 text-red-600 hover:text-red-800 bg-red-50 rounded border border-red-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </template>
 
                                        <!-- Display mode -->
                                        <template x-if="!(editing.accId === acc.id && editing.resource === 'food')">
                                            <span x-text="formatNumber(acc.food)" 
                                                  :class="success[acc.id + '-food'] ? 'bg-green-100 text-green-800 rounded px-1 transition-all' : ''">
                                            </span>
                                        </template>
                                    </div>
                                </td>
 
                                <!-- Wood stock cell -->
                                <td @click="startEdit(acc.id, 'wood', acc.wood)" 
                                    :class="acc.can_edit ? 'cursor-pointer hover:bg-amber-50/50' : ''"
                                    class="py-3 px-3 text-right font-medium text-amber-800 bg-amber-50/5 relative transition-colors whitespace-nowrap">
                                    
                                    <div class="flex items-center justify-end gap-1">
                                        <template x-if="saving[acc.id + '-wood']">
                                            <svg class="animate-spin h-3.5 w-3.5 text-amber-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="editing.accId === acc.id && editing.resource === 'wood'">
                                            <div class="flex items-center gap-1 w-full justify-end" @click.stop>
                                                <input :id="'input-' + acc.id + '-wood'" 
                                                       type="text" 
                                                       x-model="tempVal"
                                                       @input="formatTempInput()"
                                                       @keydown.enter="saveEdit(acc.id, 'wood')"
                                                       @keydown.escape="editing = { accId: null, resource: null }"
                                                       class="w-24 text-xs text-right font-semibold border-[#2BB673] focus:ring-[#2BB673]/20 py-0.5 px-1 rounded bg-white shadow-sm">
                                                <button type="button" @click.stop="saveEdit(acc.id, 'wood')" class="p-0.5 text-emerald-600 hover:text-emerald-800 bg-emerald-50 rounded border border-emerald-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click.stop="editing = { accId: null, resource: null }" class="p-0.5 text-red-600 hover:text-red-800 bg-red-50 rounded border border-red-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </template>
                                        <template x-if="!(editing.accId === acc.id && editing.resource === 'wood')">
                                            <span x-text="formatNumber(acc.wood)"
                                                  :class="success[acc.id + '-wood'] ? 'bg-green-100 text-green-800 rounded px-1 transition-all' : ''">
                                            </span>
                                        </template>
                                    </div>
                                </td>
 
                                <!-- Stone stock cell -->
                                <td @click="startEdit(acc.id, 'stone', acc.stone)" 
                                    :class="acc.can_edit ? 'cursor-pointer hover:bg-slate-50/50' : ''"
                                    class="py-3 px-3 text-right font-medium text-slate-700 bg-slate-50/5 relative transition-colors whitespace-nowrap">
                                    
                                    <div class="flex items-center justify-end gap-1">
                                        <template x-if="saving[acc.id + '-stone']">
                                            <svg class="animate-spin h-3.5 w-3.5 text-slate-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="editing.accId === acc.id && editing.resource === 'stone'">
                                            <div class="flex items-center gap-1 w-full justify-end" @click.stop>
                                                <input :id="'input-' + acc.id + '-stone'" 
                                                       type="text" 
                                                       x-model="tempVal"
                                                       @input="formatTempInput()"
                                                       @keydown.enter="saveEdit(acc.id, 'stone')"
                                                       @keydown.escape="editing = { accId: null, resource: null }"
                                                       class="w-24 text-xs text-right font-semibold border-[#2BB673] focus:ring-[#2BB673]/20 py-0.5 px-1 rounded bg-white shadow-sm">
                                                <button type="button" @click.stop="saveEdit(acc.id, 'stone')" class="p-0.5 text-emerald-600 hover:text-emerald-800 bg-emerald-50 rounded border border-emerald-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click.stop="editing = { accId: null, resource: null }" class="p-0.5 text-red-600 hover:text-red-800 bg-red-50 rounded border border-red-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </template>
                                        <template x-if="!(editing.accId === acc.id && editing.resource === 'stone')">
                                            <span x-text="formatNumber(acc.stone)"
                                                  :class="success[acc.id + '-stone'] ? 'bg-green-100 text-green-800 rounded px-1 transition-all' : ''">
                                            </span>
                                        </template>
                                    </div>
                                </td>
 
                                <!-- Gold stock cell -->
                                <td @click="startEdit(acc.id, 'gold', acc.gold)" 
                                    :class="acc.can_edit ? 'cursor-pointer hover:bg-yellow-50/50' : ''"
                                    class="py-3 px-3 text-right font-medium text-yellow-600 bg-yellow-50/5 relative transition-colors whitespace-nowrap">
                                    
                                    <div class="flex items-center justify-end gap-1">
                                        <template x-if="saving[acc.id + '-gold']">
                                            <svg class="animate-spin h-3.5 w-3.5 text-yellow-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="editing.accId === acc.id && editing.resource === 'gold'">
                                            <div class="flex items-center gap-1 w-full justify-end" @click.stop>
                                                <input :id="'input-' + acc.id + '-gold'" 
                                                       type="text" 
                                                       x-model="tempVal"
                                                       @input="formatTempInput()"
                                                       @keydown.enter="saveEdit(acc.id, 'gold')"
                                                       @keydown.escape="editing = { accId: null, resource: null }"
                                                       class="w-24 text-xs text-right font-semibold border-[#2BB673] focus:ring-[#2BB673]/20 py-0.5 px-1 rounded bg-white shadow-sm">
                                                <button type="button" @click.stop="saveEdit(acc.id, 'gold')" class="p-0.5 text-emerald-600 hover:text-emerald-800 bg-emerald-50 rounded border border-emerald-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button" @click.stop="editing = { accId: null, resource: null }" class="p-0.5 text-red-600 hover:text-red-800 bg-red-50 rounded border border-red-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </template>
                                        <template x-if="!(editing.accId === acc.id && editing.resource === 'gold')">
                                            <span x-text="formatNumber(acc.gold)"
                                                  :class="success[acc.id + '-gold'] ? 'bg-green-100 text-green-800 rounded px-1 transition-all' : ''">
                                            </span>
                                        </template>
                                    </div>
                                </td>
 
                                <!-- Estimated value -->
                                <td class="py-3 px-4 text-right font-bold text-[#0E3D40] whitespace-nowrap" x-text="formatRp(getAccountValue(acc))"></td>
 
                                <!-- Actions -->
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <template x-if="acc.can_edit">
                                        <a :href="acc.edit_route" 
                                           class="inline-flex items-center gap-1 text-xs font-bold text-[#2BB673] hover:text-[#22995e] transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                            Edit
                                        </a>
                                    </template>
                                    <template x-if="!acc.can_edit">
                                        <span class="text-[10px] text-[#C4B7A6] font-semibold uppercase">Read-Only</span>
                                    </template>
                                </td>
                            </tr>
                        </template>
 
                        <!-- Empty state -->
                        <tr x-show="filteredAccounts.length === 0" style="display: none;">
                            <td colspan="11" class="py-8 text-center text-[#5C6E6E] font-medium">
                                Tidak ada akun game yang cocok dengan pencarian atau terdaftar pada kingdom ini.
                            </td>
                        </tr>
                    </tbody>
 
                    <!-- Sticky Totals Row -->
                    <tfoot>
                        <tr class="bg-[#FAF5EA]/50 font-bold border-t-2 border-[#E8DDC9] text-[#0E3D40]">
                            <td colspan="5" class="py-3 px-4 text-left font-bold uppercase tracking-wider text-[10px] whitespace-nowrap">TOTAL STOK AKTIF</td>
                            <td class="py-3 px-3 text-right font-bold bg-emerald-50/10 text-emerald-800 whitespace-nowrap" x-text="formatNumber(totalFood)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-amber-50/10 text-amber-900" x-text="formatNumber(totalWood)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-slate-50/10 text-slate-800 whitespace-nowrap" x-text="formatNumber(totalStone)"></td>
                            <td class="py-3 px-3 text-right font-bold bg-yellow-50/10 text-yellow-800 whitespace-nowrap" x-text="formatNumber(totalGold)"></td>
                            <td class="py-3 px-4 text-right font-bold bg-[#FAF5EA] text-[#0E3D40] text-sm whitespace-nowrap" x-text="formatRp(grandTotalValue)"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
