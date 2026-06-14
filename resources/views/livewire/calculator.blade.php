<div class="space-y-6" x-data="{
    formatNumber(val) {
        if (val === '' || val === null || isNaN(val)) return '0';
        return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    },
    activeTripDetails: null,
    showTripModal: false
}">
    @php
        $flatAccountIds = [];
        foreach ($allAccounts as $userGroup => $accs) {
            foreach ($accs as $ac) {
                $flatAccountIds[] = (string) $ac->id;
            }
        }
    @endphp
    {{-- Kingdom Filter --}}
    <div class="bg-white p-4 rounded-xl border border-[#E8DDC9] shadow-sm flex items-center gap-4">
        <div class="flex items-center gap-2 text-xs font-bold text-[#5C6E6E] uppercase tracking-wider whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
            Filter Kingdom:
        </div>
        <select wire:model.live="selectedKingdomId"
                class="flex-1 max-w-xs rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm font-semibold">
            <option value="">-- Semua Kingdom --</option>
            @foreach($kingdoms as $kd)
                <option value="{{ $kd->id }}">{{ $kd->name }}</option>
            @endforeach
        </select>
        @if($selectedKingdomId)
            @php $activeKingdom = $kingdoms->firstWhere('id', $selectedKingdomId); @endphp
            @if($activeKingdom)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-white"
                      style="background-color: {{ $activeKingdom->color_hex }}">
                    {{ $activeKingdom->name }}
                </span>
            @endif
        @endif
        <p class="text-[10px] text-[#5C6E6E] ml-auto hidden md:block">Pilih kingdom untuk memfilter akun game yang tampil di semua tab kalkulator.</p>
    </div>

    <!-- Tab Switcher -->
    <div class="flex border-b border-[#E8DDC9] mb-4 overflow-x-auto">
        <button type="button" wire:click="$set('mode', 'single')"
                class="px-5 py-3 font-bold text-sm border-b-2 transition-all whitespace-nowrap
                {{ $mode === 'single'
                    ? 'border-[#2BB673] text-[#0E3D40]'
                    : 'border-transparent text-[#6B8079] hover:text-[#0E3D40]' }}">
            Kalkulator Anggota Tunggal
        </button>
        <button type="button" wire:click="$set('mode', 'accounts')"
                class="px-5 py-3 font-bold text-sm border-b-2 transition-all whitespace-nowrap
                {{ $mode === 'accounts'
                    ? 'border-[#2BB673] text-[#0E3D40]'
                    : 'border-transparent text-[#6B8079] hover:text-[#0E3D40]' }}">
            Kalkulator Pilihan Akun
        </button>
        <button type="button" wire:click="$set('mode', 'multi')"
                class="px-5 py-3 font-bold text-sm border-b-2 transition-all whitespace-nowrap
                {{ $mode === 'multi'
                    ? 'border-[#2BB673] text-[#0E3D40]'
                    : 'border-transparent text-[#6B8079] hover:text-[#0E3D40]' }}">
            Kalkulator Multi-Anggota (Proporsional)
        </button>
        <button type="button" wire:click="$set('mode', 'manual')"
                class="px-5 py-3 font-bold text-sm border-b-2 transition-all whitespace-nowrap
                {{ $mode === 'manual'
                    ? 'border-[#2BB673] text-[#0E3D40]'
                    : 'border-transparent text-[#6B8079] hover:text-[#0E3D40]' }}">
            Kalkulator Manual Per Akun
        </button>
    </div>

    <!-- TAB 1: SINGLE USER MODE -->
    @if($mode === 'single')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
            <!-- Inputs Panel -->
            <div class="lg:col-span-1 bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-5">
                <h3 class="text-lg text-[#0E3D40] font-bold border-b border-[#E8DDC9] pb-3">Parameter Transfer</h3>
                
                <!-- Select User -->
                <div>
                    <label for="user-select" class="block text-xs font-semibold text-[#6B8079] uppercase tracking-wider mb-2">Anggota Pengirim</label>
                    <select id="user-select" wire:model.live="selectedUserId" 
                            class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-sm">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($users as $usr)
                            <option value="{{ $usr->id }}">
                                {{ $usr->name }} ({{ $usr->gameAccounts->count() }} Akun)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 4 Resource Target Inputs -->
                <div class="space-y-4 border-t border-[#E8DDC9] pt-4">
                    <span class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1">Target Diterima (Bersih)</span>
                    
                    <!-- Food -->
                    <div x-data="{ 
                        rawVal: @entangle('targetFood').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-food" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Food
                        </label>
                        <input type="text" id="target-food" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Wood -->
                    <div x-data="{ 
                        rawVal: @entangle('targetWood').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-wood" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span> Wood
                        </label>
                        <input type="text" id="target-wood" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Stone -->
                    <div x-data="{ 
                        rawVal: @entangle('targetStone').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-stone" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-500 inline-block"></span> Stone
                        </label>
                        <input type="text" id="target-stone" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Gold -->
                    <div x-data="{ 
                        rawVal: @entangle('targetGold').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-gold" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 inline-block"></span> Gold
                        </label>
                        <input type="text" id="target-gold" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>
                </div>
            </div>

            <!-- Results Panel -->
            <div class="lg:col-span-2 space-y-6">
                @if(empty($selectedUserId))
                    <div class="bg-white p-12 rounded-xl border border-[#E8DDC9] text-center shadow-sm">
                        <svg class="w-12 h-12 text-[#6B8079] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <h4 class="text-lg font-bold text-[#0E3D40] mb-1">Pilih Anggota Pengirim</h4>
                        <p class="text-xs text-[#6B8079]">Pilih nama anggota pengirim di panel sebelah kiri untuk menghitung kalkulasi pengiriman resource.</p>
                    </div>
                @else
                    <!-- Warnings -->
                    @if(!empty($singleWarnings))
                        <div class="p-4 bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] rounded-lg space-y-1 text-xs animate-fadeIn">
                            <span class="font-bold block flex items-center gap-1.5 text-[#D9745A]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                Peringatan: Stok Tidak Cukup
                            </span>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach($singleWarnings as $warn)
                                    <li>{{ $warn }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Contributing Accounts Table -->
                    @include('livewire.partials.calculator-results-table', ['results' => $singleResults])

                    <!-- Totals & Save Form -->
                    @include('livewire.partials.calculator-save-form', ['totals' => $singleTotals])
                @endif
            </div>
        </div>

    <!-- TAB 2: CUSTOM CHECKLIST MODE -->
    @elseif($mode === 'accounts')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
            <!-- Left Panel -->
            <div class="lg:col-span-1 bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-5">
                <h3 class="text-lg text-[#0E3D40] font-bold border-b border-[#E8DDC9] pb-3">Parameter Transfer Akun</h3>

                <div class="space-y-4">
                    <span class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1">Target Diterima (Bersih)</span>
                    
                    <!-- Food -->
                    <div x-data="{ 
                        rawVal: @entangle('targetFoodAccounts').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-food-acc" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Food
                        </label>
                        <input type="text" id="target-food-acc" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Wood -->
                    <div x-data="{ 
                        rawVal: @entangle('targetWoodAccounts').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-wood-acc" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span> Wood
                        </label>
                        <input type="text" id="target-wood-acc" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Stone -->
                    <div x-data="{ 
                        rawVal: @entangle('targetStoneAccounts').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-stone-acc" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-500 inline-block"></span> Stone
                        </label>
                        <input type="text" id="target-stone-acc" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Gold -->
                    <div x-data="{ 
                        rawVal: @entangle('targetGoldAccounts').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-gold-acc" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 inline-block"></span> Gold
                        </label>
                        <input type="text" id="target-gold-acc" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 10.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>
                </div>

                <!-- Game Accounts Checkboxes -->
                <div class="border-t border-[#E8DDC9] pt-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-xs font-semibold text-[#6B8079] uppercase tracking-wider">Pilih Akun Game</label>
                        <div class="flex gap-2">

                            <button type="button" wire:click="$set('selectedAccountIds', {{ json_encode($flatAccountIds) }})" 
                                    class="text-[10px] text-[#2BB673] hover:underline font-bold uppercase">Semua</button>
                            <span class="text-[#E8DDC9]">|</span>
                            <button type="button" wire:click="$set('selectedAccountIds', [])" 
                                    class="text-[10px] text-[#D9745A] hover:underline font-bold uppercase">Hapus</button>
                        </div>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto space-y-4 border border-[#E8DDC9] rounded-lg p-3 bg-[#FAF5EA]/30">
                        @foreach($allAccounts as $userGroup => $accs)
                            <div class="space-y-1">
                                <span class="block text-[10px] font-bold text-[#0E3D40] uppercase tracking-wider border-b border-[#E8DDC9]/50 pb-0.5">{{ $userGroup }}</span>
                                @foreach($accs as $ac)
                                    <label wire:key="tab2-acc-{{ $ac->id }}" class="flex items-start gap-2.5 p-1 rounded hover:bg-[#FAF5EA] cursor-pointer transition-colors text-xs pl-2">
                                        <input type="checkbox" wire:model.live="selectedAccountIds" value="{{ $ac->id }}"
                                               class="rounded border-[#E8DDC9] text-[#2BB673] focus:ring-[#2BB673]/20 mt-0.5">
                                        <div class="flex-1">
                                            <div class="font-bold text-[#0E3D40]">{{ $ac->name }}</div>
                                            <div class="text-[9px] text-[#6B8079] uppercase font-semibold">
                                                {{ $ac->type }} (TP {{ $ac->trading_post_level }} / SH Lvl {{ $ac->storehouse_level }})
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Results Panel -->
            <div class="lg:col-span-2 space-y-6">
                @if(empty(array_filter($selectedAccountIds)))
                    <div class="bg-white p-12 rounded-xl border border-[#E8DDC9] text-center shadow-sm">
                        <svg class="w-12 h-12 text-[#6B8079] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 2.24a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM5.25 6H18a2.25 2.25 0 012.25 2.25v10.5A2.25 2.25 0 0118 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6z" />
                        </svg>
                        <h4 class="text-lg font-bold text-[#0E3D40] mb-1">Kalkulator Pilihan Akun</h4>
                        <p class="text-xs text-[#6B8079]">Pilih akun-akun game pengirim di sebelah kiri untuk memulai kalkulasi kontribusi.</p>
                    </div>
                @else
                    <!-- Warnings -->
                    @if(!empty($accountsWarnings))
                        <div class="p-4 bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] rounded-lg space-y-1 text-xs animate-fadeIn">
                            <span class="font-bold block flex items-center gap-1.5 text-[#D9745A]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                Peringatan: Stok Tidak Cukup
                            </span>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach($accountsWarnings as $warn)
                                    <li>{{ $warn }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Contributing Accounts Table -->
                    @include('livewire.partials.calculator-results-table', ['results' => $accountsResults])

                    <!-- Totals & Save Form -->
                    @include('livewire.partials.calculator-save-form', ['totals' => $accountsTotals])
                @endif
            </div>
        </div>

    <!-- TAB 3: MULTI USER PROPORTIONAL MODE -->
    @elseif($mode === 'multi')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
            <!-- Left Panel -->
            <div class="lg:col-span-1 bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-5">
                <h3 class="text-lg text-[#0E3D40] font-bold border-b border-[#E8DDC9] pb-3">Parameter Distribusi</h3>
                
                <div class="space-y-4">
                    <span class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1">Target Diterima (Bersih)</span>
                    
                    <!-- Food -->
                    <div x-data="{ 
                        rawVal: @entangle('targetFoodMulti').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-food-multi" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Food
                        </label>
                        <input type="text" id="target-food-multi" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 80.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Wood -->
                    <div x-data="{ 
                        rawVal: @entangle('targetWoodMulti').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-wood-multi" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span> Wood
                        </label>
                        <input type="text" id="target-wood-multi" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 80.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Stone -->
                    <div x-data="{ 
                        rawVal: @entangle('targetStoneMulti').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-stone-multi" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-500 inline-block"></span> Stone
                        </label>
                        <input type="text" id="target-stone-multi" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 80.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>

                    <!-- Gold -->
                    <div x-data="{ 
                        rawVal: @entangle('targetGoldMulti').live,
                        get formatted() {
                            if (!this.rawVal) return '';
                            let str = this.rawVal.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        setFormatted(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.rawVal = clean;
                        }
                    }">
                        <label for="target-gold-multi" class="block text-[11px] font-semibold text-[#6B8079] mb-1 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 inline-block"></span> Gold
                        </label>
                        <input type="text" id="target-gold-multi" x-bind:value="formatted" x-on:input="setFormatted($event.target.value); $event.target.value = formatted" placeholder="Contoh: 80.000.000" 
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-medium">
                    </div>
                </div>

                <!-- Checkbox Users list -->
                <div class="border-t border-[#E8DDC9] pt-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-xs font-semibold text-[#6B8079] uppercase tracking-wider">Pilih Anggota</label>
                        <div class="flex gap-2">
                            <button type="button" 
                                    wire:click="$set('selectedUserIds', {{ json_encode($users->pluck('id')->map(fn($id) => (string)$id)->toArray()) }})" 
                                    class="text-[10px] text-[#2BB673] hover:underline font-bold uppercase">Semua</button>
                            <span class="text-[#E8DDC9]">|</span>
                            <button type="button" 
                                    wire:click="$set('selectedUserIds', [])" 
                                    class="text-[10px] text-[#D9745A] hover:underline font-bold uppercase">Hapus</button>
                        </div>
                    </div>
                    
                    <div class="max-h-72 overflow-y-auto space-y-2 border border-[#E8DDC9] rounded-lg p-3 bg-[#FAF5EA]/30">
                        @foreach($users as $usr)
                            <label wire:key="tab3-user-{{ $usr->id }}" class="flex items-start gap-3 p-2 rounded hover:bg-[#FAF5EA] cursor-pointer transition-colors text-xs">
                                <input type="checkbox" wire:model.live="selectedUserIds" value="{{ $usr->id }}"
                                       class="rounded border-[#E8DDC9] text-[#2BB673] focus:ring-[#2BB673]/20 mt-0.5">
                                <div class="flex-1">
                                    <div class="font-bold text-[#0E3D40]">{{ $usr->name }}</div>
                                    <div class="text-[10px] text-[#6B8079]">
                                        {{ $usr->gameAccounts->count() }} Akun Game
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Results Panel -->
            <div class="lg:col-span-2 space-y-6">
                @if(empty(array_filter($selectedUserIds)))
                    <div class="bg-white p-12 rounded-xl border border-[#E8DDC9] text-center shadow-sm">
                        <svg class="w-12 h-12 text-[#6B8079] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                        </svg>
                        <h4 class="text-lg font-bold text-[#0E3D40] mb-1">Kalkulator Multi-Anggota</h4>
                        <p class="text-xs text-[#6B8079]">Centang nama anggota kontributor di sebelah kiri untuk menghitung kapasitas kontribusi gabungan.</p>
                    </div>
                @else
                    <!-- Warnings -->
                    @if(!empty($multiWarnings))
                        <div class="p-4 bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] rounded-lg space-y-1 text-xs animate-fadeIn">
                            <span class="font-bold block flex items-center gap-1.5 text-[#D9745A]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                Peringatan: Stok Bersih Kurang
                            </span>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach($multiWarnings as $warn)
                                    <li>{{ $warn }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Contributing Accounts Table -->
                    @include('livewire.partials.calculator-results-table', ['results' => $multiResultsAccounts])

                    <!-- Totals & Save Form -->
                    @include('livewire.partials.calculator-save-form', ['totals' => $multiTotals])
                @endif
            </div>
        </div>

    <!-- TAB 4: MANUAL MODE -->
    @elseif($mode === 'manual')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
            <!-- Left Panel: Account Checklist -->
            <div class="lg:col-span-1 bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-5">
                <h3 class="text-lg text-[#0E3D40] font-bold border-b border-[#E8DDC9] pb-3">Akun Kontributor</h3>
                <div class="border-t border-[#E8DDC9] pt-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-xs font-semibold text-[#6B8079] uppercase tracking-wider">Pilih Akun Game</label>
                        <div class="flex gap-2">
                            <button type="button" wire:click="$set('selectedAccountIds', {{ json_encode($flatAccountIds) }})" 
                                    class="text-[10px] text-[#2BB673] hover:underline font-bold uppercase">Semua</button>
                            <span class="text-[#E8DDC9]">|</span>
                            <button type="button" wire:click="$set('selectedAccountIds', [])" 
                                    class="text-[10px] text-[#D9745A] hover:underline font-bold uppercase">Hapus</button>
                        </div>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto space-y-4 border border-[#E8DDC9] rounded-lg p-3 bg-[#FAF5EA]/30">
                        @foreach($allAccounts as $userGroup => $accs)
                            <div class="space-y-1">
                                <span class="block text-[10px] font-bold text-[#0E3D40] uppercase tracking-wider border-b border-[#E8DDC9]/50 pb-0.5">{{ $userGroup }}</span>
                                @foreach($accs as $ac)
                                    <label wire:key="tab4-acc-{{ $ac->id }}" class="flex items-start gap-2.5 p-1 rounded hover:bg-[#FAF5EA] cursor-pointer transition-colors text-xs pl-2">
                                        <input type="checkbox" wire:model.live="selectedAccountIds" value="{{ $ac->id }}"
                                               class="rounded border-[#E8DDC9] text-[#2BB673] focus:ring-[#2BB673]/20 mt-0.5">
                                        <div class="flex-1">
                                            <div class="font-bold text-[#0E3D40]">{{ $ac->name }}</div>
                                            <div class="text-[9px] text-[#6B8079] uppercase font-semibold">
                                                {{ $ac->type }} (TP {{ $ac->trading_post_level }} / SH Lvl {{ $ac->storehouse_level }})
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Panel: Inputs and Results -->
            <div class="lg:col-span-2 space-y-6">
                @if(empty(array_filter($selectedAccountIds)))
                    <div class="bg-white p-12 rounded-xl border border-[#E8DDC9] text-center shadow-sm">
                        <svg class="w-12 h-12 text-[#6B8079] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 2.24a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM5.25 6H18a2.25 2.25 0 012.25 2.25v10.5A2.25 2.25 0 0118 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6z" />
                        </svg>
                        <h4 class="text-lg font-bold text-[#0E3D40] mb-1">Kalkulator Manual Per Akun</h4>
                        <p class="text-xs text-[#6B8079]">Pilih akun-akun game pengirim di sebelah kiri untuk mengisi resource yang akan dikirim secara manual.</p>
                    </div>
                @else
                    <!-- Warnings -->
                    @if(!empty($manualWarnings))
                        <div class="p-4 bg-[#D9745A]/10 border border-[#D9745A] text-[#0E3D40] rounded-lg space-y-1 text-xs animate-fadeIn">
                            <span class="font-bold block flex items-center gap-1.5 text-[#D9745A]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                Peringatan: Input Melebihi Stok Aman
                            </span>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach($manualWarnings as $warn)
                                    <li>{{ $warn }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Manual Input Table -->
                    <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-4">
                        <div class="border-b border-[#E8DDC9] pb-3">
                            <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider">Input Pengiriman Manual</h3>
                            <p class="text-[11px] text-[#6B8079] mt-0.5">Input jumlah <strong>bersih (net)</strong> yang ingin diterima. Sistem akan otomatis menghitung gross yang harus dikirim. Bisa pakai format singkat (misal: 200m, 2.5m, 150k).</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-[#FAF5EA] border-b border-[#E8DDC9] font-bold text-[#5C6E6E] uppercase tracking-wider text-[10px]">
                                        <th class="py-2.5 px-3 w-1/4">Akun</th>
                                        <th class="py-2.5 px-3 text-right">Food (Net)</th>
                                        <th class="py-2.5 px-3 text-right">Wood (Net)</th>
                                        <th class="py-2.5 px-3 text-right">Stone (Net)</th>
                                        <th class="py-2.5 px-3 text-right">Gold (Net)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E8DDC9]/50">
                                    @foreach($manualResults as $resData)
                                        @php
                                            $acc = $resData['account'];
                                            $resources = $resData['resources'];
                                        @endphp
                                        <tr wire:key="manual-row-{{ $acc->id }}" class="hover:bg-[#FAF5EA]/10 transition-colors">
                                            <td class="py-2.5 px-3">
                                                <div class="font-bold text-[#0E3D40]">{{ $acc->name }}</div>
                                                <div class="text-[9px] text-[#6B8079] uppercase font-semibold mt-0.5">
                                                    {{ $acc->type }} | TP Lvl {{ $acc->trading_post_level }} ({{ round($resData['tax_rate']*100) }}%)
                                                </div>
                                            </td>
                                            @foreach(['food', 'wood', 'stone', 'gold'] as $res)
                                                @php
                                                    $color = match($res) {
                                                        'food' => 'border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500/20 bg-emerald-50/5',
                                                        'wood' => 'border-amber-200 focus:border-amber-500 focus:ring-amber-500/20 bg-amber-50/5',
                                                        'stone' => 'border-slate-200 focus:border-slate-500 focus:ring-slate-500/20 bg-slate-50/5',
                                                        'gold' => 'border-yellow-200 focus:border-yellow-500 focus:ring-yellow-500/20 bg-yellow-50/5',
                                                    };
                                                    // Get current raw value from manualInputs (strip formatting for Alpine init)
                                                    $currentRaw = preg_replace('/[^0-9]/', '', $manualInputs['acc_' . $acc->id][$res] ?? '');
                                                @endphp
                                                <td class="py-2.5 px-3"
                                                    x-data="{
                                                        rawVal: '{{ $currentRaw }}',
                                                        get formatted() {
                                                            if (!this.rawVal || this.rawVal === '0') return '';
                                                            return this.rawVal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                                        },
                                                        handleInput(val) {
                                                            let clean = val.replace(/\D/g, '');
                                                            if (clean.length > 1 && clean.startsWith('0')) {
                                                                clean = clean.replace(/^0+/, '');
                                                            }
                                                            this.rawVal = clean;
                                                            this.$el.querySelector('input').value = this.formatted;
                                                        },
                                                        handleBlur() {
                                                            $wire.set('manualInputs.acc_{{ $acc->id }}.{{ $res }}', this.rawVal);
                                                        }
                                                    }"
                                                    wire:key="manual-cell-{{ $acc->id }}-{{ $res }}">
                                                    <input type="text"
                                                           x-bind:value="formatted"
                                                           x-on:input="handleInput($event.target.value)"
                                                           x-on:blur="handleBlur()"
                                                           placeholder="0"
                                                           class="w-full text-right font-mono font-semibold rounded-lg text-xs py-1 px-2 border {{ $color }} focus:ring">
                                                    <div class="flex justify-between text-[8px] text-[#6B8079]/80 mt-0.5 px-0.5">
                                                        <span>Maks Net:</span>
                                                        <span class="font-semibold">{{ number_format($resources[$res]['sendable_net'], 0, ',', '.') }}</span>
                                                    </div>
                                                    @if($resources[$res]['required_gross'] > 0)
                                                        <div class="text-[8px] text-right font-mono font-bold text-[#D9745A] mt-0.5">
                                                            Gross kirim: {{ number_format($resources[$res]['required_gross'], 0, ',', '.') }}
                                                        </div>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Contributing Accounts Table -->
                    @include('livewire.partials.calculator-results-table', ['results' => $manualResults])

                    <!-- Totals & Save Form -->
                    @include('livewire.partials.calculator-save-form', ['totals' => $manualTotals])
                @endif
            </div>
        </div>
    @endif

    <!-- Premium Modal for Trip Details -->
    <div x-show="showTripModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" x-cloak style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-[#0E3D40]/60 transition-opacity" @click="showTripModal = false" x-show="showTripModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

        <!-- Modal content -->
        <div class="bg-white rounded-2xl border border-[#E8DDC9] shadow-2xl max-w-xl w-full overflow-hidden transform transition-all z-10 space-y-4 p-6"
             x-show="showTripModal"
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <div class="flex justify-between items-center border-b border-[#E8DDC9] pb-3">
                <h3 class="text-sm font-extrabold text-[#0E3D40] uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4.5 h-4.5 text-[#2BB673]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Rincian Per-Trip Kontributor
                </h3>
                <button type="button" @click="showTripModal = false" class="text-[#6B8079] hover:text-[#0E3D40] transition-colors focus:outline-none">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- List of trips -->
            <div class="max-h-[60vh] overflow-y-auto pr-1 space-y-3">
                <template x-if="activeTripDetails && activeTripDetails.length > 0">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="trip in activeTripDetails" :key="trip.trip">
                            <div class="bg-[#FAF5EA]/30 p-3 rounded-lg border border-[#E8DDC9]/70 space-y-2">
                                <span class="inline-block bg-[#0E3D40] text-white font-bold text-[9px] px-2 py-0.5 rounded-full" x-text="'Trip #' + trip.trip"></span>
                                <div class="space-y-1">
                                    <template x-for="(resVal, resName) in trip.resources" :key="resName">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="capitalize font-semibold text-[#6B8079] flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full" 
                                                      :class="{
                                                          'bg-emerald-500': resName === 'food',
                                                          'bg-amber-500': resName === 'wood',
                                                          'bg-slate-500': resName === 'stone',
                                                          'bg-yellow-500': resName === 'gold'
                                                      }"></span>
                                                <span x-text="resName"></span>
                                            </span>
                                            <div class="text-right">
                                                <span class="font-bold text-[#0E3D40] font-mono" x-text="formatNumber(resVal.sent)"></span>
                                                <span class="text-[9px] text-[#6B8079]/70 font-mono block" x-text="'Net: ' + formatNumber(resVal.received)"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="!activeTripDetails || activeTripDetails.length === 0">
                    <p class="text-xs text-center text-[#6B8079] italic py-4">Tidak ada detail trip untuk kontribusi ini.</p>
                </template>
            </div>

            <div class="pt-3 border-t border-[#E8DDC9] flex justify-end">
                <button type="button" @click="showTripModal = false" class="px-4 py-2 bg-[#0E3D40] hover:bg-[#1a5559] text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-colors focus:outline-none">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
