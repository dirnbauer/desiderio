<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data\Showcase;

/**
 * Content-element and media factories shared by every showcase page class, plus
 * the two external URLs the showcase copy links to.
 *
 * A showcase block is the same shape the starter-site seeder consumes, so the
 * pages built here feed straight into the page seeder without translation.
 *
 * @phpstan-type ShowcaseBlock array{ctype: string, colPos: int, fields: array<string, mixed>}
 * @phpstan-type ShowcaseMedia array{file: string, title: string, alternative: string, description: string, source: string, autoplay?: bool}
 * @phpstan-type ShowcaseBlogMeta array{publishDate: string, categories: list<string>, tags: list<string>}
 * @phpstan-type ShowcasePage array{title: string, navTitle: string, slug: string, abstract: string, description: string, parentSlug: string|null, seoTitle?: string, subtitle?: string, pageTsConfig?: string, backendLayout?: string, blogList?: bool, blog?: ShowcaseBlogMeta, hideInNav?: bool, noSearch?: bool, formerSlugs?: list<string>, content: array<int, ShowcaseBlock>}
 * @phpstan-type ShowcaseCredits array{names: non-empty-list<string>, project: string, link: string, text?: string}
 */
final class ShowcaseBlocks
{
    /**
     * The Unsplash photos Desiderio ships, each with its photographer and photo
     * page (THIRD_PARTY_NOTICES.md lists the same). Only these may be used.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public const array UNSPLASH_CREDITS = [
        'dashboard-neil-fernandez.jpg' => ['Neil Fernandez', 'https://unsplash.com/photos/a-modern-laptop-displaying-a-dark-themed-dashboard-6-0ajRI1cgs'],
        'desk-logan-weaver.jpg' => ['LOGAN WEAVER | @LGNWVR', 'https://unsplash.com/photos/a-modern-desk-setup-with-laptop-and-books-xjyHDnA93Pk'],
        'facade-fabian-kleiser.jpg' => ['Fabian Kleiser', 'https://unsplash.com/photos/glass-facade-of-a-modern-office-building-V5vF94h52r0'],
        'forest-marvin-meyer.jpg' => ['Marvin Meyer', 'https://unsplash.com/photos/green-trees-on-forest-during-daytime-qLTsA_plc1k'],
        'laptop-glenn-carstens-peters.jpg' => ['Glenn Carstens-Peters', 'https://unsplash.com/photos/person-using-macbook-pro-npxXWgQ33ZQ'],
        'laptop-mimi-thian.jpg' => ['Mimi Thian', 'https://unsplash.com/photos/macbook-on-womans-lap-i5cd_SlY8XY'],
        'office-deliberate-directions.jpg' => ['Deliberate Directions', 'https://unsplash.com/photos/modern-office-space-with-glass-walls-and-light-decor-wlHBYkK2y4k'],
        'office-e-vos.jpg' => ['E Vos', 'https://unsplash.com/photos/modern-office-interior-with-glass-walls-and-walkways-V_yQ8IyCmYY'],
        'office-turquo-cabbit.jpg' => ['Turquo Cabbit', 'https://unsplash.com/photos/modern-office-building-interior-with-multiple-floors-QkGDA4Q4Vdk'],
        'planning-blue-sky.jpg' => ['blue sky', 'https://unsplash.com/photos/four-men-gathered-around-a-whiteboard-with-sticky-notes-MLWk6FFWURU'],
        'river-marvin-meyer.jpg' => ['Marvin Meyer', 'https://unsplash.com/photos/people-walking-beside-river-WpCviXDvoyQ'],
        'whiteboard-vitaly-gariev.jpg' => ['Vitaly Gariev', 'https://unsplash.com/photos/team-collaborating-around-a-whiteboard-in-an-office-CdTQI-Nh7J4'],
        'workspace-david-kristianto.jpg' => ['David Kristianto', 'https://unsplash.com/photos/a-modern-organized-workspace-with-a-laptop-aN8yRTfGYXY'],
        'workspace-marvin-meyer.jpg' => ['Marvin Meyer', 'https://unsplash.com/photos/people-sitting-down-near-table-with-assorted-laptop-computers-SYTO3xs06fU'],
    ];

    public const string REPO_URL = 'https://github.com/dirnbauer/desiderio';
    public const string CREATE_URL = 'https://ui.shadcn.com/create';

    /**
     * @param array<string, mixed> $fields
     * @return ShowcaseBlock
     */
    public static function block(string $ctype, array $fields, int $colPos = 0): array
    {
        return [
            'ctype' => $ctype,
            'colPos' => $colPos,
            'fields' => $fields,
        ];
    }

    /**
     * @return ShowcaseMedia
     */
    public static function screenshot(string $filename, string $title, string $alternative, string $description = 'Screenshot of a TYPO3 v14 site with Desiderio.'): array
    {
        $folder = str_starts_with($filename, 'frontend-') ? 'Frontend' : 'Backend';

        return [
            'file' => 'Resources/Public/Styleguide/' . $folder . '/' . $filename,
            'title' => $title,
            'alternative' => $alternative,
            'description' => $description,
            'source' => self::REPO_URL,
        ];
    }

