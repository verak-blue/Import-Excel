<?php

namespace Tests\Unit;

use App\Services\ExcelTemplateService;
use PHPUnit\Framework\TestCase;

class ExcelTemplateServiceTest extends TestCase
{
    public function test_it_generates_values_from_rich_text_placeholders_in_the_sample_template(): void
    {
        $spreadsheet = (new ExcelTemplateService)->generate(
            dirname(__DIR__, 2).'/samples/employee-template.xlsx',
            [[
                'employee_name' => 'Example Employee',
                'position' => 'Analyst',
                'department' => 'Operations',
                'salary' => 72000,
                'join_date' => '2024-01-15',
            ]],
            6
        );

        $sheet = $spreadsheet->getActiveSheet();

        $this->assertSame(1, $sheet->getCell('A6')->getValue());
        $this->assertSame('Example Employee', $sheet->getCell('B6')->getValue());
        $this->assertSame('Analyst', $sheet->getCell('C6')->getValue());
        $this->assertSame('Operations', $sheet->getCell('D6')->getValue());
        $this->assertSame(72000, $sheet->getCell('E6')->getValue());
        $this->assertSame('2024-01-15', $sheet->getCell('F6')->getValue());
    }
}
