<div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fadeIn">
    <!-- Summary Panel -->
    <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-6 flex flex-col justify-between">
        <div>
            <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider mb-4 border-b border-[#E8DDC9]/60 pb-2 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#2BB673]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                </svg>
                Ringkasan Rencana Transfer
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <!-- Food Received -->
                <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                    <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Food Bersih</span>
                    <div class="font-bold text-emerald-800 text-sm font-mono">{{ number_format($totals['food_received'] ?? 0, 0, ',', '.') }}</div>
                </div>

                <!-- Wood Received -->
                <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                    <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Wood Bersih</span>
                    <div class="font-bold text-amber-800 text-sm font-mono">{{ number_format($totals['wood_received'] ?? 0, 0, ',', '.') }}</div>
                </div>

                <!-- Stone Received -->
                <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                    <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Stone Bersih</span>
                    <div class="font-bold text-slate-800 text-sm font-mono">{{ number_format($totals['stone_received'] ?? 0, 0, ',', '.') }}</div>
                </div>

                <!-- Gold Received -->
                <div class="p-3 bg-[#FAF5EA]/50 rounded-lg border border-[#E8DDC9]/50">
                    <span class="text-[10px] font-bold text-[#6B8079] uppercase tracking-wider block mb-1">Gold Bersih</span>
                    <div class="font-bold text-yellow-800 text-sm font-mono">{{ number_format($totals['gold_received'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Sage Green Grand Total Card -->
        <div class="mt-6 p-4 bg-[#7A9A95]/15 border border-[#7A9A95] rounded-xl flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-[#4E6763] uppercase tracking-wider block mb-0.5">Estimasi Nilai Total</span>
                <span class="text-[10px] text-[#6B8079] font-medium">Berdasarkan harga kingdom terpilih</span>
            </div>
            <div class="text-right">
                <span class="text-xl font-extrabold text-[#234E49] font-mono whitespace-nowrap">
                    Rp {{ number_format(round($totals['estimated_value'] ?? 0), 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Receiver Form Panel -->
    <div class="bg-white p-6 rounded-xl border border-[#E8DDC9] shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-[#0E3D40] uppercase tracking-wider border-b border-[#E8DDC9]/60 pb-2 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#2BB673]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
            Catat Transaksi Pengiriman
        </h3>

        @error('transaction')
            <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-xs font-medium">
                {{ $message }}
            </div>
        @enderror

        <!-- To Name -->
        <div>
            <label for="to-name" class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1.5">Nama Penerima</label>
            <input type="text" id="to-name" wire:model="toName" placeholder="Contoh: Akun Utama / Nama Player" 
                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-semibold">
            @error('toName')
                <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sent At -->
        <div>
            <label for="sent-at" class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1.5">Tanggal & Waktu Pengiriman</label>
            <input type="datetime-local" id="sent-at" wire:model="sentAt"
                   class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-semibold">
            @error('sentAt')
                <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-xs font-bold text-[#6B8079] uppercase tracking-wider mb-1.5">Catatan (Opsional)</label>
            <textarea id="notes" wire:model="notes" rows="2" placeholder="Catatan tambahan..." 
                      class="w-full rounded-lg border-[#E8DDC9] text-[#0E3D40] focus:border-[#2BB673] focus:ring focus:ring-[#2BB673]/20 bg-[#FAF5EA]/50 text-xs py-2 px-3 font-semibold"></textarea>
            @error('notes')
                <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Save Button -->
        <div class="pt-2">
            @if(($totals['food_sent'] ?? 0) > 0 || ($totals['wood_sent'] ?? 0) > 0 || ($totals['stone_sent'] ?? 0) > 0 || ($totals['gold_sent'] ?? 0) > 0)
                <button type="button" wire:click="recordTransaction" wire:loading.attr="disabled"
                        class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-[#2BB673] hover:bg-[#23945d] text-white font-extrabold text-xs uppercase tracking-wider rounded-lg shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#2BB673]/50">
                    <span wire:loading.remove wire:target="recordTransaction">
                        Catat Transaksi
                    </span>
                    <span wire:loading wire:target="recordTransaction" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    </span>
                </button>
            @else
                <button type="button" disabled
                        class="w-full px-4 py-2.5 bg-gray-200 text-gray-400 font-extrabold text-xs uppercase tracking-wider rounded-lg cursor-not-allowed border border-gray-300/50">
                    Catat Transaksi (Isi Target Dahulu)
                </button>
            @endif
        </div>
    </div>
</div>
