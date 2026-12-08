<?php
/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */
\defined('_JEXEC') or die;
$quoteView = \JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper::option(
    $displayData['params']->get('quotes_view'), ['carousel', 'grid'], 'carousel'
);
require ($displayData['layoutPath'] ?? dirname(__DIR__)) . '/tmpl/' . $quoteView . '.php';
