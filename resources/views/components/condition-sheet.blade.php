@props(['product', 'heading' => 'Lembar kondisi', 'footer' => true])
{{-- Motif lembar kondisi (nota bengkel). Versi baca: detail barang dan moderasi admin. --}}
<section {{ $attributes->class(['sheet']) }} aria-label="{{ $heading }}">
    <div class="sheet-head"><h2>{{ $heading }}</h2><span class="sheet-no">Listing #{{ $product->listingNumber() }}</span></div>
    <dl>
        <div class="row"><dt>Tingkat kondisi</dt><dd><x-meter :product="$product" /></dd></div>
        <div class="row"><dt>Cacat fisik</dt><dd>{{ $product->has_defects ? 'Ada. '.$product->defect_notes : 'Tidak ada cacat yang dicatat penjual' }}</dd></div>
        <div class="row"><dt>Kelengkapan</dt><dd>{{ $product->completeness }}</dd></div>
        <div class="row"><dt>Status fungsi</dt><dd>{{ $product->functionalLabel() }}</dd></div>
        <div class="row"><dt>Merek part</dt><dd>{{ $product->part_brand ?: 'Tidak dicantumkan' }}</dd></div>
        <div class="row"><dt>Nomor part</dt><dd class="num">{{ $product->part_number ?: 'Tidak dicantumkan' }}</dd></div>
    </dl>
    @if ($footer)
        <div class="sheet-foot">
            @if ($product->status === 'tayang' && $product->published_at)
                <x-stamp>Listing terverifikasi</x-stamp><span>Tayang sejak {{ $product->published_at->translatedFormat('j M Y') }}</span>
            @else
                <x-stamp soft>Menunggu pemeriksaan</x-stamp><span>Belum tayang untuk pembeli</span>
            @endif
        </div>
    @endif
</section>
