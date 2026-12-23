<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 2: Inheritance Test

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Creating food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Milk 1L", 25.00, "FD-002", "2027-06-30");

// Creating an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Creating a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3200.00, "SP-001", 12, 256);

// Displaying product summaries
echo "Product Summaries:\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Checking expiry dates
echo "\nExpiry Checks:\n";

echo "Jasmine Rice expired: ";
echo $food1->isExpired("2026-12-23") ? "Yes\n" : "No\n";

echo "Milk expired: ";
echo $food2->isExpired("2026-12-23") ? "Yes\n" : "No\n";

// Applying discount
echo "\nApplying 10% Discount to Smartphone:\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Checking inheritance
echo "\nInheritance Checks:\n";

echo "Is SmartPhone a Product? ";
echo ($phone instanceof Product) ? "Yes\n" : "No\n";

echo "SmartPhone parent class: " . get_parent_class(SmartPhone::class) . "\n";

echo "ElectronicItem parent class: " . get_parent_class(ElectronicItem::class) . "\n";

echo "\n===== END OF TEST =====\n";