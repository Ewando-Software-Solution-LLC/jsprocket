<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

/**
 * Display-only "about" panel for the component options (tab "General"): a short description, the installed
 * version and links to the documentation, the readme, the GitHub repository and its issue tracker.
 *
 * Uses the Joomla admin's own Bootstrap classes, so it follows the light/dark theme automatically.
 */
class SprocketinfoField extends FormField
{
    protected $type = 'Sprocketinfo';

    private const LINKS = [
        'COM_JSPROCKET_INFO_DOCS'      => 'https://jsprocket.com/docs/',
        'COM_JSPROCKET_INFO_README'    => 'https://github.com/Ewando-Software-Solution-LLC/jsprocket/blob/main/README.md',
        'COM_JSPROCKET_INFO_GITHUB'    => 'https://github.com/Ewando-Software-Solution-LLC/jsprocket',
        'COM_JSPROCKET_INFO_ISSUES'    => 'https://github.com/Ewando-Software-Solution-LLC/jsprocket/issues',
        'COM_JSPROCKET_INFO_CHANGELOG' => 'https://jsprocket.com/index.php/changelog',
        'COM_JSPROCKET_INFO_SITE'      => 'https://jsprocket.com/',
    ];

    protected function getInput(): string
    {
        $e   = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        $xml = @simplexml_load_file(JPATH_ADMINISTRATOR . '/components/com_jsprocket/jsprocket.xml');
        $version = $xml !== false ? (string) $xml->version : '';

        $links = '';
        foreach (self::LINKS as $key => $url) {
            $links .= '<a class="btn btn-sm btn-outline-secondary" href="' . $url . '" target="_blank" rel="noopener">'
                . $e(Text::_($key)) . '</a>';
        }

        return '<div class="card"><div class="card-body">'
            . '<div class="d-flex flex-wrap align-items-center gap-2 mb-2">'
            . '<span class="h5 mb-0">' . $e(Text::_('COM_JSPROCKET_INFO_TITLE')) . '</span>'
            . ($version !== '' ? '<span class="badge text-bg-secondary">' . $e(Text::sprintf('COM_JSPROCKET_INFO_VERSION', $version)) . '</span>' : '')
            . '</div>'
            . '<p class="text-body-secondary mb-3">' . $e(Text::_('COM_JSPROCKET_INFO_DESC')) . '</p>'
            . '<div class="d-flex flex-wrap gap-2">' . $links . '</div>'
            . '</div></div>';
    }
}
