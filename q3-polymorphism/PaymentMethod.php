<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}