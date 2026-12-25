@props(['product', 'eager' => false])
<a {{ $attributes->class(['card']) }} href="{{ route('product.show', $product) }}">
    <x-photo :image="$product->coverImage" :alt="'Foto '.$product->name" :eager="$eager" />
    <div class="card-body">
        <div class="card-title">{{ $product->name }}</div>
        @if ($fit = $product->fitSummary())
            <div class="card-fit">Cocok: {{ $fit }}</div>
        @endif
        <span class="price mt-1">{{ \App\Support\Label::rupiah($product->price) }}</span>
        <x-meter :product="$product" />
        @if ($product->relationLoaded('store') && $product->store?->city)
            <div class="mt-1 flex items-center gap-1.5 text-xs text-graphite"><x-icon name="pin" size="14" class="shrink-0" /><span class="truncate">{{ $product->store->city }}</span></div>
        @endif
    </div>
</a>
