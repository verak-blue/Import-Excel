<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (ChartOfAccount::query()->exists()) {
            $this->command?->info('Chart of accounts already exists; sample accounts were not added.');

            return;
        }

        $parentIds = [];

        foreach ([
            ['code' => '1000', 'name' => 'Assets', 'type' => 'asset'],
            ['code' => '2000', 'name' => 'Liabilities', 'type' => 'liability'],
            ['code' => '3000', 'name' => 'Equity', 'type' => 'equity'],
            ['code' => '4000', 'name' => 'Revenue', 'type' => 'revenue'],
            ['code' => '5000', 'name' => 'Expenses', 'type' => 'expense'],
        ] as $parent) {
            $parentAccount = ChartOfAccount::query()->create($parent);
            $parentIds[$parent['type']] = $parentAccount->id;
        }

        $sampleAccounts = [
            ['code' => '1010', 'name' => 'Cash', 'type' => 'asset', 'parent' => 'asset'],
            ['code' => '1020', 'name' => 'Bank Account', 'type' => 'asset', 'parent' => 'asset'],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset', 'parent' => 'asset'],
            ['code' => '1500', 'name' => 'Equipment', 'type' => 'asset', 'parent' => 'asset'],
            ['code' => '2010', 'name' => 'Accounts Payable', 'type' => 'liability', 'parent' => 'liability'],
            ['code' => '2100', 'name' => 'Wages Payable', 'type' => 'liability', 'parent' => 'liability'],
            ['code' => '2200', 'name' => 'Sales Tax Payable', 'type' => 'liability', 'parent' => 'liability'],
            ['code' => '3010', 'name' => 'Common Stock', 'type' => 'equity', 'parent' => 'equity'],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity', 'parent' => 'equity'],
            ['code' => '4010', 'name' => 'Product Sales', 'type' => 'revenue', 'parent' => 'revenue'],
            ['code' => '4020', 'name' => 'Service Revenue', 'type' => 'revenue', 'parent' => 'revenue'],
            ['code' => '5010', 'name' => 'Cost of Goods Sold', 'type' => 'expense', 'parent' => 'expense'],
            ['code' => '5100', 'name' => 'Rent Expense', 'type' => 'expense', 'parent' => 'expense'],
            ['code' => '5200', 'name' => 'Salaries Expense', 'type' => 'expense', 'parent' => 'expense'],
        ];

        foreach ($sampleAccounts as $sampleAccount) {
            ChartOfAccount::query()->create([
                'code' => $sampleAccount['code'],
                'name' => $sampleAccount['name'],
                'type' => $sampleAccount['type'],
                'parent_account_id' => $parentIds[$sampleAccount['parent']],
            ]);
        }

        $this->command?->info('Added sample financial chart of accounts.');
    }
}
