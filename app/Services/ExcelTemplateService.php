<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExcelTemplateService
{
    public function generate(
        string $filePath,
        iterable $records,
        int $templateRow = 6
    ): Spreadsheet {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        $records = collect($records)->values();

        if ($templateRow < 1 || $templateRow > $sheet->getHighestRow()) {
            throw new \InvalidArgumentException('The detail template row is outside the worksheet.');
        }

        $lastColumn = $sheet->getHighestDataColumn($templateRow);
        $lastColumnIndex = Coordinate::columnIndexFromString($lastColumn);

        $placeholders = [];

        for ($columnIndex = 1; $columnIndex <= $lastColumnIndex; $columnIndex++) {
            $column = Coordinate::stringFromColumnIndex($columnIndex);
            $cellValue = $sheet->getCell($column.$templateRow)->getValue();

            if ($cellValue instanceof RichText) {
                $cellValue = $cellValue->getPlainText();
            }

            if (is_string($cellValue) &&
                preg_match('/^\{\{\s*([a-zA-Z0-9_.-]+)\s*\}\}$/', $cellValue, $matches)) {
                $placeholders[$columnIndex] = $matches[1];
            }
        }

        if ($placeholders === []) {
            throw new \InvalidArgumentException(
                'No valid placeholders were found in the selected detail template row.'
            );
        }

        if ($records->isEmpty()) {
            $sheet->removeRow($templateRow, 1);

            return $spreadsheet;
        }

        $extraRows = $records->count() - 1;

        if ($extraRows > 0) {
            $sheet->insertNewRowBefore($templateRow + 1, $extraRows);
        }

        $templateHeight = $sheet->getRowDimension($templateRow)->getRowHeight();

        foreach ($records as $index => $record) {
            $currentRow = $templateRow + $index;

            if ($index > 0) {
                $sheet->getRowDimension($currentRow)->setRowHeight($templateHeight);

                for ($columnIndex = 1; $columnIndex <= $lastColumnIndex; $columnIndex++) {
                    $column = Coordinate::stringFromColumnIndex($columnIndex);
                    $sourceCell = $column.$templateRow;
                    $targetCell = $column.$currentRow;

                    $sheet->duplicateStyle(
                        $sheet->getStyle($sourceCell),
                        $targetCell
                    );
                }
            }

            $record = is_array($record) ? $record : (array) $record;
            $record['no'] = $index + 1;

            foreach ($placeholders as $columnIndex => $field) {
                $column = Coordinate::stringFromColumnIndex($columnIndex);
                $targetCell = $column.$currentRow;
                $value = data_get($record, $field, '');

                $sheet->setCellValue($targetCell, $value ?? '');
            }
        }

        return $spreadsheet;
    }

    public function download(Spreadsheet $spreadsheet, string $fileName)
    {
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        return response()->streamDownload(
            static function () use ($writer): void {
                $writer->save('php://output');
            },
            $fileName,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}
