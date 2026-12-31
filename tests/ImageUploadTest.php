<?php

declare(strict_types=1);

namespace App\Tests;

use App\ImageUpload;
use GdImage;
use PHPUnit\Framework\TestCase;

final class ImageUploadTest extends TestCase
{
    private string $folder;

    protected function setUp(): void
    {
        $this->folder = sys_get_temp_dir() . '/job-finder-' . bin2hex(random_bytes(6)) . '/';
        mkdir($this->folder);
    }

    protected function tearDown(): void
    {
        array_map('unlink', array_merge(glob($this->folder . '*.*'), glob($this->folder . 'uploads/*')));
        @rmdir($this->folder . 'uploads');
        rmdir($this->folder);
    }

    public function testTheImageIsOptional(): void
    {
        foreach ([null, 'text', ['error' => [0]], $this->sent('', UPLOAD_ERR_NO_FILE)] as $file) {
            $photo = $this->photo($file);
            $this->assertNull($photo->error);
            $this->assertFalse($photo->isReady());
        }
    }

    public function testThePhotoBecomesASquareJpg(): void
    {
        foreach (['jpeg', 'png', 'webp'] as $type) {
            $photo = $this->photo($this->sent($this->image($type, 900, 300)));
            $this->assertNull($photo->error);

            $path = $photo->save($this->folder);
            $this->assertMatchesRegularExpression('#^uploads/[0-9a-f]{32}\.jpg$#', $path);
            [$width, $height, $format] = getimagesize($this->folder . $path);
            $this->assertSame([400, 400, IMAGETYPE_JPEG], [$width, $height, $format]);
        }
    }

    public function testTheBannerKeepsTheCentre(): void
    {
        // Red, with a green band in the middle that is as tall as the banner.
        $image = imagecreatetruecolor(1000, 1000);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, 0, 375, 999, 624, imagecolorallocate($image, 0, 255, 0));
        imagepng($image, $this->folder . 'square.png');

        $saved = $this->saved($this->banner($this->sent($this->folder . 'square.png')));

        $this->assertSame([1760, 440], [imagesx($saved), imagesy($saved)]);
        foreach ([[880, 10], [880, 430], [10, 220], [1750, 220]] as [$x, $y]) {
            $this->assertGreaterThan(200, $this->color($saved, $x, $y)['green']);
        }
    }

    public function testTheTypeIsReadFromTheContent(): void
    {
        file_put_contents($this->folder . 'photo.jpg', '<?php echo 1;');
        $photo = $this->photo($this->sent($this->folder . 'photo.jpg'));

        $this->assertSame('Choose a JPG, PNG or WebP image.', $photo->error);
        $this->assertFalse($photo->isReady());
    }

    public function testNothingHiddenInTheFileIsKept(): void
    {
        $file = $this->image('jpeg', 500, 500);
        file_put_contents($file, '<?php echo "hidden";', FILE_APPEND);
        $path = $this->photo($this->sent($file))->save($this->folder);

        $this->assertStringNotContainsString('hidden', file_get_contents($this->folder . $path));
    }

    public function testLargeFilesAreRejected(): void
    {
        $message = 'The image must be 5 MB or less.';
        $file = $this->image('png', 10, 10);

        $this->assertSame($message, $this->photo($this->sent($file, size: 5 * 1024 * 1024 + 1))->error);
        $this->assertSame($message, $this->photo($this->sent('', UPLOAD_ERR_INI_SIZE))->error);
        $this->assertNull($this->photo($this->sent($file, size: 5 * 1024 * 1024))->error);
    }

    public function testImagesWithTooManyPixelsAreNotOpened(): void
    {
        // A small file that says it is 30,000 x 30,000.
        $png = file_get_contents($this->image('png', 10, 10));
        file_put_contents($this->folder . 'big.png', substr_replace($png, pack('NN', 30000, 30000), 16, 8));

        $this->assertStringContainsString('fewer pixels', $this->photo($this->sent($this->folder . 'big.png'))->error);
    }

    public function testPhotosOfPhonesAreStraightened(): void
    {
        // Red on the left. Turned 90 degrees to the right, red is at the top.
        $image = imagecreatetruecolor(400, 400);
        imagefilledrectangle($image, 0, 0, 199, 399, imagecolorallocate($image, 255, 0, 0));
        imagejpeg($image, $this->folder . 'phone.jpg');
        $orientation = "Exif\0\0MM\0*\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
        $jpg = file_get_contents($this->folder . 'phone.jpg');
        file_put_contents(
            $this->folder . 'phone.jpg',
            "\xFF\xD8\xFF\xE1" . pack('n', strlen($orientation) + 2) . $orientation . substr($jpg, 2)
        );

        $photo = $this->saved($this->photo($this->sent($this->folder . 'phone.jpg')));
        $this->assertGreaterThan(200, $this->color($photo, 350, 50)['red']);
        $this->assertLessThan(50, $this->color($photo, 50, 350)['red']);

        $banner = $this->saved($this->banner($this->sent($this->folder . 'phone.jpg')));
        $this->assertSame([1760, 440], [imagesx($banner), imagesy($banner)]);
        $this->assertGreaterThan(200, $this->color($banner, 1700, 50)['red']);
        $this->assertLessThan(50, $this->color($banner, 50, 390)['red']);
    }

    private function photo(mixed $file): ImageUpload
    {
        return new ImageUpload($file, false, 400, 400);
    }

    private function banner(mixed $file): ImageUpload
    {
        return new ImageUpload($file, false, 1760, 440);
    }

    private function saved(ImageUpload $upload): GdImage
    {
        return imagecreatefromjpeg($this->folder . $upload->save($this->folder));
    }

    private function color(GdImage $image, int $x, int $y): array
    {
        return imagecolorsforindex($image, imagecolorat($image, $x, $y));
    }

    private function image(string $type, int $width, int $height): string
    {
        $file = $this->folder . "test.$type";
        ('image' . $type)(imagecreatetruecolor($width, $height), $file);

        return $file;
    }

    private function sent(string $file, int $error = UPLOAD_ERR_OK, ?int $size = null): array
    {
        return [
            'name' => 'photo.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => $file,
            'error' => $error,
            'size' => $size ?? ($file === '' ? 0 : filesize($file)),
        ];
    }
}
