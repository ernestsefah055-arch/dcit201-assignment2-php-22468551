<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}