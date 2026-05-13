<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Exports\CustomersExport;
use App\Imports\CustomersImport;
use Maatwebsite\Excel\Facades\Excel;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('purchase_date')) {
            $query->whereDate('purchase_date', $request->purchase_date);
        }

        if ($request->filled('order')) {
            $query->where('order', 'like', '%' . $request->order . '%');
        }

        $customers = $query->latest()->paginate(10)->withQueryString();
        
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'required|email|unique:customers,email',
            'order' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'important_chat' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'order' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'important_chat' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function export() 
    {
        return Excel::download(new CustomersExport, 'customers.xlsx');
    }

    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new CustomersImport, $request->file('file'));
        
        return redirect()->route('customers.index')->with('success', 'Customers imported successfully.');
    }

    public function downloadTemplate()
    {
        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\WithHeadings {
            public function headings(): array {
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
        }, 'template_customer.xlsx');
    }
}
