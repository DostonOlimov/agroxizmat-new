<?php

namespace App\Legacy;

use finfo;
use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Eski `uploads` papkasidan faqat ruxsat etilgan fayllarni ko'chiradi.
 * Eski sayt buzilgan, shuning uchun kengaytma ham, haqiqiy tur ham tekshiriladi,
 * rasmlar esa qayta kodlanadi (ichiga yashirilgan kod va EXIF yo'qoladi).
 */
class LegacyFiles
{
    private const IMAGES = [
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'],
    ];

    private const OFFICE_ZIP = ['application/zip', 'application/octet-stream'];

    private const OFFICE_OLE = ['application/x-ole-storage', 'application/CDFV2', 'application/vnd.ms-office'];

    private const DOCUMENTS = [
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', ...self::OFFICE_OLE],
        'xls' => ['application/vnd.ms-excel', ...self::OFFICE_OLE],
        'ppt' => ['application/vnd.ms-powerpoint', ...self::OFFICE_OLE],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', ...self::OFFICE_ZIP],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', ...self::OFFICE_ZIP],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', ...self::OFFICE_ZIP],
        'mp4' => ['video/mp4'],
        'mov' => ['video/quicktime'],
    ];

    /** @var list<string> */
    private readonly array $roots;

    private readonly bool $available;

    private readonly Filesystem $disk;

    /** @var array<string, ?string> */
    private array $done = [];

    public function __construct(
        string $root,
        private readonly ImportReport $report,
        private readonly bool $dryRun = false,
        ?string $extraRoot = null,
    ) {
        $this->available = realpath($root) !== false;
        $this->roots = array_values(array_filter([realpath($root), $extraRoot ? realpath($extraRoot) : false]));
        $this->disk = Storage::disk('public');
    }

    public function available(): bool
    {
        return $this->available;
    }

    /**
     * /uploads/2019/05/a.jpg faylini ko'chiradi.
     *
     * @return ?string public diskdagi yo'l yoki fayl rad etilgan bo'lsa null
     */
    public function import(string $url): ?string
    {
        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));

        return $this->done[$path] ??= $this->copy($path);
    }

    /** Kichik nusxa (a-400x300.jpg) o'rniga mavjud bo'lsa aslini qaytaradi. */
    public function original(string $url): string
    {
        $original = preg_replace('/-\d+x\d+(\.\w+)$/', '$1', $url);

        return $this->source(rawurldecode($original)) !== null ? $original : $url;
    }

    private function source(string $path): ?string
    {
        if (! str_starts_with($path, '/uploads/')) {
            return null;
        }

        foreach ($this->roots as $root) {
            $real = realpath($root.'/'.substr($path, strlen('/uploads/')));

            if ($real !== false && is_file($real) && str_starts_with($real, $root.DIRECTORY_SEPARATOR)) {
                return $real;
            }
        }

        return null;
    }

    private function copy(string $path): ?string
    {
        $source = $this->source($path);

        if ($source === null) {
            return $this->reject($path, 'fayl topilmadi');
        }

        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $allowed = self::IMAGES[$extension] ?? self::DOCUMENTS[$extension] ?? null;

        if ($allowed === null) {
            return $this->reject($path, 'fayl turi ruxsat etilmagan');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($source);

        // Eski saytda .jpg nomi bilan saqlangan PNG (va aksincha) uchraydi.
        $isImage = isset(self::IMAGES[$extension]) && in_array($mime, ['image/jpeg', 'image/png'], true);

        if (! $isImage && ! in_array($mime, $allowed, true)) {
            return $this->reject($path, "kengaytma va haqiqiy tur mos emas ({$mime})");
        }

        $target = ltrim($path, '/');

        if ($this->disk->exists($target) && $this->disk->lastModified($target) >= filemtime($source)) {
            $this->report->count('Fayllar', "o'zgarmagan");

            return $target;
        }

        if ($isImage) {
            $contents = $this->reencode($source, $extension);

            if ($contents === null) {
                return $this->reject($path, 'rasm buzilgan');
            }

            $this->dryRun || $this->disk->put($target, $contents);
        } elseif (! $this->dryRun) {
            $stream = fopen($source, 'rb');
            $this->disk->put($target, $stream);
            is_resource($stream) && fclose($stream);
        }

        $this->report->count('Fayllar', 'yangi');

        return $target;
    }

    private function reencode(string $source, string $extension): ?string
    {
        $image = @imagecreatefromstring((string) file_get_contents($source));

        if (! $image instanceof GdImage) {
            return null;
        }

        // EXIF yo'qolgani uchun telefon rasmlari burilishini piksellarga ko'chiramiz.
        $angle = match (@exif_read_data($source)['Orientation'] ?? 1) {
            3 => 180, 6 => 270, 8 => 90, default => 0,
        };
        $image = $angle ? imagerotate($image, $angle, 0) : $image;

        ob_start();
        if ($extension === 'png') {
            imagesavealpha($image, true);
            imagepng($image);
        } else {
            imagejpeg($image, null, 88);
        }

        return ob_get_clean() ?: null;
    }

    private function reject(string $path, string $reason): null
    {
        $this->report->count('Fayllar', "o'tkazib yuborilgan");
        $this->report->warn("Fayl {$path}: {$reason}");

        return null;
    }
}
