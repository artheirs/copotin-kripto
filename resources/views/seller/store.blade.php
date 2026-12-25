<x-layouts.dashboard title="Profil toko">
    <h1 class="title-1">Profil, COD, dan ongkir</h1>
    <form method="post" action="{{ route('seller.store.update') }}" class="mt-8 grid max-w-3xl gap-8" novalidate>
        @csrf @method('put')
        <section class="panel grid gap-4">
            <h2 class="title-3">Profil</h2>
            <x-field name="name" label="Nama toko" required><input id="name" name="name" class="input" value="{{ old('name', $store->name) }}" required></x-field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="city" label="Kota" required><input id="city" name="city" class="input" value="{{ old('city', $store->city) }}" required></x-field>
                <x-field name="whatsapp" label="Nomor WhatsApp" required><input id="whatsapp" name="whatsapp" type="tel" class="input" value="{{ old('whatsapp', $store->whatsapp) }}" required></x-field>
            </div>
            <x-field name="address" label="Alamat" required><input id="address" name="address" class="input" value="{{ old('address', $store->address) }}" required></x-field>
            <x-field name="description" label="Tentang toko"><textarea id="description" name="description" class="textarea">{{ old('description', $store->description) }}</textarea></x-field>
        </section>
        <section class="panel grid gap-4">
            <h2 class="title-3">Pengiriman dan pembayaran</h2>
            <x-field name="shipping_fee" label="Ongkir tetap per pesanan (Rp)" help="Satu tarif untuk semua tujuan. Isi 0 kalau gratis ongkir." required>
                <input id="shipping_fee" name="shipping_fee" type="number" min="0" step="500" inputmode="numeric" class="input num max-w-xs" value="{{ old('shipping_fee', $store->shipping_fee) }}" required aria-describedby="shipping_fee-help">
            </x-field>
            <label class="choice"><input type="checkbox" name="cod_enabled" value="1" @checked(old('cod_enabled', $store->cod_enabled))>
                <span><strong class="block">Terima bayar di tempat (COD)</strong><span class="text-sm text-graphite">Berlaku untuk pesanan sampai {{ \App\Support\Label::rupiah($codMax) }} (diatur admin). Anda mencatat sendiri saat uang COD diterima.</span></span></label>
        </section>
        <div><button class="btn btn-primary" type="submit">Simpan profil toko</button></div>
    </form>
</x-layouts.dashboard>
