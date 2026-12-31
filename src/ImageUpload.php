<?php

declare(strict_types=1);

namespace App;

use GdImage;

/**
 * Image sent in a form: the photo of an account or the banner of a company.
 * The file of the user is never published. A new JPG is made from it, without hidden data such as the location.
 */
final class ImageUpload
{
    public const MAX_MB = 5;

    /** Opening more pixels could use all the memory of PHP. */
    private const MAX_PIXELS = 25_000_000;
    private const FOLDER = 'uploads/';
    private const READERS = [
        IMAGETYPE_JPEG => 'imagecreatefromjpeg',
        IMAGETYPE_PNG => 'imagecreatefrompng',
        IMAGETYPE_WEBP => 'imagecreatefromwebp',
    ];

    public readonly ?string $error;
    private ?GdImage $image = null;

    /** @param mixed $file the field in $_FILES */
    public function __construct(mixed $file, private bool $isRemoved, private int $width, private int $height)
    {
        $this->error = $this->isSent($file) ? $this->read($file) : null;
    }

    public static function photo(): self
    {
        return new self($_FILES['photo'] ?? null, input('remove_photo') === '1', 400, 400);
    }

    /** Twice the size it has on the page, for screens with a high resolution. */
    public static function banner(): self
    {
        return new self($_FILES['banner'] ?? null, input('remove_banner') === '1', 1760, 440);
    }

    /** True when there is an image ready to be saved. */
    public function isReady(): bool
    {
        return $this->image !== null;
    }

    /**
     * Saves the new image, or removes the current one. Without changes it does nothing.
     *
     * @param callable(?string): void $update writes the path in the database
     */
    public function apply(?string $current, callable $update): void
    {
        if (!$this->image && !$this->isRemoved) {
            return;
        }

        $public = dirname(__DIR__) . '/public/';
        $update($this->image ? $this->save($public) : null);

        // The sample images are in another folder, so they stay.
        if (str_starts_with((string) $current, self::FOLDER) && is_file($public . $current)) {
            unlink($public . $current);
        }
    }

    /** Writes the image and returns its path inside the public folder. The name cannot be guessed. */
    public function save(string $public): string
    {
        if (!is_dir($public . self::FOLDER)) {
            mkdir($public . self::FOLDER, 0755, true);
        }

        $path = self::FOLDER . bin2hex(random_bytes(16)) . '.jpg';
        imagejpeg($this->image, $public . $path, 85);

        return $path;
    }

    private function isSent(mixed $file): bool
    {
        return is_array($file) && is_int($file['error'] ?? null) && $file['error'] !== UPLOAD_ERR_NO_FILE;
    }

    /** Prepares the image. Returns the error, if there is one. */
    private function read(array $file): ?string
    {
        $isTooBig = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            || $file['size'] > self::MAX_MB * 1024 * 1024;

        if ($isTooBig) {
            return 'The image must be ' . self::MAX_MB . ' MB or less.';
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return 'The image could not be uploaded. Try again.';
        }

        // The name and the type sent by the browser can be false. Only the content counts.
        [$width, $height, $type] = @getimagesize($file['tmp_name']) ?: [0, 0, 0];

        if (!isset(self::READERS[$type])) {
            return 'Choose a JPG, PNG or WebP image.';
        }

        if ($width * $height > self::MAX_PIXELS) {
            return 'The image is too large. Choose one with fewer pixels.';
        }

        $original = @self::READERS[$type]($file['tmp_name']);

        if (!$original) {
            return 'The image is damaged. Choose another one.';
        }

        // An image that will be turned is cut lying down, which needs less memory than turning all of it.
        $angle = $this->angle($file['tmp_name'], $type);
        $size = abs($angle) === 90 ? [$this->height, $this->width] : [$this->width, $this->height];
        $image = $this->crop($original, ...$size);
        $this->image = $angle ? imagerotate($image, $angle, 0) : $image;

        return null;
    }

    /** The largest centred part of the image with the proportions asked for. Transparent areas become white. */
    private function crop(GdImage $original, int $width, int $height): GdImage
    {
        $scale = min(imagesx($original) / $width, imagesy($original) / $height);
        $partWidth = max(1, (int) ($width * $scale));
        $partHeight = max(1, (int) ($height * $scale));

        $crop = imagecreatetruecolor($width, $height);
        imagefill($crop, 0, 0, imagecolorallocate($crop, 255, 255, 255));
        imagecopyresampled(
            $crop,
            $original,
            0,
            0,
            intdiv(imagesx($original) - $partWidth, 2),
            intdiv(imagesy($original) - $partHeight, 2),
            $width,
            $height,
            $partWidth,
            $partHeight
        );

        return $crop;
    }

    /** Phones save the photo lying down and write in its data how to turn it. */
    private function angle(string $file, int $type): int
    {
        if ($type !== IMAGETYPE_JPEG || !function_exists('exif_read_data')) {
            return 0;
        }

        $data = @exif_read_data($file) ?: [];

        return match ($data['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };
    }
}
