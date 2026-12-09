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
 * Styles are inline, because the component options page (com_config) does not load the component CSS.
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
            $links .= '<a class="jpsinfo__link" href="' . $url . '" target="_blank" rel="noopener">'
                . $e(Text::_($key)) . '</a>';
        }

        return '<style>'
            . '.jpsinfo{max-width:52rem;padding:1.1rem 1.25rem;border:1px solid var(--bs-border-color,#dee2e6);'
            . 'border-radius:.6rem;background:color-mix(in srgb,var(--bs-primary,#0d6efd) 4%,var(--bs-body-bg,#fff))}'
            . '.jpsinfo__head{display:flex;flex-wrap:wrap;gap:.6rem;align-items:baseline;margin:0 0 .5rem}'
            . '.jpsinfo__title{margin:0;font-size:1.15rem;font-weight:600;color:var(--bs-body-color,#212529)}'
            . '.jpsinfo__version{padding:.15rem .55rem;font-size:.78rem;font-weight:600;'
            . 'color:var(--bs-primary-text-emphasis,#084298);background:color-mix(in srgb,var(--bs-primary,#0d6efd) 14%,transparent);'
            . 'border-radius:999px}'
            . '.jpsinfo__desc{margin:0 0 .8rem;color:var(--bs-secondary-color,#6c757d)}'
            . '.jpsinfo__links{display:flex;flex-wrap:wrap;gap:.5rem}'
            . '.jpsinfo__link{display:inline-block;padding:.4rem .9rem;font-weight:500;text-decoration:none;'
            . 'border:1px solid var(--bs-border-color,#dee2e6);border-radius:.4rem;color:var(--bs-body-color,#212529)}'
            . '.jpsinfo__link:hover{text-decoration:none;border-color:var(--bs-primary,#0d6efd);color:var(--bs-primary,#0d6efd)}'
            . '</style>'
            . '<div class="jpsinfo">'
            . '<div class="jpsinfo__head"><p class="jpsinfo__title">' . $e(Text::_('COM_JSPROCKET_INFO_TITLE')) . '</p>'
            . ($version !== '' ? '<span class="jpsinfo__version">' . $e(Text::sprintf('COM_JSPROCKET_INFO_VERSION', $version)) . '</span>' : '')
            . '</div>'
            . '<p class="jpsinfo__desc">' . $e(Text::_('COM_JSPROCKET_INFO_DESC')) . '</p>'
            . '<div class="jpsinfo__links">' . $links . '</div>'
            . '</div>';
    }
}
