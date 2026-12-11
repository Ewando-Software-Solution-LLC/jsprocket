<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;
use Joomla\String\StringHelper;
use JoomlaPlates\Component\JSprocket\Administrator\Extension\JSprocketComponent;
use JoomlaPlates\Component\JSprocket\Administrator\Service\ModuleSync;
use JoomlaPlates\Component\JSprocket\Site\Helper\LookHelper;
use JoomlaPlates\Component\JSprocket\Site\Layout\LayoutDefinition;

/**
 * Widget edit model. Saves the widget, its own entries (subform) and the linked module.
 */
class WidgetModel extends AdminModel
{
    /**
     * Joomla would derive "com_jsprocket" from the namespace – set the real name.
     *
     * @var string
     */
    protected $option = 'com_jsprocket';

    public $typeAlias = 'com_jsprocket.widget';

    /** Columns of #__jsprocket_items that the subform writes directly. Everything else goes to `extra`. */
    private const ITEM_COLUMNS = [
        'title', 'subtitle', 'image', 'image_alt', 'text', 'link_url', 'link_text', 'link_target',
        'tags', 'tag_ids', 'date_start', 'date_end', 'state', 'publish_up', 'publish_down',
    ];

    private ?ModuleSync $moduleSync = null;

    /** Layout of the submitted data – Joomla builds the validation form without data. */
    private string $formLayout = '';

    public function getForm($data = [], $loadData = true): Form|false
    {
        $this->formLayout = (string) (\is_array($data) ? ($data['layout'] ?? '') : ($data->layout ?? ''));

        // Rebuild when a layout is given, so validation uses the fields of exactly that layout.
        $form = $this->loadForm(
            'com_jsprocket.widget',
            'widget',
            ['control' => 'jform', 'load_data' => $loadData],
            $this->formLayout !== ''
        );

        if (!$form) {
            return false;
        }

        // Without the permission "Edit State" nothing can be published, also not by a forged request
        if (!$this->canPublish()) {
            foreach (['state', 'module_published'] as $name) {
                $form->setFieldAttribute($name, 'disabled', 'true');
                $form->setFieldAttribute($name, 'required', 'false');
                $form->setFieldAttribute($name, 'filter', 'unset');
            }
        }

        return $form;
    }

