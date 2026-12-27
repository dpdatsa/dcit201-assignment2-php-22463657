<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 2
declare(strict_types=1);

require __DIR__ . '/Product.php';
require __DIR__ . '/FoodItem.php';
require __DIR__ . '/ElectronicItem.php';
require __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-27';
echo "\nChecked on $today\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount:\n{$phone->getSummary()}\n";
echo "New price: {$phone->getPrice()}\n";

echo "\nSmartPhone is a Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . "\n";
