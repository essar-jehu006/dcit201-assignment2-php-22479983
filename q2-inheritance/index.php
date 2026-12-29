<?php
// Name: Essar Jehu | ID: 22479983 | Q2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

function yesNo(bool $value): string
{
    if ($value) {
        return 'yes';
    }
    return 'no';
}

$milk = new FoodItem('Fresh Milk', 25, 'FD-001', '2025-01-10');
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-002', '2027-06-01');
$tv = new ElectronicItem('Campus TV 32"', 1800, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9a', 4200, 'PH-100', 24, 256);

$today = '2026-12-28';

echo $milk->getSummary() . ' | Expired today? ' . yesNo($milk->isExpired($today)) . "\n";
echo $rice->getSummary() . ' | Expired today? ' . yesNo($rice->isExpired($today)) . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . "\n";

echo 'SmartPhone instanceof Product: ' . yesNo($phone instanceof Product) . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . "\n";