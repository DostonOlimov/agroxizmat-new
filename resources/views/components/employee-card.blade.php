@props(['employee'])
<article class="flex flex-col gap-5 rounded-lg border border-stone-200 bg-white p-5 sm:flex-row">
    @if ($photo = $employee->getFirstMediaUrl('photo', 'card'))
        <img src="{{ $photo }}" alt="{{ $employee->name }}" loading="lazy" class="h-52 w-40 shrink-0 rounded-md object-cover object-top">
    @else
        <div class="flex h-52 w-40 shrink-0 items-center justify-center rounded-md bg-stone-200 text-stone-500" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="h-16 w-16 fill-current"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.4 0-8 2.4-8 5.3V21h16v-1.7c0-2.9-3.6-5.3-8-5.3Z" /></svg>
        </div>
    @endif
    <div>
        <h2 class="text-xl leading-snug font-semibold">{{ $employee->name }}</h2>
        <p class="mt-1 text-stone-700">{{ $employee->position }}</p>
        <x-contact-list class="mt-4" :phone="$employee->phone" :email="$employee->email" :rows="[__('site.reception') => $employee->reception]" />
        @if ($employee->biography)
            <p class="mt-4"><a class="text-green-800 underline" href="{{ route('content', $employee->biography->slug) }}">{{ __('site.biography') }}</a></p>
        @endif
    </div>
</article>
