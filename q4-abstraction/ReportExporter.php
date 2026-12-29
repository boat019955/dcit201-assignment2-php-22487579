<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 4: Abstraction (steps shared by all exporters)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each format must supply its own version of these two methods
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    // Starts with a blank line so the footer is separate from the data
    protected function formatFooter(int $count): string
    {
        return "\nRecords: {$count}. {$this->stamp($this->date)}\n";
    }

    // final: every report is built in the same order (header, rows, footer)
    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []); // no rows means no columns
        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}
