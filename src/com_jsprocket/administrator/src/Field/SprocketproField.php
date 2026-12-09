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
 * Display-only panel that tells the site owner about JSprocket Pro and whether it is installed.
 *
 * The free package ships no plugin of the group "jsprocket"; JSprocket Pro adds content sources as plugins of
 * exactly that group. So any plugin in the group means Pro (or another add-on) is present:
 *   – at least one enabled  → Pro is active
 *   – installed, none active → Pro is installed but its sources are switched off
 *   – none                   → Pro is not installed
 *
 * The panel offers the download/checkout page while Pro is not active and the sources documentation once it is.
 */
class SprocketproField extends FormField
{
    protected $type = 'Sprocketpro';

    /** Content sources documentation (Demo/Pro overview). */
    private const DOCS_URL = 'https://jsprocket.com/docs/sources/';

    /** Free/Pro pricing page with the Pro checkout. */
    private const BUY_URL = 'https://jsprocket.com/index.php/buy-pro';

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
            $state       = 'is-active';
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_ACTIVE';
            $statusClass = 'text-success';
        } elseif ($plugins !== []) {
            $state       = 'is-installed';
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_INSTALLED';
            $statusClass = 'text-warning';
        } else {
            $state       = 'is-missing';
            $statusKey   = 'COM_JSPROCKET_PRO_STATUS_MISSING';
            $statusClass = 'text-secondary';
        }

        $e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $actions = '';
        if ($state !== 'is-active') {
            $actions .= '<a class="btn btn-sm btn-primary" href="' . self::BUY_URL . '" target="_blank" rel="noopener">'
                . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_BUY')) . '</a>';
        }
        $actions .= '<a class="btn btn-sm btn-outline-secondary" href="' . self::DOCS_URL . '" target="_blank" rel="noopener">'
            . $e(Text::_('COM_JSPROCKET_PRO_BUTTON_DOCS')) . '</a>';

        return '<div class="jsprocket-pro ' . $state . '">'
            . '<span class="jsprocket-pro__badge" aria-hidden="true">Pro</span>'
            . '<div class="jsprocket-pro__body">'
            . '<p class="jsprocket-pro__title">' . $e(Text::_('COM_JSPROCKET_PRO_TITLE')) . '</p>'
            . '<p class="jsprocket-pro__desc">' . $e(Text::_('COM_JSPROCKET_PRO_DESC')) . '</p>'
            . '<p class="jsprocket-pro__status ' . $statusClass . '">' . $e(Text::_($statusKey)) . '</p>'
            . '<div class="jsprocket-pro__actions">' . $actions . '</div>'
            . '</div></div>';
    }
}
