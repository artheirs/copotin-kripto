@props(['slug', 'size' => 36])
{{-- Ikon kategori suku cadang, digambar sendiri dengan garis 1,6 px supaya serumpun dengan gambar rem di beranda.
     Tiap ikon menggambarkan isi kategorinya (R-04), bukan ikon pustaka generik. --}}
<svg {{ $attributes->merge(['width' => $size, 'height' => $size, 'class' => 'part-icon']) }} viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($slug)
    @case('kelistrikan-dan-lampu')
        <path d="M16 12h10a12 12 0 0 1 0 24H16z"/><path d="M16 16v16M38 18l6-3M39 24h6M38 30l6 3"/><path d="M8 20h8M8 28h8"/>@break
    @case('mesin')
        <rect x="14" y="8" width="20" height="16" rx="3"/><path d="M14 13h20M14 18h20"/><path d="M20 24l-2 8M28 24l2 8"/><circle cx="24" cy="36" r="5"/><circle cx="24" cy="36" r="1.5"/>@break
    @case('rem')
        <circle cx="22" cy="24" r="15"/><circle cx="22" cy="24" r="5"/><circle cx="22" cy="13" r="1.4"/><circle cx="31" cy="21" r="1.4"/><circle cx="28" cy="32" r="1.4"/><circle cx="16" cy="32" r="1.4"/><circle cx="13" cy="21" r="1.4"/><path d="M33 13h5a4 4 0 0 1 4 4v14a4 4 0 0 1-4 4h-5z"/>@break
    @case('kaki-kaki-dan-suspensi')
        <circle cx="24" cy="7" r="3"/><circle cx="24" cy="41" r="3"/><path d="M24 10v6M24 32v6"/><rect x="20" y="16" width="8" height="16" rx="2"/><path d="M15 18l18 3M15 23l18 3M15 28l18 3"/>@break
    @case('body-dan-spion')
        <ellipse cx="22" cy="17" rx="13" ry="9"/><ellipse cx="22" cy="17" rx="9" ry="5.5"/><path d="M28 25l6 12M34 37h6"/>@break
    @case('transmisi')
        <circle cx="24" cy="24" r="6"/><path d="M24 8v5M24 35v5M8 24h5M35 24h5M12.7 12.7l3.6 3.6M31.7 31.7l3.6 3.6M12.7 35.3l3.6-3.6M31.7 16.3l3.6-3.6"/><circle cx="24" cy="24" r="12"/>@break
    @case('knalpot')
        <path d="M6 30h8l4-6h14a6 6 0 0 1 0 12H18l-4-6"/><path d="M38 30h4M24 24v12M29 24v12"/><path d="M6 30c-2-6 2-12 8-12"/>@break
    @case('interior-mobil')
        <path d="M16 8h8a3 3 0 0 1 3 3l-2 15H15l-2-15a3 3 0 0 1 3-3z"/><path d="M12 26h20a3 3 0 0 1 3 3v3H9v-3a3 3 0 0 1 3-3z"/><path d="M13 32v8M31 32v8"/>@break
    @default
        <circle cx="24" cy="24" r="14"/><circle cx="24" cy="24" r="5"/>
@endswitch
</svg>
