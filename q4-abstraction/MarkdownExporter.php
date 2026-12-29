<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 4: Abstraction (Markdown for GitHub)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    // Title as a heading, then the column names, then the line Markdown needs under them
    protected function formatHeader(array $columns): string
    {
        $dashes = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n"
            . $this->formatRow($columns)
            . $this->formatRow($dashes);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
