<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Kingdom;
use App\Models\GameAccount;
use App\Models\TradingPostConfig;
use App\Models\StorehouseConfig;
use App\Models\ResourcePrice;

class Calculator extends Component
{
    // Kingdom filter (applies to all tabs)
    public $selectedKingdomId = '';

    // Mode Switcher: 'single', 'accounts', 'multi'
    public $mode = 'single';

    // 1. Single User Mode Properties
    public $selectedUserId = '';
    public $targetFood = '';
    public $targetWood = '';
    public $targetStone = '';
    public $targetGold = '';

    public $singleResults = [];
    public $singleTotals = [
        'food_sent' => 0, 'food_received' => 0,
        'wood_sent' => 0, 'wood_received' => 0,
        'stone_sent' => 0, 'stone_received' => 0,
        'gold_sent' => 0, 'gold_received' => 0,
        'total_trips' => 0,
        'estimated_value' => 0.0,
        'tax_rate' => 0.0,
        'has_insufficient_stock' => false,
    ];
    public $singleWarnings = [];

    // 2. Custom Game Accounts Mode Properties
    public $selectedAccountIds = [];
    public $targetFoodAccounts = '';
    public $targetWoodAccounts = '';
    public $targetStoneAccounts = '';
    public $targetGoldAccounts = '';

    public $accountsResults = [];
    public $accountsTotals = [
        'food_sent' => 0, 'food_received' => 0,
        'wood_sent' => 0, 'wood_received' => 0,
        'stone_sent' => 0, 'stone_received' => 0,
        'gold_sent' => 0, 'gold_received' => 0,
        'total_trips' => 0,
        'estimated_value' => 0.0,
        'tax_rate' => 0.0,
        'has_insufficient_stock' => false,
    ];
    public $accountsWarnings = [];
    public $accountsGroupedResults = [];

    // 3. Multi User Mode Properties
    public $selectedUserIds = [];
    public $targetFoodMulti = '';
    public $targetWoodMulti = '';
    public $targetStoneMulti = '';
    public $targetGoldMulti = '';

