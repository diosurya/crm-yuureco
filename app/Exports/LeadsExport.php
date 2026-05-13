<?php

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LeadsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Lead::all();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Status',
            'Source',
        ];
    }

    public function map($lead): array
    {
        return [
            $lead->name,
            $lead->email,
            $lead->status,
            $lead->source,
        ];
    }
}
