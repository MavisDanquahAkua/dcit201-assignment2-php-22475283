
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 2: Inheritance Testing

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items.
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-06-15"
);

$milk = new FoodItem(
    "Peak Milk",
    25.00,
    "FD-002",
    "2027-12-30"
);

// Create an electronic item.
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone.
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);

// Display product summaries.
echo "----- PRODUCT SUMMARIES -----\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry dates.
echo "\n----- FOOD EXPIRY CHECK -----\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
echo $rice->isExpired($today) ? "Yes\n" : "No\n";

echo "Peak Milk expired: ";
echo $milk->isExpired($today) ? "Yes\n" : "No\n";

// Apply a discount to the smartphone.
echo "\n----- SMARTPHONE DISCOUNT -----\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

// Demonstrate inheritance.
echo "\n----- INHERITANCE CHECK -----\n";

echo "Is SmartPhone an instance of Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

// Demonstrate that the SKU can be accessed through its getter.
echo "\n----- SKU CHECK -----\n";

echo "Phone SKU: " . $phone->getSku() . "\n";

echo "\n===== TESTING COMPLETED =====\n";
