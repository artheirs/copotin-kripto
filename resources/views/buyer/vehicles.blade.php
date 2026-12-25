<x-layouts.app title="Kendaraan saya">
<script type="application/json" id="vehicle-data">@json($options)</script>
<div class="container-page pt-10">
    <h1 class="title-1">Kendaraan saya</h1>
    <p class="lede mt-3">Halaman barang memakai data ini untuk memberi tahu apakah part cocok dengan kendaraan Anda.</p>
    <div class="mt-6"><x-flash /></div>

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_400px]">
        <section aria-labelledby="tersimpan">
            <div class="section-head"><h2 id="tersimpan" class="title-3">Tersimpan</h2></div>
            @if ($vehicles->isEmpty())
                <div class="panel"><p class="font-semibold">Belum ada kendaraan.</p><p class="mt-1 text-sm text-graphite">Tambahkan lewat form di samping. Setelah itu, beranda menampilkan pintasan pencarian untuk kendaraan Anda.</p></div>
            @else
                <ul class="grid gap-3">
                    @foreach ($vehicles as $v)
                        <li class="panel flex flex-wrap items-center justify-between gap-4 !p-5">
                            <div>
                                <p class="font-bold">{{ $v->label() }}</p>
                                <p class="text-sm text-graphite">{{ $v->vehicleModel->type->name }}@if ($v->nickname) · {{ $v->nickname }}@endif</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <a class="btn btn-sm" href="{{ route('catalog', ['model' => $v->vehicle_model_id, 'year' => $v->year]) }}">Cari part</a>
                                <form method="post" action="{{ route('vehicles.destroy', $v) }}">@csrf @method('delete')<button class="btn btn-sm btn-danger" type="submit" aria-label="Hapus {{ $v->label() }}">Hapus</button></form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <form method="post" action="{{ route('vehicles.store') }}" class="panel grid gap-4" x-data="vehiclePicker({ model: '{{ old('vehicle_model_id') }}', year: '{{ old('year') }}' })" novalidate>
            @csrf
            <h2 class="title-3">Tambah kendaraan</h2>
            <fieldset>
                <legend class="field-label mb-2">Jenis</legend>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($options['types'] as $t)
                        <label class="choice"><input type="radio" name="type" value="{{ $t->id }}" x-model="type" @change="resetBelow('type')"> {{ $t->name }}</label>
                    @endforeach
                </div>
            </fieldset>
            <div class="field">
                <label class="field-label" for="k-merek">Merek</label>
                <select id="k-merek" class="select" x-model="brand" @change="resetBelow('brand')">
                    <option value="">Pilih merek</option>
                    <template x-for="b in brands" :key="b.id"><option :value="b.id" x-text="b.name"></option></template>
                </select>
            </div>
            <x-field name="vehicle_model_id" label="Model" for="k-model" required>
                <select id="k-model" name="vehicle_model_id" class="select" x-model="model" @change="resetBelow('model')" required>
                    <option value="">Pilih model</option>
                    <template x-for="m in modelOptions" :key="m.id"><option :value="m.id" x-text="m.brand_name + ' ' + m.name" :selected="String(m.id) === String(model)"></option></template>
                </select>
            </x-field>
            <x-field name="year" label="Tahun" for="k-tahun" required>
                <select id="k-tahun" name="year" class="select" x-model="year" :disabled="!model" required>
                    <option value="">Pilih tahun</option>
                    <template x-for="y in years" :key="y"><option :value="y" x-text="y" :selected="String(y) === String(year)"></option></template>
                </select>
            </x-field>
            <x-field name="nickname" label="Nama panggilan (opsional)" for="k-nama">
                <input id="k-nama" name="nickname" class="input" value="{{ old('nickname') }}" placeholder="contoh: motor harian">
            </x-field>
            <button class="btn btn-primary btn-block" type="submit">Simpan kendaraan</button>
        </form>
    </div>
</div>
</x-layouts.app>
