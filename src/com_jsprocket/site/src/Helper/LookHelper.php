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

/**
 * The design of a widget: "bootstrap" (template), "light", "dark" or "custom" (own values).
 * Empty custom values come from the template; readable text colours are chosen automatically.
 */
final class LookHelper
{
    public const LOOKS = ['bootstrap', 'light', 'dark', 'custom'];

    /** Fixed navigations have a few colours of their own and no cards – no design choice */
    private const WITHOUT = ['iconnav', 'floating', 'dotnav'];

    /** Layouts that take their colours from the shared tokens of skin.css */
    private const STYLED = ['lists', 'tabs', 'tables', 'quotes', 'counter', 'events', 'portfolio', 'strips'];

    /** Custom options without any effect in a layout – not offered there */
    private const HIDDEN = [
        'features'    => ['look_card_hover'],
        'tabs'        => ['look_card_hover'],
        'lists'       => ['look_card_hover'],
        'sliders'     => ['look_card_bg', 'look_card_text', 'look_card_hover'],
        'gallery'     => ['look_card_bg', 'look_card_text'],
        'video'       => ['look_card_bg', 'look_card_text', 'look_card_hover'],
        'map'         => ['look_card_hover'],
        'offsetcards' => ['look_card_hover'],
        'timeline'    => [],
        'headlines'   => ['look_card_hover', 'look_button_radius', 'look_button_hover_bg', 'look_button_hover_text'],
        'progress'    => ['look_card_hover', 'look_button_bg', 'look_button_text', 'look_button_radius', 'look_button_hover_bg', 'look_button_hover_text'],
        'counter'     => ['look_button_bg', 'look_button_text', 'look_button_radius', 'look_button_hover_bg', 'look_button_hover_text'],
        'quotes'      => ['look_button_radius', 'look_button_hover_bg', 'look_button_hover_text'],
    ];

    /** Older hover options of single layouts, replaced by "Mouse over a card" in the tab Design */
    public const LAYOUT_HOVER = [
        'grids' => 'grids_hover', 'gallery' => 'gallery_hover', 'portfolio' => 'portfolio_hover', 'strips' => 'strips_hover',
        'tables' => 'tables_hover', 'slider' => 'slider_lift',
    ];

    public const HOVER = ['lift', 'zoom', 'shadow', 'grayscale', 'none'];

    private const SHADOWS = [
        'none'   => 'none',
        'soft'   => '0 2px 4px rgb(16 24 40 / .05), 0 8px 24px rgb(16 24 40 / .08)',
        'strong' => '0 4px 8px rgb(16 24 40 / .1), 0 18px 44px rgb(16 24 40 / .2)',
    ];

    public static function supports(string $layout): bool
    {
        return !\in_array($layout, self::WITHOUT, true);
    }

    /** @return string[] */
    public static function hiddenOptions(string $layout): array
    {
        $hidden = self::HIDDEN[$layout] ?? [];

        return \in_array('look_card_hover', $hidden, true) ? [...$hidden, 'look_hover_speed'] : $hidden;
    }

    /** Design saved in the widget, '' = design of the component options. Old settings: Template → Bootstrap, Modern → Light. */
    public static function saved(Registry $params): string
    {
        $look = (string) $params->get('look', '');

        if (\in_array($look, self::LOOKS, true) || $params->exists('look')) {
            return \in_array($look, self::LOOKS, true) ? $look : '';
        }

        return match ((string) $params->get('design', '')) {
            'template' => 'bootstrap',
            'modern'   => 'light',
            default    => '',
        };
    }

    /** Design of the component options */
    public static function siteDefault(Registry $global): string
    {
        return self::saved($global) ?: 'light';
    }

    /**
     * The design a widget really gets. Without its own design it takes the one of the component options,
     * including the custom values; the motion options of the custom design are applied here, too.
     */
    public static function prepare(Registry $params, Registry $global, string $layout): string
    {
        self::prepareHover($params, $global, $layout);

        $look = self::saved($params);
        $own  = $look !== '';

        // Corners: an empty field in the widget takes the value of the component options, in every design
        foreach (['look_card_radius', 'look_button_radius'] as $key) {
            if (self::pixels($params, $key) === '') {
                $params->set($key, $global->get($key, ''));
            }
        }

        if (!$own) {
            $look = self::siteDefault($global);
        }

        if ($look !== 'custom') {
            return $look;
        }

        if (!$own) {
            foreach ($global->toArray() as $key => $value) {
                if (str_starts_with((string) $key, 'look_') && !str_ends_with((string) $key, '_radius') && !str_contains((string) $key, '_hover_speed') && $key !== 'look_card_hover') {
                    $params->set($key, $value);
                }
            }
        }

        if ($own || (string) $params->get('reveal', '') === '') {
            $params->set('reveal', self::pick($params, 'look_card_animation', ['none', 'fade', 'up', 'zoom'], 'up'));
        }

        return $look;
    }

    /** Hover effect chosen in the widget; widgets saved before 0.30 keep the one of their layout. '' = component options */
    public static function savedHover(Registry $params, string $layout): string
    {
        $hover = $params->exists('look_card_hover')
            ? (string) $params->get('look_card_hover')
            : (string) $params->get(self::LAYOUT_HOVER[$layout] ?? '', '');

        return \in_array($hover, self::HOVER, true) ? $hover : '';
    }

