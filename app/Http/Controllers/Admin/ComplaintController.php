<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Complaint;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Laporan "tidak sesuai deskripsi". */
class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'terbuka');

        return view('admin.complaints.index', [
            'complaints' => Complaint::with(['conformity.photos', 'conformity.order.store', 'conformity.order.items', 'conformity.order.checkout.buyer'])
                ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
                ->oldest()->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function decide(Request $request, Complaint $complaint, OrderService $service)
    {
        abort_unless($complaint->status === 'terbuka', 409);
        $data = $request->validate([
            'decision' => ['required', 'in:diterima,ditolak'],
            'decision_note' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        DB::transaction(function () use ($complaint, $data, $service) {
            $complaint->update($data['decision'] === 'diterima'
                ? ['status' => 'diterima', 'decided_by' => auth()->id(), 'decision_note' => $data['decision_note'], 'decided_at' => now()]
                : ['status' => 'ditolak', 'decided_by' => auth()->id(), 'decision_note' => $data['decision_note'], 'decided_at' => now()]);

            $order = $complaint->conformity->order;
            $extra = ['completed_at' => now()];
            if ($data['decision'] === 'diterima') {
                // Dana tidak diteruskan ke penjual. Pengembalian barang fisik di luar sistem.
                $extra['payment_status'] = 'dikembalikan';
            }
            $service->transition($order, 'selesai', 'admin', 'Laporan '.$data['decision'].': '.$data['decision_note'], $extra);
            AdminActivityLog::record('putuskan_laporan', $complaint, ['status' => 'terbuka'], ['status' => $data['decision']]);
        });

        return back()->with('status', 'Keputusan laporan dicatat.');
    }
}
