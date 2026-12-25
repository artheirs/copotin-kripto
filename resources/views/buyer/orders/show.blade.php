@php use App\Support\Label; @endphp
<x-layouts.app :title="'Pesanan '.$order->code">
<div class="container-page pt-10">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('orders.index') }}">Pesanan saya</a> / <span class="num">{{ $order->code }}</span></nav>
    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="title-1">Pesanan <span class="num">{{ $order->code }}</span></h1>
            <p class="mt-2 text-graphite">dari <a class="link-quiet" href="{{ route('store.show', $order->store) }}">{{ $order->store->name }}</a> · {{ $order->created_at->translatedFormat('j F Y, H.i') }}</p>
        </div>
        <div class="flex flex-wrap gap-2"><span class="badge {{ $order->statusTone() }}">{{ $order->statusLabel() }}</span><span class="badge {{ $order->paymentTone() }}">{{ $order->paymentLabel() }}</span></div>
    </div>
    <div class="mt-6"><x-flash /></div>

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div class="grid gap-8">
            {{-- Satu aksi utama sesuai status pesanan. --}}
            @if ($order->status === 'menunggu_konfirmasi')
                <div class="notice n-wait"><div><strong>Menunggu konfirmasi penjual</strong>Penjual punya waktu sampai {{ $order->confirm_deadline_at->translatedFormat('j M, H.i') }}. Kalau lewat, pesanan batal otomatis dan stok kembali.</div></div>
            @elseif ($order->status === 'diproses')
                <div class="notice n-info"><div><strong>Penjual sedang mengemas barang</strong>Nomor resi muncul di sini setelah barang dikirim.</div></div>
            @elseif ($order->status === 'dikirim')
                <section class="panel">
                    <h2 class="title-3">Barang dalam perjalanan</h2>
                    <p class="mt-2 text-sm">Kurir <strong>{{ $order->courier }}</strong>, resi <strong class="num">{{ $order->tracking_number }}</strong>, dikirim {{ $order->shipped_at->translatedFormat('j M Y') }}.</p>
                    <form method="post" action="{{ route('orders.received', $order) }}" class="mt-5">@csrf<button class="btn btn-primary" type="submit">Barang sudah saya terima</button></form>
                    <p class="mt-3 text-xs text-graphite">Kalau tidak ditandai, pesanan selesai otomatis 7 hari setelah dikirim dan Anda tidak dapat lagi melapor tidak sesuai.</p>
                </section>
            @elseif ($order->status === 'diterima' && $order->canAnswerConformity())
                <section class="sheet" aria-labelledby="judul-sesuai" x-data="{ answer: '{{ old('is_conform') }}' }">
                    <div class="sheet-head"><h2 id="judul-sesuai">Apakah barangnya sesuai deskripsi?</h2><span class="sheet-no">Batas {{ $order->conformityDeadline()->translatedFormat('j M, H.i') }}</span></div>
                    <form method="post" action="{{ route('orders.conformity', $order) }}" enctype="multipart/form-data" class="grid gap-4 p-4" novalidate>
                        @csrf
                        <p class="text-sm text-graphite">Bandingkan barang yang datang dengan lembar kondisi saat Anda membeli. Jawaban Anda masuk ke persentase kesesuaian toko ini.</p>
                        <fieldset class="grid gap-2 sm:grid-cols-2">
                            <legend class="sr-only">Jawaban</legend>
                            <label class="choice"><input type="radio" name="is_conform" value="1" x-model="answer" required> <span><strong class="block">Sesuai deskripsi</strong><span class="text-sm text-graphite">Pesanan selesai.</span></span></label>
                            <label class="choice"><input type="radio" name="is_conform" value="0" x-model="answer"> <span><strong class="block">Tidak sesuai</strong><span class="text-sm text-graphite">Laporan dikirim ke admin.</span></span></label>
                        </fieldset>
                        @error('is_conform')<p class="error-text">Pilih salah satu jawaban.</p>@enderror
                        <div x-show="answer === '0'" x-cloak class="grid gap-4">
                            <x-field name="reason" label="Bagian mana yang tidak sesuai?" required>
                                <textarea id="reason" name="reason" class="textarea" placeholder="contoh: di deskripsi tidak ada retak, tapi dudukan baut kiri patah">{{ old('reason') }}</textarea>
                            </x-field>
                            <x-field name="photos" label="Foto bukti (opsional, maks. 4)" for="photos">
                                <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="input !py-2">
                            </x-field>
                        </div>
                        <button class="btn btn-primary justify-self-start" type="submit">Kirim jawaban</button>
                    </form>
                </section>
            @elseif ($order->status === 'bermasalah')
                <div class="notice n-bad"><div><strong>Laporan sedang diperiksa admin</strong>{{ $order->conformity?->reason }}</div></div>
            @elseif ($order->status === 'selesai' && ! $order->review && auth()->id() === $order->checkout->buyer_id)
                <section class="panel" aria-labelledby="judul-ulasan">
                    <h2 id="judul-ulasan" class="title-3">Beri ulasan untuk {{ $order->store->name }}</h2>
                    <form method="post" action="{{ route('orders.review', $order) }}" class="mt-4 grid gap-4" novalidate>
                        @csrf
                        <fieldset>
                            <legend class="field-label mb-2">Nilai</legend>
                            <div class="flex flex-wrap gap-2">
                                @for ($r = 5; $r >= 1; $r--)
                                    <label class="choice !py-2"><input type="radio" name="rating" value="{{ $r }}" @checked(old('rating') == $r)> <span class="num font-bold">{{ $r }}</span></label>
                                @endfor
                            </div>
                            @error('rating')<p class="error-text mt-1">{{ $message }}</p>@enderror
                        </fieldset>
                        <x-field name="comment" label="Komentar (opsional)">
                            <textarea id="comment" name="comment" class="textarea" placeholder="Pengemasan, kecepatan kirim, kejelasan deskripsi">{{ old('comment') }}</textarea>
                        </x-field>
                        <button class="btn btn-primary justify-self-start" type="submit">Kirim ulasan</button>
                    </form>
                </section>
            @endif

            @if ($order->conformity && $order->conformity->complaint && $order->conformity->complaint->status !== 'terbuka')
                <div class="notice {{ $order->conformity->complaint->status === 'diterima' ? 'n-ok' : 'n-info' }}"><div>
                    <strong>Laporan {{ $order->conformity->complaint->status }} oleh admin</strong>{{ $order->conformity->complaint->decision_note }}
                    @if ($order->conformity->complaint->status === 'diterima') Penjual wajib mengembalikan uang Anda setelah barang dikirim balik. Atur pengirimannya langsung dengan penjual lewat WhatsApp toko. @endif
                </div></div>
            @endif

            @include('partials.order-items')

            @if ($order->status === 'menunggu_konfirmasi')
                <div>
                    <button type="button" class="btn btn-danger" data-open-dialog="dialog-batal">Batalkan pesanan</button>
                    <dialog id="dialog-batal" class="modal" aria-labelledby="judul-batal">
                        <form method="post" action="{{ route('orders.cancel', $order) }}">
                            @csrf
                            <div class="dialog-body grid gap-4">
                                <h2 id="judul-batal" class="title-3">Batalkan pesanan {{ $order->code }}?</h2>
                                <p class="text-sm text-graphite">Stok barang dikembalikan ke penjual. Tindakan ini tidak bisa dibatalkan.</p>
                                <x-field name="reason" label="Alasan" for="alasan-batal" required>
                                    <input id="alasan-batal" name="reason" class="input" required placeholder="contoh: salah pilih tahun kendaraan">
                                </x-field>
                            </div>
                            <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Kembali</button><button type="submit" class="btn btn-danger">Ya, batalkan</button></div>
                        </form>
                    </dialog>
                </div>
            @endif
        </div>

        <aside class="grid gap-6">
            <section class="panel"><h2 class="title-3 mb-4">Riwayat status</h2>@include('partials.order-timeline')</section>
            <section class="panel text-sm">
                <h2 class="title-3 mb-3">Dikirim ke</h2>
                <p class="font-semibold">{{ $order->checkout->recipient_name }} · <span class="num">{{ $order->checkout->recipient_phone }}</span></p>
                <p class="mt-1 whitespace-pre-line text-graphite">{{ $order->checkout->shipping_address }}</p>
                <hr class="rule !my-4">
                <a class="btn btn-block" href="{{ $order->store->whatsappLink('Halo, saya menanyakan pesanan '.$order->code.'.') }}" target="_blank" rel="noopener"><x-icon name="chat" size="18" /> Hubungi penjual</a>
            </section>
        </aside>
    </div>
</div>
</x-layouts.app>
