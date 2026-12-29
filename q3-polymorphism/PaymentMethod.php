<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}