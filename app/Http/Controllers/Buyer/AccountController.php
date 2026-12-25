<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Profil, kata sandi, dan alamat tersimpan. */
class AccountController extends Controller
{
    private const PHONE = ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'];

    public function profile(Request $request)
    {
        return view('buyer.profile', [
            'user' => $request->user(),
            'addresses' => $request->user()->addresses()->orderByDesc('is_primary')->latest()->get(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => self::PHONE,
        ], ['phone.regex' => 'Nomor HP diawali 08 atau +628.']);
        $user->update($data);

        return redirect()->route('account.profile')->with('status', 'Profil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], ['current_password' => 'kata sandi sekarang', 'password' => 'kata sandi baru']);
        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('account.profile')->with('status', 'Kata sandi diganti.');
    }

    private function addressRules(): array
    {
        return [
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => self::PHONE,
            'street' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'digits:5'],
        ];
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validateWithBag('alamatBaru', $this->addressRules(), ['phone.regex' => 'Nomor HP diawali 08 atau +628.'], $this->addressNames());
        $user = $request->user();
        $user->addresses()->create($data + ['is_primary' => ! $user->addresses()->exists()]);

        return redirect()->route('account.profile')->with('status', 'Alamat "'.$data['label'].'" disimpan.');
    }

    public function updateAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $address->update($request->validateWithBag('alamat'.$address->id, $this->addressRules(), ['phone.regex' => 'Nomor HP diawali 08 atau +628.'], $this->addressNames()));

        return redirect()->route('account.profile')->with('status', 'Alamat "'.$address->label.'" diperbarui.');
    }

    public function primaryAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->update(['is_primary' => false]);
            $address->update(['is_primary' => true]);
        });

        return redirect()->route('account.profile')->with('status', '"'.$address->label.'" jadi alamat utama.');
    }

    public function destroyAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $wasPrimary = $address->is_primary;
        $address->delete();
        if ($wasPrimary) {
            $request->user()->addresses()->latest()->first()?->update(['is_primary' => true]);
        }

        return redirect()->route('account.profile')->with('status', 'Alamat dihapus.');
    }

    private function addressNames(): array
    {
        return ['label' => 'nama alamat', 'street' => 'jalan dan nomor rumah', 'district' => 'kecamatan', 'province' => 'provinsi', 'postal_code' => 'kode pos'];
    }
}
