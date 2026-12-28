//LUKEISHIA OSEI AGYEIWAA,22463858,Q2

<?php
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

header('Content-Type: text/plain');

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-12-31");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-01-15");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2200, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
echo "\nExpiry check ($today)\n";
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()}: " . ($food->isExpired($today) ? "expired" : "not expired") . "\n";
}

echo "\nAfter 10% discount\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\nIs the SmartPhone a Product?\n";
var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";
