@props(['soft' => false])
{{-- Motif cap verifikasi. Versi garis putus-putus untuk status yang belum selesai. --}}
<span {{ $attributes->class(['stamp', 'soft' => $soft]) }}>@unless ($soft)<x-icon name="check" size="14" stroke-width="2.4" />@endunless{{ $slot }}</span>
