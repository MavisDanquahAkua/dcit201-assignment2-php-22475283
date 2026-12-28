
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: Markdown Exporter

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "|";

        foreach ($columns as $column) {
            $separator .= " --- |";
        }

        return "# " . $this->title . "\n"
            . $header . "\n"
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace("|", "\\|", (string) $value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n**Total records:** " . $count
            . "\n\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
