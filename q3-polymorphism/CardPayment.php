<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}