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
 * Uses the Joomla admin's own Bootstrap classes, so it follows the light/dark theme automatically.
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
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_ACTIVE';
            $statusClass = 'alert-success';
        } elseif ($plugins !== []) {
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_INSTALLED';
            $statusClass = 'alert-warning';
        } else {
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_MISSING';
            $statusClass = 'alert-secondary';
        }

        $e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $features = '';
        foreach (['ARTICLES', 'CATEGORIES', 'CONTACTS', 'TAGS', 'FEEDS'] as $feature) {
            $features .= '<li class="d-flex gap-2"><span class="text-success fw-bold" aria-hidden="true">&#10003;</span>'
                . '<span>' . $e(Text::_('COM_JSPROCKET_PRO_FEATURE_' . $feature)) . '</span></li>';
        }

        return '<div class="card">'
            . '<div class="card-body">'
            . '<div class="d-flex align-items-center gap-2 mb-2">'
            . '<span class="badge text-bg-primary">Pro</span>'
            . '<span class="h5 mb-0">' . $e(Text::_('COM_JSPROCKET_PRO_TITLE')) . '</span>'
            . '</div>'
            . '<p class="text-body-secondary mb-2">' . $e(Text::_('COM_JSPROCKET_PRO_LEAD')) . '</p>'
            . '<ul class="list-unstyled d-grid gap-1 mb-3">' . $features . '</ul>'
            . '<div class="alert ' . $statusClass . ' py-2 mb-3">' . $e(Text::_($statusKey)) . '</div>'
            . '<div class="d-flex flex-wrap gap-2">'
            . '<a class="btn btn-sm btn-primary" href="' . self::BUY_URL . '" target="_blank" rel="noopener">'
            . '<span class="icon-cart" aria-hidden="true"></span> ' . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_BUY')) . '</a>'
            . '<a class="btn btn-sm btn-outline-secondary" href="' . self::DOCS_URL . '" target="_blank" rel="noopener">'
            . '<span class="icon-help" aria-hidden="true"></span> ' . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_DOCS')) . '</a>'
            . '<a class="btn btn-sm btn-outline-secondary" href="' . self::SUPPORT_URL . '" target="_blank" rel="noopener">'
            . '<span class="icon-support" aria-hidden="true"></span> ' . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_SUPPORT')) . '</a>'
            . '</div>'
            . '</div></div>';
    }
}
