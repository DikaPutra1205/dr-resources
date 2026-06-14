<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kingdom;
use App\Models\GameAccount;
use App\Models\ResourceStock;
use Database\Seeders\GameConfigSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CalculatorLivewireTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed configs
        $this->seed(GameConfigSeeder::class);
    }

    public function test_manual_mode_calculation_works_with_input(): void
    {
        $user = User::factory()->create();

        $kingdom = Kingdom::create([
            'name' => 'Kingdom 1',
            'color_hex' => '#FF0000',
        ]);

        $account = GameAccount::create([
            'user_id' => $user->id,
            'kingdom_id' => $kingdom->id,
            'name' => 'Farm Account 1',
            'type' => 'farm',
            'trading_post_level' => 25,
            'storehouse_level' => 25,
        ]);

        ResourceStock::create([
            'game_account_id' => $account->id,
            'food' => 500000000, // 500M
            'wood' => 500000000,
            'stone' => 500000000,
            'gold' => 500000000,
        ]);

        $this->actingAs($user);

        Livewire::test(\App\Livewire\Calculator::class)
            ->set('mode', 'manual')
            ->set('selectedAccountIds', [(string) $account->id])
            ->set('manualInputs.acc_' . $account->id . '.food', '200m')
            ->assertSet('manualInputs.acc_' . $account->id . '.food', '200.000.000')
            ->assertSee('200.000.000')
            ->assertSet('manualResults.0.resources.food.required_net', 185185185)
            // Test decimal shorthand '2.5m'
            ->set('manualInputs.acc_' . $account->id . '.wood', '2.5m')
            ->assertSet('manualInputs.acc_' . $account->id . '.wood', '2.500.000')
            // Test invalid input 'abc' (should clear)
            ->set('manualInputs.acc_' . $account->id . '.stone', 'abc')
            ->assertSet('manualInputs.acc_' . $account->id . '.stone', '');
    }

    public function test_manual_mode_record_transaction(): void
    {
        $user = User::factory()->create();

        $kingdom = Kingdom::create([
            'name' => 'Kingdom 1',
            'color_hex' => '#FF0000',
        ]);

        $account = GameAccount::create([
            'user_id' => $user->id,
            'kingdom_id' => $kingdom->id,
            'name' => 'Farm Account 1',
            'type' => 'farm',
            'trading_post_level' => 25,
            'storehouse_level' => 25,
        ]);

        ResourceStock::create([
            'game_account_id' => $account->id,
            'food' => 500000000,
            'wood' => 500000000,
            'stone' => 500000000,
            'gold' => 500000000,
        ]);

        $this->actingAs($user);

        Livewire::test(\App\Livewire\Calculator::class)
            ->set('mode', 'manual')
            ->set('selectedAccountIds', [(string) $account->id])
            ->set('manualInputs.acc_' . $account->id . '.food', '200m')
            ->set('toName', 'Recipient Account')
            ->call('recordTransaction')
            ->assertHasNoErrors()
            ->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'to_name' => 'Recipient Account',
            'total_food_sent' => 200000000,
            'total_food_received' => 185185185,
        ]);
    }
}
