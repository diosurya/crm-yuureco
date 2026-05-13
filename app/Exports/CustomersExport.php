<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Customer::all();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Nomor WA',
            'Email',
            'Pesanan',
            'Lokasi',
            'Tanggal Pembelian',
            'Chat Penting',
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->name,
            $customer->whatsapp,
            $customer->email,
            $customer->order,
            $customer->location,
            $customer->purchase_date?->format('Y-m-d'),
            $customer->important_chat,
        ];
    }
}
