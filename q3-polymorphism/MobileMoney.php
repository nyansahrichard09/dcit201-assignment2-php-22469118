<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 3: Polymorphism

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits and start with 0.");
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}