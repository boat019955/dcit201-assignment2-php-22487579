<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 4: Abstraction (what every exporter must be able to do)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
