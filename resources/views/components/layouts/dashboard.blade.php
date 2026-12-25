@props(['title', 'area' => 'seller'])
<x-layouts.app :title="$title" flush>
    <div class="dash border-t-0">
        <aside class="side" aria-label="{{ $area === 'admin' ? 'Menu admin' : 'Menu penjual' }}">
            @if ($area === 'admin')
                <div class="side-owner"><span class="side-kicker">Panel</span><strong>Admin</strong></div>
                <nav class="contents" aria-label="Menu admin">
                    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Ringkasan</a>
                    <p class="side-label">Antrean</p>
                    <a href="{{ route('admin.verifications.index') }}" @if (request()->routeIs('admin.verifications.*')) aria-current="page" @endif>Verifikasi penjual @if ($adminCounts['verifications'] ?? 0)<span class="pill num">{{ $adminCounts['verifications'] }}</span>@endif</a>
                    <a href="{{ route('admin.moderation.index') }}" @if (request()->routeIs('admin.moderation.*')) aria-current="page" @endif>Moderasi listing @if ($adminCounts['moderation'] ?? 0)<span class="pill num">{{ $adminCounts['moderation'] }}</span>@endif</a>
                    <a href="{{ route('admin.complaints.index') }}" @if (request()->routeIs('admin.complaints.*')) aria-current="page" @endif>Laporan tidak sesuai @if ($adminCounts['complaints'] ?? 0)<span class="pill num">{{ $adminCounts['complaints'] }}</span>@endif</a>
                    <p class="side-label">Pengawasan</p>
                    <a href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>Semua listing</a>
                    <a href="{{ route('admin.orders.index') }}" @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif>Semua pesanan</a>
                    <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Pengguna</a>
                    <a href="{{ route('admin.logs.index') }}" @if (request()->routeIs('admin.logs.*')) aria-current="page" @endif>Log aktivitas</a>
                    <p class="side-label">Data master</p>
                    <a href="{{ route('admin.categories.index') }}" @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>Kategori</a>
                    <a href="{{ route('admin.vehicles.index') }}" @if (request()->routeIs('admin.vehicles.*')) aria-current="page" @endif>Kendaraan</a>
                    <a href="{{ route('admin.settings.edit') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif>Pengaturan</a>
                </nav>
            @else
                @php $store = auth()->user()->store; @endphp
                <div class="side-owner"><span class="side-kicker">Toko</span><strong>{{ $store?->name }}</strong></div>
                <nav class="contents" aria-label="Menu penjual">
                    <a href="{{ route('seller.dashboard') }}" @if (request()->routeIs('seller.dashboard')) aria-current="page" @endif>Ringkasan</a>
                    <a href="{{ route('seller.orders.index') }}" @if (request()->routeIs('seller.orders.*')) aria-current="page" @endif>Pesanan masuk @if ($sellerCounts['orders'] ?? 0)<span class="pill num">{{ $sellerCounts['orders'] }}</span>@endif</a>
                    <a href="{{ route('seller.products.index') }}" @if (request()->routeIs('seller.products.*')) aria-current="page" @endif>Barang saya</a>
                    <a href="{{ route('seller.sales') }}" @if (request()->routeIs('seller.sales')) aria-current="page" @endif>Riwayat penjualan</a>
                    <p class="side-label">Toko</p>
                    <a href="{{ route('seller.verification') }}" @if (request()->routeIs('seller.verification*')) aria-current="page" @endif>Verifikasi penjual</a>
                    <a href="{{ route('seller.store.edit') }}" @if (request()->routeIs('seller.store.*')) aria-current="page" @endif>Profil, COD, ongkir</a>
                    @if ($store?->isVerified())<a href="{{ route('store.show', $store) }}">Lihat halaman toko</a>@endif
                </nav>
            @endif
        </aside>
        <div class="dash-main">
            <div class="mb-6 grid gap-3"><x-flash /></div>
            {{ $slot }}
        </div>
    </div>
</x-layouts.app>
