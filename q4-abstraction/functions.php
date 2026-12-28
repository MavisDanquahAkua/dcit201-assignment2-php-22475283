
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: Save Report Function

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    // Create the output folder if it does not exist.
    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $fileName = $basename . '.' . $e->getFileExtension();

    $filePath = $outputFolder . '/' . $fileName;

    // Generate the report and save it.
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Unable to save the report.");
    }

    return 'output/' . $fileName;
}
