<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Form\FormHelper;
use Joomla\CMS\Router\Route;
use JoomlaPlates\Component\JSprocket\Site\Helper\LookHelper;

/** @var \JoomlaPlates\Component\JSprocket\Administrator\View\Widget\HtmlView $this */

$wa = $this->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('com_jsprocket');
$wa->useScript('keepalive')
    ->useScript('form.validate')
    ->useScript('com_jsprocket.admin-widgets')
    ->useScript('showon')
    ->useStyle('fontawesome');

Text::script('COM_JSPROCKET_SHORTCODE_COPIED');
Text::script('JCLOSE');

// Icon of an entry (admin-widgets.js)
foreach (['CHOOSE', 'CHANGE', 'CLEAR', 'SEARCH', 'POPULAR', 'SOLID', 'REGULAR', 'BRANDS', 'EMPTY'] as $key) {
    Text::script('COM_JSPROCKET_ICONS_' . $key);
}

$id        = (int) $this->item->id;
$provider  = (string) ($this->form->getValue('provider') ?: 'custom');
// Content source from the registry (component + plugins); null = not installed / plugin disabled
$source         = Factory::getApplication()->bootComponent('com_jsprocket')->getProviderRegistry()->get($provider);
$sourceFieldset = $source !== null ? ($this->form->getFieldsets('params')[$source->getFieldset()] ?? null) : null;
$hasLayout = $this->form->getFieldset('layout') !== [];
// New design choice (tab "Design")
$hasLook   = LookHelper::supports((string) $this->form->getValue('layout'));
$shortcode = '{jsprocket id="' . $id . '"}';
?>
<form action="<?php echo Route::_('index.php?option=com_jsprocket&layout=edit&id=' . $id); ?>"
      method="post" name="adminForm" id="widget-form"
      aria-label="<?php echo Text::_($id ? 'COM_JSPROCKET_WIDGET_EDIT' : 'COM_JSPROCKET_WIDGET_NEW', true); ?>"
      class="form-validate">

    <div class="row title-alias form-vertical mb-3">
        <div class="col-12 col-md-6">
            <?php echo $this->form->renderField('title'); ?>
        </div>
    </div>

    <div class="main-card">
        <?php echo HTMLHelper::_('uitab.startTabSet', 'jpsTab', ['active' => 'details', 'recall' => true, 'breakpoint' => 768]); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'details', Text::_('COM_JSPROCKET_TAB_DETAILS')); ?>
        <div class="row">
            <div class="col-lg-9">
                <?php foreach (['layout', 'theme', 'provider', 'id'] as $field) : ?>
                    <?php echo $this->form->renderField($field); ?>
                <?php endforeach; ?>

                <?php if ($id > 0) : ?>
                    <div class="control-group">
                        <div class="control-label">
                            <label for="jps-shortcode"><?php echo Text::_('COM_JSPROCKET_HEADING_SHORTCODE'); ?></label>
                        </div>
                        <div class="controls">
                            <div class="input-group">
                                <input type="text" id="jps-shortcode" class="form-control font-monospace" readonly value="<?php echo $this->escape($shortcode); ?>">
                                <button type="button" class="btn btn-outline-secondary jps-copy" data-shortcode="<?php echo $this->escape($shortcode); ?>">
                                    <span class="icon-copy" aria-hidden="true"></span>
                                    <?php echo Text::_('COM_JSPROCKET_COPY_SHORTCODE'); ?>
                                </button>
                            </div>
                            <div class="form-text"><?php echo Text::_('COM_JSPROCKET_SHORTCODE_HELP'); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-3">
                <?php echo LayoutHelper::render('joomla.edit.global', $this); ?>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'content', Text::_('COM_JSPROCKET_TAB_CONTENT')); ?>
        <?php if ($source === null) : ?>
            <div class="alert alert-warning">
                <span class="icon-warning" aria-hidden="true"></span>
                <?php echo Text::sprintf('COM_JSPROCKET_PROVIDER_MISSING_INFO', $this->escape($provider)); ?>
            </div>
        <?php elseif ($provider === 'custom') : ?>
            <?php echo $this->form->renderFieldset('items'); ?>
        <?php elseif ($sourceFieldset !== null) : ?>
            <fieldset class="options-form">
                <legend><?php echo $this->escape($source->getTitle()); ?></legend>
                <?php if (!empty($sourceFieldset->description)) : ?>
                    <p class="text-muted"><?php echo Text::_($sourceFieldset->description); ?></p>
                <?php endif; ?>
                <?php echo $this->form->renderFieldset($source->getFieldset()); ?>
            </fieldset>
        <?php else : ?>
            <p class="text-muted"><?php echo Text::sprintf('COM_JSPROCKET_PROVIDER_NO_OPTIONS', $this->escape($source->getTitle())); ?></p>
        <?php endif; ?>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'display', Text::_('COM_JSPROCKET_TAB_DISPLAY')); ?>
        <div class="row">
            <?php if ($hasLayout) : ?>
                <div class="col-lg-6">
                    <fieldset class="options-form">
                        <legend><?php echo Text::_('COM_JSPROCKET_FIELDSET_LAYOUT'); ?></legend>
                        <?php echo $this->form->renderFieldset('layout'); ?>
                    </fieldset>
                </div>
            <?php endif; ?>
            <div class="col-lg-6">
                <fieldset class="options-form">
                    <legend><?php echo Text::_('COM_JSPROCKET_FIELDSET_DISPLAY'); ?></legend>
                    <?php echo $this->form->renderFieldset('display'); ?>
                </fieldset>
                <fieldset class="options-form">
                    <legend><?php echo Text::_('COM_JSPROCKET_FIELDSET_EFFECTS'); ?></legend>
                    <div class="form-text mb-3"><?php echo Text::_('COM_JSPROCKET_FIELDSET_EFFECTS_DESC'); ?></div>
                    <?php echo $this->form->renderFieldset('effects'); ?>
                </fieldset>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php if ($hasLook) : ?>
            <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'design', Text::_('COM_JSPROCKET_TAB_DESIGN')); ?>
            <p class="lead fs-5"><?php echo Text::_('COM_JSPROCKET_LOOK_INTRO'); ?></p>
            <?php echo $this->form->getInput('look', 'params'); ?>
            <div class="row mt-4">
                <?php foreach (['look_shape', 'look_hover'] as $group) : ?>
                    <?php if ($this->form->getFieldset($group) === []) { continue; } ?>
                    <?php // The month calendar has no cards the mouse could have an effect on ?>
                    <div class="col-lg-6"<?php echo $group === 'look_hover' && $this->form->getValue('layout') === 'events' ? " data-showon='" . json_encode(FormHelper::parseShowOnConditions('theme!:calendar', 'jform')) . "'" : ''; ?>>
                        <fieldset class="options-form">
                            <legend><?php echo Text::_('COM_JSPROCKET_GROUP_' . strtoupper($group)); ?></legend>
                            <div class="form-grid"><?php echo $this->form->renderFieldset($group); ?></div>
                        </fieldset>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4" data-showon='<?php echo json_encode(FormHelper::parseShowOnConditions('look:custom', 'jform', 'params')); ?>'>
                <div class="alert alert-info"><?php echo Text::_('COM_JSPROCKET_LOOK_CUSTOM_HELP'); ?></div>
                <div class="row">
                    <?php foreach (['look_card', 'look_button', 'look_motion', 'look_css'] as $group) : ?>
                        <?php if ($this->form->getFieldset($group) === []) { continue; } ?>
                        <div class="col-lg-6">
                            <fieldset class="options-form">
                                <legend><?php echo Text::_('COM_JSPROCKET_GROUP_' . strtoupper($group)); ?></legend>
                                <div class="form-grid"><?php echo $this->form->renderFieldset($group); ?></div>
                            </fieldset>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php echo HTMLHelper::_('uitab.endTab'); ?>
        <?php endif; ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'module', Text::_('COM_JSPROCKET_TAB_MODULE')); ?>
        <?php if (!$this->moduleInstalled) : ?>
            <div class="alert alert-warning"><?php echo Text::_('COM_JSPROCKET_MODULE_NOT_INSTALLED_INFO'); ?></div>
        <?php else : ?>
            <p class="text-muted"><?php echo Text::_('COM_JSPROCKET_MODULE_HELP'); ?></p>
            <?php echo $this->form->renderFieldset('module'); ?>
            <?php if (!empty($this->item->module_id)) : ?>
                <p>
                    <a href="<?php echo Route::_('index.php?option=com_modules&task=module.edit&id=' . (int) $this->item->module_id); ?>">
                        <span class="icon-cube" aria-hidden="true"></span>
                        <?php echo Text::sprintf('COM_JSPROCKET_MODULE_OPEN', (int) $this->item->module_id); ?>
                    </a>
                </p>
            <?php endif; ?>
        <?php endif; ?>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jpsTab', 'pro', Text::_('COM_JSPROCKET_TAB_PRO')); ?>
        <?php echo $this->form->renderField('pro'); ?>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.endTabSet'); ?>
    </div>

    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
