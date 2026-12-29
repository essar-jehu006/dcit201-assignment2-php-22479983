<?php
// Name: Essar Jehu | ID: 22479983 | Q2: Inheritance
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $priceText = sprintf('%.2f', $this->price);
        return $this->name . ' (' . $this->sku . ') - GHS ' . $priceText;
    }

    public function applyDiscount(float $percent): void
    {
        $discount = $this->price * ($percent / 100);
        $newPrice = $this->price - $discount;
        if ($newPrice < 0) {
            $newPrice = 0;
        }
        $this->price = round($newPrice, 2);
    }
}
