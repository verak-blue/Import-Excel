<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Excel Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Dynamic Excel Report</h3>
            <p class="text-muted mb-0">Upload an Excel template and generate a report from employee data.</p>
        </div>
        <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-outline-primary">Chart of Accounts</a>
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

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Upload Excel Template</div>
        <div class="card-body">
            <form action="{{ route('excel-report.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Template name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Excel file (.xlsx)</label>
                        <input type="file" name="template" class="form-control" accept=".xlsx" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Detail row</label>
                        <input type="number" name="template_row" class="form-control" value="{{ old('template_row', 6) }}" min="1" required>
                    </div>
                </div>
                <div class="form-text mt-2">
                    The detail row must contain placeholders such as <code>&#123;&#123;employee_name&#125;&#125;</code> and <code>&#123;&#123;salary&#125;&#125;</code>.
                </div>
                <button type="submit" class="btn btn-primary mt-3">Upload Template</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold">Available Templates</div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th style="width:70px">#</th>
                    <th>Template name</th>
                    <th>Original file</th>
                    <th style="width:190px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($templates as $template)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $template->name }}</td>
                        <td>{{ $template->file_name }}</td>
                        <td>
                            <a href="{{ route('excel-report.generate', $template->id) }}" class="btn btn-success btn-sm">Generate</a>
                            <form action="{{ route('excel-report.destroy', $template->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this template?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No templates uploaded yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
