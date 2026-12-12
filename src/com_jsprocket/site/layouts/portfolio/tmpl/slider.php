<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 *
 * Layout "portfolio", theme "slider": the entries as a slider, text below the picture (card) or on it.
 * Uses the markup of the layout "slider" (slider/tmpl/_slider.php) with the portfolio settings
 * for click, pop-up and filter.
 * Override: templates/<template>/html/layouts/com_jsprocket/portfolio/slider.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                     $displayData
 * @var \Joomla\Registry\Registry $params
 * @var string                    $layoutPath
 */
extract($displayData);

if ($items === []) {
    return;
}

$params = clone $params;
$text   = H::option($params->get('portfolio_slider_text'), ['below', 'always', 'hover'], 'below');
$filter = H::option($params->get('portfolio_filter'), ['none', 'category', 'tags'], 'none');

$params->set('slider_overlay_trigger', $text === 'hover' ? 'hover' : 'always');
$params->set('slider_click', H::option($params->get('portfolio_click'), ['modal', 'link'], 'modal'));
$params->set('slider_modal_style', H::option($params->get('portfolio_modal_style'), ['split', 'centered', 'full'], 'split'));
$params->set('slider_filter', $filter === 'none' ? 0 : 1);

$displayData['params'] = $params;
$displayData['theme']  = $text === 'below' ? 'classic' : 'overlay_light';

require dirname($layoutPath) . '/slider/tmpl/_slider.php';
