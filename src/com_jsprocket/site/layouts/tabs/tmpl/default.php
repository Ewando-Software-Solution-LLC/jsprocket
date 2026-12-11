<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 *
 * Layout "tabs", theme "default" (Bootstrap 5 Tabs/Pills).
 * Override: templates/<template>/html/layouts/com_jsprocket/tabs/default.php
 */

\defined('_JEXEC') or die;

use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var string                                             $id
 * @var object                                             $widget
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$position  = H::option($params->get('tabs_position'), ['top', 'left'], 'top');
$style     = H::option($params->get('tabs_style'), ['tabs', 'pills', 'underline'], 'tabs');
$imagePos  = H::option($params->get('tabs_image_position'), ['top', 'left', 'right'], 'right');
$fade      = (bool) $params->get('tabs_fade', 1);
$showTitle = (bool) $params->get('tabs_show_title', 1);
$autoplay  = count($items) > 1 && $params->get('tabs_autoplay', 0) ? max(1, (int) $params->get('tabs_interval', 6)) * 1000 : 0;

$tabTheme  = H::option($theme ?? '', ['default', 'cards', 'segmented', 'outline', 'accent'], 'default');
$plain     = !$params->get('tabs_card', 1);
$density   = H::option($params->get('tabs_density'), ['normal', 'compact', 'spacious'], 'normal');
$align     = H::option($params->get('tabs_align'), ['start', 'center', 'stretch'], 'start');
$appearance = ' jps-tabs-design-' . $tabTheme . ($plain ? ' jps-tabs-plain' : '')
    . ' jps-tabs-density-' . $density . ' jps-tabs-align-' . $align;

// Classic tabs look odd vertically – use pills on the left.
if ($position === 'left' && $style === 'tabs') {
    $style = 'pills';
}
[$heading, $headingClass] = H::heading($params, 'h3');
?>
<div class="jps-tabs jps-tabs-<?php echo $position; ?> jps-tabs-style-<?php echo $style; ?><?php echo $appearance; ?>"<?php echo $autoplay ? ' data-jps-autoplay="' . $autoplay . '"' : ''; ?>>
    <div class="nav nav-<?php echo $style; ?> jps-tabs-nav" role="tablist"<?php echo $position === 'left' ? ' aria-orientation="vertical"' : ''; ?>>
        <?php foreach ($items as $i => $item) : ?>
            <button class="nav-link<?php echo $i === 0 ? ' active' : ''; ?>" id="<?php echo $id; ?>-tab-<?php echo $i; ?>"
                    data-bs-toggle="<?php echo $style === 'pills' ? 'pill' : 'tab'; ?>" data-bs-target="#<?php echo $id; ?>-pane-<?php echo $i; ?>"
                    type="button" role="tab" aria-controls="<?php echo $id; ?>-pane-<?php echo $i; ?>"
                    aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"<?php echo $i === 0 ? '' : ' tabindex="-1"'; ?>>
                <?php echo H::icon($item); ?>
                <span class="jps-tab-label"><?php echo H::e($item->title); ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="tab-content jps-tabs-content">
        <?php foreach ($items as $i => $item) :
            $linkText = H::linkText($item);
            ?>
            <div class="tab-pane<?php echo $fade ? ' fade' : ''; ?><?php echo $i === 0 ? ' show active' : ''; ?>"
                 id="<?php echo $id; ?>-pane-<?php echo $i; ?>" role="tabpanel"
                 aria-labelledby="<?php echo $id; ?>-tab-<?php echo $i; ?>" tabindex="0">
                <div class="jps-panel<?php echo $item->image !== '' ? ' jps-has-image jps-image-' . $imagePos : ''; ?>">
                    <?php if ($item->image !== '') : ?>
                        <figure class="jps-image"><?php echo H::image($item, '', $i > 0); ?></figure>
                    <?php endif; ?>
                    <div class="jps-content">
                        <?php if ($showTitle) : ?>
                            <<?php echo $heading; ?> class="jps-panel-title<?php echo $headingClass; ?>"><?php echo H::e($item->title); ?></<?php echo $heading; ?>>
                        <?php endif; ?>
                        <?php if ($item->subtitle !== '') : ?>
                            <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                        <?php endif; ?>
                        <?php if ($item->text !== '') : ?>
                            <div class="jps-text"><?php echo $item->text; ?></div>
                        <?php endif; ?>
                        <?php if ($linkText !== '') : ?>
                            <p class="jps-readmore">
                                <a class="btn btn-primary" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