    /**
     * Adds the options and entry fields of the selected layout to the form.
     */
    protected function preprocessForm(Form $form, $data, $group = 'content'): void
    {
        $name   = (string) (\is_array($data) ? ($data['layout'] ?? '') : ($data->layout ?? ''));
        $name   = $name !== '' ? $name : $this->formLayout;
        $layout = $this->getLayout($name);

        if ($layout !== null) {
            if ($form->getValue('layout') === null || $name === '') {
                $form->setFieldAttribute('layout', 'default', $layout->name);
            }

            // Content sources this layout accepts (component + plugins)
            $form->setFieldAttribute('provider', 'widget_layout', $layout->name);

            $paramsXml = $layout->getParamsXml();

            if ($paramsXml !== null) {
                $form->load($paramsXml, false);
            }
        }

        // The design "custom" has its own animation option
        if ($layout !== null && LookHelper::supports($layout->name)) {
            $form->setFieldAttribute('reveal', 'showon', 'look!:custom', 'params');

            // One hover option for all layouts (tab Design)
            if (isset(LookHelper::LAYOUT_HOVER[$layout->name])) {
                $form->removeField(LookHelper::LAYOUT_HOVER[$layout->name], 'params');
            }

            foreach (LookHelper::hiddenOptions($layout->name) as $option) {
                $form->removeField($option, 'params');
            }
        }

        // Portfolio: only the stripes have headings, the titles on the pictures are part of the link
        if ($layout?->name === 'portfolio') {
            $form->setFieldAttribute('heading_tag', 'showon', '.theme:stripes', 'params');
        }

        // General options without any effect in this layout (save() keeps their stored values)
        foreach ($layout?->getUnused('params') ?? [] as $option) {
            $form->removeField($option, 'params');
        }

        $this->injectItemForm($form, $layout);
        $this->loadProviderForms($form);

        parent::preprocessForm($form, $data, $group);
    }

    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_jsprocket.edit.widget.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        } elseif (\is_array($data) && !empty($data['id'])) {
            $data = $this->mergeStoredValues($data);
        }

        // A content source the layout does not offer (e.g. image folder after switching away from the
        // gallery) falls back to own entries. A source that is not installed (plugin disabled) is kept.
        $layout     = \is_array($data) ? ($data['layout'] ?? '') : ($data->layout ?? '');
        $provider   = (string) (\is_array($data) ? ($data['provider'] ?? '') : ($data->provider ?? ''));
        $registry   = $this->getComponent()->getProviderRegistry();
        $definition = $registry->get($provider);
        $accepted   = $registry->forLayout($this->getLayout((string) $layout));

        if ($provider !== '' && $definition !== null && !isset($accepted[$provider])) {
            if (\is_array($data)) {
                $data['provider'] = 'custom';
            } else {
                $data->provider = 'custom';
            }
        }

        // Show the design the widget really has (widgets saved before the new design choice)
        if (LookHelper::supports((string) $layout)) {
            $params = (array) (\is_array($data) ? ($data['params'] ?? []) : ($data->params ?? []));
            $params['look'] = LookHelper::saved(new Registry($params));
            $params['look_card_hover'] = LookHelper::savedHover(new Registry($params), (string) $layout);

            if (\is_array($data)) {
                $data['params'] = $params;
            } else {
                $data->params = $params;
            }
        }

        $this->preprocessData('com_jsprocket.widget', $data);

        return $data;
    }

    /**
     * Adds the options of every content source (fieldset provider_<name>). All of them, not only the selected
     * one, so switching the source back and forth keeps the settings of each source.
     */
    private function loadProviderForms(Form $form): void
    {
        foreach ($this->getComponent()->getProviderRegistry()->all() as $definition) {
            if ($definition->form !== '' && is_file($definition->form)) {
                $form->loadFile($definition->form, false);
            }
        }
    }

    public function getItem($pk = null): object|false
    {
        $item = parent::getItem($pk);

        if ($item === false) {
            return false;
        }

        $id = (int) ($item->id ?? 0);

        $item->items = $id > 0 ? $this->loadItems($id) : [];

        foreach ($this->getModuleSync()->load((int) ($item->module_id ?? 0)) as $key => $value) {
            $item->$key = $value;
        }

        if ($id === 0) {
            $item->module_position = (string) ComponentHelper::getParams('com_jsprocket')->get('default_module_position', '');
            // Layout chosen on the "New widget" page (WidgetController::add), otherwise the default
            $chosen       = (string) Factory::getApplication()->getUserState('com_jsprocket.add.layout', '');
            $item->layout = $item->layout ?: ($this->getLayout($chosen)?->name ?? '');
        }

        return $item;
    }

    public function save($data): bool
    {
        $app      = Factory::getApplication();
        $db       = $this->getDatabase();
        $isNew    = empty($data['id']);
        $items    = \is_array($data['items'] ?? null) ? $data['items'] : [];
        $module   = [];

        foreach ($data as $key => $value) {
            if (str_starts_with((string) $key, 'module_')) {
                $module[$key] = $value;
                unset($data[$key]);
            }
        }

        unset($data['items']);

        if ($app->getInput()->getCmd('task') === 'save2copy') {
            $data['title'] = StringHelper::increment((string) $data['title']);
            $data['state'] = 0;
        }

        if (!$this->canPublish()) {
            unset($data['state']);
            $module['module_published'] = 0;

            if (!$isNew && ($stored = $this->getItem((int) $data['id']))) {
                $module['module_published'] = (int) ($stored->module_published ?? 0);
            }

            if ($isNew || $app->getInput()->getCmd('task') === 'save2copy') {
                $data['state'] = 0;
            }
        }

        if ($isNew) {
            $data['module_id'] = 0;
        } else {
            // The form only contains the options of the current layout. Keep the stored options of other
            // layouts, so switching the layout back and forth does not lose settings.
            $data['params'] = array_merge($this->loadStoredParams((int) $data['id']), (array) ($data['params'] ?? []));
        }

        $db->transactionStart();

        try {
            if (!parent::save($data)) {
                $db->transactionRollback();

                return false;
            }

            $id = (int) $this->getState($this->getName() . '.id');

            $this->saveItems($id, $items, $isNew, (string) ($data['layout'] ?? ''));
            $this->syncModule($id, $module);

            $db->transactionCommit();
        } catch (\Throwable $e) {
            $db->transactionRollback();
            $this->setError($e->getMessage());

            return false;
        }

        return true;
    }

    public function publish(&$pks, $value = 1): bool
    {
        $pks = (array) $pks;

        if (!parent::publish($pks, $value)) {
            return false;
        }

        foreach ($this->getModuleMap($pks) as $moduleId => $moduleState) {
            if ((int) $value === -2) {
                $this->getModuleSync()->setState($moduleId, -2);
            } elseif ($moduleState === -2) {
                // Restored from trash → module comes back with the widget's new state.
                $this->getModuleSync()->setState($moduleId, (int) $value);
            }
        }

        return true;
    }

    public function delete(&$pks): bool
    {
        $pks     = array_map('intval', (array) $pks);
        $modules = $this->getModuleMap($pks);

        if (!parent::delete($pks)) {
            return false;
        }

        // parent::delete() removes ids it could not delete from $pks.
        $deleted = array_map('intval', $pks);

        if ($deleted === []) {
            return true;
        }

        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->delete($db->quoteName('#__jsprocket_items'))
            ->whereIn($db->quoteName('widget_id'), $deleted);

        $db->setQuery($query)->execute();

        foreach ($modules as $moduleId => $state) {
            $this->getModuleSync()->delete($moduleId);
        }

        return true;
    }

    /**
     * Layout of the widget, or the default layout when the name is unknown.
     */
    public function getLayout(string $name): ?LayoutDefinition
    {
        $registry = $this->getComponent()->getLayoutRegistry();

        return $registry->get($name) ?? $registry->getDefault();
    }

    private function canPublish(): bool
    {
        return $this->getCurrentUser()->authorise('core.edit.state', 'com_jsprocket');
    }

    public function isModuleInstalled(): bool
    {
        return $this->getModuleSync()->isModuleInstalled();
    }

    /**
     * Builds the subform for own entries: forms/item.xml + the entry fields of the layout.
     */
    private function injectItemForm(Form $form, ?LayoutDefinition $layout): void
    {
        $fieldNodes = $form->getXml()->xpath('//field[@name="items"]');

        if (empty($fieldNodes)) {
            return;
        }

        $itemXml = simplexml_load_file(JPATH_ADMINISTRATOR . '/components/com_jsprocket/forms/item.xml');

        if ($itemXml === false) {
            return;
        }

        $this->hideUnusedFields($itemXml, $layout?->getUnused('item') ?? []);

        foreach ($layout?->getItemLabels() ?? [] as $name => $label) {
            foreach ($itemXml->xpath('.//field[@name="' . $name . '"]') ?: [] as $field) {
                $field['label']       = $label;
                $field['description'] = preg_replace('/_LABEL$/', '_DESC', $label);
            }
        }

        $extraFields = $layout?->getItemFields() ?? [];

        if ($extraFields !== []) {
            $fieldset = $itemXml->addChild('fieldset');
            $fieldset->addAttribute('name', 'extra');

            $fieldsetDom = dom_import_simplexml($fieldset);

            foreach ($extraFields as $field) {
                $fieldsetDom->appendChild($fieldsetDom->ownerDocument->importNode(dom_import_simplexml($field), true));
            }
        }

        $fieldDom = dom_import_simplexml($fieldNodes[0]);

        // Replace an inline <form> that may already exist (e.g. after a reload).
        foreach (iterator_to_array($fieldDom->childNodes) as $child) {
            if ($child->nodeName === 'form') {
                $fieldDom->removeChild($child);
            }
        }

        $fieldDom->appendChild($fieldDom->ownerDocument->importNode(dom_import_simplexml($itemXml), true));
    }

    /**
     * Entry fields the layout does not use become hidden fields: not visible, but their values survive saving,
     * copying and switching the layout.
     *
     * @param string[] $names
     */
    private function hideUnusedFields(\SimpleXMLElement $itemXml, array $names): void
    {
        foreach ($names as $name) {
            foreach ($itemXml->xpath('.//field[@name="' . $name . '"]') ?: [] as $node) {
                $field = dom_import_simplexml($node);

                // A list of tags does not fit into one hidden field – saveItems() keeps the stored tags
                if ($name === 'tag_ids') {
                    $field->parentNode->removeChild($field);

                    continue;
                }

                // Stored dates are UTC already; the calendar filter would shift them with every save
                if ($field->getAttribute('type') === 'calendar') {
                    $field->removeAttribute('filter');
                }

                $field->setAttribute('type', 'hidden');

                foreach (['validate', 'layout', 'showtime', 'translateformat'] as $attribute) {
                    $field->removeAttribute($attribute);
                }

                while ($field->firstChild !== null) {
                    $field->removeChild($field->firstChild);
                }
            }
        }
    }

    /**
     * Was anything typed into this entry? Preset values of the layout's own fields (e.g. 80 %) do not count.
     *
     * @param array<string, mixed>  $core
     * @param array<string, mixed>  $extra
     * @param array<string, string> $defaults  Layout fields of an entry => preset value
     */
    private function hasContent(array $core, array $extra, array $defaults): bool
    {
        if (trim(strip_tags((string) ($core['text'] ?? ''))) !== '') {
            return true;
        }

        foreach (['title', 'subtitle', 'image', 'link_url', 'date_start'] as $name) {
            if (trim((string) ($core[$name] ?? '')) !== '') {
                return true;
            }
        }

        foreach ($defaults as $name => $default) {
            $value = \is_scalar($extra[$name] ?? null) ? trim((string) $extra[$name]) : '';

            if ($value !== '' && $value !== $default) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function loadItems(int $widgetId): array
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select('*')
            ->from($db->quoteName('#__jsprocket_items'))
            ->where($db->quoteName('widget_id') . ' = :widget')
            ->order($db->quoteName('ordering') . ' ASC')
            ->bind(':widget', $widgetId, ParameterType::INTEGER);

        $rows  = $db->setQuery($query)->loadAssocList();
        $items = [];

        foreach ($rows as $i => $row) {
            $extra = (new Registry($row['extra'] ?? '{}'))->toArray();
            $item  = ['id' => (int) $row['id']];

            foreach (self::ITEM_COLUMNS as $column) {
                $item[$column] = $row[$column] ?? '';
            }

            $item['tag_ids'] = array_values(array_filter(array_map('intval', explode(',', (string) $row['tag_ids']))));

            // Layout fields must not overwrite core columns.
            $items['items' . $i] = $item + $extra;
        }

        return $items;
    }

    /**
     * After a reload (layout/provider switch) the form data only holds the fields of the previous layout.
     * Fill in stored options and entry fields of the new layout, submitted values win.
     *
     * @param  array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function mergeStoredValues(array $data): array
    {
        $widgetId       = (int) $data['id'];
        $data['params'] = array_merge($this->loadStoredParams($widgetId), (array) ($data['params'] ?? []));

        $stored = [];

        foreach ($this->loadItems($widgetId) as $item) {
            $stored[(int) $item['id']] = $item;
        }

        foreach ((array) ($data['items'] ?? []) as $key => $row) {
            $id = (int) (\is_array($row) ? ($row['id'] ?? 0) : 0);

            if ($id > 0 && isset($stored[$id])) {
                $data['items'][$key] = $row + $stored[$id];
            }
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function loadStoredParams(int $widgetId): array
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select($db->quoteName('params'))
            ->from($db->quoteName('#__jsprocket_widgets'))
            ->where($db->quoteName('id') . ' = :id')
            ->bind(':id', $widgetId, ParameterType::INTEGER);

        return (new Registry((string) $db->setQuery($query)->loadResult()))->toArray();
    }

    /**
     * @param array<int|string, mixed> $rows
     */
    private function saveItems(int $widgetId, array $rows, bool $isNew, string $layout = ''): void
    {
        $defaults = [];

        foreach ($this->getLayout($layout)?->getItemFields() ?? [] as $field) {
            $defaults[(string) $field['name']] = (string) $field['default'];
        }

        $keep     = [];
        $ordering = 0;

        foreach ($rows as $row) {
            if (!\is_array($row)) {
                continue;
            }

            $core  = [];
            $extra = [];

            foreach ($row as $key => $value) {
                if ($key === 'id') {
                    continue;
                }

                if (\in_array($key, self::ITEM_COLUMNS, true)) {
                    $core[$key] = $value;
                } else {
                    $extra[$key] = $value;
                }
            }

            // Skip rows that were added but never filled.
            if (!$this->hasContent($core, $extra, $defaults)) {
                continue;
            }

            // The tag field is not in the form when the layout does not use tags: take the stored ones (also for copies)
            if (\array_key_exists('tag_ids', $core) || !\in_array('tag_ids', $this->getLayout($layout)?->getUnused('item') ?? [], true)) {
                $core['tag_ids'] = implode(',', array_unique(array_filter(array_map('intval', (array) ($core['tag_ids'] ?? [])))));
            } elseif ((int) ($row['id'] ?? 0) > 0) {
                $source = $this->getTable('Item');

                if ($source->load((int) $row['id'])) {
                    $core['tag_ids'] = (string) $source->tag_ids;
                }
            }

            $core['tags']      = $this->normaliseTags((string) ($core['tags'] ?? ''));
            $core['state']     = (int) ($core['state'] ?? 1);
            $core['widget_id'] = $widgetId;
            $core['ordering']  = ++$ordering;

            /** @var \JoomlaPlates\Component\JSprocket\Administrator\Table\ItemTable $table */
            $table = $this->getTable('Item');
            $id    = $isNew ? 0 : (int) ($row['id'] ?? 0);

            if ($id > 0 && (!$table->load($id) || (int) $table->widget_id !== $widgetId)) {
                $table->reset();
                $id = 0;
            }

            if ($id === 0) {
                $table->id = null;
            } else {
                // Keep extra fields of other layouts (e.g. "icon" of tabs while the widget shows a mosaic).
                $extra = array_merge((new Registry($table->extra ?: '{}'))->toArray(), $extra);
            }

            $core['extra'] = json_encode((object) $extra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            if (!$table->bind($core) || !$table->check() || !$table->store()) {
                throw new \RuntimeException($table->getError() ?: Text::_('COM_JSPROCKET_ERROR_ITEM_SAVE'));
            }

            $keep[] = (int) $table->id;
        }

        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->delete($db->quoteName('#__jsprocket_items'))
            ->where($db->quoteName('widget_id') . ' = :widget')
            ->bind(':widget', $widgetId, ParameterType::INTEGER);

        if ($keep !== []) {
            $query->whereNotIn($db->quoteName('id'), $keep);
        }

        $db->setQuery($query)->execute();
    }

    /**
     * @param array<string, mixed> $data
     */
    private function syncModule(int $widgetId, array $data): void
    {
        $sync = $this->getModuleSync();

        if (!$sync->isModuleInstalled()) {
            Factory::getApplication()->enqueueMessage(Text::_('COM_JSPROCKET_WARNING_MODULE_NOT_INSTALLED'), 'warning');

            return;
        }

        /** @var \JoomlaPlates\Component\JSprocket\Administrator\Table\WidgetTable $table */
        $table = $this->getTable();
        $table->load($widgetId);

        $moduleId = $sync->save($table, $data);

        if ($moduleId !== (int) $table->module_id) {
            $db    = $this->getDatabase();
            $query = $db->createQuery()
                ->update($db->quoteName('#__jsprocket_widgets'))
                ->set($db->quoteName('module_id') . ' = :module')
                ->where($db->quoteName('id') . ' = :id')
                ->bind(':module', $moduleId, ParameterType::INTEGER)
                ->bind(':id', $widgetId, ParameterType::INTEGER);

            $db->setQuery($query)->execute();
        }
    }

    /**
     * @param  int[] $pks
     * @return array<int, int> module id => module state
     */
    private function getModuleMap(array $pks): array
    {
        $pks = array_filter(array_map('intval', $pks));

        if ($pks === []) {
            return [];
        }

        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select([$db->quoteName('m.id'), $db->quoteName('m.published')])
            ->from($db->quoteName('#__jsprocket_widgets', 'w'))
            ->join('INNER', $db->quoteName('#__modules', 'm'), $db->quoteName('m.id') . ' = ' . $db->quoteName('w.module_id'))
            ->whereIn($db->quoteName('w.id'), $pks)
            ->where($db->quoteName('m.module') . ' = ' . $db->quote(ModuleSync::MODULE));

        $map = [];

        foreach ($db->setQuery($query)->loadObjectList() as $row) {
            $map[(int) $row->id] = (int) $row->published;
        }

        return $map;
    }

    private function normaliseTags(string $tags): string
    {
        $list = array_filter(array_map('trim', explode(',', $tags)), static fn (string $tag): bool => $tag !== '');

        return implode(', ', array_unique($list));
    }

    private function getModuleSync(): ModuleSync
    {
        return $this->moduleSync ??= new ModuleSync($this->getDatabase());
    }

    private function getComponent(): JSprocketComponent
    {
        /** @var JSprocketComponent $component */
        $component = Factory::getApplication()->bootComponent('com_jsprocket');

        return $component;
    }
}
