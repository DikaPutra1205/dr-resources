<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use App\Models\ResourcePrice;
use App\Models\Kingdom;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Admin user filter
        $filterUserId = null;
        if ($user->isAdmin() && $request->filled('user_id')) {
            $filterUserId = $request->user_id;
        }

        // Get all visible game accounts (all users can see all accounts)
        $accountsQuery = GameAccount::visibleTo($user)->with(['resourceStock', 'user', 'kingdom']);

        if ($filterUserId) {
            $accountsQuery->where('user_id', $filterUserId);
        }

        $accounts = $accountsQuery->get()->sortBy([
            fn ($a, $b) => strcmp($a->user->name ?? '', $b->user->name ?? ''),
            fn ($a, $b) => ($a->type === 'main' ? 0 : 1) <=> ($b->type === 'main' ? 0 : 1),
            fn ($a, $b) => strcmp($a->name, $b->name),
        ]);

        // Get unique kingdom names/codes for tabs
        // Regular user: tabs only display kingdoms they own accounts in
        // Admin user: tabs display all kingdoms from all accounts
        $userAccounts = $accounts->where('user_id', $user->id);
        $tabsSource = $user->isAdmin() ? $accounts : $userAccounts;
        $kingdomTabs = $tabsSource->pluck('kingdom')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        // Load prices for estimate stock value calculations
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

        // Map accounts for Alpine JS
        $accountsJson = $accounts->map(function ($acc) {
            $food = $acc->resourceStock ? (int) $acc->resourceStock->food : 0;
            $wood = $acc->resourceStock ? (int) $acc->resourceStock->wood : 0;
            $stone = $acc->resourceStock ? (int) $acc->resourceStock->stone : 0;
            $gold = $acc->resourceStock ? (int) $acc->resourceStock->gold : 0;

            return [
                'id' => $acc->id,
                'name' => $acc->name,
                'type' => $acc->type,
                'user_id' => $acc->user_id,
                'owner_name' => $acc->user ? $acc->user->name : 'N/A',
                'kingdom_id' => $acc->kingdom_id,
                'kingdom' => $acc->kingdom ?: 'Tanpa Kingdom',
                'trading_post_level' => $acc->trading_post_level,
                'storehouse_level' => $acc->storehouse_level,
                'food' => $food,
                'wood' => $wood,
                'stone' => $stone,
                'gold' => $gold,
                'can_edit' => auth()->user()->isAdmin() || $acc->user_id === auth()->id(),
                'edit_route' => route('game-accounts.edit', $acc->id),
            ];
        })->values()->toArray();

        // List of all users for admin dropdown filter
        $usersList = [];
        if ($user->isAdmin()) {
            $usersList = User::orderBy('name', 'asc')->get();
        }

        return view('dashboard', compact(
            'accountsJson',
            'kingdomTabs',
            'pricesJson',
            'usersList',
            'filterUserId'
        ));
    }

    public function netStock(Request $request)
    {
        $user = auth()->user();

        // Admin user filter
        $filterUserId = null;
        if ($user->isAdmin() && $request->filled('user_id')) {
            $filterUserId = $request->user_id;
        }

        // Get all visible game accounts (all users can see all accounts)
        $accountsQuery = GameAccount::visibleTo($user)->with(['resourceStock', 'user', 'kingdom']);

        if ($filterUserId) {
            $accountsQuery->where('user_id', $filterUserId);
        }

        $accounts = $accountsQuery->get()->sortBy([
            fn ($a, $b) => strcmp($a->user->name ?? '', $b->user->name ?? ''),
            fn ($a, $b) => ($a->type === 'main' ? 0 : 1) <=> ($b->type === 'main' ? 0 : 1),
            fn ($a, $b) => strcmp($a->name, $b->name),
        ]);

        $userAccounts = $accounts->where('user_id', $user->id);
        $tabsSource = $user->isAdmin() ? $accounts : $userAccounts;
        $kingdomTabs = $tabsSource->pluck('kingdom')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        // Load prices for estimate net stock value calculations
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

        // Map accounts for Alpine JS showing Net stocks
        $accountsJson = $accounts->map(function ($acc) {
            $food = $acc->resourceStock ? (int) $acc->resourceStock->food : 0;
            $wood = $acc->resourceStock ? (int) $acc->resourceStock->wood : 0;
            $stone = $acc->resourceStock ? (int) $acc->resourceStock->stone : 0;
            $gold = $acc->resourceStock ? (int) $acc->resourceStock->gold : 0;

            $shConfig = $acc->getStorehouseConfig();
            $tpConfig = $acc->getTradingPostConfig();

            $taxRate = $tpConfig ? (float) $tpConfig->tax_rate : 0.0;

            $foodProtection = $shConfig ? (int) $shConfig->food_protection : 0;
            $woodProtection = $shConfig ? (int) $shConfig->wood_protection : 0;
            $stoneProtection = $shConfig ? (int) $shConfig->stone_protection : 0;
            $goldProtection = $shConfig ? (int) $shConfig->gold_protection : 0;

            $foodNet = (int) floor(max(0, $food - $foodProtection) / (1 + $taxRate));
            $woodNet = (int) floor(max(0, $wood - $woodProtection) / (1 + $taxRate));
            $stoneNet = (int) floor(max(0, $stone - $stoneProtection) / (1 + $taxRate));
            $goldNet = (int) floor(max(0, $gold - $goldProtection) / (1 + $taxRate));

            return [
                'id' => $acc->id,
                'name' => $acc->name,
                'type' => $acc->type,
                'user_id' => $acc->user_id,
                'owner_name' => $acc->user ? $acc->user->name : 'N/A',
                'kingdom_id' => $acc->kingdom_id,
                'kingdom' => $acc->kingdom ?: 'Tanpa Kingdom',
                'trading_post_level' => $acc->trading_post_level,
                'storehouse_level' => $acc->storehouse_level,
                'tax_rate' => $taxRate,
                'food_protection' => $foodProtection,
                'wood_protection' => $woodProtection,
                'stone_protection' => $stoneProtection,
                'gold_protection' => $goldProtection,
                'food' => $food,
                'wood' => $wood,
                'stone' => $stone,
                'gold' => $gold,
                'food_net' => $foodNet,
                'wood_net' => $woodNet,
                'stone_net' => $stoneNet,
                'gold_net' => $goldNet,
                'can_edit' => auth()->user()->isAdmin() || $acc->user_id === auth()->id(),
                'edit_route' => route('game-accounts.edit', $acc->id),
            ];
        })->values()->toArray();

        // List of all users for admin dropdown filter
        $usersList = [];
        if ($user->isAdmin()) {
            $usersList = User::orderBy('name', 'asc')->get();
        }

        return view('net-stock', compact(
            'accountsJson',
            'kingdomTabs',
            'pricesJson',
            'usersList',
            'filterUserId'
        ));
    }
}
