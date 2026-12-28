<?php
declare(strict_types=1);
require __DIR__ . '/products.php';

$rice  = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-12-31');
$milk  = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent" . PHP_EOL;
echo "Parent of $parent: " . get_parent_class($parent) . PHP_EOL;
