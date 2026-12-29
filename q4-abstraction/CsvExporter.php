<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 4: Abstraction (CSV for spreadsheets)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $values[] = $this->escape((string) $value);
        }
        return implode(',', $values) . "\n";
    }

    // A value containing a comma, quote or new line must be put in quotes,
    // otherwise a spreadsheet would split it into two columns
    private function escape(string $value): string
    {
        if (strpbrk($value, ",\"\n") === false) {
            return $value;
        }
        return '"' . str_replace('"', '""', $value) . '"';
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
