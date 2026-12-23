<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}