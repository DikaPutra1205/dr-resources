<x-app-layout>
    <x-slot name="header">
        Detail Transaksi #{{ $transaction->id }}
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white rounded-xl border border-[#E8DDC9] shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="p-6 border-b border-[#E8DDC9] bg-[#FAF5EA] flex justify-between items-center">
            <div>
                <h3 class="text-lg text-[#0E3D40] font-bold">Rincian Transaksi</h3>
                <p class="text-xs text-[#5C6E6E] mt-0.5">Disimpan pada {{ $transaction->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <a href="{{ route('transactions.index') }}" 
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold text-[#0E3D40] bg-white border border-[#E8DDC9] hover:bg-[#FAF5EA] rounded-lg transition-colors focus:outline-none">
                Kembali
            </a>
        </div>

        <div class="p-6 space-y-6">
            <!-- Summary Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 border-b border-[#E8DDC9] pb-6 text-sm">
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">User Pengirim</span>
                    <span class="text-base font-semibold text-[#0E3D40]">
                        {{ $transaction->creator ? $transaction->creator->name : 'N/A' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Akun Penerima</span>
                    <span class="text-base font-semibold text-[#0E3D40]">{{ $transaction->to_name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-[#5C6E6E] uppercase tracking-wider mb-1">Tanggal Pengiriman</span>
                    <span class="text-base font-semibold text-[#0E3D40]">{{ $transaction->sent_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            <!-- RSS Details (Master Summary) -->
            <div>
                <h4 class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider mb-4">Total Resource Bersih (Diterima)</h4>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @php
                        $resources = [
                            ['label' => 'Food', 'recv' => $transaction->total_food_received, 'bg' => 'bg-emerald-50/25', 'text' => 'text-emerald-700'],
                            ['label' => 'Wood', 'recv' => $transaction->total_wood_received, 'bg' => 'bg-amber-50/15', 'text' => 'text-amber-800'],
                            ['label' => 'Stone', 'recv' => $transaction->total_stone_received, 'bg' => 'bg-slate-50/40', 'text' => 'text-slate-700'],
                            ['label' => 'Gold', 'recv' => $transaction->total_gold_received, 'bg' => 'bg-yellow-50/15', 'text' => 'text-yellow-700'],
                        ];
                    @endphp

                    @foreach($resources as $res)
                        <div class="p-3 {{ $res['bg'] }} rounded-lg border border-[#E8DDC9]">
                            <span class="block text-[10px] font-bold text-[#0E3D40] uppercase tracking-wider mb-2 border-b border-[#E8DDC9]/50 pb-1">{{ $res['label'] }}</span>
                            <div class="font-bold {{ $res['text'] }} text-base font-mono">
                                {{ number_format($res['recv'], 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Game Accounts Breakdown Table -->
            <div class="border-t border-[#E8DDC9] pt-6">
                <h4 class="text-xs font-bold text-[#0E3D40] uppercase tracking-wider mb-4">Rincian Kontribusi per Akun Game</h4>
                
                <div class="space-y-4">
                    @foreach($transaction->contributions as $contrib)
                        @php
                            $acc = $contrib->gameAccount;
                        @endphp
                        <div class="border border-[#E8DDC9] rounded-xl overflow-hidden shadow-2xs">
                            <div class="bg-[#FAF5EA]/35 px-4 py-3 flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-[#0E3D40] text-sm">{{ $acc ? $acc->name : 'N/A' }}</span>
                                    <span class="text-[10px] text-[#6B8079] font-semibold block uppercase">
                                        {{ $acc ? $acc->type : 'N/A' }}
                                    </span>
                                </div>
                                @if($acc && $acc->user)
                                    <span class="text-[10px] bg-white border border-[#E8DDC9]/70 text-[#6B8079] px-2 py-0.5 rounded font-semibold">
                                        Pemilik: {{ $acc->user->name }}
                                    </span>
                                @endif
                            </div>

                            <!-- Resource breakdown for this contributor -->
                            <div class="p-4 border-t border-[#E8DDC9]/50 bg-white">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    @foreach(['food' => 'Food', 'wood' => 'Wood', 'stone' => 'Stone', 'gold' => 'Gold'] as $key => $label)
                                        @php
                                            $rec = $contrib->{$key.'_received'};
                                        @endphp
                                        <div class="p-2 rounded bg-[#FAF5EA]/20 border border-[#E8DDC9]/40 text-xs">
                                            <span class="block font-bold text-[#6B8079] uppercase tracking-wider text-[9px] mb-1">{{ $label }} Bersih</span>
                                            @if($rec > 0)
                                                <span class="font-bold text-[#2BB673] font-mono text-sm">{{ number_format($rec, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-[#6B8079]/50 italic">-</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Notes & Valuation Box -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-[#E8DDC9]">
                <div class="space-y-3 text-sm text-[#0E3D40]">
                    <div class="flex justify-between">
                        <span class="text-[#5C6E6E] font-semibold">Catatan:</span>
                        <span class="text-right text-[#5C6E6E] max-w-xs italic">{{ $transaction->notes ?? '-' }}</span>
                    </div>
                </div>

                <!-- Valuation Card -->
                <div class="p-4 bg-[#7A9A95]/15 border border-[#7A9A95] rounded-xl flex flex-col justify-center text-center">
                    <span class="block text-xs font-bold text-[#4E6763] uppercase tracking-wider mb-1">Estimasi Nilai Transaksi</span>
                    <span class="text-2xl font-extrabold text-[#234E49] font-mono">
                        Rp {{ number_format(round($transaction->total_estimated_value), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
