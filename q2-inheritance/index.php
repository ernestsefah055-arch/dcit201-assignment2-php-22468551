<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-07-15');
$expiredFood = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-10-01');
$hub = new ElectronicItem('Charger', 350.00, 'EL-010', 12);
$phone = new SmartPhone('Iphone 11', 4800.00, 'SP-100', 24, 256);

echo $freshFood->getFoodSummary() . "\n";
echo $expiredFood->getFoodSummary() . "\n";
echo $hub->getElectronicSummary() . "\n";
echo $phone->getSmartPhoneSummary() . "\n";

echo 'Fresh expired? ' . ($freshFood->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Milk expired? ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . "\n";

$phone->applyDiscount(10.0);
echo 'Phone after 10% discount: ' . $phone->getSmartPhoneSummary() . "\n";

var_dump($phone instanceof Product);
echo 'Direct parent of SmartPhone: ' . get_parent_class($phone) . "\n";