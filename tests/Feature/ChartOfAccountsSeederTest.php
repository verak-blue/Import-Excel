<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use Database\Seeders\ChartOfAccountsSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ChartOfAccountsSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_adds_sample_accounts_in_a_financial_hierarchy(): void
    {
        $this->seed(ChartOfAccountsSeeder::class);

        $assets = ChartOfAccount::query()->where('code', '1000')->firstOrFail();
        $cash = ChartOfAccount::query()->where('code', '1010')->firstOrFail();

        $this->assertSame('asset', $assets->type);
        $this->assertSame($assets->id, $cash->parent_account_id);
    }

    public function test_seeder_preserves_accounts_that_already_exist(): void
    {
        ChartOfAccount::query()->create([
            'code' => '9000',
            'name' => 'Existing Account',
            'type' => 'asset',
            'is_active' => true,
        ]);

        $this->seed(ChartOfAccountsSeeder::class);

        $this->assertDatabaseCount('chart_of_accounts', 1);
        $this->assertDatabaseHas('chart_of_accounts', ['code' => '9000']);
    }
}
