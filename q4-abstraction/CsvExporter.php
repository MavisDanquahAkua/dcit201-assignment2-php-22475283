
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: CSV Exporter

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function formatValues(array $values): string
    {
        $file = fopen('php://temp', 'r+');

        fputcsv($file, $values);

        rewind($file);

        $result = stream_get_contents($file);

        fclose($file);

        return rtrim($result, "\r\n");
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatValues($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->formatValues(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return $this->formatValues([
            "Total records: " . $count
        ]) . "\n" . $this->formatValues([
            $this->stamp($this->date)
        ]);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
