<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use LogicException;

class ChartOfAccountController extends Controller
{
    public function index(): View
    {
        $accounts = ChartOfAccount::query()
            ->with('parentAccount')
            ->orderBy('code')
            ->get();
        $accountLevels = $this->accountLevels($accounts);

        return view('chart-of-accounts.index', compact('accountLevels', 'accounts'));
    }

    public function create(): View
    {
        $account = null;
        $types = ChartOfAccount::TYPES;
        $parentAccounts = ChartOfAccount::query()->orderBy('code')->get();

        return view('chart-of-accounts.create', compact('account', 'parentAccounts', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedAccountData($request);
        $this->ensureParentDoesNotCreateCycle(null, $validated['parent_account_id'] ?? null);

        ChartOfAccount::query()->create($validated);

        return redirect()
            ->route('chart-of-accounts.index')
            ->with('success', 'Account created successfully.');
    }

    public function edit(ChartOfAccount $chartOfAccount): View
    {
        $account = $chartOfAccount;
        $types = ChartOfAccount::TYPES;
        $parentAccounts = ChartOfAccount::query()
            ->where('id', '!=', $account->id)
            ->orderBy('code')
            ->get();

        return view('chart-of-accounts.edit', compact('account', 'parentAccounts', 'types'));
    }

    public function update(Request $request, ChartOfAccount $chartOfAccount): RedirectResponse
    {
        $validated = $this->validatedAccountData($request, $chartOfAccount);
        $this->ensureParentDoesNotCreateCycle(
            $chartOfAccount,
            $validated['parent_account_id'] ?? null
        );

        $chartOfAccount->update($validated);

        return redirect()
            ->route('chart-of-accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(ChartOfAccount $chartOfAccount): RedirectResponse
    {
        if ($chartOfAccount->childAccounts()->exists()) {
            return redirect()
                ->route('chart-of-accounts.index')
                ->withErrors(['account' => 'Remove or reassign child accounts before deleting this account.']);
        }

        $chartOfAccount->delete();

        return redirect()
            ->route('chart-of-accounts.index')
            ->with('success', 'Account deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAccountData(Request $request, ?ChartOfAccount $account = null): array
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('chart_of_accounts', 'code')->ignore($account?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(ChartOfAccount::TYPES))],
            'parent_account_id' => [
                'nullable',
                'integer',
                Rule::exists('chart_of_accounts', 'id'),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function ensureParentDoesNotCreateCycle(
        ?ChartOfAccount $account,
        mixed $parentAccountId
    ): void {
        $currentParentId = $parentAccountId === null ? null : (int) $parentAccountId;
        $visited = [];

        while ($currentParentId !== null) {
            if ($account !== null && $currentParentId === $account->id) {
                throw ValidationException::withMessages([
                    'parent_account_id' => 'An account cannot be placed beneath one of its own child accounts.',
                ]);
            }

            if (isset($visited[$currentParentId])) {
                throw ValidationException::withMessages([
                    'parent_account_id' => 'This parent account would create a circular hierarchy.',
                ]);
            }

            $visited[$currentParentId] = true;
            $nextParentId = ChartOfAccount::query()
                ->whereKey($currentParentId)
                ->value('parent_account_id');
            $currentParentId = $nextParentId === null ? null : (int) $nextParentId;
        }
    }

    /**
     * @param  Collection<int, ChartOfAccount>  $accounts
     * @return array<int, int>
     */
    private function accountLevels(Collection $accounts): array
    {
        $accountsById = $accounts->keyBy('id');
        $levels = [];

        $findLevel = function (ChartOfAccount $account, array $path = []) use (
            &$findLevel,
            &$levels,
            $accountsById
        ): int {
            $accountId = (int) $account->id;

            if (isset($levels[$accountId])) {
                return $levels[$accountId];
            }

            if (isset($path[$accountId])) {
                throw new LogicException('Circular chart of accounts hierarchy detected.');
            }

            $path[$accountId] = true;
            $parentId = $account->parent_account_id;

            if ($parentId === null) {
                return $levels[$accountId] = 1;
            }

            $parentAccount = $accountsById->get((int) $parentId);

            if (! $parentAccount instanceof ChartOfAccount) {
                throw new LogicException('Chart of accounts parent record is missing.');
            }

            return $levels[$accountId] = $findLevel($parentAccount, $path) + 1;
        };

        foreach ($accounts as $account) {
            $findLevel($account);
        }

        return $levels;
    }
}
