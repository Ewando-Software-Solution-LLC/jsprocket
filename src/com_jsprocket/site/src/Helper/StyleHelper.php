<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\Registry\Registry;

/** Shared colour settings. Empty widget values inherit; "preset" ignores saved custom colours. */
final class StyleHelper
{
    public const COLOURS = [
        'strip_nav_bg', 'strip_nav_text',
        'modal_bg', 'modal_text', 'modal_title',
        'event_date_bg', 'event_date_text', 'event_meta_bg', 'event_meta_text', 'event_label',
        'counter_number', 'counter_icon', 'counter_icon_bg', 'counter_affix', 'rating', 'quote_mark', 'background', 'surface', 'title', 'text', 'muted', 'accent', 'border',
        'price', 'header_bg', 'header_text', 'badge_bg', 'badge_text',
        'included', 'excluded', 'highlight_bg', 'highlight_text', 'nav_bg', 'nav_text', 'button_bg', 'button_text', 'active_bg', 'active_text', 'hover_bg', 'hover_text',
    ];

    /** @return array{classes: string[], vars: string} */
    public static function resolve(Registry $params, Registry $global): array
    {
        $get = static function (string $key, array $allowed, string $default) use ($params, $global): string {
            $value = (string) $params->get($key, '');
            if ($value === '') {
                $value = (string) $global->get($key, $default);
            }
            return \in_array($value, $allowed, true) ? $value : $default;
        };

        $scheme = $get('style_scheme', ['template', 'light', 'dark', 'charcoal', 'navy'], 'template');
        $background = $get('style_background_mode', ['inherit', 'transparent', 'solid', 'gradient'], 'inherit');
        $mode = $get('style_color_mode', ['preset', 'custom'], 'preset');
        $classes = [];
        $vars = [];

        if ($scheme !== 'template') {
            $classes[] = 'jps-scheme-' . $scheme;
        }
        if ($background !== 'inherit') {
            $classes[] = 'jps-background-' . $background;
        }
        if ($mode === 'custom') {
            foreach (self::COLOURS as $name) {
                $key = 'style_color_' . $name;
                $value = trim((string) $params->get($key, ''));
                // Explicit custom mode starts with the selected palette, not the global custom colours.
                if ($value === '' && (string) $params->get('style_color_mode', '') === '') {
                    $value = trim((string) $global->get($key, ''));
                }
                if (preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $value)) {
                    $vars[] = '--jps-user-' . str_replace('_', '-', $name) . ': ' . $value;
                }
            }
        }

        if ($classes !== [] || $vars !== []) {
            array_unshift($classes, 'jps-styled');
        }

        return ['classes' => $classes, 'vars' => implode('; ', $vars)];
    }
}
