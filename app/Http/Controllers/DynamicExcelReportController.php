<?php

namespace App\Http\Controllers;

use App\Services\ExcelTemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DynamicExcelReportController extends Controller
{
    public function index()
    {
        $templates = DB::table('report_templates')
            ->orderByDesc('id')
            ->get();

        return view('excel-report.index', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'template' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
            'template_row' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $directory = storage_path('app/excel-templates');
        File::ensureDirectoryExists($directory);

        $fileName = Str::uuid().'.xlsx';
        $request->file('template')->move($directory, $fileName);

        DB::table('report_templates')->insert([
            'name' => $validated['name'],
            'file_name' => basename($request->file('template')->getClientOriginalName()),
            'file_path' => 'excel-templates/'.$fileName,
            'data_source' => 'employees',
            'header_row' => 5,
            'template_row' => (int) $validated['template_row'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('excel-report.index')
            ->with('success', 'Excel template uploaded successfully.');
    }

    public function generate(int $id, ExcelTemplateService $excelTemplateService)
    {
        $template = DB::table('report_templates')->where('id', $id)->first();

        abort_unless($template, 404);

        $filePath = storage_path('app/'.$template->file_path);
        abort_unless(is_file($filePath), 404, 'Template file not found.');

        // This sample uses a fixed, trusted employee query.
        // Add approved data-source handlers when extending this project.
        $records = DB::table('employees')
            ->select([
                'employee_name',
                'position',
                'department',
                'salary',
                'join_date',
            ])
            ->orderBy('employee_name')
            ->get()
            ->map(static function ($employee): array {
                return [
                    'employee_name' => $employee->employee_name,
                    'position' => $employee->position,
                    'department' => $employee->department,
                    'salary' => $employee->salary,
                    'join_date' => $employee->join_date,
                ];
            });

        $spreadsheet = $excelTemplateService->generate(
            $filePath,
            $records,
            (int) $template->template_row
        );

        return $excelTemplateService->download(
            $spreadsheet,
            'employee-report-'.now()->format('YmdHis').'.xlsx'
        );
    }

    public function destroy(int $id)
    {
        $template = DB::table('report_templates')->where('id', $id)->first();

        abort_unless($template, 404);

        $filePath = storage_path('app/'.$template->file_path);

        DB::table('report_templates')->where('id', $id)->delete();

        if (is_file($filePath)) {
            File::delete($filePath);
        }

        return redirect()
            ->route('excel-report.index')
            ->with('success', 'Template deleted successfully.');
    }
}
