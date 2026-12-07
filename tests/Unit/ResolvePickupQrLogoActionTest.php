<?php

namespace Tests\Unit;

use App\Actions\Packages\ResolvePickupQrLogoAction;
use Tests\TestCase;

class ResolvePickupQrLogoActionTest extends TestCase
{
    /** @var array<int, string> */
    private array $temporaryFiles = [];

    public function test_it_resolves_the_official_logo_from_a_project_relative_path(): void
    {
        config()->set('kimy.qr_logo_path', 'public/images/kimy-logo.png');

        $this->assertSame('data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/kimy-logo.png'))), (new ResolvePickupQrLogoAction)->execute());
    }

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_it_returns_null_when_qr_logo_path_is_missing_or_empty(): void
    {
        config()->set('kimy.qr_logo_path', null);
        $this->assertNull((new ResolvePickupQrLogoAction)->execute());

        config()->set('kimy.qr_logo_path', storage_path('app/private/non-existent-qr-logo.png'));
        $this->assertNull((new ResolvePickupQrLogoAction)->execute());
    }

    public function test_it_returns_null_for_invalid_or_unsupported_files(): void
    {
        $invalidFile = $this->createTemporaryFile('not-an-image', 'txt');
        config()->set('kimy.qr_logo_path', $invalidFile);
        $this->assertNull((new ResolvePickupQrLogoAction)->execute());

        $svgFile = $this->createTemporaryFile('<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>', 'svg');
        config()->set('kimy.qr_logo_path', $svgFile);
        $this->assertNull((new ResolvePickupQrLogoAction)->execute());
    }

    public function test_it_resolves_a_valid_png_logo_as_data_uri(): void
    {
        $image = imagecreatetruecolor(16, 16);
        $this->assertNotFalse($image);
        $color = imagecolorallocate($image, 67, 33, 109);
        imagefill($image, 0, 0, $color);

        ob_start();
        imagepng($image);
        $pngContents = ob_get_clean();
        imagedestroy($image);

        $this->assertIsString($pngContents);
        $pngFile = $this->createTemporaryFile($pngContents, 'png');
        config()->set('kimy.qr_logo_path', $pngFile);

        $result = (new ResolvePickupQrLogoAction)->execute();

        $this->assertIsString($result);
        $this->assertStringStartsWith('data:image/png;base64,', $result);
    }

    public function test_it_converts_static_and_animated_webp_logos_to_png_data_uri(): void
    {
        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('GD WebP support is not available in this PHP build.');
        }

        $image = imagecreatetruecolor(8, 8);
        $this->assertNotFalse($image);
        $color = imagecolorallocate($image, 130, 81, 161);
        imagefill($image, 0, 0, $color);

        ob_start();
        imagewebp($image);
        $staticWebp = ob_get_clean();
        imagedestroy($image);

        $this->assertIsString($staticWebp);

        $staticFile = $this->createTemporaryFile($staticWebp, 'webp');
        config()->set('kimy.qr_logo_path', $staticFile);

        $staticResult = (new ResolvePickupQrLogoAction)->execute();
        $this->assertIsString($staticResult);
        $this->assertStringStartsWith('data:image/png;base64,', $staticResult);

        $animatedWebp = $this->buildAnimatedWebpFromStatic($staticWebp, 8, 8);
        $animatedFile = $this->createTemporaryFile($animatedWebp, 'webp');
        config()->set('kimy.qr_logo_path', $animatedFile);

        $animatedResult = (new ResolvePickupQrLogoAction)->execute();
        $this->assertIsString($animatedResult);
        $this->assertStringStartsWith('data:image/png;base64,', $animatedResult);
    }

    public function test_it_returns_null_for_corrupted_animated_webp(): void
    {
        $corruptedVp8x = 'VP8X'.pack('V', 10).chr(0x02)."\0\0\0".substr(pack('V', 7), 0, 3).substr(pack('V', 7), 0, 3);
        $corruptedAnmf = 'ANMF'.pack('V', 18).str_repeat("\0", 18);
        $payload = 'WEBP'.$corruptedVp8x.$corruptedAnmf;
        $corruptedWebp = 'RIFF'.pack('V', strlen($payload)).$payload;

        $corruptedFile = $this->createTemporaryFile($corruptedWebp, 'webp');
        config()->set('kimy.qr_logo_path', $corruptedFile);

        $this->assertNull((new ResolvePickupQrLogoAction)->execute());
    }

    private function createTemporaryFile(string $contents, string $extension): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kimy-qr-test-'.uniqid('', true).'.'.$extension;
        file_put_contents($path, $contents);
        $this->temporaryFiles[] = $path;

        return $path;
    }

    private function buildAnimatedWebpFromStatic(string $staticWebp, int $width, int $height): string
    {
        $innerChunks = substr($staticWebp, 12);
        $vp8xData = chr(0x02)."\0\0\0".substr(pack('V', $width - 1), 0, 3).substr(pack('V', $height - 1), 0, 3);
        $vp8xChunk = 'VP8X'.pack('V', 10).$vp8xData;

        $anmfHeader = "\0\0\0"
            ."\0\0\0"
            .substr(pack('V', $width - 1), 0, 3)
            .substr(pack('V', $height - 1), 0, 3)
            .substr(pack('V', 100), 0, 3)
            .chr(0x00);
        $anmfData = $anmfHeader.$innerChunks;
        $anmfChunk = 'ANMF'.pack('V', strlen($anmfData)).$anmfData.(strlen($anmfData) % 2 === 1 ? "\0" : '');

        $payload = 'WEBP'.$vp8xChunk.$anmfChunk;

        return 'RIFF'.pack('V', strlen($payload)).$payload;
    }
}
