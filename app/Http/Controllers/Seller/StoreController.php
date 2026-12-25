<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function edit(Request $request)
    {
        return view('seller.store', ['store' => $request->user()->store, 'codMax' => Setting::int('cod_max_amount', 1000000)]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'description' => ['nullable', 'string', 'max:1000'],
            'shipping_fee' => ['required', 'integer', 'min:0', 'max:500000'],
        ], ['whatsapp.regex' => 'Nomor WhatsApp diawali 08 atau +628.']);
        $data['cod_enabled'] = $request->boolean('cod_enabled');

        $request->user()->store->update($data);

        return redirect()->route('seller.store.edit')->with('status', 'Profil toko disimpan.');
    }
}
