<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:150',
            'email' => 'nullable|email|max:150',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ];
    }

    public function index()
    {
        $customers = Customer::orderBy('nama')->paginate(10);

        return view('customer.index', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        Customer::create($request->validate($this->rules()));

        return redirect()->route('customer.index')->with('sukses', 'Customer berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($request->validate($this->rules()));

        return redirect()->route('customer.show', $customer)->with('sukses', 'Customer berhasil diubah.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customer.index')->with('sukses', 'Customer berhasil dihapus.');
    }
}