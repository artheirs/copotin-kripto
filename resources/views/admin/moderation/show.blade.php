@php use App\Support\Label; @endphp
<x-layouts.dashboard :title="'Moderasi '.$product->name" area="admin">
    <nav class="crumbs" aria-label="Jejak"><a href="{{ route('admin.moderation.index') }}">Moderasi listing</a> / <span class="num">#{{ $product->listingNumber() }}</span></nav>
    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="title-1">{{ $product->name }}</h1>
            <p class="mt-2 text-graphite">{{ $product->category->parent?->name }} / {{ $product->category->name }} · {{ Label::rupiah($product->price) }} · stok {{ $product->stock }}</p>
        </div>
        <x-badge :map="Label::PRODUCT_STATUS" :value="$product->status" />
    </div>

    <div class="mt-8 grid items-start gap-8 2xl:grid-cols-[minmax(0,1fr)_380px] xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="grid gap-8">
            <section aria-labelledby="judul-foto">
                <div class="section-head !mb-4"><h2 id="judul-foto" class="title-3">Foto ({{ $product->images->count() }})</h2></div>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($product->images as $img)
                        <figure>
                            <a href="{{ $img->url() }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-[6px] border border-line" aria-label="Buka {{ $img->angleLabel() }} ukuran penuh">
                                <img src="{{ $img->url() }}" alt="{{ $img->angleLabel() }}" width="{{ $img->width }}" height="{{ $img->height }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            </a>
                            <figcaption class="mt-1 text-xs font-semibold text-graphite">{{ $img->angleLabel() }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
            {{-- Lembar kondisi versi periksa: data yang sama dengan yang nanti dilihat pembeli. --}}
            <x-condition-sheet :product="$product" heading="Lembar kondisi dari penjual" :footer="false" />
            <section aria-labelledby="judul-cocok">
                <div class="section-head !mb-4"><h2 id="judul-cocok" class="title-3">Kecocokan kendaraan</h2></div>
                <div class="table-wrap"><table class="data"><thead><tr><th scope="col">Model</th><th scope="col">Tahun listing</th><th scope="col">Masa produksi model</th></tr></thead><tbody>
                    @foreach ($product->compatibilities as $c)
                        <tr><td>{{ $c->vehicleModel->fullName() }}</td><td class="num">{{ $c->years() }}</td><td class="num text-graphite">{{ $c->vehicleModel->year_start }} sampai {{ $c->vehicleModel->year_end ?? 'sekarang' }}</td></tr>
                    @endforeach
                </tbody></table></div>
            </section>
            <section aria-labelledby="judul-desk">
                <div class="section-head !mb-4"><h2 id="judul-desk" class="title-3">Deskripsi</h2></div>
                <p class="max-w-prose whitespace-pre-line">{{ $product->description }}</p>
            </section>
            @if ($product->moderations->isNotEmpty())
                <section aria-labelledby="judul-riwayat">
                    <div class="section-head !mb-4"><h2 id="judul-riwayat" class="title-3">Riwayat moderasi</h2></div>
                    <ul class="divide-y divide-line border-y border-line text-sm">
                        @foreach ($product->moderations as $m)
                            <li class="py-3"><strong>{{ ucfirst($m->decision) }}</strong> oleh {{ $m->admin->name }}, <span class="num">{{ $m->created_at->translatedFormat('j M Y H.i') }}</span>@if ($m->reason_code) · {{ Label::REJECT_REASON[$m->reason_code] }}@endif @if ($m->note)<span class="block text-graphite">{{ $m->note }}</span>@endif</li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside class="grid gap-4 xl:sticky xl:top-24">
            <section class="panel text-sm">
                <h2 class="title-3">Penjual</h2>
                <p class="mt-2 font-semibold">{{ $product->store->name }}</p>
                <p class="text-graphite">{{ $product->store->city }} · {{ $product->store->user->email }}</p>
                <p class="mt-2"><x-badge :map="Label::STORE_STATUS" :value="$product->store->verification_status" /></p>
            </section>
            @if ($product->status === 'menunggu_moderasi')
                <section class="panel grid gap-4" aria-labelledby="judul-putusan">
                    <h2 id="judul-putusan" class="title-3">Daftar periksa</h2>
                    <ul class="grid gap-2 text-sm">
                        <li>Foto asli barang, bukan foto katalog atau unduhan internet.</li>
                        <li>Cacat di lembar kondisi terlihat di foto close-up.</li>
                        <li>Tahun kecocokan masuk akal dengan masa produksi model.</li>
                        <li>Bukan barang terlarang.</li>
                    </ul>
                    <form method="post" action="{{ route('admin.moderation.approve', $product->id) }}">@csrf<button class="btn btn-primary btn-block" type="submit">Setujui dan tayangkan</button></form>
                    <button class="btn btn-danger btn-block" type="button" data-open-dialog="dialog-tolak">Tolak listing</button>
                    @if ($nextId)<a class="link-quiet text-center" href="{{ route('admin.moderation.show', $nextId) }}">Lewati, periksa listing berikutnya</a>@endif
                </section>
                <dialog id="dialog-tolak" class="modal" aria-labelledby="judul-tolak" x-data="{ code: '{{ old('reason_code') }}' }">
                    <form method="post" action="{{ route('admin.moderation.reject', $product->id) }}">
                        @csrf
                        <div class="dialog-body grid gap-4">
                            <h2 id="judul-tolak" class="title-3">Tolak "{{ $product->name }}"?</h2>
                            <fieldset class="grid gap-2"><legend class="field-label mb-1">Alasan baku</legend>
                                @foreach ($reasons as $key => $label)
                                    <label class="choice !py-2"><input type="radio" name="reason_code" value="{{ $key }}" x-model="code" required> {{ $label }}</label>
                                @endforeach
                            </fieldset>
                            <x-field name="note" label="Catatan untuk penjual" for="catatan-tolak">
                                <textarea id="catatan-tolak" name="note" class="textarea !min-h-[80px]" :required="code === 'lainnya'" placeholder="contoh: foto belakang buram, ulangi dengan cahaya cukup">{{ old('note') }}</textarea>
                            </x-field>
                        </div>
                        <div class="dialog-actions"><button type="button" class="btn" data-close-dialog>Batal</button><button type="submit" class="btn btn-danger">Tolak listing</button></div>
                    </form>
                </dialog>
            @endif
        </aside>
    </div>
</x-layouts.dashboard>
