<?php

namespace App\Imports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LeadsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Lead([
            'name'   => $row['nama'],
            'email'  => $row['email'],
            'status' => strtolower($row['status'] ?? 'new'),
            'source' => $row['source'],
        ]);
    }
}
