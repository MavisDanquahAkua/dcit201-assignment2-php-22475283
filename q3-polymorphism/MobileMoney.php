
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 3: Mobile Money Payment

declare(strict_types=1);

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
