
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 3: Payment Interface

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
