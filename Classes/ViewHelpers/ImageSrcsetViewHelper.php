<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3\CMS\Core\Imaging\ImageManipulation\CropVariantCollection;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3\CMS\Core\Resource\FileReference;
use TYPO3\CMS\Extbase\Domain\Model\FileReference as ExtbaseFileReference;
use TYPO3\CMS\Extbase\Service\ImageService;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * The `srcset` of an `f:image` call: the same picture, crop and file format at
 * 1x, 1.5x and 2x of the size the call asks for.
 *
 * `f:image` renders exactly one file. A box that is 592 CSS px wide needs
 * 1184 device px on a screen with a pixel ratio of 2, so a single file of the
 * box's size is upscaled by the browser and small text in a screenshot turns
 * soft. Pass the same size arguments as the `f:image` beside it:
 *
 *     <f:image image="{file}" maxWidth="640" alt="…"
 *         srcset="{dv:imageSrcset(image: file, maxWidth: 640)}"
 *         sizes="(min-width: 640px) 640px, 100vw" />
 *
 * - `maxWidth`/`maxHeight` and `width`/`height` (with TYPO3's `c` and `m`
 *   suffixes) are multiplied by every density; the 1x entry is the same
 *   processed file as the `src` of `f:image`.
 * - Nothing is upscaled: a candidate that would need more pixels than the
 *   (cropped) source has is not offered, and `maxWidth` stops at the source.
 * - `descriptor: 'w'` (default) lists the real width of every file and needs a
 *   `sizes` attribute; `descriptor: 'x'` lists the real density relative to
 *   the 1x file and needs none.
 * - The result is an empty string when there is nothing to choose from (an SVG,
 *   a source no larger than the 1x file, a missing file). `f:image` drops an
 *   empty attribute, so the tag stays as it was.
 */
final class ImageSrcsetViewHelper extends AbstractViewHelper
{
    private const array SIZE_ARGUMENTS = ['width', 'height', 'maxWidth', 'maxHeight'];

