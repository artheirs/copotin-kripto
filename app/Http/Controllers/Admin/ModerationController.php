<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Product;
use App\Support\Label;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Lapis verifikasi ke-3: admin memeriksa listing sebelum tayang. Antrean dari yang paling lama menunggu. */
class ModerationController extends Controller
{
    public function index()
    {
        return view('admin.moderation.index', [
            'products' => Product::where('status', 'menunggu_moderasi')
                ->with(['coverImage', 'store', 'category'])
                ->oldest('submitted_at')->paginate(15),
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['images', 'store.user', 'category.parent', 'compatibilities.vehicleModel.brand', 'moderations.admin']);

        return view('admin.moderation.show', [
            'product' => $product,
            'nextId' => Product::where('status', 'menunggu_moderasi')->where('id', '!=', $product->id)->oldest('submitted_at')->value('id'),
            'reasons' => Label::REJECT_REASON,
        ]);
    }

    public function approve(Request $request, Product $product)
    {
        abort_unless($product->status === 'menunggu_moderasi', 409);
        $data = $request->validate(['note' => ['nullable', 'string', 'max:255']]);

        DB::transaction(function () use ($product, $data) {
            $product->moderations()->create(['admin_id' => auth()->id(), 'decision' => 'disetujui', 'note' => $data['note'] ?? null]);
            $product->update(['status' => $product->stock > 0 ? 'tayang' : 'habis', 'published_at' => now()]);
            AdminActivityLog::record('setujui_listing', $product, ['status' => 'menunggu_moderasi'], ['status' => $product->status]);
            Notify::listingDecision($product, true);
        });

        return $this->next($product, '"'.$product->name.'" disetujui dan tayang.');
    }

    public function reject(Request $request, Product $product)
    {
        abort_unless($product->status === 'menunggu_moderasi', 409);
        $data = $request->validate([
            'reason_code' => ['required', Rule::in(array_keys(Label::REJECT_REASON))],
            'note' => ['required_if:reason_code,lainnya', 'nullable', 'string', 'max:255'],
        ], ['note.required_if' => 'Tulis alasannya kalau memilih "alasan lain".']);

        DB::transaction(function () use ($product, $data) {
            $product->moderations()->create(['admin_id' => auth()->id(), 'decision' => 'ditolak'] + $data);
            $product->update(['status' => 'ditolak']);
            AdminActivityLog::record('tolak_listing', $product, ['status' => 'menunggu_moderasi'], ['status' => 'ditolak', 'alasan' => $data['reason_code']]);
            Notify::listingDecision($product, false, Label::REJECT_REASON[$data['reason_code']].($data['note'] ?? null ? '. '.$data['note'] : ''));
        });

        return $this->next($product, '"'.$product->name.'" ditolak. Penjual melihat alasannya di daftar barang.');
    }

    private function next(Product $product, string $message)
    {
        $next = Product::where('status', 'menunggu_moderasi')->oldest('submitted_at')->first();

        return $next
            ? redirect()->route('admin.moderation.show', $next)->with('status', $message)
            : redirect()->route('admin.moderation.index')->with('status', $message.' Antrean kosong.');
    }
}
