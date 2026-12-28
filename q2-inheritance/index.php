<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 2 - Inheritance
*/

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-06-15");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3000.00, "SP-001", 12, 256);

// Display product summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n";

echo $food1->getFoodSummary() . "\n";
echo $food2->getFoodSummary() . "\n";
echo $electronic->getElectronicSummary() . "\n";
echo $phone->getPhoneSummary() . "\n\n";

// Check food expiry dates
echo "FOOD EXPIRY CHECK\n";
echo "Jasmine Rice expired: " .
    ($food1->isExpired("2026-12-28") ? "Yes" : "No") . "\n";

echo "Milk Powder expired: " .
    ($food2->isExpired("2026-12-28") ? "Yes" : "No") . "\n\n";

// Apply discount to smartphone
echo "SMARTPHONE DISCOUNT\n";
echo "Before discount: " . $phone->getPhoneSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount: " . $phone->getPhoneSummary() . "\n\n";

// Demonstrate inheritance
echo "INHERITANCE CHECK\n";
echo "Is SmartPhone a Product? ";
echo ($phone instanceof Product) ? "Yes\n" : "No\n";

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";