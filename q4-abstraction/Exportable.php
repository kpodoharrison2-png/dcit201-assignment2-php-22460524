<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 4 - Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}