    public $multiResults = [];
    public $multiResultsAccounts = [];
    public $multiTotals = [
        'food_sent' => 0, 'food_received' => 0,
        'wood_sent' => 0, 'wood_received' => 0,
        'stone_sent' => 0, 'stone_received' => 0,
        'gold_sent' => 0, 'gold_received' => 0,
        'total_trips' => 0,
        'estimated_value' => 0.0,
        'capacity_net' => ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0],
    ];
    public $multiWarnings = [];

    // 4. Manual Mode Properties
    public $manualInputs = [];
    public $manualResults = [];
    public $manualTotals = [
        'food_sent' => 0, 'food_received' => 0,
        'wood_sent' => 0, 'wood_received' => 0,
        'stone_sent' => 0, 'stone_received' => 0,
        'gold_sent' => 0, 'gold_received' => 0,
        'total_trips' => 0,
        'estimated_value' => 0.0,
        'tax_rate' => 0.0,
        'has_insufficient_stock' => false,
    ];
    public $manualWarnings = [];

    // Transaction Logging Properties
    public $toName = '';
    public $notes = '';
    public $sentAt = '';

    public function mount()
    {
        $this->sentAt = now()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i');
        $this->selectedUserId = (string) auth()->id();

        $this->selectedUserIds = User::whereHas('gameAccounts')
            ->orderBy('name', 'asc')
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        $this->selectedAccountIds = GameAccount::orderBy('name', 'asc')
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        $this->calculate();
    }

    public function updated($propertyName)
    {
        // When kingdom changes, reset user/account selections to match
        if ($propertyName === 'selectedKingdomId') {
            $this->resetSelectionsForKingdom();
        }
        $this->calculate();
    }

    private function resetSelectionsForKingdom()
    {
        $kingdomId = $this->selectedKingdomId ?: null;

        // Re-select all users who have accounts in this kingdom
        $usersQuery = User::whereHas('gameAccounts', function ($q) use ($kingdomId) {
            if ($kingdomId) {
                $q->where('kingdom_id', $kingdomId);
            }
        });
        $this->selectedUserIds = $usersQuery->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        // Re-select all accounts in this kingdom
        $accountsQuery = GameAccount::query();
        if ($kingdomId) {
            $accountsQuery->where('kingdom_id', $kingdomId);
        }
        $this->selectedAccountIds = $accountsQuery->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();
    }

    public function calculate()
    {
        if ($this->mode === 'single') {
            $this->calculateSingle();
        } elseif ($this->mode === 'accounts') {
            $this->calculateAccounts();
        } elseif ($this->mode === 'manual') {
            $this->calculateManual();
        } else {
            $this->calculateMulti();
        }
    }

    public function calculateSingle()
    {
        if (empty($this->selectedUserId)) {
            $this->resetSingle();
            return;
        }

        $query = GameAccount::where('user_id', $this->selectedUserId)
            ->with('resourceStock')
            ->orderByRaw("CASE WHEN type = 'farm' THEN 1 ELSE 2 END")
            ->orderBy('id', 'asc');

        if ($this->selectedKingdomId) {
            $query->where('kingdom_id', $this->selectedKingdomId);
        }

        $accounts = $query->get();

        $res = $this->calculateAccountsContributionDirect(
            $accounts,
            $this->targetFood,
            $this->targetWood,
            $this->targetStone,
            $this->targetGold
        );

        $this->singleResults  = $res['accounts_data'];
        $this->singleTotals   = $res['totals'];
        $this->singleWarnings = $res['warnings'];
    }

    public function calculateAccounts()
    {
        $this->accountsResults       = [];
        $this->accountsWarnings      = [];
        $this->accountsTotals        = [
            'food_sent' => 0, 'food_received' => 0,
            'wood_sent' => 0, 'wood_received' => 0,
            'stone_sent' => 0, 'stone_received' => 0,
            'gold_sent' => 0, 'gold_received' => 0,
            'total_trips' => 0,
            'estimated_value' => 0.0,
            'tax_rate' => 0.0,
            'has_insufficient_stock' => false,
        ];
        $this->accountsGroupedResults = [];

        $selectedIds = array_filter($this->selectedAccountIds);
        if (empty($selectedIds)) {
            return;
        }

        $query = GameAccount::whereIn('id', $selectedIds)
            ->with(['resourceStock', 'user'])
            ->orderByRaw("CASE WHEN type = 'farm' THEN 1 ELSE 2 END")
            ->orderBy('id', 'asc');

        if ($this->selectedKingdomId) {
            $query->where('kingdom_id', $this->selectedKingdomId);
        }

        $accounts = $query->get();

        if ($accounts->isEmpty()) {
            return;
        }

        $res = $this->calculateAccountsContributionDirect(
            $accounts,
            $this->targetFoodAccounts,
            $this->targetWoodAccounts,
            $this->targetStoneAccounts,
            $this->targetGoldAccounts
        );

        $this->accountsResults  = $res['accounts_data'];
        $this->accountsTotals   = $res['totals'];
        $this->accountsWarnings = $res['warnings'];

        // Group by user for display & Catat buttons
        $grouped = [];
        $kingdomId = $this->selectedKingdomId ? (int) $this->selectedKingdomId : null;
        $prices  = ResourcePrice::getPricesForKingdom($kingdomId);

        foreach ($this->accountsResults as $accData) {
            $user = $accData['account']->user;
            if (!$user) continue;

            $userId = $user->id;
            if (!isset($grouped[$userId])) {
                $grouped[$userId] = [
                    'user_id'         => $userId,
                    'name'            => $user->name,
                    'food_sent'       => 0, 'food_received'  => 0,
                    'wood_sent'       => 0, 'wood_received'  => 0,
                    'stone_sent'      => 0, 'stone_received' => 0,
                    'gold_sent'       => 0, 'gold_received'  => 0,
                    'total_trips'     => 0,
                    'estimated_value' => 0.0,
                    'accounts'        => [],
                ];
            }

            $grouped[$userId]['accounts'][] = $accData;

            foreach (['food', 'wood', 'stone', 'gold'] as $r) {
                $g = $accData['resources'][$r]['required_gross'];
                $n = $accData['resources'][$r]['required_net'];
                $grouped[$userId][$r . '_sent']     += $g;
                $grouped[$userId][$r . '_received'] += $n;
                $grouped[$userId]['estimated_value'] += ($n / 1000000) * $prices[$r];
            }
            $grouped[$userId]['total_trips'] += collect($accData['resources'])->sum('trips');
        }

        $this->accountsGroupedResults = array_values($grouped);
    }

    public function calculateMulti()
    {
        $this->multiResults  = [];
        $this->multiWarnings = [];
        $this->multiTotals   = [
            'food_sent' => 0, 'food_received' => 0,
            'wood_sent' => 0, 'wood_received' => 0,
            'stone_sent' => 0, 'stone_received' => 0,
            'gold_sent' => 0, 'gold_received' => 0,
            'total_trips' => 0,
            'estimated_value' => 0.0,
            'capacity_net' => ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0],
        ];

        $selectedIds = array_filter($this->selectedUserIds);
        if (empty($selectedIds)) {
            return;
        }

        $targets = [
            'food'  => (int) preg_replace('/[^0-9]/', '', $this->targetFoodMulti),
            'wood'  => (int) preg_replace('/[^0-9]/', '', $this->targetWoodMulti),
            'stone' => (int) preg_replace('/[^0-9]/', '', $this->targetStoneMulti),
            'gold'  => (int) preg_replace('/[^0-9]/', '', $this->targetGoldMulti),
        ];

        // Gather ALL accounts from all selected users (filtered by kingdom)
        $accountsQuery = GameAccount::whereIn('user_id', $selectedIds)
            ->with(['resourceStock', 'user'])
            ->orderByRaw("CASE WHEN type = 'farm' THEN 1 ELSE 2 END")
            ->orderBy('id', 'asc');

        if ($this->selectedKingdomId) {
            $accountsQuery->where('kingdom_id', $this->selectedKingdomId);
        }

        $allAccounts = $accountsQuery->get();

        if ($allAccounts->isEmpty()) {
            return;
        }

        // Build per-account data (capacity info)
        $kingdomId = $this->selectedKingdomId ? (int) $this->selectedKingdomId : null;
        $prices = ResourcePrice::getPricesForKingdom($kingdomId);

        $accountsData = [];
        $globalCapacityNet = ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0];

        foreach ($allAccounts as $acc) {
            $tpConfig = $acc->getTradingPostConfig();
            $shConfig = $acc->getStorehouseConfig();

            $taxRate        = $tpConfig ? (float) $tpConfig->tax_rate : 0.0;
            $capacityPerTrip = $tpConfig ? (int) $tpConfig->capacity_per_trip : 0;

            $resData = [];
            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $protection   = $shConfig ? (int) $shConfig->getProtection($res) : 0;
                $stock        = $acc->resourceStock ? (int) $acc->resourceStock->$res : 0;
                $sendableGross = max(0, $stock - $protection);
                $sendableNet   = (int) floor($sendableGross / (1 + $taxRate));

                $globalCapacityNet[$res] += $sendableNet;

                $resData[$res] = [
                    'stock'         => $stock,
                    'protection'    => $protection,
                    'sendable_gross' => $sendableGross,
                    'sendable_net'  => $sendableNet,
                    'required_gross' => 0,
                    'required_net'  => 0,
                    'trips'         => 0,
                ];
            }

            $accountsData[] = [
                'account'          => $acc,
                'tax_rate'         => $taxRate,
                'capacity_per_trip' => $capacityPerTrip,
                'resources'        => $resData,
            ];
        }

        $this->multiTotals['capacity_net'] = $globalCapacityNet;

        // Apply fair-share algorithm per resource
        $warnings = [];
        foreach (['food', 'wood', 'stone', 'gold'] as $res) {
            $target = $targets[$res];
            if ($target <= 0) continue;

            $cap = $globalCapacityNet[$res];
            if ($cap <= 0) {
                $warnings[] = "Kapasitas " . ucfirst($res) . " seluruh akun adalah 0.";
                continue;
            }
            if ($target > $cap) {
                $warnings[] = "Kapasitas bersih gabungan " . ucfirst($res) . " (" . number_format($cap, 0, ',', '.') . ") tidak mencukupi target (" . number_format($target, 0, ',', '.') . ")!";
                // Use full capacity
                foreach ($accountsData as &$accData) {
                    $accData['resources'][$res]['required_gross'] = $accData['resources'][$res]['sendable_gross'];
                    $accData['resources'][$res]['required_net']   = $accData['resources'][$res]['sendable_net'];
                    if ($accData['capacity_per_trip'] > 0) {
                        $accData['resources'][$res]['trips'] = (int) ceil($accData['resources'][$res]['required_net'] / $accData['capacity_per_trip']);
                    }
                }
                unset($accData);
                continue;
            }

            // Fair-share: equal-first, overflow-redistributed
            // Sort indices by sendable_net ASC
            $indices = range(0, count($accountsData) - 1);
            usort($indices, fn($a, $b) => $accountsData[$a]['resources'][$res]['sendable_net'] <=> $accountsData[$b]['resources'][$res]['sendable_net']);

            $remaining      = $target; // net remaining to distribute
            $remainingAccounts = count($indices);

            $assignments = array_fill(0, count($accountsData), 0); // net assigned per account index

            foreach ($indices as $idx) {
                if ($remainingAccounts <= 0 || $remaining <= 0) break;

                $equalShare = $remaining / $remainingAccounts;
                $maxNet     = $accountsData[$idx]['resources'][$res]['sendable_net'];

                $contribution = min($maxNet, $equalShare);
                $assignments[$idx] = $contribution;

                $remaining         -= $contribution;
                $remainingAccounts -= 1;
            }

            // Apply assignments back
            foreach ($accountsData as $idx => &$accData) {
                $netAssigned = (int) round($assignments[$idx]);
                if ($netAssigned <= 0) continue;

                $taxRate     = $accData['tax_rate'];
                // Convert net → gross: gross = net * (1 + tax)
                $grossNeeded = (int) ceil($netAssigned * (1 + $taxRate));
                // Cap at sendable
                $grossNeeded = min($grossNeeded, $accData['resources'][$res]['sendable_gross']);
                $netActual   = (int) floor($grossNeeded / (1 + $taxRate));

                $accData['resources'][$res]['required_gross'] = $grossNeeded;
                $accData['resources'][$res]['required_net']   = $netActual;
                if ($accData['capacity_per_trip'] > 0 && $netActual > 0) {
                    $accData['resources'][$res]['trips'] = (int) ceil($netActual / $accData['capacity_per_trip']);
                }
            }
            unset($accData);
        }

        $this->multiWarnings = $warnings;

        // Sum global totals and group per user
        $userGroups = [];

        foreach ($accountsData as $accData) {
            $acc    = $accData['account'];
            $userId = $acc->user_id;

            if (!isset($userGroups[$userId])) {
                $userGroups[$userId] = [
                    'user_id'        => $userId,
                    'name'           => $acc->user ? $acc->user->name : 'N/A',
                    'totals'         => [
                        'food_sent' => 0, 'food_received' => 0,
                        'wood_sent' => 0, 'wood_received' => 0,
                        'stone_sent' => 0, 'stone_received' => 0,
                        'gold_sent' => 0, 'gold_received' => 0,
                        'total_trips' => 0,
                        'estimated_value' => 0.0,
                        'tax_rate' => 0.0,
                        'has_insufficient_stock' => false,
                    ],
                    'sendable_net'   => ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0],
                    'accounts_data'  => [],
                ];
            }

            $userGroups[$userId]['accounts_data'][] = $accData;

            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $g = $accData['resources'][$res]['required_gross'];
                $n = $accData['resources'][$res]['required_net'];
                $userGroups[$userId]['totals'][$res . '_sent']     += $g;
                $userGroups[$userId]['totals'][$res . '_received'] += $n;
                $userGroups[$userId]['totals']['total_trips']      += $accData['resources'][$res]['trips'];
                $userGroups[$userId]['totals']['estimated_value']  += ($n / 1000000) * $prices[$res];
                $userGroups[$userId]['sendable_net'][$res]          += $accData['resources'][$res]['sendable_net'];

                $this->multiTotals[$res . '_sent']     += $g;
                $this->multiTotals[$res . '_received'] += $n;
            }
            $this->multiTotals['total_trips']     += collect($accData['resources'])->sum('trips');
            $this->multiTotals['estimated_value'] += collect($accData['resources'])->sum(fn($r) => ($r['required_net'] / 1000000) * $prices[array_search($r, $accData['resources'])]);
        }

        // Fix estimated_value in multiTotals (recalculate properly)
        $this->multiTotals['estimated_value'] = 0.0;
        foreach (['food', 'wood', 'stone', 'gold'] as $res) {
            $this->multiTotals['estimated_value'] += ($this->multiTotals[$res . '_received'] / 1000000) * $prices[$res];
        }

        // Build per-user totals for estimated_value
        foreach ($userGroups as &$ug) {
            $ev = 0.0;
            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $ev += ($ug['totals'][$res . '_received'] / 1000000) * $prices[$res];
            }
            $ug['totals']['estimated_value'] = $ev;

            $totalSent = 0;
            $totalRecv = 0;
            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $totalSent += $ug['totals'][$res . '_sent'];
                $totalRecv += $ug['totals'][$res . '_received'];
            }
            if ($totalSent > 0 && $totalRecv > 0) {
                $ug['totals']['tax_rate'] = round(($totalSent - $totalRecv) / $totalRecv * 100, 2);
            }
        }
        unset($ug);

        $this->multiResults = array_values($userGroups);

        $this->multiResultsAccounts = collect($accountsData)
            ->filter(function($accData) {
                $totalGross = 0;
                foreach (['food', 'wood', 'stone', 'gold'] as $r) {
                    $totalGross += $accData['resources'][$r]['required_gross'] ?? 0;
                }
                return $totalGross > 0;
            })
            ->values()
            ->toArray();
    }

    public static function parseShorthand($value): int
    {
        if (empty($value)) return 0;
        
        // Convert to string in case it's numeric/integer
        $val = strtolower(trim((string)$value));
        if (is_numeric($val)) return (int) $val;

        $val = str_replace(',', '.', $val);

        // Check for shorthand suffix k or m (required suffix)
        if (preg_match('/^([0-9.]+)\s*([km])$/', $val, $matches)) {
            $num = (float) $matches[1];
            $multiplier = $matches[2];

            if ($multiplier === 'k') {
                return (int) ($num * 1000);
            } elseif ($multiplier === 'm') {
                return (int) ($num * 1000000);
            }
        }

        // Strip non-numeric and parse
        $clean = preg_replace('/[^0-9]/', '', $val);
        return (int) $clean;
    }

    public function calculateManual()
    {
        $this->manualResults  = [];
        $this->manualWarnings = [];
        $this->manualTotals   = [
            'food_sent' => 0, 'food_received' => 0,
            'wood_sent' => 0, 'wood_received' => 0,
            'stone_sent' => 0, 'stone_received' => 0,
            'gold_sent' => 0, 'gold_received' => 0,
            'total_trips' => 0,
            'estimated_value' => 0.0,
            'tax_rate' => 0.0,
            'has_insufficient_stock' => false,
        ];

        $selectedIds = array_filter($this->selectedAccountIds);
        if (empty($selectedIds)) {
            return;
        }

        $accounts = GameAccount::whereIn('id', $selectedIds)
            ->with(['resourceStock', 'user'])
            ->orderByRaw("CASE WHEN type = 'farm' THEN 1 ELSE 2 END")
            ->orderBy('id', 'asc')
            ->get();

        $kingdomId = $this->selectedKingdomId ? (int) $this->selectedKingdomId : null;
        $prices = ResourcePrice::getPricesForKingdom($kingdomId);

        $accountsData = [];
        $warnings = [];

        foreach ($accounts as $acc) {
            $tpConfig = $acc->getTradingPostConfig();
            $shConfig = $acc->getStorehouseConfig();

            $taxRate         = $tpConfig ? (float) $tpConfig->tax_rate : 0.0;
            $capacityPerTrip = $tpConfig ? (int) $tpConfig->capacity_per_trip : 0;

            $accResData = [
                'account'          => $acc,
                'tax_rate'         => $taxRate,
                'capacity_per_trip' => $capacityPerTrip,
                'resources'        => [],
            ];

            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $accKey = 'acc_' . $acc->id;
                if (!isset($this->manualInputs[$accKey][$res])) {
                    $this->manualInputs[$accKey][$res] = '';
                }

                $protection    = $shConfig ? (int) $shConfig->getProtection($res) : 0;
                $stock         = $acc->resourceStock ? (int) $acc->resourceStock->$res : 0;
                $sendableGross = max(0, $stock - $protection);
                $sendableNet   = (int) floor($sendableGross / (1 + $taxRate));

                // Manual input is NET amount to be received
                $rawInput  = $this->manualInputs[$accKey][$res] ?? '';
                $netTarget = self::parseShorthand($rawInput);

                // Clear invalid input
                if ($rawInput !== '' && $netTarget <= 0) {
                    $this->manualInputs[$accKey][$res] = '';
                }

                // Back-calculate gross from net: gross = ceil(net * (1 + tax))
                $grossSent   = 0;
                $netReceived = 0;
                if ($netTarget > 0) {
                    $grossNeeded = (int) ceil($netTarget * (1 + $taxRate));

                    if ($netTarget > $sendableNet) {
                        $warnings[] = "Stok bersih untuk " . ucfirst($res) . " di akun \"{$acc->name}\" tidak mencukupi! Target net " . number_format($netTarget, 0, ',', '.') . ", stok aman bersih " . number_format($sendableNet, 0, ',', '.') . ".";
                        $this->manualTotals['has_insufficient_stock'] = true;
                        // Cap to max sendable
                        $grossSent   = $sendableGross;
                        $netReceived = $sendableNet;
                    } else {
                        $grossSent   = min($grossNeeded, $sendableGross);
                        $netReceived = (int) floor($grossSent / (1 + $taxRate));
                    }
                }

                $trips = 0;
                if ($capacityPerTrip > 0 && $netReceived > 0) {
                    $trips = (int) ceil($netReceived / $capacityPerTrip);
                }

                $accResData['resources'][$res] = [
                    'stock'          => $stock,
                    'protection'     => $protection,
                    'sendable_gross' => $sendableGross,
                    'sendable_net'   => $sendableNet,
                    'required_gross' => $grossSent,
                    'required_net'   => $netReceived,
                    'trips'          => $trips,
                ];

                $this->manualTotals[$res . '_sent']     += $grossSent;
                $this->manualTotals[$res . '_received'] += $netReceived;
                $this->manualTotals['total_trips']       += $trips;
            }

            $accountsData[] = $accResData;
        }

        $totalSent = 0;
        $totalRecv = 0;
        foreach (['food', 'wood', 'stone', 'gold'] as $res) {
            $this->manualTotals['estimated_value'] += ($this->manualTotals[$res . '_received'] / 1000000) * $prices[$res];
            $totalSent += $this->manualTotals[$res . '_sent'];
            $totalRecv += $this->manualTotals[$res . '_received'];
        }

        if ($totalSent > 0 && $totalRecv > 0) {
            $this->manualTotals['tax_rate'] = round(($totalSent - $totalRecv) / $totalRecv * 100, 2);
        }

        $this->manualResults  = $accountsData;
        $this->manualWarnings = $warnings;
    }

    private function calculateUserContribution($userId, $tFood, $tWood, $tStone, $tGold)
    {
        $query = GameAccount::where('user_id', $userId)
            ->with('resourceStock')
            ->orderByRaw("CASE WHEN type = 'farm' THEN 1 ELSE 2 END")
            ->orderBy('id', 'asc');

        if ($this->selectedKingdomId) {
            $query->where('kingdom_id', $this->selectedKingdomId);
        }

        $accounts = $query->get();
        return $this->calculateAccountsContributionDirect($accounts, $tFood, $tWood, $tStone, $tGold);
    }

    private function calculateAccountsContributionDirect($accounts, $tFood, $tWood, $tStone, $tGold)
    {
        $kingdomId = $this->selectedKingdomId ? (int) $this->selectedKingdomId : null;
        $prices = ResourcePrice::getPricesForKingdom($kingdomId);

        $targets = [
            'food'  => is_numeric($tFood)  ? (int) $tFood  : (int) preg_replace('/[^0-9]/', '', $tFood),
            'wood'  => is_numeric($tWood)  ? (int) $tWood  : (int) preg_replace('/[^0-9]/', '', $tWood),
            'stone' => is_numeric($tStone) ? (int) $tStone : (int) preg_replace('/[^0-9]/', '', $tStone),
            'gold'  => is_numeric($tGold)  ? (int) $tGold  : (int) preg_replace('/[^0-9]/', '', $tGold),
        ];

        $accountsData       = [];
        $totalSendableNet   = ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0];
        $totalSendableGross = ['food' => 0, 'wood' => 0, 'stone' => 0, 'gold' => 0];

        foreach ($accounts as $acc) {
            $tpConfig = $acc->getTradingPostConfig();
            $shConfig = $acc->getStorehouseConfig();

            $taxRate         = $tpConfig ? (float) $tpConfig->tax_rate : 0.0;
            $capacityPerTrip = $tpConfig ? (int) $tpConfig->capacity_per_trip : 0;

            $accResData = [
                'account'          => $acc,
                'tax_rate'         => $taxRate,
                'capacity_per_trip' => $capacityPerTrip,
                'resources'        => [],
            ];

            foreach (['food', 'wood', 'stone', 'gold'] as $res) {
                $protection    = $shConfig ? (int) $shConfig->getProtection($res) : 0;
                $stock         = $acc->resourceStock ? (int) $acc->resourceStock->$res : 0;
                $sendableGross = max(0, $stock - $protection);
                $sendableNet   = (int) floor($sendableGross / (1 + $taxRate));

                $totalSendableGross[$res] += $sendableGross;
                $totalSendableNet[$res]   += $sendableNet;

                $accResData['resources'][$res] = [
                    'stock'          => $stock,
                    'protection'     => $protection,
                    'sendable_gross' => $sendableGross,
                    'sendable_net'   => $sendableNet,
                    'required_gross' => 0,
                    'required_net'   => 0,
                    'trips'          => 0,
                ];
            }

            $accountsData[] = $accResData;
        }

        $warnings  = [];
        $userTotals = [
            'food_sent' => 0, 'food_received' => 0,
            'wood_sent' => 0, 'wood_received' => 0,
            'stone_sent' => 0, 'stone_received' => 0,
            'gold_sent' => 0, 'gold_received' => 0,
            'total_trips' => 0,
            'estimated_value' => 0.0,
            'tax_rate' => 0.0,
            'has_insufficient_stock' => false,
        ];

        foreach (['food', 'wood', 'stone', 'gold'] as $res) {
            $target = $targets[$res];
            if ($target <= 0) continue;

            $netCap  = $totalSendableNet[$res];
            $scaling = 0.0;

            if ($netCap <= 0) {
                $warnings[] = "Stok " . ucfirst($res) . " yang aman dikirim adalah 0.";
                $userTotals['has_insufficient_stock'] = true;
            } elseif ($target > $netCap) {
                $scaling = 1.0;
                $warnings[] = "Stok bersih gabungan untuk " . ucfirst($res) . " (" . number_format($netCap, 0, ',', '.') . ") tidak mencukupi target (" . number_format($target, 0, ',', '.') . ")!";
                $userTotals['has_insufficient_stock'] = true;
            } else {
                $scaling = $target / $netCap;
            }

            foreach ($accountsData as &$accData) {
                $resData = &$accData['resources'][$res];
                if ($scaling > 0) {
                    if ($scaling >= 1.0) {
                        $resData['required_gross'] = $resData['sendable_gross'];
                    } else {
                        $resData['required_gross'] = (int) round($resData['sendable_gross'] * $scaling);
                    }
                    $resData['required_net'] = (int) floor($resData['required_gross'] / (1 + $accData['tax_rate']));
                    if ($accData['capacity_per_trip'] > 0 && $resData['required_net'] > 0) {
                        $resData['trips'] = (int) ceil($resData['required_net'] / $accData['capacity_per_trip']);
                    }
                }

                $userTotals[$res . '_sent']     += $resData['required_gross'];
                $userTotals[$res . '_received'] += $resData['required_net'];
                $userTotals['total_trips']       += $resData['trips'];
            }
        }

        $totalSent = 0;
        $totalRecv = 0;
        foreach (['food', 'wood', 'stone', 'gold'] as $res) {
            $userTotals['estimated_value'] += ($userTotals[$res . '_received'] / 1000000) * $prices[$res];
            $totalSent += $userTotals[$res . '_sent'];
            $totalRecv += $userTotals[$res . '_received'];
        }

        if ($totalSent > 0 && $totalRecv > 0) {
            $userTotals['tax_rate'] = round(($totalSent - $totalRecv) / $totalRecv * 100, 2);
        }

        return [
            'accounts_data'  => $accountsData,
            'totals'         => $userTotals,
            'warnings'       => $warnings,
            'sendable_net'   => $totalSendableNet,
            'sendable_gross' => $totalSendableGross,
        ];
    }

    private function resetSingle()
    {
        $this->singleResults  = [];
        $this->singleTotals   = [
            'food_sent' => 0, 'food_received' => 0,
            'wood_sent' => 0, 'wood_received' => 0,
            'stone_sent' => 0, 'stone_received' => 0,
            'gold_sent' => 0, 'gold_received' => 0,
            'total_trips' => 0,
            'estimated_value' => 0.0,
            'tax_rate' => 0.0,
            'has_insufficient_stock' => false,
        ];
        $this->singleWarnings = [];
    }

    public function render()
    {
        $kingdoms = Kingdom::orderBy('name', 'asc')->get();

        // Filter users by kingdom
        $usersQuery = User::whereHas('gameAccounts', function ($q) {
            if ($this->selectedKingdomId) {
                $q->where('kingdom_id', $this->selectedKingdomId);
            }
        })->orderBy('name', 'asc')->with('gameAccounts');

        $users = $usersQuery->get();

        // Load all game accounts grouped by user for custom checklist (kingdom filtered)
        $allAccountsQuery = GameAccount::with(['user', 'resourceStock'])
            ->orderBy('user_id')
            ->orderByRaw("CASE WHEN type = 'main' THEN 1 ELSE 2 END")
            ->orderBy('name');

        if ($this->selectedKingdomId) {
            $allAccountsQuery->where('kingdom_id', $this->selectedKingdomId);
        }

        $allAccounts = $allAccountsQuery->get()
            ->groupBy(fn($acc) => $acc->user ? $acc->user->name : 'Tanpa Pemilik');

        return view('livewire.calculator', compact('users', 'allAccounts', 'kingdoms'));
    }

    /**
     * Record the transfer planner results as a new transaction in the database.
     */
    public function recordTransaction()
    {
        $this->validate([
            'toName' => 'required|string|max:255',
            'notes'  => 'nullable|string|max:1000',
            'sentAt' => 'required|date',
        ], [
            'toName.required' => 'Nama akun penerima wajib diisi.',
            'toName.max'      => 'Nama akun penerima maksimal 255 karakter.',
            'sentAt.required' => 'Tanggal & waktu pengiriman wajib diisi.',
        ]);

        // Get all contributing accounts
        $contributingAccounts = [];
        if ($this->mode === 'single') {
            $contributingAccounts = $this->singleResults;
        } elseif ($this->mode === 'accounts') {
            $contributingAccounts = $this->accountsResults;
        } elseif ($this->mode === 'manual') {
            $contributingAccounts = $this->manualResults;
        } else {
            foreach ($this->multiResults as $group) {
                foreach ($group['accounts_data'] as $accData) {
                    $contributingAccounts[] = $accData;
                }
            }
        }

        // Filter out accounts that are not actually sending anything
        $activeContributions = [];
        foreach ($contributingAccounts as $accData) {
            $foodSent  = (int) ($accData['resources']['food']['required_gross'] ?? 0);
            $woodSent  = (int) ($accData['resources']['wood']['required_gross'] ?? 0);
            $stoneSent = (int) ($accData['resources']['stone']['required_gross'] ?? 0);
            $goldSent  = (int) ($accData['resources']['gold']['required_gross'] ?? 0);

            if ($foodSent > 0 || $woodSent > 0 || $stoneSent > 0 || $goldSent > 0) {
                $activeContributions[] = [
                    'accData'   => $accData,
                    'foodSent'  => $foodSent,
                    'woodSent'  => $woodSent,
                    'stoneSent' => $stoneSent,
                    'goldSent'  => $goldSent,
                ];
            }
        }

        if (empty($activeContributions)) {
            $this->addError('transaction', 'Tidak ada resource yang dikirim dalam rencana transfer ini.');
            return;
        }

        // Calculate totals
        $totalFoodSent = 0;
        $totalWoodSent = 0;
        $totalStoneSent = 0;
        $totalGoldSent = 0;
        
        $totalFoodReceived = 0;
        $totalWoodReceived = 0;
        $totalStoneReceived = 0;
        $totalGoldReceived = 0;

        foreach ($activeContributions as $contrib) {
            $accData = $contrib['accData'];
            $totalFoodSent  += $contrib['foodSent'];
            $totalWoodSent  += $contrib['woodSent'];
            $totalStoneSent += $contrib['stoneSent'];
            $totalGoldSent  += $contrib['goldSent'];

            $totalFoodReceived  += (int) ($accData['resources']['food']['required_net'] ?? 0);
            $totalWoodReceived  += (int) ($accData['resources']['wood']['required_net'] ?? 0);
            $totalStoneReceived += (int) ($accData['resources']['stone']['required_net'] ?? 0);
            $totalGoldReceived  += (int) ($accData['resources']['gold']['required_net'] ?? 0);
        }

        // Calculate estimated value
        $kingdomId = $this->selectedKingdomId ?: null;
        $prices = ResourcePrice::getPricesForKingdom($kingdomId);
        $totalVal = 0.0;
        $totalVal += ($totalFoodReceived / 1000000) * $prices['food'];
        $totalVal += ($totalWoodReceived / 1000000) * $prices['wood'];
        $totalVal += ($totalStoneReceived / 1000000) * $prices['stone'];
        $totalVal += ($totalGoldReceived / 1000000) * $prices['gold'];

        $kingdomName = null;
        if (!empty($this->selectedKingdomId)) {
            $kingdomName = \App\Models\Kingdom::find($this->selectedKingdomId)?->name;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($activeContributions, $totalFoodSent, $totalWoodSent, $totalStoneSent, $totalGoldSent, $totalFoodReceived, $totalWoodReceived, $totalStoneReceived, $totalGoldReceived, $totalVal, $kingdomName) {
            // 1. Create Transaction
            $tx = \App\Models\Transaction::create([
                'created_by'            => auth()->id(),
                'to_name'               => $this->toName,
                'notes'                 => $this->notes ?: null,
                'sent_at'               => $this->sentAt,
                'kingdom'               => $kingdomName,
                'total_food_sent'       => $totalFoodSent,
                'total_wood_sent'       => $totalWoodSent,
                'total_stone_sent'      => $totalStoneSent,
                'total_gold_sent'       => $totalGoldSent,
                'total_food_received'   => $totalFoodReceived,
                'total_wood_received'   => $totalWoodReceived,
                'total_stone_received'  => $totalStoneReceived,
                'total_gold_received'   => $totalGoldReceived,
                'total_estimated_value' => $totalVal,
            ]);

            // 2. Create Contributions and deduct stocks
            foreach ($activeContributions as $contrib) {
                $accData = $contrib['accData'];
                $acc = $accData['account'];
                $foodRec  = (int) ($accData['resources']['food']['required_net'] ?? 0);
                $woodRec  = (int) ($accData['resources']['wood']['required_net'] ?? 0);
                $stoneRec = (int) ($accData['resources']['stone']['required_net'] ?? 0);
                $goldRec  = (int) ($accData['resources']['gold']['required_net'] ?? 0);

                $tripsFood  = (int) ($accData['resources']['food']['trips'] ?? 0);
                $tripsWood  = (int) ($accData['resources']['wood']['trips'] ?? 0);
                $tripsStone = (int) ($accData['resources']['stone']['trips'] ?? 0);
                $tripsGold  = (int) ($accData['resources']['gold']['trips'] ?? 0);

                // Total trips for this contributor is the MAX of the trips needed for each resource
                $contribTrips = max($tripsFood, $tripsWood, $tripsStone, $tripsGold);

                $tripDetails = \App\Models\TransactionContribution::calculateTripBreakdown(
                    $accData['capacity_per_trip'],
                    $accData['tax_rate'],
                    $contrib['foodSent'],
                    $contrib['woodSent'],
                    $contrib['stoneSent'],
                    $contrib['goldSent']
                );

                \App\Models\TransactionContribution::create([
                    'transaction_id'  => $tx->id,
                    'game_account_id' => $acc->id,
                    'food_sent'       => $contrib['foodSent'],
                    'wood_sent'       => $contrib['woodSent'],
                    'stone_sent'      => $contrib['stoneSent'],
                    'gold_sent'       => $contrib['goldSent'],
                    'food_received'   => $foodRec,
                    'wood_received'   => $woodRec,
                    'stone_received'  => $stoneRec,
                    'gold_received'   => $goldRec,
                    'tax_rate'        => $accData['tax_rate'],
                    'total_trips'     => $contribTrips,
                    'trip_details'    => $tripDetails,
                ]);

            }
        });

        session()->flash('success', 'Rencana transfer berhasil dicatat sebagai transaksi baru.');
        return redirect()->route('transactions.index');
    }
}
