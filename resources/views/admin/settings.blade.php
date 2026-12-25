<x-layouts.dashboard title="Pengaturan" area="admin">
    <h1 class="title-1">Pengaturan</h1>
    <p class="mt-2 max-w-2xl text-graphite">Angka-angka aturan bisnis. Perubahan langsung berlaku untuk pesanan baru dan tercatat di log admin.</p>
    <form method="post" action="{{ route('admin.settings.update') }}" class="sheet mt-8 max-w-3xl" novalidate>
        @csrf @method('put')
        <div class="sheet-head"><h2>Aturan bisnis</h2><span class="sheet-no">{{ count($settings) }} nilai</span></div>
        @foreach ($settings as $key => $s)
            <div class="grid gap-3 border-b border-dashed border-line-strong px-4 py-4 sm:grid-cols-[minmax(0,1fr)_200px] sm:items-center">
                <div>
                    <label for="set-{{ $key }}" class="font-semibold">{{ $s['meta'][0] }}</label>
                    <p class="mt-1 text-sm text-graphite" id="set-{{ $key }}-help">{{ $s['meta'][1] }}</p>
                    @error($key)<p class="error-text mt-1">{{ $message }}</p>@enderror
                </div>
                <input id="set-{{ $key }}" name="{{ $key }}" type="number" inputmode="numeric" min="{{ $s['meta'][2] }}" max="{{ $s['meta'][3] }}" class="input num" value="{{ old($key, $s['value']) }}" aria-describedby="set-{{ $key }}-help" required>
            </div>
        @endforeach
        <div class="p-4"><button class="btn btn-primary" type="submit">Simpan pengaturan</button></div>
    </form>
</x-layouts.dashboard>
