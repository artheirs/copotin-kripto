@props(['map', 'value'])
<span {{ $attributes->class(['badge', \App\Support\Label::tone($map, $value)]) }}>{{ \App\Support\Label::text($map, $value) }}</span>
