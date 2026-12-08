<?php
/**
 * @package JSprocket
 * @copyright (C) 2026 Ewando LLC
 * @license GNU General Public License version 2 or later
 */
\defined('_JEXEC') or die;
extract($displayData);
$view = \JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper::option(
    $params->get('events_view'), ['list', 'cards', 'calendar'], 'list'
);
require $layoutPath . '/tmpl/_events.php';
