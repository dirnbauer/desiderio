<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Theme;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * The menu colour and menu accent of the create page on ui.shadcn.com, for
 * Desiderio's menus (header dropdowns and flyouts, the mega menu, the
 * language and colour-scheme menus).
 *
 * The site settings desiderio.shadcn.menuColor and desiderio.shadcn.menuAccent
 * default to "preset": the values encoded in the active preset's create code
 * (b4hb38Fyj carries "inverted", b6G5977cw "default-translucent"). House
 * presets carry their own pairs below. "custom" falls back to
 * "default" and "subtle". Any other value of a setting is taken as
 * an explicit choice.
 *
 * The resolved pair reaches the page as data-menu-color / data-menu-accent on
 * <body> (setup.typoscript, bodyTagCObject.40), next to data-shadcn-preset, so
 * a per-page preset override changes the menus along with everything else.
 */
final class MenuAppearance
{
    public const string PRESET = 'preset';

    /**
     * Desiderio's own presets (Build/Scripts/generate-shadcn-presets.php).
     * Some of their names are valid preset codes as far as the syntax goes
     * ("aurora", "bloom", "blossom": a version letter and base62 digits), and
     * "aurora" would decode to a translucent menu. They are no create codes;
     * NavigationMenusTest keeps this list in step with shadcn-theme.css.
     */
    public const array HOUSE_PRESETS = [
        'aurora', 'marine', 'forest', 'ember', 'bloom', 'lagoon', 'gold', 'midnight', 'blossom', 'citrus',
    ];

    private const array HOUSE_MENUS = [
        'aurora' => ['default-translucent', 'bold'],
        'marine' => ['default', 'bold'],
        'forest' => ['inverted', 'subtle'],
        'ember' => ['inverted', 'bold'],
        'bloom' => ['default-translucent', 'subtle'],
        'lagoon' => ['default', 'subtle'],
        'gold' => ['inverted-translucent', 'subtle'],
        'midnight' => ['inverted-translucent', 'bold'],
        'blossom' => ['default', 'bold'],
        'citrus' => ['inverted', 'bold'],
    ];

    private ?ContentObjectRenderer $cObj = null;

    public function setContentObjectRenderer(ContentObjectRenderer $cObj): void
    {
        $this->cObj = $cObj;
    }

    /**
     * @return array{menuColor: string, menuAccent: string}
     */
    public static function resolve(string $preset, string $menuColor = self::PRESET, string $menuAccent = self::PRESET): array
    {
        $preset = trim($preset);
        if (isset(self::HOUSE_MENUS[$preset])) {
            [$color, $accent] = self::HOUSE_MENUS[$preset];
        } else {
            $decoded = ShadcnPresetCode::decode($preset);
            $color = $decoded['menuColor'] ?? null;
            $accent = $decoded['menuAccent'] ?? null;
        }

        return [
            'menuColor' => self::pick($menuColor, ShadcnPresetCode::MENU_COLORS, $color),
            'menuAccent' => self::pick($menuAccent, ShadcnPresetCode::MENU_ACCENTS, $accent),
        ];
    }

    /**
     * USER cObject of the body tag. Configuration:
     *   preset      (stdWrap) the effective preset id of the page
     *   menuColor   (stdWrap) desiderio.shadcn.menuColor
     *   menuAccent  (stdWrap) desiderio.shadcn.menuAccent
     *
     * @param array<string, mixed> $conf
     */
    #[AsAllowedCallable]
    public function renderBodyAttributes(string $content, array $conf, ServerRequestInterface $request): string
    {
        $resolved = self::resolve(
            $this->value('preset', $conf),
            $this->value('menuColor', $conf),
            $this->value('menuAccent', $conf),
        );

        return sprintf(
            ' data-menu-color="%s" data-menu-accent="%s"',
            htmlspecialchars($resolved['menuColor'], ENT_QUOTES),
            htmlspecialchars($resolved['menuAccent'], ENT_QUOTES),
        );
    }

    /**
     * @param array<string, mixed> $conf
     */
    private function value(string $key, array $conf): string
    {
        if ($this->cObj !== null) {
            return trim((string)$this->cObj->stdWrapValue($key, $conf, ''));
        }
        $value = $conf[$key] ?? '';

        return is_scalar($value) ? trim((string)$value) : '';
    }

    /**
     * @param non-empty-list<string> $allowed
     */
    private static function pick(string $setting, array $allowed, ?string $fromPreset): string
    {
        $setting = trim($setting);
        if (in_array($setting, $allowed, true)) {
            return $setting;
        }
        if ($fromPreset !== null && in_array($fromPreset, $allowed, true)) {
            return $fromPreset;
        }

        return $allowed[0];
    }
}
