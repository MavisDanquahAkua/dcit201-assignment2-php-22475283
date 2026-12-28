
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: Timestampable Trait

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
