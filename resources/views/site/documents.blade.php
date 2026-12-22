<x-layouts.site :title="__('site.documents')">
    <x-slot:header><x-page-header :title="__('site.documents')" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="min-w-0">
    @foreach (App\Enums\DocumentGroup::cases() as $group)
        @if ($sections = $groups->get($group->value))
            <section class="mb-10">
                <h2 class="text-xl font-semibold">{{ __("site.document_groups.{$group->value}") }}</h2>
                <ul class="mt-3 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                    @foreach ($sections as $section)
                        <li>
                            <a class="flex justify-between gap-6 px-5 py-3 hover:bg-green-50 hover:text-green-800" href="{{ route('content', $section->slug) }}">
                                <span>{{ $section->title }}</span>
                                <span class="tabular-nums text-stone-600">{{ $section->documents_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach
    @if ($groups->isEmpty())
        <p class="text-stone-600">{{ __('site.empty') }}</p>
    @endif
        </div>
        <aside><x-section-nav /></aside>
    </div>
</x-layouts.site>
