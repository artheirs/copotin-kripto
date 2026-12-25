<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Verifikasi penjual lewat nomor WhatsApp.
 * Alur: penjual mengajukan data, admin mengirim kode 6 digit lewat WhatsApp, penjual memasukkan kodenya,
 * lalu admin menyetujui. Admin tidak bisa menyetujui sebelum nomornya terkonfirmasi.
 */
class VerificationController extends Controller
{
    public function create(Request $request)
    {
        $store = $request->user()->store;

        return view('seller.verification', [
            'store' => $store,
            'current' => $store->verifications()->where('status', 'menunggu')->latest()->first(),
            'history' => $store->verifications()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $store = $request->user()->store;
        abort_unless(in_array($store->verification_status, ['belum_mengajukan', 'ditolak'], true), 409);

        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'address' => ['required', 'string', 'max:255'],
            'consent' => ['accepted'],
        ], [
            'phone.regex' => 'Nomor WhatsApp diawali 08 atau +628, contoh 081234567890.',
            'consent.accepted' => 'Centang pernyataan bahwa data dan nomor WhatsApp ini milik Anda.',
        ]);

        DB::transaction(function () use ($store, $data) {
            $store->verifications()->create([
                'owner_name' => $data['owner_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'status' => 'menunggu',
            ]);
            $store->update(['verification_status' => 'menunggu']);
        });

        foreach (User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get() as $admin) {
            Notify::send($admin, 'Pengajuan verifikasi: '.$store->name, 'Kirim kode verifikasi ke WhatsApp penjual.', route('admin.verifications.index'));
        }

        return redirect()->route('seller.verification')->with('status', 'Pengajuan terkirim. Admin akan mengirim kode 6 digit ke WhatsApp '.$data['phone'].'.');
    }

    public function confirm(Request $request)
    {
        $verification = $request->user()->store->verifications()->where('status', 'menunggu')->latest()->firstOrFail();
        abort_if($verification->phoneConfirmed() || ! $verification->code_sent_at, 409);

        $data = $request->validate(['code' => ['required', 'digits:6']], ['code.digits' => 'Kode terdiri dari 6 angka.']);

        if ($verification->codeLocked()) {
            throw ValidationException::withMessages(['code' => 'Kode salah 5 kali. Minta admin mengirim kode baru.']);
        }
        if (! hash_equals((string) $verification->verification_code, $data['code'])) {
            $verification->increment('code_attempts');
            $left = $verification::MAX_ATTEMPTS - $verification->code_attempts;
            throw ValidationException::withMessages(['code' => $left > 0 ? "Kode tidak cocok. Sisa {$left} kali percobaan." : 'Kode salah 5 kali. Minta admin mengirim kode baru.']);
        }

        $verification->update(['phone_confirmed_at' => now(), 'verification_code' => null]);
        foreach (User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get() as $admin) {
            Notify::send($admin, 'Nomor terkonfirmasi: '.$verification->store->name, 'Pengajuan siap diputuskan.', route('admin.verifications.show', $verification), 'ok');
        }

        return redirect()->route('seller.verification')->with('status', 'Nomor WhatsApp terkonfirmasi. Admin akan memeriksa data toko Anda.');
    }
}
