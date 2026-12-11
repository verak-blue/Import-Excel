<form
    action="{{ $account ? route('chart-of-accounts.update', $account) : route('chart-of-accounts.store') }}"
    method="POST"
>
    @csrf
    @if($account)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label for="code" class="form-label">Account code</label>
            <input
                id="code"
                type="text"
                name="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code', $account?->code) }}"
                maxlength="20"
                required
            >
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-8">
            <label for="name" class="form-label">Account name</label>
            <input
                id="name"
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $account?->name) }}"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="type" class="form-label">Account type</label>
            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="">Select a type</option>
                @foreach($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $account?->type) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="parent_account_id" class="form-label">Parent account</label>
            <select
                id="parent_account_id"
                name="parent_account_id"
                class="form-select @error('parent_account_id') is-invalid @enderror"
            >
                <option value="">No parent account</option>
                @foreach($parentAccounts as $parentAccount)
                    <option
                        value="{{ $parentAccount->id }}"
                        @selected((string) old('parent_account_id', $account?->parent_account_id) === (string) $parentAccount->id)
                    >
                        {{ $parentAccount->code }} - {{ $parentAccount->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_account_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Account level is determined by its parent. Top-level accounts are Level 1.</div>
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="3"
            >{{ old('description', $account?->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check">
                <input
                    id="is_active"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    class="form-check-input"
                    @checked((bool) old('is_active', $account?->is_active ?? true))
                >
                <label for="is_active" class="form-check-label">Active account</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-4">{{ $submitLabel }}</button>
</form>
