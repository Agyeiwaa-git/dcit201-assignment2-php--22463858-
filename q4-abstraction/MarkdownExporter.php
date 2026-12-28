//LUKEISHIA OSEI AGYEIWAA,22463858,Q4

<?php
declare(strict_types=1);
 
require_once __DIR__ . '/ReportExporter.php';
 
class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), "---");
 
        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }
 
    protected function formatRow(array $row): string
    {
        // A | inside a value would start a new column, so escape it
        $cells = array_map(fn($value) => str_replace('|', '\|', (string) $value), $row);
 
        return "| " . implode(" | ", $cells) . " |";
    }
 
    protected function formatFooter(int $count): string
    {
        // The blank line ends the table
        return "\n" . parent::formatFooter($count);
    }
 
    public function getFileExtension(): string
    {
        return "md";
    }
}
 
