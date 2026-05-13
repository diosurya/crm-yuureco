<?php

namespace App\Imports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CustomersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Customer([
            'name'           => $row['nama'],
            'whatsapp'       => $row['nomor_wa'],
            'email'          => $row['email'],
            'order'          => $row['pesanan'],
            'location'       => $row['lokasi'],
            'purchase_date'  => $row['tanggal_pembelian'] ? \Carbon\Carbon::parse($row['tanggal_pembelian']) : null,
            'important_chat' => $row['chat_penting'],
        ]);
    }
}
