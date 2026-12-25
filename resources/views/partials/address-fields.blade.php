{{-- Isian alamat. $a = alamat yang diubah (atau null), $p = awalan id, $bag = error bag form ini.
     old() hanya dipakai kalau form inilah yang barusan gagal, supaya isian form lain tidak tertimpa. --}}
@php $mine = $errors->getBag($bag)->any(); $v = fn ($k, $d = null) => $mine ? old($k, $d) : $d; @endphp
<div class="grid gap-3 sm:grid-cols-2">
    <x-field :bag="$bag" name="label" label="Nama alamat" for="{{ $p }}-label" required><input id="{{ $p }}-label" name="label" class="input" value="{{ $v('label', $a?->label) }}" placeholder="contoh: Rumah" required></x-field>
    <x-field :bag="$bag" name="recipient_name" label="Nama penerima" for="{{ $p }}-penerima" required><input id="{{ $p }}-penerima" name="recipient_name" class="input" value="{{ $v('recipient_name', $a?->recipient_name ?? auth()->user()->name) }}" autocomplete="name" required></x-field>
</div>
<x-field :bag="$bag" name="phone" label="Nomor HP penerima" for="{{ $p }}-hp" required><input id="{{ $p }}-hp" name="phone" type="tel" class="input" value="{{ $v('phone', $a?->phone ?? auth()->user()->phone) }}" autocomplete="tel" required></x-field>
<x-field :bag="$bag" name="street" label="Jalan dan nomor rumah" for="{{ $p }}-jalan" required><input id="{{ $p }}-jalan" name="street" class="input" value="{{ $v('street', $a?->street) }}" autocomplete="address-line1" required></x-field>
<div class="grid gap-3 sm:grid-cols-2">
    <x-field :bag="$bag" name="district" label="Kecamatan" for="{{ $p }}-kec" required><input id="{{ $p }}-kec" name="district" class="input" value="{{ $v('district', $a?->district) }}" required></x-field>
    <x-field :bag="$bag" name="city" label="Kota atau kabupaten" for="{{ $p }}-kota" required><input id="{{ $p }}-kota" name="city" class="input" value="{{ $v('city', $a?->city) }}" autocomplete="address-level2" required></x-field>
    <x-field :bag="$bag" name="province" label="Provinsi" for="{{ $p }}-prov" required><input id="{{ $p }}-prov" name="province" class="input" value="{{ $v('province', $a?->province ?? 'Jawa Tengah') }}" autocomplete="address-level1" required></x-field>
    <x-field :bag="$bag" name="postal_code" label="Kode pos" for="{{ $p }}-pos" required><input id="{{ $p }}-pos" name="postal_code" class="input num" inputmode="numeric" maxlength="5" value="{{ $v('postal_code', $a?->postal_code) }}" autocomplete="postal-code" required></x-field>
</div>
