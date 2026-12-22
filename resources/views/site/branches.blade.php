<x-layouts.site :title="__('site.branches')">
    <x-slot:header><x-page-header :title="__('site.branches')" /></x-slot:header>
    @if ($branches->isEmpty())
        <p class="text-stone-600">{{ __('site.empty') }}</p>
    @else
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <div class="rounded-xl border border-green-950 bg-green-950 p-5 text-green-100 sm:p-6 lg:sticky lg:top-20 dark:border-stone-200">
                <x-region-map :branches="$branches" on-dark />
                {{-- Xarita ustida yurilganda hudud nomi shu yerda chiqadi, ekran o'qigichlarga kartalarning o'zi yetarli. --}}
                <p class="mt-5 flex items-center gap-3 border-t border-[#fff3] pt-5 text-lg font-semibold max-lg:hidden" aria-hidden="true">
                    <x-heroicon-o-map-pin class="size-6 shrink-0 text-gold-400" />
                    <span data-map-label>{{ __('site.branches') }}: {{ $branches->count() }}</span>
                </p>
            </div>
            {{-- Kartalar 4 tadan ko'rsatiladi; JavaScript o'chiq bo'lsa, hammasi birdan chiqadi. --}}
            <div data-pager="4">
                <div data-pager-list class="grid content-start gap-4 sm:grid-cols-2 lg:min-h-(--list-height)">
                    @foreach ($branches as $branch)
                        <article @if ($loop->index < 4) data-shown @endif data-branch="{{ $branch->slug }}" data-branch-name="{{ $branch->name }}" class="js:not-data-shown:hidden group relative flex flex-col rounded-xl border border-stone-200 bg-white p-5 transition hover:border-gold-500 hover:shadow-md data-active:border-gold-500 data-active:shadow-md">
                            <h2 class="flex items-start justify-between gap-3 text-lg leading-snug font-semibold">
                                <a class="group-hover:text-green-800 after:absolute after:inset-0 after:rounded-xl" href="{{ route('content', $branch->slug) }}">{{ $branch->name }}</a>
                                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-green-950 text-gold-400 transition-colors group-hover:bg-gold-400 group-hover:text-green-950 group-data-active:bg-gold-400 group-data-active:text-green-950"><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></span>
                            </h2>
                            <dl class="mt-4 space-y-2.5 text-[0.9375rem] leading-snug">
                                @if ($branch->address)
                                    <div class="flex gap-2.5"><dt><x-heroicon-o-map-pin class="size-5 text-gold-700" aria-hidden="true" /><span class="sr-only">{{ __('site.address_label') }}</span></dt><dd>{{ $branch->address }}</dd></div>
                                @endif
                                @if ($branch->phone)
                                    <div class="flex gap-2.5"><dt><x-heroicon-o-phone class="size-5 text-gold-700" aria-hidden="true" /><span class="sr-only">{{ __('site.phone') }}</span></dt><dd><a class="relative z-10 font-medium text-green-800 hover:underline" href="tel:{{ preg_replace('/[^+\d]/', '', $branch->phone) }}">{{ $branch->phone }}</a></dd></div>
                                @endif
                                @if ($branch->email)
                                    <div class="flex gap-2.5"><dt><x-heroicon-o-envelope class="size-5 text-gold-700" aria-hidden="true" /><span class="sr-only">{{ __('site.email') }}</span></dt><dd class="min-w-0 [overflow-wrap:anywhere]"><a class="relative z-10 font-medium text-green-800 hover:underline" href="mailto:{{ $branch->email }}">{{ $branch->email }}</a></dd></div>
                                @endif
                            </dl>
                        </article>
                    @endforeach
                </div>
                @if ($branches->count() > 4)
                    <div class="mt-5 hidden items-center justify-between gap-4 js:flex">
                        <p class="font-semibold text-stone-600" role="status"><span data-pager-range>1–4</span> / {{ $branches->count() }}</p>
                        <div class="flex gap-2">
                            <button type="button" data-pager-step="-1" class="grid size-11 cursor-pointer place-items-center rounded-lg bg-green-950 text-gold-400 transition-colors hover:bg-gold-400 hover:text-green-950 dark:border dark:border-stone-200" aria-label="{{ __('site.branches_prev') }}" title="{{ __('site.branches_prev') }}"><x-heroicon-o-arrow-left class="size-5" aria-hidden="true" /></button>
                            <button type="button" data-pager-step="1" class="grid size-11 cursor-pointer place-items-center rounded-lg bg-green-950 text-gold-400 transition-colors hover:bg-gold-400 hover:text-green-950 dark:border dark:border-stone-200" aria-label="{{ __('site.branches_next') }}" title="{{ __('site.branches_next') }}"><x-heroicon-o-arrow-right class="size-5" aria-hidden="true" /></button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-layouts.site>
