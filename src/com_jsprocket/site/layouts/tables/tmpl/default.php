<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 *
 * Layout "tables", theme "default": pricing cards.
 * Entry fields: price, price_suffix, features (one per line, "-" at the start = not included), badge, highlight.
 * Override: templates/<template>/html/layouts/com_jsprocket/tables/default.php
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Helper\ItemHelper as H;

/**
 * @var array                                              $displayData
 * @var \JoomlaPlates\Component\JSprocket\Site\Dto\Item[] $items
 * @var \Joomla\Registry\Registry                          $params
 */
extract($displayData);

if ($items === []) {
    return;
}

$mode      = H::option($params->get('tables_mode'), ['grid', 'slider'], 'grid');
$columns   = max($mode === 'slider' ? 1 : 2, min(5, (int) $params->get('tables_columns', 3)));
$align     = H::option($params->get('tables_align'), ['center', 'start'], 'center');
$showImage = (bool) $params->get('tables_show_image', 0);
// A highlighted plan: frame and larger card; the buttons of the other plans step back
$hasHighlight = array_filter($items, static fn ($item): bool => (bool) $item->get('highlight', 0)) !== [];
$density = H::option($params->get('tables_density'), ['normal', 'compact', 'spacious'], 'normal');
$priceSize = H::option($params->get('tables_price_size'), ['normal', 'small', 'large'], 'normal');
$icons = H::option($params->get('tables_icons'), ['circles', 'plain', 'none'], 'circles');
$hover = H::option($params->get('tables_hover'), ['lift', 'none'], 'lift');
$appearance = ($hasHighlight ? ' jps-tables-has-highlight' : '')
    . ' jps-tables-density-' . $density . ' jps-tables-price-' . $priceSize . ' jps-tables-icons-' . $icons
    . ' jps-tables-hover-' . $hover;

$isSlider = $mode === 'slider';
$sets     = (int) $params->get('tables_slider_sets', 1) ? 1 : 0;
$loop     = (int) $params->get('tables_slider_loop', 0) ? 1 : 0;
$arrows   = (bool) $params->get('tables_slider_arrows', 1);
$dots     = (bool) $params->get('tables_slider_dots', 1);
$autoplay = (bool) $params->get('tables_slider_autoplay', 0);
$interval = max(1, (int) $params->get('tables_slider_interval', 6)) * 1000;
$viewportId = $displayData['id'] . '-viewport';
[$heading, $headingClass] = H::heading($params, 'h3');
?>
<?php if ($isSlider) : ?>
<div class="jps-tables-slider<?php echo $appearance; ?>"
     data-jps-tables-slider
     data-sets="<?php echo $sets; ?>"
     data-loop="<?php echo $loop; ?>"
     <?php echo $autoplay ? 'data-autoplay="' . $interval . '"' : ''; ?>
     data-label-page="<?php echo H::e(Text::_('COM_JSPROCKET_GOTO_PAGE')); ?>"
     style="--jps-per-view: <?php echo $columns; ?>;">
    <div class="jps-tables-viewport" id="<?php echo $viewportId; ?>" tabindex="0" role="region" aria-roledescription="carousel">
<?php endif; ?>
<div class="jps-tables<?php echo $isSlider ? ' jps-tables-track' : ''; ?> jps-cols-<?php echo $columns; ?> jps-align-<?php echo $align; ?><?php echo $appearance; ?>">
    <?php foreach ($items as $i => $item) :
        $highlight = (bool) $item->get('highlight', 0);
        $badge     = trim((string) $item->get('badge', ''));
        $price     = trim((string) $item->get('price', ''));
        $suffix    = trim((string) $item->get('price_suffix', ''));
        $features  = array_filter(array_map('trim', preg_split('/\R/', (string) $item->get('features', '')) ?: []), 'strlen');
        $linkText  = H::linkText($item);
        $titleId   = $displayData['id'] . '-plan-' . $i;
        ?>
        <section class="jps-plan jps-item<?php echo $highlight ? ' is-highlight' : ''; ?>" aria-labelledby="<?php echo $titleId; ?>" style="--jps-index: <?php echo $i; ?>">
            <?php if ($badge !== '') : ?>
                <span class="jps-plan-badge"><?php echo H::e($badge); ?></span>
            <?php endif; ?>

            <?php if ($showImage && $item->image !== '') : ?>
                <div class="jps-plan-image"><?php echo H::image($item); ?></div>
            <?php endif; ?>

            <header class="jps-plan-header">
                <<?php echo $heading; ?> class="jps-plan-title<?php echo $headingClass; ?>" id="<?php echo $titleId; ?>"><?php echo H::e($item->title); ?></<?php echo $heading; ?>>
                <?php if ($item->subtitle !== '') : ?>
                    <p class="jps-subtitle"><?php echo H::e($item->subtitle); ?></p>
                <?php endif; ?>
            </header>

            <?php if ($price !== '') : ?>
                <p class="jps-plan-price">
                    <span class="jps-plan-amount"><?php echo H::e($price); ?></span>
                    <?php if ($suffix !== '') : ?>
                        <span class="jps-plan-suffix"><?php echo H::e($suffix); ?></span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ($item->text !== '') : ?>
                <div class="jps-plan-text"><?php echo $item->text; ?></div>
            <?php endif; ?>

            <?php if ($features !== []) : ?>
                <ul class="jps-plan-features">
                    <?php foreach ($features as $feature) :
                        $excluded = str_starts_with($feature, '-');
                        $feature  = ltrim($feature, '-+ ');
                        ?>
                        <li class="<?php echo $excluded ? 'is-excluded' : 'is-included'; ?>">
                            <span class="visually-hidden"><?php echo Text::_($excluded ? 'COM_JSPROCKET_NOT_INCLUDED' : 'COM_JSPROCKET_INCLUDED'); ?>:</span>
                            <?php echo H::e($feature); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($linkText !== '') : ?>
                <p class="jps-plan-action">
                    <a class="btn <?php echo $highlight ? 'btn-primary' : 'btn-outline-primary'; ?> w-100" <?php echo H::linkAttributes($item); ?>><?php echo H::e($linkText); ?></a>
                </p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
<?php if ($isSlider) : ?>
    </div>
    <?php if ($arrows || $dots || $autoplay) : ?>
        <div class="jps-tables-nav">
            <?php if ($arrows) : ?>
                <button type="button" class="btn btn-outline-secondary btn-sm jps-tables-prev" data-prev aria-controls="<?php echo $viewportId; ?>">
                    <span aria-hidden="true">‹</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_PREVIOUS'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($dots) : ?>
                <div class="jps-tables-dots" data-dots></div>
            <?php endif; ?>
            <?php if ($arrows) : ?>
                <button type="button" class="btn btn-outline-secondary btn-sm jps-tables-next" data-next aria-controls="<?php echo $viewportId; ?>">
                    <span aria-hidden="true">›</span><span class="visually-hidden"><?php echo Text::_('COM_JSPROCKET_NEXT'); ?></span>
                </button>
            <?php endif; ?>
            <?php if ($autoplay) : ?>
                <button type="button" class="jps-play-toggle jps-play-inline" data-jps-toggle aria-pressed="false"
                        data-label-pause="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>"
                        data-label-play="<?php echo H::e(Text::_('COM_JSPROCKET_PLAY_AUTOPLAY')); ?>"
                        aria-label="<?php echo H::e(Text::_('COM_JSPROCKET_PAUSE_AUTOPLAY')); ?>">
                    <span class="jps-icon-pause" aria-hidden="true"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
