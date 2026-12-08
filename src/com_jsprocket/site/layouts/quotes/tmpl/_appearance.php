<?php
/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */
\defined('_JEXEC') or die;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;
$quoteDesign = H::option($theme ?? '', ['cards', 'bubble', 'editorial', 'spotlight'], 'default');
$quoteAlign = H::option($params->get('quotes_align'), ['auto', 'start', 'center'], 'auto');
$quoteDensity = H::option($params->get('quotes_density'), ['normal', 'compact', 'spacious'], 'normal');
$avatarShape = H::option($params->get('quotes_avatar_shape'), ['circle', 'rounded', 'square'], 'circle');
$avatarSize = H::option($params->get('quotes_avatar_size'), ['normal', 'small', 'large'], 'normal');
$appearance = ' jps-quotes-design-' . $quoteDesign . ' jps-quotes-align-' . $quoteAlign
    . ' jps-quotes-density-' . $quoteDensity . ' jps-quotes-avatar-' . $avatarShape . ' jps-quotes-avatar-' . $avatarSize
    . ($params->get('quotes_mark', 1) ? '' : ' jps-quotes-no-mark');
