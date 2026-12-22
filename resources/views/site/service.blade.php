<x-layouts.site :title="$service->title" :description="$service->summary">
    <x-slot:header>
        <x-page-header :title="$service->title" :parent="__('site.services')" :parent-url="route('services')">
            @if ($service->summary)
                <p class="mt-3 max-w-3xl text-lg text-green-200">{{ $service->summary }}</p>
            @endif
        </x-page-header>
    </x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="min-w-0 *:first:mt-0">
        @if ($service->prices->isNotEmpty())
            <h2 class="mt-8 text-xl font-semibold">{{ __('site.prices') }}</h2>
            @if ($service->price_note)
                <p class="mt-3 whitespace-pre-line rounded-lg border border-amber-300 bg-amber-50 px-4 py-3">{{ $service->price_note }}</p>
            @endif
            <div class="mt-4 overflow-x-auto rounded-lg border border-stone-200">
            <table class="w-full bg-white">
                @foreach ($service->prices->chunkWhile(fn ($price, $key, $chunk) => $price->heading === $chunk->last()->heading) as $rows)
                    <tbody class="divide-y divide-stone-200 not-last:border-b border-stone-200">
                        @if ($rows->first()->heading)
                            <tr><th colspan="2" scope="rowgroup" class="bg-green-950 px-4 py-3 text-left font-semibold text-gold-400">{{ $rows->first()->heading }}</th></tr>
                        @endif
                        @foreach ($rows as $price)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $price->name }}
                                    @if ($price->unit)
                                        <span class="block text-sm text-stone-600">{{ $price->unit }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-medium align-top tabular-nums">{{ $price->formatted() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
            </div>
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
        <aside><x-section-nav /></aside>
    </div>
</x-layouts.site>