    /**
     * The sales hero every first-level page and the homepage open with: the
     * same split hero, a photo on the right in 16:10 (the element crops to
     * that ratio and renders up to 720 px wide, 1440 px on sharp screens).
     *
     * @param array{text: string, link: string} $primary
     * @param array{text: string, link: string} $secondary
     * @param ShowcaseMedia $image
     * @return ShowcaseBlock
     */
    public static function salesHero(string $badge, string $header, string $subheadline, array $primary, array $secondary, array $image): array
    {
        return self::block('desiderio_hero', [
            'variant' => 'split',
            'badge_text' => $badge,
            'header' => $header,
            'subheadline' => $subheadline,
            'primary_button_text' => $primary['text'],
            'primary_button_link' => $primary['link'],
            'primary_button_variant' => 'default',
            'secondary_button_text' => $secondary['text'],
            'secondary_button_link' => $secondary['link'],
            'hero_image' => $image,
            'image_position' => 'right',
            'overlay_opacity' => '0.5',
        ]);
    }

    /**
     * The thank-you to the people behind a third-party extension that a page
     * presents: a bordered, centred highlight that names them in its heading
     * and links the project in its text. Pages put it below their main
     * content, never first. The names come from the extension's own
     * composer.json or ext_emconf.php; webconsulting never thanks itself.
     * An extension of ours that grew out of or builds on someone else's
     * package says how in its own text, which links that package.
     *
     * @param ShowcaseCredits $credits
     * @return ShowcaseBlock
     */
    public static function thankYou(array $credits): array
    {
        return self::block('desiderio_contenthighlight', [
            'header' => 'Thank you, ' . self::listing($credits['names']),
            'content' => $credits['text'] ?? sprintf(
                '<p><a href="%s">%s</a> is the work of %s. Thank you so much for building and maintaining it.</p>',
                htmlspecialchars($credits['link']),
                htmlspecialchars($credits['project']),
                htmlspecialchars(self::listing([...$credits['names'], 'its contributors'])),
            ),
            'variant' => 'bordered',
            'alignment' => 'center',
            'link' => '',
            'link_text' => '',
        ]);
    }

    /**
     * "A", "A and B", "A, B and C": the copy uses no serial comma.
     *
     * @param non-empty-list<string> $items
     */
    private static function listing(array $items): string
    {
        $last = array_pop($items);

        return $items === [] ? $last : implode(', ', $items) . ' and ' . $last;
    }

    /**
     * The product film from Resources/Public/Styleguide/Video/, rendered by
     * Build/Scripts/render-film.mjs from Build/Film/film.html, which also
     * keeps the hashed file names below current. The reference's autoplay
     * flag lets it play muted while it is on screen (desiderio.js), never for
     * visitors who ask for reduced motion; its controls stay.
     *
     * @return ShowcaseBlock
     */
    public static function productFilm(string $eyebrow, string $header, string $description): array
    {
        return self::block('desiderio_featurevideo', [
            'eyebrow' => $eyebrow,
            'header' => $header,
            'description' => $description,
            'video_file' => [
                'file' => 'Resources/Public/Styleguide/Video/desiderio-film-bb39d7fd.mp4',
                'title' => 'Desiderio in 90 seconds',
                'alternative' => 'A product film in six parts: elements, theme presets, editing on the page, extensions, accessibility and languages.',
                'description' => 'Rendered from code over screens of this site, with narration and music.',
                'source' => '',
                'autoplay' => true,
            ],
            'poster' => [
                'file' => 'Resources/Public/Styleguide/Video/desiderio-film-poster-bb39d7fd.jpg',
                'title' => 'Desiderio in 90 seconds',
                'alternative' => 'The six features of Desiderio as numbered cards.',
                'description' => '',
                'source' => '',
            ],
        ]);
    }

    /**
     * A hero photo from Resources/Public/Styleguide/Heroes/. The photos are
     * generated with AI and show people who do not exist, which the site's
     * AI notice (desiderio.footer.aiNotice) discloses.
     *
     * @return ShowcaseMedia
     */
    public static function heroPhoto(string $filename, string $title, string $alternative): array
    {
        return [
            'file' => 'Resources/Public/Styleguide/Heroes/' . $filename,
            'title' => $title,
            'alternative' => $alternative,
            'description' => 'AI-generated image; the people shown do not exist.',
            'source' => '',
        ];
    }

    /**
     * @return ShowcaseMedia
     */
    public static function unsplash(string $filename, string $title, string $alternative): array
    {
        $credit = self::UNSPLASH_CREDITS[$filename] ?? null;
        if ($credit === null) {
            throw new \InvalidArgumentException(sprintf('No recorded photographer and source for Unsplash photo "%s".', $filename), 1765000001);
        }

        return [
            'file' => 'Resources/Public/Styleguide/Unsplash/' . $filename,
            'title' => $title,
            'alternative' => $alternative,
            'description' => 'Photo by ' . $credit[0] . ' on Unsplash.',
            'source' => $credit[1],
        ];
    }

    /**
     * A portrait from the shared cast of fictional Desiderio people in
     * Resources/Public/Styleguide/People/, so a name keeps the same face on
     * every page.
     *
     * @return ShowcaseMedia
     */
    public static function person(string $filename, string $name, string $alternative, string $description = 'Illustrative portrait, generated.'): array
    {
        return [
            'file' => 'Resources/Public/Styleguide/People/' . $filename,
            'title' => $name . ' portrait',
            'alternative' => $alternative,
            'description' => $description,
            'source' => '',
        ];
    }
}
