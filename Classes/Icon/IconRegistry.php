<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Icon;

final class IconRegistry
{
    public const string DEFAULT_LIBRARY = 'tabler';

    /**
     * @return list<string>
     */
    public static function supportedLibraries(): array
    {
        return ['lucide', 'tabler', 'hugeicons', 'phosphor', 'remixicon'];
    }

    public static function isSupportedLibrary(string $library): bool
    {
        return in_array($library, self::supportedLibraries(), true);
    }

    public static function normalizeLibrary(string $library): string
    {
        $library = strtolower(trim($library));

        return self::isSupportedLibrary($library) ? $library : self::DEFAULT_LIBRARY;
    }

    /**
     * Self-hosted icon font stylesheet for a library. Lucide, Tabler,
     * Phosphor and Remix Icon are synced from npm (Build/Scripts/
     * sync-icon-fonts.mjs). The hugeicons font is generated in-house from
     * the MIT-licensed @hugeicons/core-free-icons SVG data (Build/Scripts/
     * build-hugeicons-font.mjs) because the official hugeicons webfont must
     * not be redistributed per their license agreement.
     */
    public static function fontStylesheet(string $library): string
    {
        $library = self::normalizeLibrary($library);

        return sprintf('EXT:desiderio/Resources/Public/IconFonts/%1$s/%1$s.css', $library);
    }

    public static function libraryForPreset(string $preset): ?string
    {
        return match ($preset) {
            'b0' => 'lucide',
            'b3IWPgRwnI', 'b4hb38Fyj' => 'phosphor',
            'b6G5977cw' => 'tabler',
            'b27GcrRo' => 'lucide',
            // Desiderio house presets (see Build/Scripts/generate-shadcn-presets.php).
            'aurora', 'bloom', 'midnight' => 'lucide',
            'marine', 'gold', 'citrus' => 'tabler',
            'forest', 'lagoon' => 'phosphor',
            'ember' => 'hugeicons',
            'blossom' => 'remixicon',
            default => null,
        };
    }

    /**
     * @return list<string>
     */
    public static function demoKeys(): array
    {
        return [
            'sparkles',
            'shield-check',
            'chart-no-axes-combined',
            'users',
            'rocket',
            'database',
            'settings',
            'book-open',
            'check-circle',
            'clock',
            'globe',
            'map-pin',
        ];
    }

