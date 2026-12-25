@php use App\Support\Label; @endphp
<ol class="timeline">
    @foreach ($order->histories as $h)
        <li @class(['now' => $loop->last])>
            <span class="dot" aria-hidden="true"></span>
            <p class="text-sm font-bold">{{ Label::text(Label::ORDER_STATUS, $h->to_status) }}</p>
            <p class="text-xs text-graphite"><span class="num">{{ $h->created_at->translatedFormat('j M Y, H.i') }}</span> · oleh {{ $h->actor_role }}</p>
            @if ($h->note)<p class="mt-1 text-sm">{{ $h->note }}</p>@endif
        </li>
    @endforeach
</ol>
