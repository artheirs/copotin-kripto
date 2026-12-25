<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\SellerVerification;
use App\Support\Mask;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        return view('admin.verifications.index', [
            'items' => SellerVerification::with('store.user')
                ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
                ->orderBy('created_at')->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(SellerVerification $verification)
    {
        $verification->load(['store.user', 'reviewer']);

        return view('admin.verifications.show', ['v' => $verification]);
    }

    /**
     * Membuat kode 6 digit baru lalu membuka WhatsApp ke nomor penjual dengan pesan berisi kode.
     * Setiap pengiriman dicatat di log admin. Kode lama otomatis tidak berlaku.
     */
    public function sendCode(SellerVerification $verification)
    {
        abort_unless($verification->status === 'menunggu' && ! $verification->phoneConfirmed(), 409);

        $code = $verification->issueCode();
        AdminActivityLog::record('kirim_kode_verifikasi', $verification);
        Notify::send($verification->store->user, 'Kode verifikasi dikirim', 'Cek WhatsApp '.Mask::phone($verification->phone).', lalu masukkan kodenya di halaman Verifikasi penjual.', route('seller.verification'));

        $message = 'Kode verifikasi '.config('app.name').' untuk toko '.$verification->store->name.': '.$code
            .'. Masukkan kode ini di halaman Verifikasi penjual. Jangan berikan kode ini kepada siapa pun.';

        return redirect()->away($verification->whatsappLink($message));
    }

    public function approve(SellerVerification $verification)
    {
        abort_unless($verification->status === 'menunggu', 409);
        if (! $verification->phoneConfirmed()) {
            return back()->withErrors(['approve' => 'Nomor WhatsApp penjual belum terkonfirmasi. Kirim kode lebih dulu.']);
        }

        DB::transaction(function () use ($verification) {
            $verification->update(['status' => 'disetujui', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
            $verification->store->update(['verification_status' => 'disetujui', 'verified_at' => now()]);
            AdminActivityLog::record('setujui_verifikasi', $verification->store, ['status' => 'menunggu'], ['status' => 'disetujui']);
            Notify::verificationDecision($verification->store, true);
        });

        return redirect()->route('admin.verifications.index')->with('status', $verification->store->name.' sekarang penjual terverifikasi.');
    }

    public function reject(Request $request, SellerVerification $verification)
    {
        abort_unless($verification->status === 'menunggu', 409);
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:255']]);

        DB::transaction(function () use ($verification, $data) {
            $verification->update(['status' => 'ditolak', 'rejection_reason' => $data['reason'], 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
            $verification->store->update(['verification_status' => 'ditolak']);
            AdminActivityLog::record('tolak_verifikasi', $verification->store, ['status' => 'menunggu'], ['status' => 'ditolak', 'alasan' => $data['reason']]);
            Notify::verificationDecision($verification->store, false, $data['reason']);
        });

        return redirect()->route('admin.verifications.index')->with('status', 'Pengajuan '.$verification->store->name.' ditolak dengan alasan tercatat.');
    }
}