    /**
     * @return list<array{value: string, label: string, group: string}>
     */
    public static function selectItems(): array
    {
        $items = [];
        foreach (self::icons() as $value => $icon) {
            $items[] = [
                'value' => $value,
                'label' => $icon['label'],
                'group' => $icon['group'],
            ];
        }

        return $items;
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::icons());
    }

    public static function normalizeKey(string $key): string
    {
        $key = strtolower(trim($key));
        $aliases = self::aliases();

        return $aliases[$key] ?? (isset(self::icons()[$key]) ? $key : 'sparkles');
    }

    /**
     * @return array{label: string, group: string, paths: string}
     */
    public static function icon(string $key): array
    {
        $key = self::normalizeKey($key);

        return self::icons()[$key];
    }

    public static function paths(string $key, string $library): string
    {
        $key = self::normalizeKey($key);
        // Keep brand marks fixed. The built-in path also covers new keys
        // until their library mappings have been generated.
        return IconArtwork::PATHS[$library][$key] ?? self::icons()[$key]['paths'];
    }

    /**
     * @return array<string, string>
     */
    public static function aliases(): array
    {
        return [
            '' => 'sparkles',
            'default' => 'sparkles',
            'destructive' => 'x-circle',
            'error' => 'x-circle',
            'success' => 'check-circle',
            'warning' => 'alert-triangle',
            'lightning-bolt' => 'zap',
        ];
    }

    /**
     * @return array<string, array{label: string, group: string, paths: string}>
     */
    public static function icons(): array
    {
        return [
            'sparkles' => [
                'label' => 'Sparkles',
                'group' => 'General',
                'paths' => '<path d="M9.94 14.7 8.5 18.5 7.06 14.7 3.5 13.25l3.56-1.45L8.5 8l1.44 3.8 3.56 1.45z"/><path d="M17.5 3.5 16.4 6.4 13.5 7.5l2.9 1.1 1.1 2.9 1.1-2.9 2.9-1.1-2.9-1.1z"/><path d="M18 15.5 17.3 17.3 15.5 18l1.8.7.7 1.8.7-1.8 1.8-.7-1.8-.7z"/>',
            ],
            'info' => [
                'label' => 'Info',
                'group' => 'Status',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
            ],
            'alert-triangle' => [
                'label' => 'Alert Triangle',
                'group' => 'Status',
                'paths' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            ],
            'check' => [
                'label' => 'Check',
                'group' => 'Status',
                'paths' => '<path d="m20 6-11 11-5-5"/>',
            ],
            'check-circle' => [
                'label' => 'Check Circle',
                'group' => 'Status',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
            ],
            'x-circle' => [
                'label' => 'X Circle',
                'group' => 'Status',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>',
            ],
            'shield' => [
                'label' => 'Shield',
                'group' => 'Trust',
                'paths' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
            ],
            'shield-check' => [
                'label' => 'Shield Check',
                'group' => 'Trust',
                'paths' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
            ],
            'lock' => [
                'label' => 'Lock',
                'group' => 'Trust',
                'paths' => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            ],
            'heart' => [
                'label' => 'Heart',
                'group' => 'Social',
                'paths' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z"/>',
            ],
            'brand-facebook' => [
                'label' => 'Facebook',
                'group' => 'Social',
                'paths' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
            ],
            'brand-github' => [
                'label' => 'GitHub',
                'group' => 'Social',
                'paths' => '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>',
            ],
            'brand-instagram' => [
                'label' => 'Instagram',
                'group' => 'Social',
                'paths' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
            ],
            'brand-linkedin' => [
                'label' => 'LinkedIn',
                'group' => 'Social',
                'paths' => '<path d="M6 9v12"/><path d="M6 5v.01"/><path d="M10 21V9"/><path d="M10 13a4 4 0 0 1 8 0v8"/>',
            ],
            'brand-mastodon' => [
                'label' => 'Mastodon',
                'group' => 'Social',
                'paths' => '<path d="M18.5 15.5c-2.2.5-4.1.7-6.5.7-4.8 0-8.7-1.2-8.7-6.6C3.3 4.2 6.8 3 12 3s8.7 1.2 8.7 6.6v1.1c0 2.6-1.7 4-4.1 4.3"/><path d="M7.5 12V8.4a2.4 2.4 0 0 1 4.2-1.6L12 7l.3-.2a2.4 2.4 0 0 1 4.2 1.6V12"/><path d="M12 7v5"/>',
            ],
            'brand-x' => [
                'label' => 'X',
                'group' => 'Social',
                'paths' => '<path d="m4 4 11.7 16"/><path d="M4 20 20 4"/>',
            ],
            'brand-xing' => [
                'label' => 'Xing',
                'group' => 'Social',
                'paths' => '<path d="m4 8 3 4-3 4"/><path d="m12 4 4 8-4 8"/>',
            ],
            'brand-apple' => [
                'label' => 'App Store',
                'group' => 'Social',
                'paths' => '<path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/><path d="M10 2c1 .5 2 2 2 5"/>',
            ],
            'brand-google-play' => [
                'label' => 'Google Play',
                'group' => 'Social',
                'paths' => '<path d="M4 3.71v16.58a.7.7 0 0 0 1.05.606l14.622-8.42a.55.55 0 0 0 0-.953L5.05 3.104A.7.7 0 0 0 4 3.71z"/><path d="M15 9 4.5 20.5"/><path d="m4.5 3.5 10.5 11.5"/>',
            ],
            'brand-youtube' => [
                'label' => 'YouTube',
                'group' => 'Social',
                'paths' => '<path d="M2.5 17a24.1 24.1 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.1 24.1 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
            ],
            'star' => [
                'label' => 'Star',
                'group' => 'Social',
                'paths' => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
            ],
            'users' => [
                'label' => 'Users',
                'group' => 'Social',
                'paths' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            ],
            'user' => [
                'label' => 'User',
                'group' => 'Social',
                'paths' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            ],
            'handshake' => [
                'label' => 'Handshake',
                'group' => 'Social',
                'paths' => '<path d="m11 17 2 2a2.8 2.8 0 0 0 4-4"/><path d="m14 14 2.5 2.5a2.8 2.8 0 0 0 4-4L15 7l-3 3a2.8 2.8 0 0 1-4-4l1-1"/><path d="m7 12-2 2a2.8 2.8 0 1 0 4 4l2-2"/><path d="M2 7l4-4 4 4"/><path d="m22 7-4-4-4 4"/>',
            ],
            'rocket' => [
                'label' => 'Rocket',
                'group' => 'Product',
                'paths' => '<path d="M4.5 16.5c-1.5 1.26-2 4-2 4s2.74-.5 4-2c.84-.99.78-2.49-.14-3.4-.91-.92-2.41-.98-3.4-.14z"/><path d="m12 15-3-3a22 22 0 0 1 2-5.5C13.5 1.5 19 2 22 2c0 3 .5 8.5-4.5 11a22 22 0 0 1-5.5 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/><circle cx="16" cy="8" r="2"/>',
            ],
            'zap' => [
                'label' => 'Zap',
                'group' => 'Product',
                'paths' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46L12 9h8a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46L12 15H4z"/>',
            ],
            'lightning' => [
                'label' => 'Lightning',
                'group' => 'Product',
                'paths' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46L12 9h8a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46L12 15H4z"/>',
            ],
            'settings' => [
                'label' => 'Settings',
                'group' => 'Product',
                'paths' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.09a2 2 0 0 1-1-1.74v-.51a2 2 0 0 1 1-1.72l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
            ],
            'chart' => [
                'label' => 'Chart',
                'group' => 'Data',
                'paths' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
            ],
            'chart-no-axes-combined' => [
                'label' => 'Combined Chart',
                'group' => 'Data',
                'paths' => '<path d="M12 16v5"/><path d="M16 14v7"/><path d="M20 10v11"/><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.708 0L2 15"/><path d="M4 18v3"/><path d="M8 14v7"/>',
            ],
            'database' => [
                'label' => 'Database',
                'group' => 'Data',
                'paths' => '<ellipse cx="12" cy="5" rx="7" ry="3"/><path d="M5 5v6c0 1.66 3.13 3 7 3s7-1.34 7-3V5"/><path d="M5 11v6c0 1.66 3.13 3 7 3s7-1.34 7-3v-6"/>',
            ],
            'cloud' => [
                'label' => 'Cloud',
                'group' => 'Data',
                'paths' => '<path d="M17.5 19H7a5 5 0 1 1 1.6-9.73A6 6 0 0 1 20 12.5 3.5 3.5 0 0 1 17.5 19z"/>',
            ],
            'book-open' => [
                'label' => 'Book Open',
                'group' => 'Content',
                'paths' => '<path d="M12 7v14"/><path d="M3 18a2 2 0 0 1 2-2h7"/><path d="M3 6a2 2 0 0 1 2-2h7v17H5a2 2 0 0 0-2 2z"/><path d="M21 6a2 2 0 0 0-2-2h-7v17h7a2 2 0 0 1 2 2z"/>',
            ],
            'bookmark' => [
                'label' => 'Bookmark',
                'group' => 'Content',
                'paths' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>',
            ],
            'file' => [
                'label' => 'File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
            ],
            'file-text' => [
                'label' => 'Text File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h6"/>',
            ],
            'file-pdf' => [
                'label' => 'PDF File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><text x="7" y="17" fill="currentColor" stroke="none" font-size="5" font-family="Arial, sans-serif" font-weight="700">PDF</text>',
            ],
            'file-word' => [
                'label' => 'Document File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/>',
            ],
            'file-spreadsheet' => [
                'label' => 'Spreadsheet File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 12h8"/><path d="M8 16h8"/><path d="M11 12v7"/><path d="M16 12v7"/>',
            ],
            'file-presentation' => [
                'label' => 'Presentation File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8v5H8z"/><path d="m12 18-2 2"/><path d="m12 18 2 2"/>',
            ],
            'file-image' => [
                'label' => 'Image File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><circle cx="10" cy="13" r="1"/><path d="m8 18 2.5-3 2 2 1.5-1.5 2 2.5"/>',
            ],
            'file-video' => [
                'label' => 'Video File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m10 13 5 3-5 3z"/>',
            ],
            'file-audio' => [
                'label' => 'Audio File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M10 18v-6l5-1v6"/><circle cx="9" cy="18" r="1"/><circle cx="14" cy="17" r="1"/>',
            ],
            'file-archive' => [
                'label' => 'Archive File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M10 12h4"/><path d="M10 15h4"/><path d="M10 18h4"/>',
            ],
            'file-code' => [
                'label' => 'Code File',
                'group' => 'Content',
                'paths' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m10 13-2 2 2 2"/><path d="m14 13 2 2-2 2"/>',
            ],
            'folder' => [
                'label' => 'Folder',
                'group' => 'Content',
                'paths' => '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2z"/>',
            ],
            'tag' => [
                'label' => 'Tag',
                'group' => 'Content',
                'paths' => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
            ],
            'download' => [
                'label' => 'Download',
                'group' => 'Content',
                'paths' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/>',
            ],
            'rss' => [
                'label' => 'RSS',
                'group' => 'Content',
                'paths' => '<path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
            ],
            'clock' => [
                'label' => 'Clock',
                'group' => 'Communication',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            ],
            'calendar-clock' => [
                'label' => 'Calendar Clock',
                'group' => 'Communication',
                'paths' => '<path d="M8 2v4m8-4v4M3 10h18v-4a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5"/><circle cx="17" cy="17" r="5"/><path d="M17 14.5V17l2 1"/>',
            ],
            'languages' => [
                'label' => 'Languages',
                'group' => 'Communication',
                'paths' => '<path d="M2 5h12M8 2v3m4 0Q10 14 2 17m2-9q2 5 7 7m0 7 5.5-13L22 22m-9-4h7"/>',
            ],
            'calendar' => [
                'label' => 'Calendar',
                'group' => 'Communication',
                'paths' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
            ],
            'mail' => [
                'label' => 'Mail',
                'group' => 'Communication',
                'paths' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-10 6L2 7"/>',
            ],
            'message-circle' => [
                'label' => 'Message Circle',
                'group' => 'Communication',
                'paths' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/>',
            ],
            'messages' => [
                'label' => 'Messages',
                'group' => 'Communication',
                'paths' => '<path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M8 9h8"/><path d="M8 13h6"/>',
            ],
            'send' => [
                'label' => 'Send',
                'group' => 'Communication',
                'paths' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
            ],
            'alert-circle' => [
                'label' => 'Alert Circle',
                'group' => 'Status',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>',
            ],
            'phone' => [
                'label' => 'Phone',
                'group' => 'Communication',
                'paths' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13 1 .36 1.98.7 2.92a2 2 0 0 1-.45 2.11L8.09 10a16 16 0 0 0 6 6l1.25-1.27a2 2 0 0 1 2.11-.45c.94.34 1.92.57 2.92.7A2 2 0 0 1 22 16.92z"/>',
            ],
            'search' => [
                'label' => 'Search',
                'group' => 'Communication',
                'paths' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
            ],
            'menu' => [
                'label' => 'Menu',
                'group' => 'Navigation',
                'paths' => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
            ],
            'house' => [
                'label' => 'House',
                'group' => 'Navigation',
                'paths' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
            ],
            'ellipsis' => [
                'label' => 'Ellipsis',
                'group' => 'Navigation',
                'paths' => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
            ],
            'arrow-left' => [
                'label' => 'Arrow Left',
                'group' => 'Navigation',
                'paths' => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
            ],
            'arrow-right' => [
                'label' => 'Arrow Right',
                'group' => 'Navigation',
                'paths' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
            ],
            'chevron-down' => [
                'label' => 'Chevron Down',
                'group' => 'Navigation',
                'paths' => '<path d="m6 9 6 6 6-6"/>',
            ],
            'chevron-left' => [
                'label' => 'Chevron Left',
                'group' => 'Navigation',
                'paths' => '<path d="m15 18-6-6 6-6"/>',
            ],
            'chevron-right' => [
                'label' => 'Chevron Right',
                'group' => 'Navigation',
                'paths' => '<path d="m9 18 6-6-6-6"/>',
            ],
            'history' => [
                'label' => 'History',
                'group' => 'Navigation',
                'paths' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
            ],
            'link' => [
                'label' => 'Link',
                'group' => 'Navigation',
                'paths' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
            ],
            'layout-sidebar-right' => [
                'label' => 'Right Sidebar Layout',
                'group' => 'Navigation',
                'paths' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M15 3v18"/>',
            ],
            'sun' => [
                'label' => 'Sun',
                'group' => 'Navigation',
                'paths' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
            ],
            'moon' => [
                'label' => 'Moon',
                'group' => 'Navigation',
                'paths' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
            ],
            'monitor' => [
                'label' => 'Monitor',
                'group' => 'Navigation',
                'paths' => '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>',
            ],
            'tablet' => [
                'label' => 'Tablet',
                'group' => 'Navigation',
                'paths' => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M12 18h.01"/>',
            ],
            'smartphone' => [
                'label' => 'Smartphone',
                'group' => 'Navigation',
                'paths' => '<rect width="14" height="20" x="5" y="2" rx="2"/><path d="M12 18h.01"/>',
            ],
            'globe' => [
                'label' => 'Globe',
                'group' => 'Places',
                'paths' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
            ],
            'map-pin' => [
                'label' => 'Map Pin',
                'group' => 'Places',
                'paths' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
            ],
            'building' => [
                'label' => 'Building',
                'group' => 'Places',
                'paths' => '<path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"/><path d="M16 8h2a2 2 0 0 1 2 2v11"/><path d="M9 7h2"/><path d="M9 11h2"/><path d="M9 15h2"/><path d="M4 21h16"/>',
            ],
            'briefcase' => [
                'label' => 'Briefcase',
                'group' => 'Places',
                'paths' => '<path d="M10 6V5a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v1"/><path d="M3 7h18v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 13h18"/><path d="M10 13v1h4v-1"/>',
            ],
            'arrow-up' => [
                'label' => 'Arrow Up',
                'group' => 'Navigation',
                'paths' => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
            ],
            'arrow-down' => [
                'label' => 'Arrow Down',
                'group' => 'Navigation',
                'paths' => '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>',
            ],
            'chevron-up' => [
                'label' => 'Chevron Up',
                'group' => 'Navigation',
                'paths' => '<path d="m18 15-6-6-6 6"/>',
            ],
            'trending-up' => [
                'label' => 'Trending Up',
                'group' => 'Status',
                'paths' => '<path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/>',
            ],
            'trending-down' => [
                'label' => 'Trending Down',
                'group' => 'Status',
                'paths' => '<path d="M16 17h6v-6"/><path d="m22 17-8.5-8.5-5 5L2 7"/>',
            ],
            'trending-flat' => [
                'label' => 'Trending Flat',
                'group' => 'Status',
                'paths' => '<path d="M2 12h20"/><path d="m18 8 4 4-4 4"/>',
            ],
            'minus' => [
                'label' => 'Minus',
                'group' => 'Status',
                'paths' => '<path d="M5 12h14"/>',
            ],
            'x' => [
                'label' => 'Close',
                'group' => 'Navigation',
                'paths' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
            ],
            'play' => [
                'label' => 'Play',
                'group' => 'Media',
                'paths' => '<path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/>',
            ],
            'quote' => [
                'label' => 'Quote',
                'group' => 'General',
                'paths' => '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>',
            ],
            'layout-grid' => [
                'label' => 'Layout Grid',
                'group' => 'Content',
                'paths' => '<rect width="7" height="7" x="3" y="3" rx="1" /><rect width="7" height="7" x="14" y="3" rx="1" /><rect width="7" height="7" x="14" y="14" rx="1" /><rect width="7" height="7" x="3" y="14" rx="1" />',
            ],
            'layers' => [
                'label' => 'Layers',
                'group' => 'Content',
                'paths' => '<path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z" /><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12" /><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17" />',
            ],
            'component' => [
                'label' => 'Component',
                'group' => 'Content',
                'paths' => '<path d="M15.536 11.293a1 1 0 0 0 0 1.414l2.376 2.377a1 1 0 0 0 1.414 0l2.377-2.377a1 1 0 0 0 0-1.414l-2.377-2.377a1 1 0 0 0-1.414 0z" /><path d="M2.297 11.293a1 1 0 0 0 0 1.414l2.377 2.377a1 1 0 0 0 1.414 0l2.377-2.377a1 1 0 0 0 0-1.414L6.088 8.916a1 1 0 0 0-1.414 0z" /><path d="M8.916 17.912a1 1 0 0 0 0 1.415l2.377 2.376a1 1 0 0 0 1.414 0l2.377-2.376a1 1 0 0 0 0-1.415l-2.377-2.376a1 1 0 0 0-1.414 0z" /><path d="M8.916 4.674a1 1 0 0 0 0 1.414l2.377 2.376a1 1 0 0 0 1.414 0l2.377-2.376a1 1 0 0 0 0-1.414l-2.377-2.377a1 1 0 0 0-1.414 0z" />',
            ],
            'list-checks' => [
                'label' => 'List Checks',
                'group' => 'Status',
                'paths' => '<path d="M13 5h8" /><path d="M13 12h8" /><path d="M13 19h8" /><path d="m3 17 2 2 4-4" /><path d="m3 7 2 2 4-4" />',
            ],
            'scale' => [
                'label' => 'Scale',
                'group' => 'Trust',
                'paths' => '<path d="M12 3v18" /><path d="m19 8 3 8a5 5 0 0 1-6 0zV7" /><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1" /><path d="m5 8 3 8a5 5 0 0 1-6 0zV7" /><path d="M7 21h10" />',
            ],
            'accessibility' => [
                'label' => 'Accessibility',
                'group' => 'Trust',
                'paths' => '<circle cx="16" cy="4" r="1" /><path d="m18 19 1-7-6 1" /><path d="m5 8 3-3 5.5 3-2.36 3.5" /><path d="M4.24 14.5a5 5 0 0 0 6.88 6" /><path d="M13.76 17.5a5 5 0 0 0-6.88-6" />',
            ],
            'code' => [
                'label' => 'Code',
                'group' => 'Content',
                'paths' => '<path d="m16 18 6-6-6-6" /><path d="m8 6-6 6 6 6" />',
            ],
            'badge-check' => [
                'label' => 'Badge Check',
                'group' => 'Trust',
                'paths' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" /><path d="m9 12 2 2 4-4" />',
            ],
            'git-branch' => [
                'label' => 'Git Branch',
                'group' => 'Content',
                'paths' => '<path d="M15 6a9 9 0 0 0-9 9V3" /><circle cx="18" cy="6" r="3" /><circle cx="6" cy="18" r="3" />',
            ],
            'none' => [
                'label' => 'No icon',
                'group' => 'General',
                'paths' => '',
            ],
        ];
    }
}
