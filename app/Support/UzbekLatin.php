<?php

namespace App\Support;

/** O'zbek lotin yozuvini yangi alifboga (O'RQ-1184, 2026-yil 21-oktabr) o'tkazadi: Ö ö, Ğ ğ, Ş ş, Ç ç. */
class UzbekLatin
{
    /** Chet el nomlari o'z yozuvida qoladi. */
    private const FOREIGN = 'RICHEL|Schoreit|Research|Tashkent|Corish';

    /** HTML teglar, belgilar (&shy;), havolalar, pochta manzillari va :relationship o'zgaruvchisi. */
    private const UNTOUCHED = '</?[a-z!][^>]*>|&(?!(?:\#0*39|apos|lsquo|rsquo);)\#?\w+;|(?:https?://|www\.)[^\s<]+'
        .'|[\w.+\-]+(?:@|&\#0*64;)[\w.\-]+|\b(?:[\w\-]+\.)+(?:uz|com|org|net|ru)\b(?:/[^\s<]*)?|:relationship\b'
        .'|\b(?:'.self::FOREIGN.')\b';

    private const APOSTROPHE = "['`´‘’ʻʼ]|&(?:\#0*39|apos|lsquo|rsquo);";

    /** Muharrirda harf va apostrof orasiga teg tushib qolgan: O</strong>‘z. */
    private const INLINE_TAG = '</?(?:a|b|em|font|i|span|strong|u)\b[^>]*>';

    private const LETTERS = ['o' => 'ö', 'O' => 'Ö', 'g' => 'ğ', 'G' => 'Ğ', 's' => 'ş', 'S' => 'Ş', 'c' => 'ç', 'C' => 'Ç'];

    /** Oddiy matn va HTML uchun bir xil ishlaydi; takror qo'llash xavfsiz. */
    public static function modernize(string $text): string
    {
        return (string) preg_replace_callback(
            '~(?:'.self::UNTOUCHED.')(*SKIP)(*FAIL)|[og](?:'.self::APOSTROPHE.')'
                .'|[og](?<tags>(?:'.self::INLINE_TAG.')+)(?:'.self::APOSTROPHE.')(?=(?:'.self::INLINE_TAG.')*\p{L})|[sc]h~iu',
            fn (array $match): string => self::LETTERS[mb_substr($match[0], 0, 1)].($match['tags'] ?? ''),
            $text,
        );
    }

    /** Manzil (slug) uchun: ş va ç odatdagidek sh va ch bo'lib qoladi. */
    public static function toAscii(string $text): string
    {
        return strtr($text, ['ö' => 'o', 'Ö' => 'O', 'ğ' => 'g', 'Ğ' => 'G', 'ş' => 'sh', 'Ş' => 'Sh', 'ç' => 'ch', 'Ç' => 'Ch']);
    }
}
