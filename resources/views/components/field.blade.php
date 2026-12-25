@props(['name', 'label', 'help' => null, 'required' => false, 'for' => null, 'bag' => 'default'])
{{-- Pembungkus isian: label terlihat, teks bantuan, dan galat tepat di bawah isian. --}}
@php $id = $for ?? str_replace(['[', ']', '.'], ['_', '', '_'], $name); $bagErrors = $errors->getBag($bag); @endphp
<div {{ $attributes->class(['field', 'has-error' => $bagErrors->has($name)]) }}>
    <label class="field-label" for="{{ $id }}">{{ $label }}@if ($required) <span class="req" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif</label>
    {{ $slot }}
    @if ($help)<p class="help" id="{{ $id }}-help">{{ $help }}</p>@endif
    @if ($bagErrors->has($name))<p class="error-text" id="{{ $id }}-error">{{ $bagErrors->first($name) }}</p>@endif
</div>
