<?php

namespace App\Legacy;

use Illuminate\Support\Str;

/** Eski matnlarni yangi til kodlari, xavfsiz HTML va yangi havolalarga o'tkazadi. */
class LegacyText
{
    /** Eski bazada qisqa va hatto kirillcha yozilgan kodlar ham bor. */
    private const LOCALES = [
        'uz-UZ' => 'uz-UZ', 'uz' => 'uz-UZ', 'уз' => 'uz-UZ',
        'oz-OZ' => 'oz-OZ', 'oz' => 'oz-OZ',
        'ru-RU' => 'ru-RU', 'ru' => 'ru-RU',
        'en-US' => 'en', 'en' => 'en',
    ];

    private const OWN_HOST = '~^(?:https?:)?//(?:www\.)?agroxizmat\.uz(?=[/?#]|$)~i';

    public function __construct(
        private readonly LegacyFiles $files,
        private readonly ImportReport $report,
    ) {}

    /**
     * @param  iterable<object>  $rows  *_lang jadvali qatorlari
     * @return array<string, string> til => matn, bo'sh tarjimalarsiz
     */
    public function translations(iterable $rows, string $column, bool $html = false, string $label = ''): array
    {
        $result = [];

        foreach ($rows as $row) {
            $locale = self::LOCALES[$row->language] ?? null;

            if ($locale === null) {
                $this->report->warn("{$label}: noma'lum til kodi \"{$row->language}\"");

                continue;
            }

            $value = trim((string) $row->{$column});

            // To'liq kod ("oz-OZ") qisqasidan ("oz") ustun.
            if ($this->isEmpty($value) || (isset($result[$locale]) && $row->language !== $locale)) {
                continue;
            }

            $result[$locale] = $html ? $this->html($value, "{$label} [{$locale}]") : html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5);
        }

        return $result;
    }

    public function html(string $html, string $label): string
    {
        if (strlen($html) > 500_000) {
            $this->report->warn("{$label}: matn 500 KB dan katta, oxiri kesiladi");
        }

        foreach (['iframe', 'video', 'object', 'embed', 'form'] as $tag) {
            if (stripos($html, "<{$tag}") !== false) {
                $this->report->warn("{$label}: <{$tag}> olib tashlandi, qo'lda tekshiring");
            }
        }

        if (preg_match('/<script|\son\w+\s*=|javascript:/i', $html)) {
            $this->report->warn("{$label}: skript topildi va olib tashlandi");
        }

        if (preg_match('/src\s*=\s*["\']?data:/i', $html)) {
            $this->report->warn("{$label}: matn ichiga joylangan (base64) rasm olib tashlandi");
        }

        return (string) preg_replace_callback(
            '/\b(src|href)="([^"]*)"/',
            fn (array $match): string => $match[1].'="'.e($this->link(html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5))).'"',
            Str::sanitizeHtml($html),
        );
    }

    /** Matn ichidagi havola: o'z domenimiz olib tashlanadi, fayllar yangi manzilga o'tadi. */
    private function link(string $url): string
    {
        $url = $this->withoutHost($url);

        if (! str_starts_with($url, '/uploads/')) {
            return $url;
        }

        $path = $this->files->import($url);

        return $path === null ? $url : '/storage/'.implode('/', array_map(rawurlencode(...), explode('/', $path)));
    }

    /** Menyu havolasi: til prefiksi va /site/ olib tashlanadi, chunki MenuItem::href() tilni o'zi qo'shadi. */
    public function menuUrl(?string $url): string
    {
        $url = $this->withoutHost(trim((string) $url));

        if ($url === '' || preg_match('~^(#|https?://|tel:|mailto:)~i', $url)) {
            return $url === '' ? '#' : $url;
        }

        if (str_starts_with($url, '//')) {
            return 'https:'.$url;
        }

        // Boshqa sxemalarni (javascript:, data:) chaqiruvchi MenuItem::URL_PATTERN orqali rad etadi.
        if (preg_match('~^[a-z][a-z0-9+.\-]*:~i', $url)) {
            return $url;
        }

        $path = '/'.ltrim($url, '/');
        $path = (string) preg_replace('~^/(?:uz-UZ|oz-OZ|ru-RU|en-US|en)(?=/|$)~', '', $path);
        $path = (string) preg_replace('~^/site/~', '/', $path);

        return $path === '' ? '/' : $path;
    }

    private function withoutHost(string $url): string
    {
        $path = (string) preg_replace(self::OWN_HOST, '', $url, count: $count);

        return $count && $path === '' ? '/' : $path;
    }

    private function isEmpty(string $value): bool
    {
        $text = html_entity_decode(strip_tags($value, '<img><iframe><video><table>'), ENT_QUOTES | ENT_HTML5);

        return trim($text, " \t\n\r\0\x0B\u{A0}") === '' || preg_replace('/[\s\x{A0}]+/u', '', $text) === '';
    }
}