    /** Effect and speed for the mouse over a card: widget, otherwise component options, otherwise "card lifts up". */
    private static function prepareHover(Registry $params, Registry $global, string $layout): void
    {
        $key = self::LAYOUT_HOVER[$layout] ?? '';

        // Effects only single layouts know (e.g. tilt) stay until the widget is saved again
        if ($key !== '' && !$params->exists('look_card_hover') && \in_array($params->get($key), ['tilt', 'dim'], true)) {
            $params->set('look_hover_effect', 'layout');

            return;
        }

        $params->set('look_hover_effect', self::savedHover($params, $layout) ?: self::pick($global, 'look_card_hover', self::HOVER, 'lift'));
        $params->set('look_hover_tempo', self::pick($params, 'look_hover_speed', ['slow', 'normal', 'fast'], self::pick($global, 'look_hover_speed', ['slow', 'normal', 'fast'], 'normal')));

        if ($key !== '' && $layout !== 'slider') {
            $params->set($key, 'none');
        }
    }

    /** @return array{classes: string[], vars: string} */
    public static function wrapper(string $look, string $layout, Registry $params): array
    {
        $classes = ['jps-look', 'jps-look-' . $look];

        if ($look !== 'bootstrap' && \in_array($layout, self::STYLED, true)) {
            $classes[] = 'jps-styled';
        }

        // The corners can be set in every design
        $vars = [];

        if (($radius = self::pixels($params, 'look_card_radius')) !== '') {
            $classes[] = 'jps-look-own-radius';
            $vars['--jps-card-radius'] = $radius;
            $vars['--jps-radius']      = $radius;
        }

        if (($radius = self::pixels($params, 'look_button_radius')) !== '') {
            $classes[] = 'jps-look-own-btn-radius';
            $vars['--jps-btn-radius'] = $radius;
        }

        $hover = (string) $params->get('look_hover_effect', 'lift');

        if ($hover !== 'layout' && !\in_array('look_card_hover', self::hiddenOptions($layout), true)) {
            $classes[] = 'jps-look-hover';
            $classes[] = 'jps-look-hover-' . $hover;
            $classes[] = 'jps-look-hover-' . $params->get('look_hover_tempo', 'normal');
        }

        if ($look !== 'custom') {
            return ['classes' => $classes, 'vars' => self::inline($vars)];
        }

        $bg   = self::colour($params, 'look_card_bg');
        $text = self::colour($params, 'look_card_text') ?: ($bg !== '' ? self::readable($bg) : '');

        if ($bg !== '') {
            $classes[] = 'jps-look-has-bg';
            $vars['--jps-card-bg'] = $bg;
        }

        if ($text !== '') {
            $classes[] = 'jps-look-has-text';
            $vars['--jps-card-text'] = $text;
        }

        $vars['--jps-card-shadow'] = self::SHADOWS[self::pick($params, 'look_card_shadow', array_keys(self::SHADOWS), 'soft')];

        if ($vars['--jps-card-shadow'] === 'none') {
            $classes[] = 'jps-look-shadow-none';
        }

        $button    = self::colour($params, 'look_button_bg');
        $ownText   = self::colour($params, 'look_button_text');
        $hover     = self::colour($params, 'look_button_hover_bg') ?: ($button !== '' ? self::shade($button) : '');
        $hoverText = self::colour($params, 'look_button_hover_text');

        // Icons, active tabs and filters follow the button colour
        $vars['--bs-primary']         = $button;
        $vars['--jps-btn-bg']         = $button;
        $vars['--jps-btn-text']       = $ownText ?: ($button !== '' ? self::readable($button) : '');
        $vars['--jps-btn-hover-bg']   = $hover;
        $vars['--jps-btn-hover-text'] = $hoverText ?: ($hover !== '' ? self::readable($hover) : $ownText);

        $vars = array_filter($vars, static fn (string $value): bool => $value !== '');

        return ['classes' => $classes, 'vars' => self::inline($vars)];
    }

    /** @param array<string, string> $vars */
    private static function inline(array $vars): string
    {
        return implode('; ', array_map(static fn ($k, $v) => $k . ': ' . $v, array_keys($vars), $vars));
    }

    /** Own CSS of the widget. CSS nesting limits it to this widget. */
    public static function css(string $look, string $domId, Registry $params): string
    {
        $css = $look === 'custom' ? trim(str_replace('<', '', (string) $params->get('look_css', ''))) : '';

        return $css === '' ? '' : '<style>#' . $domId . " {\n" . $css . "\n}</style>";
    }

    private static function pick(Registry $params, string $key, array $allowed, string $default): string
    {
        $value = (string) $params->get($key, $default);

        return \in_array($value, $allowed, true) ? $value : $default;
    }

    private static function pixels(Registry $params, string $key): string
    {
        $value = $params->get($key, '');

        return is_numeric($value) ? max(0, min(60, (int) $value)) . 'px' : '';
    }

    private static function colour(Registry $params, string $key): string
    {
        $value = trim((string) $params->get($key, ''));

        return preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $value) ? $value : '';
    }

    /** @return int[] red, green, blue */
    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        if (\strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return array_map('hexdec', str_split($hex, 2));
    }

    /** Relative luminance (WCAG), 0 = black, 1 = white */
    private static function luminance(string $hex): float
    {
        [$r, $g, $b] = array_map(
            static fn (int $c): float => ($c /= 255) <= .04045 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4,
            self::rgb($hex)
        );

        return .2126 * $r + .7152 * $g + .0722 * $b;
    }

    /** Black or white text – whichever is easier to read on this background */
    private static function readable(string $background): string
    {
        return self::luminance($background) > .179 ? '#111111' : '#ffffff';
    }

    /** Automatic hover colour: a little darker, very dark colours a little lighter */
    private static function shade(string $hex): string
    {
        $dark = self::luminance($hex) < .03;

        return '#' . implode('', array_map(
            static fn (int $c): string => sprintf('%02x', (int) round($dark ? $c + (255 - $c) * .2 : $c * .82)),
            self::rgb($hex)
        ));
    }
}
