<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ChartOfAccountControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_displays_account_levels_from_the_parent_hierarchy(): void
    {
        $parentAccount = $this->createAccount([
            'code' => '1000',
            'name' => 'Assets',
            'type' => 'asset',
        ]);
        $childAccount = $this->createAccount([
            'code' => '1010',
            'name' => 'Cash',
            'type' => 'asset',
            'parent_account_id' => $parentAccount->id,
        ]);
        $this->createAccount([
            'code' => '1011',
            'name' => 'Petty Cash',
            'type' => 'asset',
            'parent_account_id' => $childAccount->id,
        ]);

        $this->get(route('chart-of-accounts.index'))
            ->assertOk()
            ->assertSee('1000')
            ->assertSee('Assets')
            ->assertSee('1010')
            ->assertSee('Cash')
            ->assertSee('Level 1')
            ->assertSee('Level 2')
            ->assertSee('Level 3');
    }

    public function test_store_creates_an_account_with_its_parent(): void
    {
        $parentAccount = $this->createAccount([
            'code' => '1000',
            'name' => 'Assets',
            'type' => 'asset',
        ]);

        $this->post(route('chart-of-accounts.store'), [
            'code' => '1010',
            'name' => 'Cash',
            'type' => 'asset',
            'parent_account_id' => $parentAccount->id,
            'description' => 'Operating cash',
            'is_active' => '1',
        ])
            ->assertRedirect(route('chart-of-accounts.index'));

        $this->assertDatabaseHas('chart_of_accounts', [
            'code' => '1010',
            'name' => 'Cash',
            'type' => 'asset',
            'parent_account_id' => $parentAccount->id,
            'description' => 'Operating cash',
            'is_active' => true,
        ]);
    }

    public function test_store_rejects_an_account_code_that_is_already_in_use(): void
    {
        $this->createAccount(['code' => '1000']);

        $this->from(route('chart-of-accounts.create'))
            ->post(route('chart-of-accounts.store'), [
                'code' => '1000',
                'name' => 'Duplicate Account',
                'type' => 'asset',
            ])
            ->assertRedirect(route('chart-of-accounts.create'))
            ->assertSessionHasErrors(['code']);

        $this->assertDatabaseCount('chart_of_accounts', 1);
    }

    public function test_store_rejects_a_parent_account_that_does_not_exist(): void
    {
        $this->from(route('chart-of-accounts.create'))
            ->post(route('chart-of-accounts.store'), [
                'code' => '1010',
                'name' => 'Cash',
                'type' => 'asset',
                'parent_account_id' => 999,
            ])
            ->assertRedirect(route('chart-of-accounts.create'))
            ->assertSessionHasErrors(['parent_account_id']);

        $this->assertDatabaseCount('chart_of_accounts', 0);
    }

    public function test_store_rejects_an_unsupported_account_type(): void
    {
        $this->from(route('chart-of-accounts.create'))
            ->post(route('chart-of-accounts.store'), [
                'code' => '1010',
                'name' => 'Cash',
                'type' => 'unclassified',
            ])
            ->assertRedirect(route('chart-of-accounts.create'))
            ->assertSessionHasErrors(['type']);

        $this->assertDatabaseCount('chart_of_accounts', 0);
    }

    public function test_update_changes_account_details_and_can_deactivate_it(): void
    {
        $account = $this->createAccount([
            'code' => '1000',
            'name' => 'Current Assets',
        ]);

        $this->put(route('chart-of-accounts.update', $account), [
            'code' => '1100',
            'name' => 'Cash and Equivalents',
            'type' => 'asset',
            'description' => 'Liquid funds',
            'is_active' => '0',
        ])
            ->assertRedirect(route('chart-of-accounts.index'));

        $this->assertDatabaseHas('chart_of_accounts', [
            'id' => $account->id,
            'code' => '1100',
            'name' => 'Cash and Equivalents',
            'description' => 'Liquid funds',
            'is_active' => false,
        ]);
    }

    public function test_update_rejects_a_parent_account_that_would_create_a_cycle(): void
    {
        $parentAccount = $this->createAccount(['code' => '1000']);
        $childAccount = $this->createAccount([
            'code' => '1010',
            'parent_account_id' => $parentAccount->id,
        ]);

        $this->from(route('chart-of-accounts.edit', $parentAccount))
            ->put(route('chart-of-accounts.update', $parentAccount), [
                'code' => '1000',
                'name' => 'Assets',
                'type' => 'asset',
                'parent_account_id' => $childAccount->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('chart-of-accounts.edit', $parentAccount))
            ->assertSessionHasErrors(['parent_account_id']);

        $this->assertDatabaseHas('chart_of_accounts', [
            'id' => $parentAccount->id,
            'parent_account_id' => null,
        ]);
        $this->assertDatabaseHas('chart_of_accounts', [
            'id' => $childAccount->id,
            'parent_account_id' => $parentAccount->id,
        ]);
    }

    public function test_destroy_preserves_an_account_that_has_children(): void
    {
        $parentAccount = $this->createAccount(['code' => '1000']);
        $this->createAccount([
            'code' => '1010',
            'parent_account_id' => $parentAccount->id,
        ]);

        $this->from(route('chart-of-accounts.index'))
            ->delete(route('chart-of-accounts.destroy', $parentAccount))
            ->assertRedirect(route('chart-of-accounts.index'))
            ->assertSessionHasErrors(['account']);

        $this->assertDatabaseHas('chart_of_accounts', ['id' => $parentAccount->id]);
    }

    public function test_destroy_removes_an_account_without_children(): void
    {
        $account = $this->createAccount(['code' => '1000']);

        $this->delete(route('chart-of-accounts.destroy', $account))
            ->assertRedirect(route('chart-of-accounts.index'));

        $this->assertDatabaseMissing('chart_of_accounts', ['id' => $account->id]);
    }

    public function test_index_escapes_account_names(): void
    {
        $this->createAccount([
            'code' => '1000',
            'name' => '<script>alert(1)</script>',
        ]);

        $this->get(route('chart-of-accounts.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createAccount(array $attributes = []): ChartOfAccount
    {
        return ChartOfAccount::query()->create(array_merge([
            'code' => '1000',
            'name' => 'Assets',
            'type' => 'asset',
            'is_active' => true,
        ], $attributes));
    }
}
