<?php
// Name: Essar Jehu | ID: 22479983 | Q3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return 'Card ending in ' . $last4;
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
