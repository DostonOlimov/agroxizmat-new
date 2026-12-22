@props(['employee', 'variant' => 'row'])
{{-- featured: birinchi rahbar, stacked: yonma-yon kartalar, portrait: kvadrat suratli karta, row: oddiy qator. --}}
@php
    $featured = $variant === 'featured';
    $stacked = in_array($variant, ['stacked', 'portrait'], true);
    $photo = $employee->getFirstMediaUrl('photo', 'card');
    $photoClass = match ($variant) {
        'featured' => 'aspect-square w-full sm:aspect-auto sm:min-h-100 sm:w-72 xl:w-84',
        'stacked' => 'aspect-4/3 w-full',
        'portrait' => 'aspect-square w-full',
        default => 'aspect-square w-full sm:aspect-auto sm:min-h-60 sm:w-48',
    };
    $contacts = array_filter([
        ['calendar-days', __('site.reception'), $employee->reception, null],
        ['phone', __('site.phone'), $employee->phone, 'tel:'.preg_replace('/[^+\d]/', '', (string) $employee->phone)],
        ['envelope', __('site.email'), $employee->email, 'mailto:'.$employee->email],
    ], fn (array $contact): bool => filled($contact[2]));
@endphp
<article {{ $attributes->class([
    'flex flex-col overflow-hidden rounded-xl border',
    'sm:flex-row' => ! $stacked,
    'border-green-950 bg-green-950 text-green-100 dark:border-stone-200' => $featured,
    'border-stone-200 bg-white' => ! $featured,
]) }}>
    <div class="relative shrink-0 overflow-hidden {{ $photoClass }}">
        @if ($photo)
            <img src="{{ $photo }}" alt="{{ $employee->name }}" @if (! $featured) loading="lazy" @endif class="absolute inset-0 size-full object-cover {{ $variant === 'portrait' ? 'object-[50%_40%]' : 'object-top' }}">
        @else
            <div class="absolute inset-0 grid place-items-center bg-green-50 text-green-500" aria-hidden="true"><x-heroicon-s-user class="size-24" /></div>
        @endif
    </div>
    <div @class(['flex min-w-0 grow flex-col border-gold-500 p-5 sm:p-6', 'border-t-4 sm:border-t-0 sm:border-l-4 sm:p-8' => $featured, 'border-t-4' => $stacked, 'sm:justify-center' => ! $stacked])>
        <p @class(['font-medium', 'text-lg text-gold-400' => $featured, 'text-gold-700' => ! $featured])>{{ $employee->position }}</p>
        <h2 @class(['mt-1 leading-snug font-semibold', 'text-2xl sm:text-3xl' => $featured, 'text-xl' => ! $featured])>{{ $employee->name }}</h2>
        @if ($contacts)
            <dl @class(['space-y-3', 'mt-6' => $featured, 'mt-5' => ! $featured])>
                @foreach ($contacts as [$icon, $label, $value, $href])
                    <div class="flex items-center gap-3">
                        <span @class(['grid size-10 shrink-0 place-items-center rounded-lg text-gold-400', 'bg-[#fff2]' => $featured, 'bg-green-950' => ! $featured])><x-dynamic-component :component="'heroicon-o-'.$icon" class="size-5" aria-hidden="true" /></span>
                        <div class="min-w-0">
                            <dt @class(['text-sm', 'text-green-200' => $featured, 'text-stone-600' => ! $featured])>{{ $label }}</dt>
                            <dd class="leading-snug font-medium [overflow-wrap:anywhere]">
                                @if ($href)
                                    <a @class(['hover:text-gold-400' => $featured, 'hover:text-green-800 hover:underline' => ! $featured]) href="{{ $href }}">{{ $value }}</a>
                                @else
                                    {{ $value }}
                                @endif
                            </dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        @endif
        @if ($employee->biography)
            <p class="mt-6"><a @class(['button', 'button-gold' => $featured]) href="{{ route('content', $employee->biography->slug) }}"><x-heroicon-o-document-text class="size-5" aria-hidden="true" />{{ __('site.biography') }}</a></p>
        @endif
    </div>
</article>
