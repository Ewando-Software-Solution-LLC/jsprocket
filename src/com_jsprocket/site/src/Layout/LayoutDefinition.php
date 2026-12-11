<?php

/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */

declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Layout;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomlaPlates\Component\JSprocket\Site\Provider\ProviderDefinition;

/**
 * One layout folder:
 *
 *   layouts/<name>/
 *     layout.xml   meta data, themes, assets, <params> (widget options), <itemfields> (entry fields)
 *     layout.php   optional, returns a LayoutInterface instance
 *     tmpl/*.php   one file per theme
 */
final class LayoutDefinition
{
    private ?LayoutInterface $handler = null;

    public function __construct(
        public readonly string $name,
        public readonly string $path,
        private readonly \SimpleXMLElement $xml
    ) {
    }

    public function getTitle(): string
    {
        return Text::_((string) ($this->xml->title ?: strtoupper($this->name)));
    }

    public function getDescription(): string
    {
        return Text::_((string) $this->xml->description);
    }

    /**
     * Content sources this layout accepts: <providers>content images</providers> in layout.xml.
     * Every word is a kind of content (content = entries with text, images = pictures only, see
     * ProviderDefinition) or the name of one source (e.g. "custom" for layouts that need fields only own
     * entries have). Without the element: "content".
     *
     * @return string[]
     */
    public function getProviders(): array
    {
        $list = preg_split('/[\s,]+/', trim((string) ($this->xml->providers ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return $list !== [] ? array_values(array_unique($list)) : [ProviderDefinition::KIND_CONTENT];
    }

    public function acceptsProvider(ProviderDefinition $provider): bool
    {
        foreach ($this->getProviders() as $token) {
            if ($token === $provider->name || $provider->hasKind($token)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, string> theme => title
     */
    public function getThemes(): array
    {
        $themes = [];

        foreach ($this->xml->themes->theme ?? [] as $theme) {
            $name = (string) $theme['name'];

            if (preg_match('/^[a-z0-9][a-z0-9_]*$/', $name) && is_file($this->path . '/tmpl/' . $name . '.php')) {
                $themes[$name] = Text::_(trim((string) $theme) ?: $name);
            }
        }

        $replaced = $this->getReplacedThemes();

        // Theme files without an entry in layout.xml (e.g. added by a template). Files starting with "_" are partials.
        foreach (glob($this->path . '/tmpl/*.php') ?: [] as $file) {
            $name = basename($file, '.php');

            if (preg_match('/^[a-z0-9][a-z0-9_]*$/', $name) && !isset($replaced[$name])) {
                $themes[$name] ??= ucfirst($name);
            }
        }

        return $themes;
    }

    /**
     * Themes that no longer exist: <theme name="new" replaces="old,older"> in layout.xml. Widgets saved with
     * one of them are shown with the new theme.
     *
     * @return array<string, string> old theme => new theme
     */
    private function getReplacedThemes(): array
    {
        $replaced = [];

        foreach ($this->xml->themes->theme ?? [] as $theme) {
            foreach (array_filter(array_map('trim', explode(',', (string) $theme['replaces']))) as $old) {
                $replaced[$old] = (string) $theme['name'];
            }
        }

        return $replaced;
    }

    /**
     * Preview graphic for the backend as data URI (used as <img src>, so scripts in the file never run).
     *
     * Looks for tmpl/<theme>.svg, then the first theme with a graphic, then preview.svg in the layout folder.
     */
    public function getPreview(string $theme = ''): string
    {
        $candidates = [];
        $theme      = $this->getReplacedThemes()[$theme] ?? $theme;

        if ($theme !== '' && preg_match('/^[a-z0-9][a-z0-9_]*$/', $theme)) {
            $candidates[] = $this->path . '/tmpl/' . $theme . '.svg';
        }

        foreach (array_keys($this->getThemes()) as $name) {
            $candidates[] = $this->path . '/tmpl/' . $name . '.svg';
        }

        $candidates[] = $this->path . '/preview.svg';

        foreach ($candidates as $file) {
            if (is_file($file) && filesize($file) < 200000) {
                return 'data:image/svg+xml;base64,' . base64_encode((string) file_get_contents($file));
            }
        }

        return '';
    }

    public function resolveTheme(string $theme): string
    {
        $themes = $this->getThemes();
        $theme  = $this->getReplacedThemes()[$theme] ?? $theme;

        return isset($themes[$theme]) ? $theme : (string) array_key_first($themes);
    }

    /**
     * Widget options as form XML: <form><fields name="params"><fieldset name="layout">…
     */
    public function getParamsXml(): ?string
    {
        if (!isset($this->xml->params) || !$this->xml->params->children()->count()) {
            return null;
        }

        $inner = '';

        foreach ($this->xml->params->children() as $child) {
            $inner .= $child->asXML();
        }

        return '<form><fields name="params"><fieldset name="layout">' . $inner . '</fieldset></fields></form>';
    }

    /**
     * Additional fields for own entries (stored in items.extra).
     *
     * @return \SimpleXMLElement[]
     */
    public function getItemFields(): array
    {
        $fields = [];

        foreach ($this->xml->itemfields->field ?? [] as $field) {
            $fields[] = $field;
        }

        return $fields;
    }

    /**
     * General fields the layout does not use: <unused><item>…</item><params>…</params></unused> in layout.xml.
     *
     * @param  string   $group  'item' (fields of an entry) or 'params' (options of the widget)
     * @return string[]
     */
    public function getUnused(string $group): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) ($this->xml->unused->{$group} ?? '')))));
    }

    /**
     * Other labels for general entry fields: <labels><image>LANGUAGE_KEY</image></labels> in layout.xml.
     *
     * @return array<string, string> field => language key
     */
    public function getItemLabels(): array
    {
        $labels = [];

        foreach ($this->xml->labels?->children() ?? [] as $label) {
            $labels[$label->getName()] = trim((string) $label);
        }

        return $labels;
    }

    /**
     * @return array{styles: string[], scripts: string[]}
     */
    public function getAssets(): array
    {
        $assets = ['styles' => [], 'scripts' => []];

        foreach ($this->xml->assets->style ?? [] as $style) {
            $assets['styles'][] = trim((string) $style);
        }

        foreach ($this->xml->assets->script ?? [] as $script) {
            $assets['scripts'][] = trim((string) $script);
        }

        return $assets;
    }

    public function getHandler(): LayoutInterface
    {
        if ($this->handler === null) {
            $handler = null;
            $file    = $this->path . '/layout.php';

            if (is_file($file)) {
                $handler = (static fn (string $file): mixed => require $file)($file);
            }

            $this->handler = $handler instanceof LayoutInterface ? $handler : new DefaultLayout();
        }

        return $this->handler;
    }
}
