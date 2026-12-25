<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        return view('admin.users.index', [
            'users' => User::with(['roles', 'store'])
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
                ->latest()->paginate(20)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function suspend(Request $request, User $user)
    {
        abort_if($user->hasRole('admin'), 403, 'Akun admin tidak bisa ditangguhkan dari sini.');
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:255']]);

        DB::transaction(function () use ($user, $data) {
            $user->update(['status' => 'ditangguhkan', 'suspended_reason' => $data['reason']]);
            // Toko ikut ditangguhkan, jadi semua listingnya hilang dari katalog.
            if ($user->store && $user->store->verification_status === 'disetujui') {
                $user->store->update(['verification_status' => 'ditangguhkan']);
            }
            DB::table('sessions')->where('user_id', $user->id)->delete();
            AdminActivityLog::record('tangguhkan_pengguna', $user, ['status' => 'aktif'], ['status' => 'ditangguhkan', 'alasan' => $data['reason']]);
        });

        return back()->with('status', $user->name.' ditangguhkan.');
    }

    public function restore(User $user)
    {
        DB::transaction(function () use ($user) {
            $user->update(['status' => 'aktif', 'suspended_reason' => null]);
            if ($user->store && $user->store->verification_status === 'ditangguhkan') {
                $user->store->update(['verification_status' => 'disetujui']);
            }
            AdminActivityLog::record('pulihkan_pengguna', $user, ['status' => 'ditangguhkan'], ['status' => 'aktif']);
        });

        return back()->with('status', $user->name.' dipulihkan.');
    }
}
