<x-layouts.dashboard title="Kategori suku cadang" area="admin">
    <h1 class="title-1">Kategori suku cadang</h1>
    <p class="mt-2 max-w-2xl text-graphite">Barang menempel di subkategori. Kategori yang sudah dipakai barang tidak bisa dihapus, hanya diganti nama.</p>

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_360px]">
        <div class="grid gap-4">
            @foreach ($parents as $parent)
                <section class="sheet" aria-label="Kategori {{ $parent->name }}">
                    <div class="sheet-head">
                        <h2 class="flex items-center gap-3"><x-part-icon :slug="$parent->slug" size="28" /> {{ $parent->name }}</h2>
                        <span class="sheet-no">{{ $parent->children_count }} subkategori</span>
                    </div>
                    <ul class="divide-y divide-dashed divide-line-strong">
                        @forelse ($parent->children as $child)
                            <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm">
                                <span><span class="font-semibold">{{ $child->name }}</span> <span class="num text-graphite">· {{ $child->products_count }} barang</span></span>
                                <details class="relative">
                                    <summary class="btn btn-sm btn-ghost">Ubah</summary>
                                    <div class="mt-2 grid gap-2 sm:absolute sm:right-0 sm:z-10 sm:w-72 sm:rounded-[8px] sm:border sm:border-ink sm:bg-surface sm:p-3">
                                        <form method="post" action="{{ route('admin.categories.update', $child) }}" class="flex gap-2">
                                            @csrf @method('put')
                                            <label class="sr-only" for="kat-{{ $child->id }}">Nama baru {{ $child->name }}</label>
                                            <input id="kat-{{ $child->id }}" name="name" class="input !min-h-[38px]" value="{{ $child->name }}" required>
                                            <button class="btn btn-sm btn-dark" type="submit">Simpan</button>
                                        </form>
                                        @if ($child->products_count === 0)
                                            <form method="post" action="{{ route('admin.categories.destroy', $child) }}">@csrf @method('delete')<button class="btn btn-sm btn-danger btn-block" type="submit">Hapus subkategori</button></form>
                                        @endif
                                    </div>
                                </details>
                            </li>
                        @empty
                            <li class="px-4 py-3 text-sm text-graphite">Belum ada subkategori.</li>
                        @endforelse
                    </ul>
                </section>
            @endforeach
        </div>

        <form method="post" action="{{ route('admin.categories.store') }}" class="panel grid gap-4 xl:sticky xl:top-24" novalidate>
            @csrf
            <h2 class="title-3">Tambah kategori</h2>
            <x-field name="parent_id" label="Kategori induk" for="kat-induk" help="Kosongkan untuk membuat kategori induk baru.">
                <select id="kat-induk" name="parent_id" class="select">
                    <option value="">(Kategori induk baru)</option>
                    @foreach ($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id') == $p->id)>{{ $p->name }}</option>@endforeach
                </select>
            </x-field>
            <x-field name="name" label="Nama" for="kat-nama" required><input id="kat-nama" name="name" class="input" value="{{ old('name') }}" required placeholder="contoh: Radiator"></x-field>
            <button class="btn btn-primary" type="submit">Tambah kategori</button>
        </form>
    </div>
</x-layouts.dashboard>
