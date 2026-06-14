<x-app-layout>
    <x-slot name="header">
        Kelola Stok Resource: {{ $gameAccount->name }}
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
        <!-- Stock Form Panel -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
            <div class="mb-6 border-b border-[#E8DDC9] pb-3">
                <h3 class="text-lg text-[#0E3D40] font-bold">Input Persediaan Stok</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Perbarui persediaan resource saat ini secara real-time.</p>
            </div>

            <form action="{{ route('accounts.stock.update', $gameAccount->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Food Stock -->
                    <div class="space-y-2" x-data="{
                        raw: '{{ old('food', $stock->food) }}',
                        get formatted() {
                            if (this.raw === '' || this.raw === null) return '';
                            let str = this.raw.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        updateRaw(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.raw = clean;
                        }
                    }">
                        <label for="food" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Stok Food (Makanan)</label>
                        <input type="text" id="food" x-bind:value="formatted" x-on:input="updateRaw($event.target.value); $event.target.value = formatted" required
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/35 text-sm py-2 font-semibold">
                        <input type="hidden" name="food" x-bind:value="raw">
                        <span class="block text-[10px] text-[#5C6E6E] font-semibold">
                            Proteksi Storehouse: <span class="font-bold text-[#0E3D40]">{{ number_format($storehouseConfig ? $storehouseConfig->food_protection : 0, 0, ',', '.') }}</span>
                        </span>
                    </div>

                    <!-- Wood Stock -->
                    <div class="space-y-2" x-data="{
                        raw: '{{ old('wood', $stock->wood) }}',
                        get formatted() {
                            if (this.raw === '' || this.raw === null) return '';
                            let str = this.raw.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        updateRaw(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.raw = clean;
                        }
                    }">
                        <label for="wood" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Stok Wood (Kayu)</label>
                        <input type="text" id="wood" x-bind:value="formatted" x-on:input="updateRaw($event.target.value); $event.target.value = formatted" required
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/35 text-sm py-2 font-semibold">
                        <input type="hidden" name="wood" x-bind:value="raw">
                        <span class="block text-[10px] text-[#5C6E6E] font-semibold">
                            Proteksi Storehouse: <span class="font-bold text-[#0E3D40]">{{ number_format($storehouseConfig ? $storehouseConfig->wood_protection : 0, 0, ',', '.') }}</span>
                        </span>
                    </div>

                    <!-- Stone Stock -->
                    <div class="space-y-2" x-data="{
                        raw: '{{ old('stone', $stock->stone) }}',
                        get formatted() {
                            if (this.raw === '' || this.raw === null) return '';
                            let str = this.raw.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        updateRaw(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.raw = clean;
                        }
                    }">
                        <label for="stone" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Stok Stone (Batu)</label>
                        <input type="text" id="stone" x-bind:value="formatted" x-on:input="updateRaw($event.target.value); $event.target.value = formatted" required
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/35 text-sm py-2 font-semibold">
                        <input type="hidden" name="stone" x-bind:value="raw">
                        <span class="block text-[10px] text-[#5C6E6E] font-semibold">
                            Proteksi Storehouse: <span class="font-bold text-[#0E3D40]">{{ number_format($storehouseConfig ? $storehouseConfig->stone_protection : 0, 0, ',', '.') }}</span>
                        </span>
                    </div>

                    <!-- Gold Stock -->
                    <div class="space-y-2" x-data="{
                        raw: '{{ old('gold', $stock->gold) }}',
                        get formatted() {
                            if (this.raw === '' || this.raw === null) return '';
                            let str = this.raw.toString().replace(/\D/g, '');
                            if (str.length > 1 && str.startsWith('0')) {
                                str = str.replace(/^0+/, '');
                            }
                            return str.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        },
                        updateRaw(val) {
                            let clean = val.replace(/\D/g, '');
                            if (clean.length > 1 && clean.startsWith('0')) {
                                clean = clean.replace(/^0+/, '');
                            }
                            this.raw = clean;
                        }
                    }">
                        <label for="gold" class="block text-xs font-bold text-[#0E3D40] uppercase tracking-wider">Stok Gold (Emas)</label>
                        <input type="text" id="gold" x-bind:value="formatted" x-on:input="updateRaw($event.target.value); $event.target.value = formatted" required
                               class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/35 text-sm py-2 font-semibold">
                        <input type="hidden" name="gold" x-bind:value="raw">
                        <span class="block text-[10px] text-[#5C6E6E] font-semibold">
                            Proteksi Storehouse: <span class="font-bold text-[#0E3D40]">{{ number_format($storehouseConfig ? $storehouseConfig->gold_protection : 0, 0, ',', '.') }}</span>
                        </span>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-[#E8DDC9]">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors">
                        Kembali
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-5 py-2 text-sm font-bold text-white btn-premium-primary rounded-xl shadow-sm transition-colors">
                        Perbarui Stok
                    </button>
                </div>
            </form>
        </div>

        <!-- Valuation & Account Details Panel -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Valuation card -->
            <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
                <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider mb-4 border-b border-[#E8DDC9] pb-3">Estimasi Nilai Stok</h3>
                
                <div class="p-4 bg-[#FAF5EA] rounded-xl border border-[#E8DDC9] text-center">
                    <span class="block text-xs text-[#5C6E6E] mb-1">Total Nilai Rupiah</span>
                    <span class="text-2xl font-bold text-[#0E3D40]">
                        Rp {{ number_format($estimatedValue, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-4 space-y-2 text-xs text-[#5C6E6E]">
                    <p class="font-bold text-[#0E3D40]">Rincian Perhitungan:</p>
                    <div class="flex justify-between">
                        <span>Food:</span>
                        <span class="font-bold text-[#0E3D40]">Rp {{ number_format($stock->food * (float)($prices['food'] ?? 0) / 1000000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Wood:</span>
                        <span class="font-bold text-[#0E3D40]">Rp {{ number_format($stock->wood * (float)($prices['wood'] ?? 0) / 1000000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Stone:</span>
                        <span class="font-bold text-[#0E3D40]">Rp {{ number_format($stock->stone * (float)($prices['stone'] ?? 0) / 1000000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Gold:</span>
                        <span class="font-bold text-[#0E3D40]">Rp {{ number_format($stock->gold * (float)($prices['gold'] ?? 0) / 1000000, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Storehouse Info panel -->
            <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm">
                <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider mb-3">Informasi Level</h3>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between pb-2 border-b border-[#E8DDC9]/50">
                        <span class="text-[#5C6E6E] font-semibold">Tipe Akun:</span>
                        <span class="font-bold text-[#0E3D40]">{{ strtoupper($gameAccount->type) }}</span>
                    </div>
                    <div class="flex justify-between pb-2 border-b border-[#E8DDC9]/50">
                        <span class="text-[#5C6E6E] font-semibold">Pemilik:</span>
                        <span class="font-bold text-[#0E3D40]">{{ $gameAccount->user ? $gameAccount->user->name : 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between pb-2 border-b border-[#E8DDC9]/50">
                        <span class="text-[#5C6E6E] font-semibold">Level Trading Post:</span>
                        <span class="font-bold text-[#0E3D40]">Level {{ $gameAccount->trading_post_level }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#5C6E6E] font-semibold">Level Storehouse:</span>
                        <span class="font-bold text-[#0E3D40]">Level {{ $gameAccount->storehouse_level }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
