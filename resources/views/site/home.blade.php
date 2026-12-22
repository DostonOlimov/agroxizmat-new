@php use App\Enums\PollAnswer; @endphp
<x-layouts.site>
    <h1 class="sr-only">{{ __('site.name') }}</h1>
    @if ($slides->isNotEmpty())
        <section class="relative mb-12" data-slider>
            <div data-track tabindex="0" role="group" aria-label="{{ __('site.albums') }}" class="flex snap-x snap-mandatory overflow-x-auto rounded-lg [scrollbar-width:none] motion-safe:scroll-smooth">
                @foreach ($slides as $slide)
                    <figure class="relative aspect-video w-full shrink-0 snap-start sm:aspect-5/2">
                        <img src="{{ $slide->getFirstMediaUrl('image', 'wide') }}" alt="" @if (! $loop->first) loading="lazy" @endif class="size-full object-cover">
                        @if ($slide->title)
                            <figcaption class="absolute inset-x-0 bottom-0 bg-[#000a] px-6 py-4 text-lg font-semibold text-[#fff]">
                                @if ($slide->url)
                                    <a class="hover:underline" href="{{ $slide->href() }}">{{ $slide->title }}</a>
                                @else
                                    {{ $slide->title }}
                                @endif
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
            @if ($slides->count() > 1)
                <button type="button" hidden data-slide-step="-1" aria-label="{{ __('site.slide_prev') }}" class="absolute left-3 top-1/2 size-11 -translate-y-1/2 rounded-full bg-[#000a] text-2xl text-[#fff] hover:bg-[#000]">‹</button>
                <button type="button" hidden data-slide-step="1" aria-label="{{ __('site.slide_next') }}" class="absolute right-3 top-1/2 size-11 -translate-y-1/2 rounded-full bg-[#000a] text-2xl text-[#fff] hover:bg-[#000]">›</button>
            @endif
        </section>
    @endif

    <div class="flex flex-wrap items-baseline justify-between gap-4">
        <h2 class="text-2xl font-semibold">{{ __('site.latest_news') }}</h2>
        <a class="text-green-800 hover:underline" href="{{ route('news') }}">{{ __('site.all_news') }}</a>
    </div>
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>

    @if ($services->isNotEmpty())
        <section class="mt-14">
            <div class="flex flex-wrap items-baseline justify-between gap-4">
                <h2 class="text-2xl font-semibold">{{ __('site.services') }}</h2>
                <a class="text-green-800 hover:underline" href="{{ route('services') }}">{{ __('site.all_services') }}</a>
            </div>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <a class="rounded-lg bg-green-800 p-5 text-lg font-semibold text-white hover:bg-green-900" href="{{ route('content', $service->slug) }}">{{ $service->title }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($branches->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl font-semibold"><a class="hover:text-green-800 hover:underline" href="{{ route('branches') }}">{{ __('site.branches') }}</a></h2>
            <div class="mt-6 grid items-center gap-8 lg:grid-cols-3">
                <x-region-map :branches="$branches" class="lg:col-span-2" />
                <x-branch-list :branches="$branches" />
            </div>
        </section>
    @endif

    <div class="mt-14 grid gap-10 lg:grid-cols-3">
        @if ($links->isNotEmpty())
            <section class="lg:col-span-2">
                <h2 class="text-2xl font-semibold">{{ __('site.links') }}</h2>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($links as $link)
                        <li>
                            <a class="block h-full rounded-lg border border-stone-200 bg-white p-4 hover:border-green-800" href="{{ $link->href() }}" rel="noopener">
                                {{ $link->label }}
                                <span class="mt-1 block text-sm text-green-800">{{ parse_url($link->url, PHP_URL_HOST) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
        <section id="poll">
            <h2 class="text-2xl font-semibold">{{ __('site.poll.title') }}</h2>
            <div class="mt-6 rounded-lg border border-stone-200 bg-white p-5">
                @if ($pollResults)
                    <p role="status" class="font-semibold">{{ __('site.poll.thanks') }}</p>
                    <dl class="mt-4 space-y-3">
                        @foreach (PollAnswer::cases() as $answer)
                            <div>
                                <div class="flex justify-between gap-4">
                                    <dt>{{ $answer->label() }}</dt>
                                    <dd>{{ $pollResults[$answer->value]['percent'] }}%</dd>
                                </div>
                                <div class="mt-1 h-2 rounded bg-stone-200" aria-hidden="true"><div class="h-2 rounded bg-green-800" style="width: {{ $pollResults[$answer->value]['percent'] }}%"></div></div>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form method="POST" action="{{ route('poll') }}">
                        @csrf
                        <fieldset class="space-y-2">
                            <legend class="mb-3 font-semibold">{{ __('site.poll.question') }}</legend>
                            @foreach (PollAnswer::cases() as $answer)
                                <label class="flex items-center gap-3"><input type="radio" name="answer" value="{{ $answer->value }}" required> {{ $answer->label() }}</label>
                            @endforeach
                        </fieldset>
                        <button type="submit" class="mt-4 rounded bg-green-800 px-5 py-2 font-medium text-white hover:bg-green-900">{{ __('site.poll.vote') }}</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</x-layouts.site>
