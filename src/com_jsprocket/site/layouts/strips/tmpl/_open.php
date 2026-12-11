<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 *
 * Strips: wrapper + scroll viewport (shared by all strips themes).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

$stripDesign = H::option($theme ?? '', ['default', 'cards', 'inset', 'accent', 'outline', 'gradient'], 'cards');
$stripDensity = H::option($params->get('strips_density'), ['normal', 'compact', 'spacious'], 'normal');
$stripAlign = H::option($params->get('strips_align'), ['start', 'center'], 'start');
$stripHover = H::option($params->get('strips_hover'), ['auto', 'none', 'zoom'], 'auto');
$appearance = ' jps-strips-design-' . $stripDesign . ' jps-strips-density-' . $stripDensity
    . ' jps-strips-align-' . $stripAlign . ' jps-strips-hover-' . $stripHover;
$perView  = max(1, min(6, (int) $params->get('strips_per_view', 3)));
$ratio    = H::option($params->get('strips_ratio'), ['1/1', '4/3', '3/2', '16/9', '3/4', '2/3'], '4/3');
$autoplay = $params->get('strips_autoplay', 0) && count($items) > $perView ? max(1, (int) $params->get('strips_interval', 6)) * 1000 : 0;
$showText = (bool) $params->get('strips_show_text', 1);
?>
<div class="jps-strips<?php echo $appearance; ?>" data-jps-strips
     data-autoplay="<?php echo $autoplay; ?>"
     data-label-page="<?php echo H::e(Text::_('COM_JSPROCKET_GOTO_PAGE')); ?>"
     style="--jps-per-view: <?php echo $perView; ?>; --jps-ratio: <?php echo $ratio; ?>">
    <div class="jps-strips-viewport" id="<?php echo $id; ?>-viewport" tabindex="0" role="region"
         aria-roledescription="carousel" aria-label="<?php echo H::e($widget->title); ?>">
        <ul class="jps-strips-track">
