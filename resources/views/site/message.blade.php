@php
    use App\Enums\MessageType;
    use App\Http\Requests\StoreMessageRequest;

    $isAppeal = $type === MessageType::Appeal;
    $title = __($isAppeal ? 'site.appeal' : 'site.contact');
@endphp
<x-layouts.site :title="$title">
    <x-slot:header><x-page-header :title="$title" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2">
            @if (session('message_number'))
                <div role="status" class="mb-6 rounded-lg border border-green-700 bg-green-50 p-4">
                    <p class="font-semibold">{{ __('site.form.sent') }}</p>
                    <p class="mt-1">{{ __('site.form.number') }}: <strong>{{ session('message_number') }}</strong></p>
                </div>
            @elseif ($errors->any())
                <p role="alert" class="mb-6 rounded-lg border border-red-700 bg-red-50 p-4">{{ __('site.form.has_errors') }}</p>
            @endif

            <form method="POST" action="{{ route($type->value.'.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <x-field name="name" :label="__('site.form.name')" required maxlength="255" autocomplete="name" />
                @if ($isAppeal)
                    <x-field name="phone" type="tel" :label="__('site.form.phone')" required maxlength="30" autocomplete="tel" placeholder="+998 90 123 45 67" />
                    <x-field name="email" type="email" :label="__('site.form.email')" maxlength="255" autocomplete="email" />
                    <x-field name="address" :label="__('site.form.address')" required maxlength="255" autocomplete="street-address" />
                    <x-field name="subject" :label="__('site.form.subject')" required maxlength="255" />
                @else
                    <x-field name="email" type="email" :label="__('site.form.email')" required maxlength="255" autocomplete="email" />
                @endif
                <x-field name="body" type="textarea" :label="__('site.form.body')" required maxlength="10000" />
                @if ($isAppeal)
                    <x-field name="attachment" type="file" :label="__('site.form.attachment')" :hint="__('site.form.attachment_hint')" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                @endif
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <input type="text" name="{{ StoreMessageRequest::HONEYPOT }}" tabindex="-1" autocomplete="off">
                </div>
                <button type="submit" class="button cursor-pointer">{{ __('site.form.send') }}</button>
            </form>
        </div>
        <aside class="space-y-4 self-start rounded-xl border border-green-950 bg-green-950 p-6 text-green-100 dark:border-stone-200">
            <h2 class="text-lg font-semibold text-gold-400">{{ __('site.contact') }}</h2>
            <p>{{ __('site.address') }}<br>{{ __('site.landmark') }}</p>
            <p>{{ __('site.work_hours') }}</p>
            <p><a class="font-medium text-gold-400 hover:underline" href="tel:{{ preg_replace('/[^+\d]/', '', config('site.phone')) }}">{{ config('site.phone') }}</a></p>
            <p><a class="font-medium text-gold-400 hover:underline" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></p>
            @unless ($isAppeal)
                <p><a class="font-medium text-gold-400 underline" href="{{ route('appeal') }}">{{ __('site.send_appeal') }}</a></p>
            @endunless
        </aside>
    </div>
</x-layouts.site>
