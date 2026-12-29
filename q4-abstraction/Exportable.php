<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}