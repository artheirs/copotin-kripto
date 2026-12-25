@if (session('status'))
    <div class="notice n-ok" role="status"><x-icon name="check" class="mt-0.5 shrink-0" /><div>{{ session('status') }}</div></div>
@endif
@if ($errors->any())
    <div class="notice n-bad" role="alert" tabindex="-1" id="ringkasan-galat">
        <div>
            <strong>{{ $errors->count() === 1 ? 'Ada 1 isian yang perlu diperbaiki' : 'Ada '.$errors->count().' isian yang perlu diperbaiki' }}</strong>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif
