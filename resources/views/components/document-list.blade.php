@props(['documents'])
<ul {{ $attributes->merge(['class' => 'divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white']) }}>
    @foreach ($documents as $document)
        <li class="flex gap-4 px-5 py-4">
            <x-heroicon-o-document-text class="mt-0.5 size-6 shrink-0 text-gold-700" aria-hidden="true" />
            <div class="min-w-0">
            @if ($href = $document->href())
                <a class="font-medium text-green-800 hover:underline" href="{{ $href }}">{{ $document->title }}</a>
            @else
                <p class="font-medium">{{ $document->title }}</p>
            @endif
            @if ($document->description)
                <p class="mt-1 whitespace-pre-line">{{ $document->description }}</p>
            @endif
            <p class="mt-1 flex flex-wrap gap-x-4 text-sm text-stone-600">
                @if ($source = $document->source())
                    <span>{{ $source }}</span>
                @endif
                @if ($document->issued_on)
                    <time datetime="{{ $document->issued_on->toDateString() }}">{{ $document->issued_on->format('d.m.Y') }}</time>
                @endif
                @if ($document->closes_on)
                    <span>{{ __('site.deadline') }}: <time datetime="{{ $document->closes_on->toDateString() }}">{{ $document->closes_on->format('d.m.Y') }}</time></span>
                @endif
            </p>
            </div>
        </li>
    @endforeach
</ul>
