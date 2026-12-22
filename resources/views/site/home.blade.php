@php use App\Enums\PollAnswer; @endphp
<x-layouts.site wide>
    <section class="relative bg-green-950 text-green-100">
        <div @class(['relative z-10 mx-auto max-w-7xl px-4 py-12 sm:py-16', 'pointer-events-none lg:flex lg:h-[41rem] lg:items-center lg:pt-0 lg:pb-20' => $slides->isNotEmpty()])>
            <div class="lg:max-w-[min(38rem,46vw)]">
                <h1 class="text-[min(2.25rem,9vw)] leading-[1.12] font-semibold text-balance [overflow-wrap:anywhere] sm:text-[min(3rem,8vw)] lg:text-[min(3.5rem,4.1vw)]">{!! str_replace(':crops', '<span class="text-gold-400">'.e(__('site.hero_crops')).'</span>', e(__('site.hero'))) !!}</h1>
                <div class="pointer-events-auto mt-8 flex flex-wrap gap-3 lg:mt-10">
                    <a class="button button-gold group min-h-13 px-6" href="{{ route('services') }}">{{ __('site.all_services') }}<x-heroicon-o-arrow-right class="size-5 transition-transform group-hover:translate-x-1" aria-hidden="true" /></a>
                    <a class="inline-flex min-h-13 items-center rounded-lg border border-green-200 bg-green-950/60 px-6 font-semibold hover:border-gold-400 hover:text-gold-400" href="{{ route('appeal') }}">{{ __('site.send_appeal') }}</a>
                </div>
            </div>
        </div>
        @if ($slides->isNotEmpty())
            <div class="relative lg:absolute lg:inset-0" data-slider>
                <div data-track tabindex="0" role="group" aria-label="{{ __('site.albums') }}" class="flex h-full snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] motion-safe:scroll-smooth">
                    @foreach ($slides as $slide)
                        <figure class="relative aspect-4/3 w-full shrink-0 snap-start sm:aspect-video lg:aspect-auto lg:h-full">
                            <img src="{{ $slide->getFirstMediaUrl('image', 'wide') }}" alt="" @if (! $loop->first) loading="lazy" @endif class="size-full object-cover">
                            @if ($slide->title)
                                <figcaption class="absolute inset-x-0 top-0 bg-[#000a] px-4 py-3 font-semibold text-[#fff] lg:inset-x-auto lg:top-6 lg:right-4 lg:max-w-md lg:rounded-lg">
                                    @if ($slide->url)
                                        <a class="relative z-10 hover:underline" href="{{ $slide->href() }}">{{ $slide->title }}</a>
                                    @else
                                        {{ $slide->title }}
                                    @endif
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
                {{-- Matn ostidagi soya: surat qanday bo'lishidan qat'i nazar yozuv o'qiladi. --}}
                <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-green-950 from-30% via-green-950/75 via-50% to-transparent to-75% max-lg:hidden" aria-hidden="true"></div>
                @if ($slides->count() > 1)
                    <div data-slide-controls class="absolute right-4 bottom-4 z-10 flex items-center gap-2 lg:right-[max(1rem,calc((100vw-80rem)/2+1rem))] lg:bottom-24">
                        <div class="mr-2 flex gap-1.5 rounded-full bg-[#0c3420cc] px-3 py-2" data-slide-dots aria-hidden="true">
                            @foreach ($slides as $slide)
                                <span @class(['h-1.5 w-1.5 rounded-full bg-[#fff9] transition-all duration-300 data-active:w-6 data-active:bg-gold-400']) @if ($loop->first) data-active @endif></span>
                            @endforeach
                        </div>
                        <button type="button" hidden data-slide-toggle data-label-pause="{{ __('site.slide_pause') }}" data-label-play="{{ __('site.slide_play') }}" class="group grid size-11 cursor-pointer place-items-center rounded-lg bg-[#fff] text-[#0c3420] hover:bg-gold-400">
                            <x-heroicon-o-pause class="size-5 group-data-stopped:hidden" aria-hidden="true" />
                            <x-heroicon-o-play class="hidden size-5 group-data-stopped:block" aria-hidden="true" />
                        </button>
                        <button type="button" hidden data-slide-step="-1" aria-label="{{ __('site.slide_prev') }}" class="grid size-11 cursor-pointer place-items-center rounded-lg bg-[#fff] text-[#0c3420] hover:bg-gold-400"><x-heroicon-o-chevron-left class="size-5" aria-hidden="true" /></button>
                        <button type="button" hidden data-slide-step="1" aria-label="{{ __('site.slide_next') }}" class="grid size-11 cursor-pointer place-items-center rounded-lg bg-[#fff] text-[#0c3420] hover:bg-gold-400"><x-heroicon-o-chevron-right class="size-5" aria-hidden="true" /></button>
                    </div>
                @endif
            </div>
        @endif
    </section>

    @if ($quickPages->isNotEmpty())
        <nav aria-label="{{ __('site.useful') }}" @class(['relative z-20 mx-auto max-w-7xl px-4 pt-6 lg:pt-0', 'lg:-mt-16' => $slides->isNotEmpty(), 'lg:mt-8' => $slides->isEmpty()])>
            <ul class="grid overflow-hidden rounded-xl border border-stone-200 bg-white shadow-xl max-lg:divide-y max-lg:divide-stone-200 lg:auto-cols-fr lg:grid-flow-col lg:divide-x lg:divide-stone-200">
                @foreach ($quickPages as $page)
                    <li>
                        <a class="group flex h-full items-center gap-4 border-b-4 border-transparent p-4 transition-colors hover:border-gold-500 hover:bg-green-50 lg:min-h-32 lg:p-5" href="{{ route('content', $page->slug) }}">
                            <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-green-950 text-gold-400">
                                <x-dynamic-component :component="match ($page->slug) {
                                    'portal' => 'heroicon-o-computer-desktop',
                                    'onlayndogovora' => 'heroicon-o-pencil-square',
                                    'sertificates' => 'heroicon-o-check-badge',
                                    default => 'heroicon-o-document-text',
                                }" class="size-6" aria-hidden="true" />
                            </span>
                            <span class="min-w-0 leading-snug font-semibold [overflow-wrap:anywhere] group-hover:text-green-800">{{ $page->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif

    @if ($services->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-14 sm:pt-20">
            <x-section-heading :title="__('site.services')" :href="route('services')" :link="__('site.all_services')" />
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <a class="group flex items-center gap-4 rounded-xl border border-green-950 bg-green-950 p-4 text-green-100 dark:border-stone-200 sm:flex-col sm:items-start sm:gap-0 sm:p-6 transition-colors hover:border-gold-400 hover:text-gold-400" href="{{ route('content', $service->slug) }}">
                        <x-crop-icon :slug="$service->slug" class="size-10 shrink-0 text-gold-400 sm:size-12" />
                        <span class="block sm:mt-6 sm:mb-5 sm:text-lg leading-snug font-semibold [overflow-wrap:anywhere]">{{ $service->title }}</span>
                        <x-heroicon-o-arrow-right class="ml-auto size-5 shrink-0 text-gold-400 sm:mt-auto sm:ml-0 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-14 sm:py-20">
        <x-section-heading :title="__('site.latest_news')" :href="route('news')" :link="__('site.all_news')" />
        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" :featured="$loop->first && $posts->count() > 2" />
            @empty
                <p class="text-stone-600">{{ __('site.empty') }}</p>
            @endforelse
        </div>
    </section>

    @if ($branches->isNotEmpty())
        <section class="bg-green-950 text-green-100">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:py-20">
                <h2 class="text-2xl font-semibold sm:text-3xl"><a class="hover:text-gold-400" href="{{ route('branches') }}">{{ __('site.branches') }}</a></h2>
                <div class="mt-7 grid items-center gap-10 lg:grid-cols-3">
                    <x-region-map :branches="$branches" on-dark class="lg:col-span-2" />
                    <x-branch-list :branches="$branches" class="text-stone-900 lg:grid-cols-1" />
                </div>
            </div>
        </section>
    @endif

    <div class="mx-auto grid max-w-7xl gap-x-8 gap-y-12 px-4 py-14 sm:py-20 lg:grid-cols-3">
        @if ($links->isNotEmpty())
            <section class="flex flex-col lg:col-span-2">
                <x-section-heading :title="__('site.links')" />
                <ul class="mt-7 grid grow auto-rows-fr gap-4 sm:grid-cols-2">
                    @foreach ($links as $link)
                        @php($host = (string) parse_url($link->url, PHP_URL_HOST))
                        <li>
                            <a class="group flex h-full items-center gap-4 rounded-xl border border-stone-200 bg-white p-4 transition hover:border-green-700 hover:shadow-md sm:p-5" href="{{ $link->href() }}" rel="noopener">
                                <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-green-950 text-gold-400">
                                    <x-dynamic-component :component="match (true) {
                                        Str::contains($host, ['president', 'parliament', 'senat']) => 'heroicon-o-building-library',
                                        Str::contains($host, ['regulation', 'lex.uz']) => 'heroicon-o-scale',
                                        Str::startsWith($host, 'my.') => 'heroicon-o-computer-desktop',
                                        default => 'heroicon-o-globe-alt',
                                    }" class="size-6" aria-hidden="true" />
                                </span>
                                <span class="min-w-0 grow">
                                    <span class="block leading-snug font-medium">{{ $link->label }}</span>
                                    <span class="mt-1 block text-sm [overflow-wrap:anywhere] text-green-800">{{ $host }}</span>
                                </span>
                                <x-heroicon-o-arrow-up-right class="size-5 shrink-0 self-start text-stone-400 transition-colors group-hover:text-green-800" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
        <section id="poll" class="flex flex-col">
            <x-section-heading :title="__('site.poll.title')" />
            <div class="mt-7 flex grow flex-col rounded-xl border border-green-950 bg-green-950 p-6 text-green-100 dark:border-stone-200">
                @if ($pollResults)
                    <p role="status" class="flex items-start gap-3 text-lg leading-snug font-semibold"><x-heroicon-o-check-circle class="size-7 shrink-0 text-gold-400" aria-hidden="true" />{{ __('site.poll.thanks') }}</p>
                    <dl class="mt-6 flex grow flex-col justify-around gap-5">
                        @foreach (PollAnswer::cases() as $answer)
                            <div>
                                <div class="flex justify-between gap-4">
                                    <dt>{{ $answer->label() }}</dt>
                                    <dd class="font-semibold tabular-nums">{{ $pollResults[$answer->value]['percent'] }}%</dd>
                                </div>
                                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-[#fff3]" aria-hidden="true"><div class="h-full rounded-full bg-gold-400" style="width: {{ $pollResults[$answer->value]['percent'] }}%"></div></div>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form method="POST" action="{{ route('poll') }}" class="flex grow flex-col">
                        @csrf
                        <fieldset class="mb-5 space-y-2.5">
                            <legend class="mb-4 text-lg leading-snug font-semibold">{{ __('site.poll.question') }}</legend>
                            @foreach (PollAnswer::cases() as $answer)
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-[#fff4] px-4 py-2.5 transition-colors hover:bg-[#fff2] has-checked:border-gold-400 has-checked:bg-[#fff2] has-checked:font-semibold">
                                    <input type="radio" name="answer" value="{{ $answer->value }}" required class="size-4.5 shrink-0 accent-gold-400">
                                    {{ $answer->label() }}
                                </label>
                            @endforeach
                        </fieldset>
                        <button type="submit" class="button button-gold mt-auto w-full cursor-pointer">{{ __('site.poll.vote') }}</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</x-layouts.site>
