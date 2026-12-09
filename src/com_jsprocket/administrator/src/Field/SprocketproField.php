<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;

/**
 * Display-only panel that explains JSprocket Pro, checks whether it is installed and links to the shop and docs.
 *
 * The free package ships no plugin of the group "jsprocket"; JSprocket Pro adds its content sources as plugins
 * of exactly that group. So any plugin in the group means Pro (or another add-on) is present:
 *   – at least one enabled   → Pro is active
 *   – installed, none active → Pro is installed but its sources are switched off
 *   – none                   → Pro is not installed
 *
 * The styles are inline, because the component options page (com_config) does not load the component CSS.
 */
class SprocketproField extends FormField
{
    protected $type = 'Sprocketpro';

    private const DOCS_URL    = 'https://jsprocket.com/docs/sources/';
    private const BUY_URL     = 'https://jsprocket.com/index.php/buy-pro';
    private const SUPPORT_URL = 'https://jsprocket.com/index.php/pro-support';

    protected function getInput(): string
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $query = $db->createQuery()
            ->select($db->quoteName(['element', 'enabled']))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
            ->where($db->quoteName('folder') . ' = ' . $db->quote('jsprocket'));

        $plugins = $db->setQuery($query)->loadObjectList();
        $enabled = array_filter($plugins, static fn ($plugin): bool => (int) $plugin->enabled === 1);

        if ($enabled !== []) {
            $state     = 'is-active';
            $statusKey = 'COM_JSPROCKET_PRO_STATUS_ACTIVE';
        } elseif ($plugins !== []) {
            $state     = 'is-installed';
            $statusKey = 'COM_JSPROCKET_PRO_STATUS_INSTALLED';
        } else {
            $state     = 'is-missing';
            $statusKey = 'COM_JSPROCKET_PRO_STATUS_MISSING';
        }

        $e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $features = '';
        foreach (['ARTICLES', 'CATEGORIES', 'CONTACTS', 'TAGS', 'FEEDS'] as $feature) {
            $features .= '<li>' . $e(Text::_('COM_JSPROCKET_PRO_FEATURE_' . $feature)) . '</li>';
        }

        $actions  = '<a class="jpspro__btn jpspro__btn--primary" href="' . self::BUY_URL . '" target="_blank" rel="noopener">'
            . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_BUY')) . '</a>';
        $actions .= '<a class="jpspro__btn" href="' . self::DOCS_URL . '" target="_blank" rel="noopener">'
            . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_DOCS')) . '</a>';
        $actions .= '<a class="jpspro__btn" href="' . self::SUPPORT_URL . '" target="_blank" rel="noopener">'
            . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_SUPPORT')) . '</a>';

        return '<style>'
            . '.jpspro{display:flex;gap:1rem;align-items:flex-start;max-width:52rem;padding:1.1rem 1.25rem;'
            . 'border:1px solid var(--bs-border-color,#dee2e6);border-radius:.6rem;'
            . 'background:color-mix(in srgb,var(--bs-primary,#0d6efd) 4%,var(--bs-body-bg,#fff))}'
            . '.jpspro__badge{flex:none;padding:.25rem .6rem;font-size:.72rem;font-weight:700;letter-spacing:.08em;'
            . 'text-transform:uppercase;color:#fff;border-radius:.35rem;background:var(--bs-primary,#0d6efd)}'
            . '.jpspro__body{min-width:0}'
            . '.jpspro__title{margin:0 0 .35rem;font-size:1.05rem;font-weight:600}'
            . '.jpspro__lead{margin:0 0 .6rem;color:var(--bs-body-color,#212529)}'
            . '.jpspro__features{margin:0 0 .7rem;padding:0;list-style:none;display:grid;gap:.3rem}'
            . '.jpspro__features li{display:flex;gap:.5rem;align-items:baseline;color:var(--bs-secondary-color,#6c757d)}'
            . '.jpspro__features li::before{content:"\\2713";flex:none;font-weight:700;color:var(--bs-success,#198754)}'
            . '.jpspro__status{margin:0 0 .7rem;font-weight:600}'
            . '.jpspro__status.is-active{color:var(--bs-success,#198754)}'
            . '.jpspro__status.is-installed{color:var(--bs-warning-text-emphasis,#664d03)}'
            . '.jpspro__status.is-missing{color:var(--bs-secondary-color,#6c757d)}'
            . '.jpspro__actions{display:flex;flex-wrap:wrap;gap:.5rem}'
            . '.jpspro__btn{display:inline-block;padding:.4rem .9rem;font-weight:500;text-decoration:none;'
            . 'border:1px solid var(--bs-border-color,#dee2e6);border-radius:.4rem;color:var(--bs-body-color,#212529)}'
            . '.jpspro__btn:hover{text-decoration:none;border-color:var(--bs-primary,#0d6efd)}'
            . '.jpspro__btn--primary{background:var(--bs-primary,#0d6efd);border-color:var(--bs-primary,#0d6efd);color:#fff}'
            . '.jpspro__btn--primary:hover{color:#fff;filter:brightness(1.07)}'
            . '.jpspro.is-active{border-color:color-mix(in srgb,var(--bs-success,#198754) 45%,var(--bs-border-color,#dee2e6))}'
            . '</style>'
            . '<div class="jpspro ' . $state . '">'
            . '<span class="jpspro__badge" aria-hidden="true">Pro</span>'
            . '<div class="jpspro__body">'
            . '<p class="jpspro__title">' . $e(Text::_('COM_JSPROCKET_PRO_TITLE')) . '</p>'
            . '<p class="jpspro__lead">' . $e(Text::_('COM_JSPROCKET_PRO_LEAD')) . '</p>'
            . '<ul class="jpspro__features">' . $features . '</ul>'
            . '<p class="jpspro__status ' . $state . '">' . $e(Text::_($statusKey)) . '</p>'
            . '<div class="jpspro__actions">' . $actions . '</div>'
            . '</div></div>';
    }
}