    public function __construct(private readonly ImageService $imageService) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('image', 'object', 'FileReference or File (core or Extbase), as given to f:image.', true);
        $this->registerArgument('width', 'string', 'Width as given to f:image (may carry "c" or "m").', false, '');
        $this->registerArgument('height', 'string', 'Height as given to f:image (may carry "c" or "m").', false, '');
        $this->registerArgument('maxWidth', 'int', 'maxWidth as given to f:image.', false, 0);
        $this->registerArgument('maxHeight', 'int', 'maxHeight as given to f:image.', false, 0);
        $this->registerArgument('densities', 'string', 'Comma-separated multiples of the size; with descriptor "x" the first is the 1x file of f:image. "w" may list smaller steps such as 0.5.', false, '1,1.5,2');
        $this->registerArgument('descriptor', 'string', '"w" (needs sizes) or "x".', false, 'w');
        $this->registerArgument('cropVariant', 'string', 'Crop variant, as given to f:image.', false, 'default');
        $this->registerArgument('crop', 'mixed', 'Crop override, as given to f:image.', false, null);
        $this->registerArgument('fileExtension', 'string', 'File extension, as given to f:image.', false, '');
    }

    public function render(): string
    {
        $image = $this->arguments['image'] ?? null;
        if ($image instanceof ExtbaseFileReference) {
            // EXT:blog and EXT:news hand over Extbase models; f:image resolves them the same way.
            $image = $image->getOriginalResource();
        }
        if (!$image instanceof FileInterface || self::isUnavailable($image) || self::isVector($image)) {
            return '';
        }

        $cropString = $this->arguments['crop'];
        if ($cropString === null && $image->hasProperty('crop')) {
            $cropString = $image->getProperty('crop');
        }
        if (is_array($cropString)) {
            $cropString = (string)json_encode($cropString);
        }
        $cropVariant = (string)$this->arguments['cropVariant'];
        if ($cropVariant === '') {
            $cropVariant = 'default';
        }
        $cropArea = CropVariantCollection::create(is_string($cropString) ? $cropString : '')->getCropArea($cropVariant);
        $crop = $cropArea->isEmpty() ? null : $cropArea->makeAbsoluteBasedOnFile($image);

        $sourceWidth = $crop !== null ? (int)round($crop->getWidth()) : (int)$image->getProperty('width');
        $sourceHeight = $crop !== null ? (int)round($crop->getHeight()) : (int)$image->getProperty('height');

        $size = [];
        foreach (self::SIZE_ARGUMENTS as $name) {
            $size[$name] = (string)($this->arguments[$name] ?? '');
        }

        $candidates = [];
        foreach (self::parseDensities((string)$this->arguments['densities']) as $index => $density) {
            $scaled = self::scaleInstructions($size, $density);
            if ($index > 0 && !self::fitsSource($scaled, $sourceWidth, $sourceHeight)) {
                continue;
            }
            $instructions = [
                'width' => $scaled['width'] !== '' ? $scaled['width'] : null,
                'height' => $scaled['height'] !== '' ? $scaled['height'] : null,
                'minWidth' => null,
                'minHeight' => null,
                'maxWidth' => $scaled['maxWidth'] !== '' ? (int)$scaled['maxWidth'] : null,
                'maxHeight' => $scaled['maxHeight'] !== '' ? (int)$scaled['maxHeight'] : null,
                'crop' => $crop,
            ];
            if ((string)$this->arguments['fileExtension'] !== '') {
                $instructions['fileExtension'] = (string)$this->arguments['fileExtension'];
            }
            // A processing error costs this one width, not the page: on
            // 2026-12-05 a temporary file in typo3temp/assets/images vanished
            // while the core processed it, and the TypeError from
            // ImageProcessingResult::getRealPath() answered HTTP 500.
            try {
                $processed = $this->imageService->applyProcessingInstructions($image, $instructions);
                $uri = $this->imageService->getImageUri($processed);
            } catch (\Throwable) {
                continue;
            }
            $width = (int)$processed->getProperty('width');
            if ($uri === '' || $width <= 0) {
                continue;
            }
            $candidates[] = ['uri' => $uri, 'width' => $width];
        }

        return self::buildSrcset($candidates, (string)$this->arguments['descriptor']);
    }

    /**
     * @return list<float> positive densities in the given order, duplicates dropped
     */
    public static function parseDensities(string $densities): array
    {
        $result = [];
        foreach (explode(',', $densities) as $value) {
            $density = (float)trim($value);
            if ($density > 0 && !in_array($density, $result, true)) {
                $result[] = $density;
            }
        }
        return $result === [] ? [1.0] : $result;
    }

    /**
     * Multiplies the numeric part of every size instruction; "640c" at 1.5 is
     * "960c", "-20" offsets of a crop instruction ("640c-20") stay as they are.
     *
     * @param array<string, string> $size
     * @return array<string, string>
     */
    public static function scaleInstructions(array $size, float $density): array
    {
        $scaled = [];
        foreach ($size as $name => $value) {
            $value = trim($value);
            if ($value === '' || $value === '0' || preg_match('/^(\d+)(.*)$/', $value, $match) !== 1) {
                $scaled[$name] = '';
                continue;
            }
            $scaled[$name] = (int)round((int)$match[1] * $density) . $match[2];
        }
        return $scaled;
    }

    /**
     * Whether a candidate can be made without upscaling. maxWidth and
     * maxHeight never upscale (TYPO3 stops at the source and the duplicate is
     * dropped later); a fixed width or height beyond the source would.
     *
     * @param array<string, string> $scaled
     */
    public static function fitsSource(array $scaled, int $sourceWidth, int $sourceHeight): bool
    {
        $width = (int)($scaled['width'] ?? '');
        $height = (int)($scaled['height'] ?? '');
        if ($width > 0 && $sourceWidth > 0 && $width > $sourceWidth) {
            return false;
        }
        if ($height > 0 && $sourceHeight > 0 && $height > $sourceHeight) {
            return false;
        }
        return true;
    }

    /**
     * @param list<array{uri: string, width: int}> $candidates in density order; for "x" the first is the 1x file
     */
    public static function buildSrcset(array $candidates, string $descriptor = 'w'): string
    {
        if ($candidates === []) {
            return '';
        }
        $baseWidth = $candidates[0]['width'];
        if ($descriptor !== 'x') {
            usort($candidates, static fn(array $a, array $b): int => $a['width'] <=> $b['width']);
        }
        $entries = [];
        $seen = [];
        foreach ($candidates as $candidate) {
            // A capped candidate repeats a smaller one; each file is listed once.
            if (isset($seen[$candidate['width']])) {
                continue;
            }
            $seen[$candidate['width']] = true;
            if ($descriptor === 'x') {
                if ($candidate['width'] < $baseWidth) {
                    continue;
                }
                $density = round($candidate['width'] / max(1, $baseWidth), 2);
                $entries[] = $candidate['uri'] . ' ' . self::formatNumber($density) . 'x';
            } else {
                $entries[] = $candidate['uri'] . ' ' . $candidate['width'] . 'w';
            }
        }
        // One file leaves the browser nothing to choose; src already names it.
        return count($entries) > 1 ? implode(', ', $entries) : '';
    }

    private static function formatNumber(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    private static function isVector(FileInterface $image): bool
    {
        return strtolower($image->getExtension()) === 'svg' || $image->getMimeType() === 'image/svg+xml';
    }

    private static function isUnavailable(FileInterface $image): bool
    {
        $file = $image instanceof FileReference ? $image->getOriginalFile() : $image;
        if (!$file instanceof File) {
            return false;
        }
        return $file->isMissing() || $file->isDeleted() || !$file->getStorage()->isOnline();
    }
}
