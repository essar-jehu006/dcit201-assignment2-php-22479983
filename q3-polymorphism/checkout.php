<?php
// Name: Essar Jehu | ID: 22479983 | Q3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    $amountText = sprintf('%.2f', $amount);
    $feeText = sprintf('%.2f', $fee);
    $totalText = sprintf('%.2f', $total);

    return 'Amount: GHS ' . $amountText
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . $feeText
        . ' | Total: GHS ' . $totalText;
}
