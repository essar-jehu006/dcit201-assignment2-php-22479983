<?php
// Name: Essar Jehu | ID: 22479983 | Q3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (strlen($phone) !== 10 || !ctype_digit($phone) || $phone[0] !== '0') {
            throw new InvalidArgumentException('Phone must be 10 digits starting with 0.');
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return 'MoMo (' . $this->network->value . ' - ' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
