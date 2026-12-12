<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 *
 * Slider: shared markup for all slider themes.
 */

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;
extract($displayData);
if(!$items)return;
$params=clone $params;
$params->set('portfolio_click',$params->get('slider_click','link')==='modal'?'modal':'link');
$params->set('portfolio_modal_style',$params->get('slider_modal_style','split'));
require dirname($layoutPath).'/portfolio/tmpl/_common.php';
// Filter: by default the tags of the entries; the portfolio theme "slider" can filter by category or tags (see _common.php)
$byPortfolio=$filters!==[];
$tags=[];if($byPortfolio)$tags=$filters;else foreach($items as$item)foreach($item->tags as$tag)$tags[$tag['key']]=$tag['title'];
$columns=max(1,min(4,(int)$params->get('slider_columns',3)));
$ratio=H::option($params->get('slider_ratio'),['4/3','3/2','16/9','1/1'],'4/3');
$overlay = $theme === 'overlay_light';
$trigger = H::option($params->get('slider_overlay_trigger'), ['always','appear','hover'], 'always');
$effect = H::option($params->get('slider_overlay_effect'), ['fade','up','down','left','right'], 'up');
$hover = H::option($params->get('slider_image_hover'), ['none','zoom','dim','zoom_dim'], 'none');
$position = H::option($params->get('slider_overlay_position'), ['bottom','center','cover'], 'bottom');
$align = H::option($params->get('slider_overlay_align'), ['left','center'], 'left');
$opacity = max(0,min(100,(int)$params->get('slider_overlay_opacity',100))) / 100;
$zoom = max(100,min(140,(int)$params->get('slider_zoom',108))) / 100;
$brightness = max(30,min(100,(int)$params->get('slider_brightness',70))) / 100;
$duration = max(150,min(1500,(int)$params->get('slider_overlay_duration',450)));
$delay = max(0,min(1000,(int)$params->get('slider_overlay_delay',100)));
[$heading] = H::heading($params, 'h3');
?>
<div class="jps-slider jps-slider-<?php echo H::e($theme); ?><?php echo $overlay?' jps-slider-is-overlay':''; ?><?php echo $params->get('slider_center',0)?' jps-slider-centered':''; ?>" data-jps-slider
 data-image-hover="<?php echo $hover; ?>" data-card-lift="<?php echo (int)(bool)$params->get('slider_lift',0); ?>"
 data-overlay-trigger="<?php echo $trigger; ?>" data-overlay-effect="<?php echo $effect; ?>"
 data-overlay-position="<?php echo $position; ?>" data-overlay-align="<?php echo $align; ?>"
 data-filter-animation="<?php echo (int)(bool)$params->get('slider_filter_animation',1); ?>" data-filter-speed="<?php echo H::option($params->get('slider_filter_speed'), ['fast','normal','slow'], 'normal'); ?>"
 data-columns="<?php echo $columns; ?>" data-sets="<?php echo (int)$params->get('slider_sets',0); ?>" data-loop="<?php echo (int)$params->get('slider_loop',0); ?>"
 data-autoplay="<?php echo $params->get('slider_autoplay',0)?max(1, (int) $params->get('slider_interval', 6))*1000:0; ?>"
 <?php echo $modal?'data-jps-modal data-modal-style="'.H::e($modalStyle).'"':''; ?>
 style="--slider-columns:<?php echo $columns; ?>;--slider-ratio:<?php echo $ratio; ?>;--slider-zoom:<?php echo $zoom; ?>;--slider-brightness:<?php echo $brightness; ?>;--slider-panel-opacity:<?php echo $opacity; ?>;--slider-motion:<?php echo $duration; ?>ms;--slider-panel-delay:<?php echo $delay; ?>ms">
 <?php if($params->get('slider_filter',1)&&count($tags)>1): ?>
 <div class="jps-slider-filters" role="group" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_MOSAIC_FILTER_LABEL')); ?>">
  <button type="button" class="jps-filter" data-slider-filter="*" aria-pressed="true"><?php echo Text::_('COM_JSPROCKET_FILTER_ALL'); ?></button>
  <?php foreach($tags as$key=>$label): ?><button type="button" class="jps-filter" data-slider-filter="<?php echo H::e($key); ?>" aria-pressed="false"><?php echo H::e($label); ?></button><?php endforeach; ?>
 </div><?php endif; ?>
 <div class="jps-slider-track" id="<?php echo $id; ?>-track" tabindex="0" role="region" aria-roledescription="carousel" aria-label="<?php echo H::e($widget->title); ?>">
 <?php foreach($items as$i=>$item):$hasLink=trim($item->link)!==''&&!in_array(trim($item->link),['#','/#'],true);$click=$params->get('slider_click','link')!=='none'&&($modal||$hasLink);$main=$entryLink($item,$i);$alias=$modal?'href="#'.H::e($id).'-entry-'.$i.'" data-jps-modal-alias':$main; ?>
 <article class="jps-slider-card" <?php echo $overlay&&$trigger==='hover'?'tabindex="0" aria-label="'.H::e($item->title).'"':''; ?> data-slider-item data-jps-modal-entry data-tags="<?php echo H::e($byPortfolio?implode(' ',array_keys($filterKeys($item))):$item->tagKeys()); ?>">
  <?php if($item->image!==''): ?><div class="jps-slider-media"><?php if($click): ?><a <?php echo $alias; ?> tabindex="-1" aria-hidden="true"><?php echo H::image($item); ?></a><?php else:echo H::image($item);endif; ?></div><?php endif; ?>
  <div class="jps-slider-body">
   <?php if($params->get('slider_meta',1)&&$item->subtitle!==''): ?><p class="jps-slider-meta"><?php echo H::e($item->subtitle); ?></p><?php endif; ?>
   <<?php echo $heading; ?> class="jps-slider-title"><?php if($click): ?><a <?php echo $main; ?>><?php echo H::e($item->title); ?></a><?php else:echo H::e($item->title);endif; ?></<?php echo $heading; ?>>
   <?php if($params->get('slider_text',1)&&$item->text!==''): ?><div class="jps-slider-text"><?php echo $item->text; ?></div><?php endif; ?>
   <?php if($params->get('show_link',1)&&$click): ?><a class="jps-slider-more" <?php echo $alias; ?>><?php echo H::e(H::linkText($item)?:Text::_('COM_JSPROCKET_READ_MORE')); ?></a><?php endif; ?>
  </div>
  <?php if($click)echo $entryTemplate($item); ?>
 </article><?php endforeach; ?>
 </div>
 <div class="jps-slider-nav">
  <?php if($params->get('slider_arrows',1)): ?><button type="button" data-slider-prev aria-controls="<?php echo $id; ?>-track" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PREVIOUS')); ?>">‹</button><?php endif; ?>
  <?php if($params->get('slider_dots',1)): ?><div class="jps-slider-dots" data-slider-dots aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_INDICATORS_LABEL')); ?>"></div><?php endif; ?>
  <?php if($params->get('slider_arrows',1)): ?><button type="button" data-slider-next aria-controls="<?php echo $id; ?>-track" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_NEXT')); ?>">›</button><?php endif; ?>
  <?php if($params->get('slider_autoplay',0)): ?><button type="button" data-slider-play aria-pressed="false" data-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE')); ?>" data-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY')); ?>" aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE')); ?>">Ⅱ</button><?php endif; ?>
 </div>
 <p class="visually-hidden" data-slider-status aria-live="polite"></p>
</div>
