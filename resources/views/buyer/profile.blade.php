<x-layouts.app title="Profil dan alamat">
<div class="container-page pt-10">
    <h1 class="title-1">Profil dan alamat</h1>
    <div class="mt-6"><x-flash /></div>

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
        <div class="grid gap-8">
            <form method="post" action="{{ route('account.profile.update') }}" class="panel grid gap-4" novalidate>
                @csrf @method('put')
                <h2 class="title-3">Data diri</h2>
                <x-field name="name" label="Nama lengkap" required><input id="name" name="name" class="input" value="{{ old('name', $user->name) }}" autocomplete="name" required></x-field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="email" label="Email" required><input id="email" name="email" type="email" class="input" value="{{ old('email', $user->email) }}" autocomplete="email" required></x-field>
                    <x-field name="phone" label="Nomor HP" required><input id="phone" name="phone" type="tel" class="input" value="{{ old('phone', $user->phone) }}" autocomplete="tel" required></x-field>
                </div>
                <button class="btn btn-dark justify-self-start" type="submit">Simpan data diri</button>
            </form>

            <form method="post" action="{{ route('account.password') }}" class="panel grid gap-4" novalidate>
                @csrf @method('put')
                <h2 class="title-3">Ganti kata sandi</h2>
                <x-field name="current_password" label="Kata sandi sekarang" required><input id="current_password" name="current_password" type="password" class="input" autocomplete="current-password" required></x-field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="password" label="Kata sandi baru" help="Minimal 8 karakter." required><input id="password" name="password" type="password" class="input" autocomplete="new-password" required></x-field>
                    <x-field name="password_confirmation" label="Ulangi kata sandi baru" required><input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required></x-field>
                </div>
                <button class="btn btn-dark justify-self-start" type="submit">Ganti kata sandi</button>
            </form>
        </div>

        <section class="grid gap-4" aria-labelledby="judul-alamat">
            <div class="section-head !mb-0"><h2 id="judul-alamat" class="title-3">Alamat pengiriman</h2><span class="num text-sm text-graphite">{{ $addresses->count() }} tersimpan</span></div>
            @forelse ($addresses as $a)
                <article class="sheet" aria-label="Alamat {{ $a->label }}">
                    <div class="sheet-head">
                        <h3>{{ $a->label }}</h3>
                        @if ($a->is_primary)<x-stamp>Alamat utama</x-stamp>@else<form method="post" action="{{ route('addresses.primary', $a) }}">@csrf<button class="btn btn-sm btn-ghost" type="submit">Jadikan utama</button></form>@endif
                    </div>
                    <div class="p-4 text-sm">
                        <p class="font-semibold">{{ $a->recipient_name }} · <span class="num">{{ $a->phone }}</span></p>
                        <p class="mt-1 text-graphite">{{ $a->fullText() }}</p>
                    </div>
                    <details class="border-t border-line" @if ($errors->getBag('alamat'.$a->id)->any()) open @endif>
                        <summary class="cursor-pointer px-4 py-3 text-sm font-semibold">Ubah atau hapus</summary>
                        <form method="post" action="{{ route('addresses.update', $a) }}" class="grid gap-3 px-4 pb-4" novalidate>
                            @csrf @method('put')
                            @include('partials.address-fields', ['a' => $a, 'p' => 'e'.$a->id, 'bag' => 'alamat'.$a->id])
                            <div class="flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-dark" type="submit">Simpan perubahan</button>
                                <button class="btn btn-sm btn-danger" type="submit" form="hapus-alamat-{{ $a->id }}">Hapus alamat</button>
                            </div>
                        </form>
                        <form id="hapus-alamat-{{ $a->id }}" method="post" action="{{ route('addresses.destroy', $a) }}">@csrf @method('delete')</form>
                    </details>
                </article>
            @empty
                <div class="panel"><p class="font-semibold">Belum ada alamat.</p><p class="mt-1 text-sm text-graphite">Alamat yang disimpan bisa dipilih langsung saat checkout.</p></div>
            @endforelse

            <details class="panel !p-0" @if ($errors->getBag('alamatBaru')->any()) open @endif>
                <summary class="cursor-pointer px-6 py-4 font-semibold">Tambah alamat</summary>
                <form method="post" action="{{ route('addresses.store') }}" class="grid gap-3 px-6 pb-6" novalidate>
                    @csrf
                    @include('partials.address-fields', ['a' => null, 'p' => 'baru', 'bag' => 'alamatBaru'])
                    <button class="btn btn-dark justify-self-start" type="submit">Simpan alamat</button>
                </form>
            </details>
        </section>
    </div>
</div>
</x-layouts.app>
