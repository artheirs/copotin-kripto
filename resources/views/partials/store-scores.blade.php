{{-- Skor toko dari database. Persentase baru tampil setelah jumlah konfirmasi mencapai batas. --}}
<dl class="grid grid-cols-2 gap-4">
    <div>
        @if ($conformity['enough'])
            <dt class="sr-only">Kesesuaian deskripsi</dt>
            <dd class="num text-[1.375rem] font-extrabold leading-tight tracking-tight">{{ $conformity['percent'] }}%</dd>
            <dd class="text-sm text-graphite">barang sesuai deskripsi ({{ $conformity['conform'] }} dari {{ $conformity['total'] }} pembeli)</dd>
        @else
            <dt class="text-sm font-semibold">Kesesuaian deskripsi</dt>
            <dd class="text-sm text-graphite">Belum cukup data: <span class="num">{{ $conformity['total'] }}</span> dari minimal <span class="num">{{ $conformity['min'] }}</span> konfirmasi pembeli.</dd>
        @endif
    </div>
    <div>
        @if ($rating['count'] > 0)
            <dt class="sr-only">Nilai ulasan</dt>
            <dd class="num text-[1.375rem] font-extrabold leading-tight tracking-tight">{{ number_format($rating['average'], 1, ',', '.') }} / 5</dd>
            <dd class="text-sm text-graphite">dari {{ $rating['count'] }} ulasan</dd>
        @else
            <dt class="text-sm font-semibold">Ulasan</dt>
            <dd class="text-sm text-graphite">Belum ada ulasan.</dd>
        @endif
    </div>
</dl>
