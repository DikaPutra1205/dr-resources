<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use App\Models\Transaction;
use App\Models\TransactionContribution;
use App\Models\ResourceStock;
use App\Models\User;
use App\Models\ResourcePrice;
use App\Models\Kingdom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = Transaction::with(['creator', 'contributions.gameAccount.user']);

        // Non-admin can only see their own transactions (created_by)
        if (!$user->isAdmin()) {
            $query->where('created_by', $user->id);
        } else {
            // Admin filter by user/creator
            if ($request->filled('user_id')) {
                $query->where('created_by', $request->user_id);
            }
        }

        // Filter by kingdom
        if ($request->filled('kingdom')) {
            $query->where('kingdom', $request->kingdom);
        }

        // Filter by game account
        if ($request->filled('game_account_id')) {
            $query->whereHas('contributions', function ($q) use ($request) {
                $q->where('game_account_id', $request->game_account_id);
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        // Calculate total estimated value of the filtered transactions (before pagination)
        $totalFilteredValue = (float) $query->sum('total_estimated_value');

        $transactions = $query->latest('sent_at')->paginate(20)->withQueryString();

        // Populate dropdowns for filter
        $usersList = [];
        if ($user->isAdmin()) {
            $usersList = User::orderBy('name', 'asc')->get();
        }

        $gameAccounts = GameAccount::with('user')->orderBy('name', 'asc')->get();
        
        // Get list of distinct kingdoms
        $kingdomsList = GameAccount::whereNotNull('kingdom')
            ->where('kingdom', '!=', '')
            ->distinct()
            ->orderBy('kingdom', 'asc')
            ->pluck('kingdom')
            ->toArray();

        return view('transactions.index', compact('transactions', 'totalFilteredValue', 'usersList', 'gameAccounts', 'kingdomsList'));
    }

    public function create()
    {
        // Load all active game accounts grouped by user for custom checklist
        $gameAccounts = GameAccount::with(['user', 'kingdom'])
            ->orderBy('name', 'asc')
            ->get();
        
        $groupedAccounts = $gameAccounts->groupBy(function ($acc) {
            return $acc->user ? $acc->user->name : 'Tanpa Pemilik';
        });

        // Load prices for estimate value calculations in JavaScript
        $allPrices = ResourcePrice::all();
        $pricesJson = [
            'global' => [
                'food'  => (float) ($allPrices->where('resource', 'food')->whereNull('kingdom_id')->first()?->price_per_million ?? 0.0),
                'wood'  => (float) ($allPrices->where('resource', 'wood')->whereNull('kingdom_id')->first()?->price_per_million ?? 0.0),
                'stone' => (float) ($allPrices->where('resource', 'stone')->whereNull('kingdom_id')->first()?->price_per_million ?? 0.0),
                'gold'  => (float) ($allPrices->where('resource', 'gold')->whereNull('kingdom_id')->first()?->price_per_million ?? 0.0),
            ],
            'kingdoms' => []
        ];

        foreach (Kingdom::all() as $kd) {
            $pricesJson['kingdoms'][$kd->id] = [
                'food'  => (float) ($allPrices->where('resource', 'food')->where('kingdom_id', $kd->id)->first()?->price_per_million ?? $pricesJson['global']['food']),
                'wood'  => (float) ($allPrices->where('resource', 'wood')->where('kingdom_id', $kd->id)->first()?->price_per_million ?? $pricesJson['global']['wood']),
                'stone' => (float) ($allPrices->where('resource', 'stone')->where('kingdom_id', $kd->id)->first()?->price_per_million ?? $pricesJson['global']['stone']),
                'gold'  => (float) ($allPrices->where('resource', 'gold')->where('kingdom_id', $kd->id)->first()?->price_per_million ?? $pricesJson['global']['gold']),
            ];
        }

        $accountsJson = $gameAccounts->map(function ($acc) {
            return [
                'id' => $acc->id,
                'name' => $acc->name,
                'owner_name' => $acc->user ? $acc->user->name : 'N/A',
                'kingdom_id' => $acc->kingdom_id,
                'kingdom' => $acc->kingdom,
                'type' => $acc->type,
            ];
        })->values()->toArray();

        // Get list of distinct kingdoms
        $kingdomsList = GameAccount::whereNotNull('kingdom')
            ->where('kingdom', '!=', '')
            ->distinct()
            ->orderBy('kingdom', 'asc')
            ->pluck('kingdom')
            ->toArray();

        return view('transactions.create', compact('groupedAccounts', 'pricesJson', 'accountsJson', 'kingdomsList'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        // Server-side validation with Indonesian messages
        $rules = [
            'to_name'             => 'required|string|max:255',
            'sent_at'             => 'required|date',
            'kingdom'             => 'nullable|string|max:255',
            'notes'               => 'nullable|string|max:1000',
            'selected_accounts'   => 'required|array|min:1',
            'selected_accounts.*' => 'exists:game_accounts,id',
            'resources'           => 'required|array',
            'resources.*.food'    => 'nullable|integer|min:0',
            'resources.*.wood'    => 'nullable|integer|min:0',
            'resources.*.stone'   => 'nullable|integer|min:0',
            'resources.*.gold'    => 'nullable|integer|min:0',
        ];

        $messages = [
            'to_name.required'             => 'Nama akun penerima wajib diisi.',
            'to_name.max'                  => 'Nama akun penerima maksimal 255 karakter.',
            'sent_at.required'             => 'Tanggal & waktu pengiriman wajib diisi.',
            'sent_at.date'                 => 'Format tanggal & waktu tidak valid.',
            'kingdom.max'                  => 'Kingdom maksimal 255 karakter.',
            'notes.max'                    => 'Catatan maksimal 1000 karakter.',
            'selected_accounts.required'   => 'Pilih minimal satu akun game pengirim.',
            'selected_accounts.array'      => 'Format akun game tidak valid.',
            'selected_accounts.min'        => 'Pilih minimal satu akun game pengirim.',
            'resources.required'           => 'Data input resource wajib diisi.',
            'resources.array'              => 'Format input resource tidak valid.',
            'resources.*.food.integer'     => 'Resource Food harus berupa angka.',
            'resources.*.food.min'         => 'Resource Food tidak boleh negatif.',
            'resources.*.wood.integer'     => 'Resource Wood harus berupa angka.',
            'resources.*.wood.min'         => 'Resource Wood tidak boleh negatif.',
            'resources.*.stone.integer'    => 'Resource Stone harus berupa angka.',
            'resources.*.stone.min'        => 'Resource Stone tidak boleh negatif.',
            'resources.*.gold.integer'     => 'Resource Gold harus berupa angka.',
            'resources.*.gold.min'         => 'Resource Gold tidak boleh negatif.',
        ];

        $validated = $request->validate($rules, $messages);

        $selectedAccountIds = $validated['selected_accounts'];
        $resourcesInput = $validated['resources'];

        // Keep track of active contributions (value > 0)
        $contributionsToSave = [];
        $totalFoodReceived = 0;
        $totalWoodReceived = 0;
        $totalStoneReceived = 0;
        $totalGoldReceived = 0;
        $totalEstimatedVal = 0.0;

        foreach ($selectedAccountIds as $accId) {
            $accInput = $resourcesInput[$accId] ?? [];
            $foodNet = (int) ($accInput['food'] ?? 0);
            $woodNet = (int) ($accInput['wood'] ?? 0);
            $stoneNet = (int) ($accInput['stone'] ?? 0);
            $goldNet = (int) ($accInput['gold'] ?? 0);

            if ($foodNet > 0 || $woodNet > 0 || $stoneNet > 0 || $goldNet > 0) {
                $gameAccount = GameAccount::findOrFail($accId);
                
                // Calculate valuation for this contribution
                $prices = ResourcePrice::getPricesForKingdom($gameAccount->kingdom_id);
                $contribVal = 0.0;
                $contribVal += ($foodNet / 1000000) * $prices['food'];
                $contribVal += ($woodNet / 1000000) * $prices['wood'];
                $contribVal += ($stoneNet / 1000000) * $prices['stone'];
                $contribVal += ($goldNet / 1000000) * $prices['gold'];

                $contributionsToSave[] = [
                    'game_account_id' => $accId,
                    'food_received'   => $foodNet,
                    'wood_received'   => $woodNet,
                    'stone_received'  => $stoneNet,
                    'gold_received'   => $goldNet,
                    'estimated_val'   => $contribVal,
                ];

                $totalFoodReceived  += $foodNet;
                $totalWoodReceived  += $woodNet;
                $totalStoneReceived += $stoneNet;
                $totalGoldReceived  += $goldNet;
                $totalEstimatedVal  += $contribVal;
            }
        }

        if (empty($contributionsToSave)) {
            return back()->withErrors(['selected_accounts' => 'Minimal salah satu resource bersih dari akun yang dipilih harus lebih besar dari 0.'])->withInput();
        }

        DB::transaction(function () use ($user, $validated, $contributionsToSave, $totalFoodReceived, $totalWoodReceived, $totalStoneReceived, $totalGoldReceived, $totalEstimatedVal) {
            // 1. Create Transaction (header)
            $transaction = Transaction::create([
                'created_by'            => $user->id,
                'to_name'               => $validated['to_name'],
                'notes'                 => $validated['notes'] ?? null,
                'sent_at'               => $validated['sent_at'],
                'kingdom'               => $validated['kingdom'] ?? null,
                'total_food_sent'       => 0, // default/no kotor
                'total_wood_sent'       => 0,
                'total_stone_sent'      => 0,
                'total_gold_sent'       => 0,
                'total_food_received'   => $totalFoodReceived,
                'total_wood_received'   => $totalWoodReceived,
                'total_stone_received'  => $totalStoneReceived,
                'total_gold_received'   => $totalGoldReceived,
                'total_estimated_value' => $totalEstimatedVal,
            ]);

            // 2. Create Contributions (tanpa kurangi stok)
            foreach ($contributionsToSave as $cData) {
                // Minimal 1 trip JSON structure for display compatibility
                $tripDetails = [
                    [
                        'trip' => 1,
                        'resources' => [
                            'food'  => ['sent' => 0, 'received' => $cData['food_received']],
                            'wood'  => ['sent' => 0, 'received' => $cData['wood_received']],
                            'stone' => ['sent' => 0, 'received' => $cData['stone_received']],
                            'gold'  => ['sent' => 0, 'received' => $cData['gold_received']],
                        ]
                    ]
                ];

                TransactionContribution::create([
                    'transaction_id'  => $transaction->id,
                    'game_account_id' => $cData['game_account_id'],
                    'food_sent'       => 0,
                    'wood_sent'       => 0,
                    'stone_sent'      => 0,
                    'gold_sent'       => 0,
                    'food_received'   => $cData['food_received'],
                    'wood_received'   => $cData['wood_received'],
                    'stone_received'  => $cData['stone_received'],
                    'gold_received'   => $cData['gold_received'],
                    'tax_rate'        => 0.0,
                    'total_trips'     => 1,
                    'trip_details'    => $tripDetails,
                ]);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi manual berhasil dicatat.');
    }

    public function show(Transaction $transaction)
    {
        $user = auth()->user();

        // Non-admins can only view their own transactions (created_by)
        if (!$user->isAdmin() && $transaction->created_by !== $user->id) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk melihat transaksi ini.');
        }

        $transaction->load(['creator', 'contributions.gameAccount.user']);

        return view('transactions.show', compact('transaction'));
    }
}
