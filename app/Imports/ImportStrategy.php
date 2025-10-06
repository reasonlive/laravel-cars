<?php

namespace App\Imports;

interface ImportStrategy
{
    public function handleRow(array $row): void;
}
