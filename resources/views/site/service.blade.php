<x-layouts.site :title="$service->title" :description="$service->summary">
    <div class="max-w-4xl">
        <p><a class="text-green-800 hover:underline" href="{{ route('services') }}">{{ __('site.services') }}</a></p>
        <h1 class="mt-1 text-2xl font-semibold">{{ $service->title }}</h1>
        @if ($service->summary)
            <p class="mt-3 text-lg text-stone-600">{{ $service->summary }}</p>
        @endif
        @if ($service->prices->isNotEmpty())
            <h2 class="mt-8 text-xl font-semibold">{{ __('site.prices') }}</h2>
            @if ($service->price_note)
                <p class="mt-3 whitespace-pre-line rounded border border-amber-300 bg-amber-50 px-4 py-3">{{ $service->price_note }}</p>
            @endif
            <table class="mt-4 w-full border border-stone-200 bg-white">
                @foreach ($service->prices->chunkWhile(fn ($price, $key, $chunk) => $price->heading === $chunk->last()->heading) as $rows)
                    <tbody class="divide-y divide-stone-200 border-b border-stone-200">
                        @if ($rows->first()->heading)
                            <tr><th colspan="2" scope="rowgroup" class="bg-stone-100 px-4 py-2 text-left font-semibold">{{ $rows->first()->heading }}</th></tr>
                        @endif
                        @foreach ($rows as $price)
                            <tr>
                                <td class="px-4 py-2">
                                    {{ $price->name }}
                                    @if ($price->unit)
                                        <span class="block text-sm text-stone-600">{{ $price->unit }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-2 text-right align-top tabular-nums">{{ $price->formatted() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
        @endif
        @if ($service->content)
            {{-- Matn HTML ko'rinishida saqlanadi, chiqarishdan oldin albatta tozalanadi. --}}
            <div class="rich-text mt-8">{!! Str::sanitizeHtml($service->content) !!}</div>
        @endif
        @if ($documents->isNotEmpty())
            <h2 class="mt-8 text-xl font-semibold">{{ __('site.documents') }}</h2>
            <x-document-list class="mt-4" :documents="$documents" />
        @endif
        @if ($service->normsSection?->is_visible)
            <p class="mt-6"><a class="text-green-800 hover:underline" href="{{ route('content', $service->normsSection->slug) }}">{{ $service->normsSection->title }}</a></p>
        @endif
    </div>
</x-layouts.site>
