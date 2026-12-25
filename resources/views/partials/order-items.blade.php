@php use App\Support\Label; @endphp
<section class="panel !p-0" aria-label="Barang dalam pesanan">
    <ul>
        @foreach ($order->items as $item)
            <li class="grid grid-cols-[72px_minmax(0,1fr)_auto] items-center gap-4 border-b border-line px-5 py-4 last:border-b-0">
                <x-photo :image="$item->product?->coverImage" alt="" class="rounded-[6px] border border-line" />
                <div class="min-w-0">
                    <p class="font-semibold">{{ $item->product_name }}</p>
                    <x-meter :grade="$item->condition_grade" />
                </div>
                <p class="num text-right text-sm"><span class="text-graphite">{{ $item->quantity }} x {{ Label::rupiah($item->unit_price) }}</span><br><strong>{{ Label::rupiah($item->subtotal) }}</strong></p>
            </li>
        @endforeach
    </ul>
    <dl class="grid gap-1 border-t border-ink px-5 py-4 text-sm">
        <div class="flex justify-between"><dt class="text-graphite">Harga barang</dt><dd class="num">{{ Label::rupiah($order->items_total) }}</dd></div>
        <div class="flex justify-between"><dt class="text-graphite">Ongkir</dt><dd class="num">{{ Label::rupiah($order->shipping_fee) }}</dd></div>
        <div class="flex justify-between text-base"><dt class="font-bold">Total</dt><dd class="price num">{{ Label::rupiah($order->total) }}</dd></div>
    </dl>
</section>
