<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\LookHelper;

/**
 * The one design choice of a widget (Bootstrap, Light, Dark, Custom) as picture cards.
 */
class SprocketlookField extends SprocketlayoutField
{
    protected $type = 'Sprocketlook';

    /** page, card, line, text, button */
    private const COLOURS = [
        'bootstrap' => ['#ffffff', '#ffffff', '#ced4da', '#6c757d', '#0d6efd'],
        'light'     => ['#eef1f5', '#ffffff', '#ffffff', '#4b5563', '#2563eb'],
        'dark'      => ['#f3f3f3', '#141414', '#141414', '#cfcfcf', '#2563eb'],
        'custom'    => ['#fff4e6', '#fde2f0', '#f7b7d4', '#7a3b8f', '#e8590c'],
    ];

    protected function getOptions(): array
    {
        $options = array_map(
            static fn (string $look) => HTMLHelper::_('select.option', $look, Text::_('COM_JSPROCKET_LOOK_' . strtoupper($look))),
            LookHelper::LOOKS
        );

        if ((string) $this->element['site_default'] === 'true') {
            array_unshift($options, HTMLHelper::_('select.option', '', Text::_('COM_JSPROCKET_LOOK_DEFAULT')));
        }

        return $options;
    }

    protected function getInput(): string
    {
        $cards = [];

        // Widget: first card = design of the component options
        if ((string) $this->element['site_default'] === 'true') {
            $default = LookHelper::siteDefault(ComponentHelper::getParams('com_jsprocket'));
            $cards[] = [
                'value'       => '',
                'title'       => Text::_('COM_JSPROCKET_LOOK_DEFAULT'),
                'description' => Text::sprintf('COM_JSPROCKET_LOOK_DEFAULT_DESC', Text::_('COM_JSPROCKET_LOOK_' . strtoupper($default))),
                'image'       => $this->preview(...self::COLOURS[$default]),
            ];
        }

        foreach (LookHelper::LOOKS as $look) {
            $cards[] = [
                'value'       => $look,
                'title'       => Text::_('COM_JSPROCKET_LOOK_' . strtoupper($look)),
                'description' => Text::_('COM_JSPROCKET_LOOK_' . strtoupper($look) . '_DESC'),
                'image'       => $this->preview(...self::COLOURS[$look]),
            ];
        }

        return $this->renderPicker($cards, \in_array((string) $this->value, LookHelper::LOOKS, true) ? (string) $this->value : ($cards[0]['value'] === '' ? '' : 'light'));
    }

    private function preview(string $page, string $card, string $line, string $text, string $button): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 200"><rect width="320" height="200" fill="' . $page . '"/>';

        foreach ([28, 172] as $x) {
            $svg .= '<rect x="' . $x . '" y="22" width="120" height="156" rx="9" fill="' . $card . '" stroke="' . $line . '" stroke-width="2"/>'
                . '<rect x="' . ($x + 10) . '" y="32" width="100" height="58" rx="5" fill="' . $text . '" opacity=".25"/>'
                . '<rect x="' . ($x + 12) . '" y="102" width="72" height="9" rx="4" fill="' . $text . '"/>'
                . '<rect x="' . ($x + 12) . '" y="119" width="92" height="6" rx="3" fill="' . $text . '" opacity=".5"/>'
                . '<rect x="' . ($x + 12) . '" y="140" width="56" height="24" rx="6" fill="' . $button . '"/>';
        }

        return 'data:image/svg+xml;base64,' . base64_encode($svg . '</svg>');
    }
}
