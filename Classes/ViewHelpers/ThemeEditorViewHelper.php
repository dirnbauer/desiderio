<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use Symfony\Component\Yaml\Yaml;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use Webconsulting\Desiderio\Icon\IconRegistry;
use Webconsulting\Desiderio\Theme\MenuAppearance;

/**
 * Only expose the appearance enums. Keep the editor, YAML export and
 * server-rendered preset defaults in step with the site set.
 */
final class ThemeEditorViewHelper extends AbstractViewHelper
{
    private const array FIELDS = [
        'shadcnPreset' => 'shadcn.preset',
        'menuColor' => 'shadcn.menuColor',
        'theme' => 'theme.darkModeDefault',
        'menuAccent' => 'shadcn.menuAccent',
        'font' => 'typography.fontSans',
        'heading' => 'typography.fontHeading',
        'iconLibrary' => 'shadcn.iconLibrary',
        'radius' => 'layout.radius',
        'controls' => 'layout.controls',
        'focusRing' => 'layout.focusRing',
        'elevation' => 'layout.elevation',
        'density' => 'layout.density',
        'container' => 'layout.container',
        'sectionSeam' => 'layout.sectionSeam',
        'headerStyle' => 'header.style',
        'footerStyle' => 'footer.style',
    ];

    /** @return array<string, mixed> */
    public function render(): array
    {
        $definitions = Yaml::parseFile(__DIR__ . '/../../Configuration/Sets/Desiderio/settings.definitions.yaml')['settings'];
        $fields = [];
        foreach (self::FIELDS as $attribute => $path) {
            $key = 'desiderio.' . $path;
            $options = $definitions[$key]['enum'];
            if ($attribute === 'shadcnPreset') {
                unset($options['custom']);
            }
            if ($attribute === 'menuColor' || $attribute === 'menuAccent') {
                unset($options['preset']);
            }
            $fields[$attribute] = ['key' => $key, 'options' => $options];
        }

        $presets = [];
        foreach (array_keys($fields['shadcnPreset']['options']) as $id) {
            $id = (string)$id;
            $presets[$id] = MenuAppearance::resolve($id) + ['iconLibrary' => IconRegistry::libraryForPreset($id)];
        }

        return ['fields' => $fields, 'presets' => $presets];
    }
}
