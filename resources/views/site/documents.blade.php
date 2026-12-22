<x-layouts.site :title="__('site.documents')">
    <h1 class="text-2xl font-semibold">{{ __('site.documents') }}</h1>
    @foreach (App\Enums\DocumentGroup::cases() as $group)
        @if ($sections = $groups->get($group->value))
            <section class="mt-8">
                <h2 class="text-xl font-semibold">{{ __("site.document_groups.{$group->value}") }}</h2>
                <ul class="mt-3 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                    @foreach ($sections as $section)
                        <li>
                            <a class="flex justify-between gap-6 px-5 py-3 hover:bg-stone-50 hover:text-green-800" href="{{ route('content', $section->slug) }}">
                                <span>{{ $section->title }}</span>
                                <span class="text-stone-500">{{ $section->documents_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach
    @if ($groups->isEmpty())
        <p class="mt-6 text-stone-600">{{ __('site.empty') }}</p>
    @endif
</x-layouts.site>
