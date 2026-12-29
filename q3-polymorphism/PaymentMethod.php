<?php
// Name: Essar Jehu | ID: 22479983 | Q3: Polymorphism
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}