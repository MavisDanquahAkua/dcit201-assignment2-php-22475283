
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: Abstraction - Exportable Interface

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
