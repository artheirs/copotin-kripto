<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Pembeli mengaktifkan peran penjual dengan membuat profil toko (rute /jadi-penjual). */
class StartController extends Controller
{
    public function create(Request $request)
    {
        if ($request->user()?->hasRole('penjual')) {
            return redirect()->route('seller.dashboard');
        }

        return view('seller.start');
    }

    public function store(Request $request)
    {
        abort_if($request->user()->hasRole('penjual'), 409);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], ['whatsapp.regex' => 'Nomor WhatsApp diawali 08 atau +628.']);

        DB::transaction(function () use ($request, $data) {
            $slug = Str::slug($data['name']);
            $base = $slug;
            $i = 2;
            while (Store::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$i++;
            }
            $request->user()->store()->create($data + ['slug' => $slug, 'shipping_fee' => 0]);
            $request->user()->assignRole('penjual');
        });

        return redirect()->route('seller.verification')->with('status', 'Toko dibuat. Langkah berikutnya: ajukan verifikasi penjual supaya listing boleh diajukan ke moderasi.');
    }
}
