<?php
// Name: Essar Jehu | ID: 22479983 | Q3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0248049481'),
    new CardPayment('4039586742275984'),
    new CashPayment(),
    new BankTransfer('GCB Bank')
];

$amount = 200;
$totalFees = 0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

echo 'Total Fees: GHS ' . sprintf('%.2f', $totalFees) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Invalid MoMo caught: ' . $e->getMessage() . "\n";
}