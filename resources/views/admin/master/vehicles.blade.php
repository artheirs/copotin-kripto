<x-layouts.dashboard title="Data kendaraan" area="admin">
    <h1 class="title-1">Data kendaraan</h1>
    <p class="mt-2 max-w-2xl text-graphite">Model dan masa produksinya dipakai penjual untuk mengisi kecocokan, dan dipakai pembeli untuk menyaring katalog. Tahun kecocokan listing harus berada di dalam masa produksi.</p>

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section aria-labelledby="judul-model">
            <div class="section-head"><h2 id="judul-model" class="title-3">Model kendaraan</h2>
                <form method="get" class="flex items-center gap-2" data-no-loading>
                    <label for="saring-merek" class="text-sm font-semibold">Merek</label>
                    <select id="saring-merek" name="merek" class="select !min-h-[38px] w-auto !text-sm" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        @foreach ($brands as $b)<option value="{{ $b->id }}" @selected($brandFilter == $b->id)>{{ $b->name }} ({{ $b->models_count }})</option>@endforeach
                    </select>
                    <noscript><button class="btn btn-sm" type="submit">Saring</button></noscript>
                </form>
            </div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th scope="col">Model</th><th scope="col">Jenis</th><th scope="col">Masa produksi</th><th scope="col" class="amt">Dipakai listing</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
                    <tbody>
                        @foreach ($models as $m)
                            @php $bag = $errors->getBag('model'.$m->id); @endphp
                            <tr>
                                <td class="font-semibold">{{ $m->fullName() }}</td>
                                <td>{{ $m->type->name }}</td>
                                <td class="num">{{ $m->year_start }} sampai {{ $m->year_end ?? 'sekarang' }}</td>
                                <td class="amt">{{ $m->compatibilities_count }}</td>
                                <td class="text-right">
                                    <details class="inline-block text-left" @if ($bag->any()) open @endif>
                                        <summary class="btn btn-sm btn-ghost">Ubah</summary>
                                        <div class="mt-2 grid w-72 gap-3 rounded-[8px] border border-ink bg-surface p-4 text-sm">
                                            <form method="post" action="{{ route('admin.vehicles.model.update', $m) }}" class="grid gap-3" novalidate>
                                                @csrf @method('put')
                                                <input type="hidden" name="vehicle_type_id" value="{{ $m->vehicle_type_id }}">
                                                <input type="hidden" name="vehicle_brand_id" value="{{ $m->vehicle_brand_id }}">
                                                <x-field :bag="'model'.$m->id" name="name" label="Nama model" for="mn-{{ $m->id }}"><input id="mn-{{ $m->id }}" name="name" class="input" value="{{ $m->name }}" required></x-field>
                                                <div class="grid grid-cols-2 items-start gap-2">
                                                    <x-field :bag="'model'.$m->id" name="year_start" label="Mulai" for="ms-{{ $m->id }}"><input id="ms-{{ $m->id }}" name="year_start" type="number" class="input num" value="{{ $m->year_start }}" required></x-field>
                                                    <x-field :bag="'model'.$m->id" name="year_end" label="Sampai" for="me-{{ $m->id }}"><input id="me-{{ $m->id }}" name="year_end" type="number" class="input num" value="{{ $m->year_end }}" placeholder="sekarang"></x-field>
                                                </div>
                                                <button class="btn btn-sm btn-dark" type="submit">Simpan</button>
                                            </form>
                                            @if ($m->compatibilities_count === 0)
                                                <form method="post" action="{{ route('admin.vehicles.model.destroy', $m) }}">@csrf @method('delete')<button class="btn btn-sm btn-danger btn-block" type="submit">Hapus model</button></form>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid gap-6 xl:sticky xl:top-24">
            <form method="post" action="{{ route('admin.vehicles.model.store') }}" class="panel grid gap-3" novalidate>
                @csrf
                <h2 class="title-3">Tambah model</h2>
                <div class="grid grid-cols-2 items-start gap-2">
                    <x-field bag="modelBaru" name="vehicle_type_id" label="Jenis" for="mb-jenis">
                        <select id="mb-jenis" name="vehicle_type_id" class="select">@foreach ($types as $t)<option value="{{ $t->id }}" @selected(old('vehicle_type_id') == $t->id)>{{ $t->name }}</option>@endforeach</select>
                    </x-field>
                    <x-field bag="modelBaru" name="vehicle_brand_id" label="Merek" for="mb-merek">
                        <select id="mb-merek" name="vehicle_brand_id" class="select">@foreach ($brands as $b)<option value="{{ $b->id }}" @selected(old('vehicle_brand_id') == $b->id)>{{ $b->name }}</option>@endforeach</select>
                    </x-field>
                </div>
                <x-field bag="modelBaru" name="name" label="Nama model" for="mb-nama"><input id="mb-nama" name="name" class="input" value="{{ $errors->getBag('modelBaru')->any() ? old('name') : '' }}" placeholder="contoh: Stylo 160" required></x-field>
                <div class="grid grid-cols-2 items-start gap-2">
                    <x-field bag="modelBaru" name="year_start" label="Mulai produksi" for="mb-mulai"><input id="mb-mulai" name="year_start" type="number" class="input num" value="{{ old('year_start') }}" required></x-field>
                    <x-field bag="modelBaru" name="year_end" label="Sampai" for="mb-akhir" help="Kosong = masih diproduksi"><input id="mb-akhir" name="year_end" type="number" class="input num" value="{{ old('year_end') }}"></x-field>
                </div>
                <button class="btn btn-primary" type="submit">Tambah model</button>
            </form>
            <form method="post" action="{{ route('admin.vehicles.brand.store') }}" class="panel grid gap-3" novalidate>
                @csrf
                <h2 class="title-3">Tambah merek</h2>
                <x-field name="name" label="Nama merek" for="merek-baru"><input id="merek-baru" name="name" class="input" placeholder="contoh: Vespa" required></x-field>
                <button class="btn btn-dark" type="submit">Tambah merek</button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
