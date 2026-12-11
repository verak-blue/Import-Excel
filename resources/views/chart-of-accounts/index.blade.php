<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart of Accounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Chart of Accounts</h3>
            <p class="text-muted mb-0">Organize financial accounts by type and parent account.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('excel-report.index') }}" class="btn btn-outline-secondary">Excel Reports</a>
            <a href="{{ route('chart-of-accounts.create') }}" class="btn btn-primary">Add Account</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold">Accounts</div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Account code</th>
                    <th>Account level</th>
                    <th>Account name</th>
                    <th>Type</th>
                    <th>Parent account</th>
                    <th>Status</th>
                    <th style="width: 170px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td>{{ $account->code }}</td>
                        <td>Level {{ $accountLevels[$account->id] }}</td>
                        <td>{{ $account->name }}</td>
                        <td>{{ ucfirst($account->type) }}</td>
                        <td>{{ $account->parentAccount?->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $account->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $account->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('chart-of-accounts.edit', $account) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                            <form action="{{ route('chart-of-accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this account?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No accounts have been added yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
