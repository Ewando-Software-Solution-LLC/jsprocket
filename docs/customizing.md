# Templates & overrides

<p class="lead">Every layout is a folder with plain PHP template files. You can copy them into your template and change them safely – updates of JSprocket never overwrite your copies.</p>

<a id="override"></a>

## Override a theme
<p>The themes of a layout live in <code>components/com_jsprocket/layouts/&lt;layout&gt;/tmpl/</code>. To change one, copy the file to your template:</p>
<pre><code>templates/&lt;your-template&gt;/html/layouts/com_jsprocket/&lt;layout&gt;/&lt;theme&gt;.php</code></pre>
<p>Example: <code>templates/cassiopeia/html/layouts/com_jsprocket/tabs/default.php</code>. Child templates work too – the child is checked first, then the parent.</p>
<p>Many themes share their markup in a file starting with an underscore (e.g. <code>_timeline.php</code>). Copy that file as well if you want to change the markup of all themes of a layout.</p>

<a id="own-layout"></a>

## Add your own layout
<p>A layout is just a folder. Put a new one into your template and it appears in the list of layouts:</p>
<pre><code>templates/&lt;your-template&gt;/html/com_jsprocket/layouts/&lt;name&gt;/
  layout.xml        title, themes, options and entry fields
  layout.php        optional: sort or prepare the entries
  tmpl/default.php  one file per theme
  tmpl/default.svg  preview picture (320 × 200)</code></pre>
<p>Useful in <code>layout.xml</code>:</p>
<ul>
<li><code>&lt;unused&gt;&lt;item&gt;image,text&lt;/item&gt;&lt;params&gt;show_image&lt;/params&gt;&lt;/unused&gt;</code> hides general entry fields and options the layout does not use.</li>
<li><code>&lt;labels&gt;&lt;image&gt;MY_LANGUAGE_KEY&lt;/image&gt;&lt;/labels&gt;</code> gives a general entry field another name.</li>
<li><code>showon=".theme:grid"</code> on an option shows it only for the theme <em>grid</em>. The dot points to a field outside the options.</li>
<li><code>class="jps-icon-field"</code> on a text field of an entry turns it into the icon chooser.</li>
</ul>
<p>The easiest start is a copy of a similar layout (e.g. <code>lists</code>) under a new name.</p>

<a id="data"></a>

## Data in template overrides
<p>Every theme file receives <code>$items</code>: a list of entries with the same fields, no matter where they come from.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Property</th><th scope="col">Content</th></tr></thead>
<tbody>
<tr><td><code>title</code>, <code>subtitle</code>, <code>text</code></td><td>Texts of the entry (text is HTML).</td></tr>
<tr><td><code>image</code>, <code>imageAlt</code>, <code>imageWidth</code>, <code>imageHeight</code></td><td>Main picture.</td></tr>
<tr><td><code>getImages()</code></td><td>All pictures as <code>src</code>, <code>alt</code>, <code>width</code>, <code>height</code> (articles: intro and full-text image).</td></tr>
<tr><td><code>link</code>, <code>linkText</code>, <code>linkTarget</code></td><td>Link of the entry.</td></tr>
<tr><td><code>dateStart</code>, <code>dateEnd</code></td><td>Dates (articles: publishing date).</td></tr>
<tr><td><code>category</code></td><td><code>id</code>, <code>title</code>, <code>alias</code> – or <code>null</code>.</td></tr>
<tr><td><code>author</code></td><td>Name of the author.</td></tr>
<tr><td><code>tags</code></td><td>Tags with <code>key</code> and <code>title</code>.</td></tr>
<tr><td><code>fields</code>, <code>field('name')</code></td><td>Custom fields (option “Load custom fields”): <code>label</code>, rendered <code>value</code>, <code>raw</code>, <code>type</code>.</td></tr>
<tr><td><code>get('key')</code></td><td>Layout fields such as price, icon or rating.</td></tr>
</tbody></table></div></div>
<p>Helpers of <code>ItemHelper</code> (imported as <code>H</code> in all theme files): <code>H::image($item)</code>, <code>H::icon($item)</code>, <code>H::linkAttributes($item)</code>, <code>H::heading($params, 'h3')</code> for the heading level chosen in the widget, and <code>H::fields($item, ['budget', 'client'])</code> for a list of custom fields:</p>
<pre><code>&lt;?php echo $item-&gt;author; ?&gt; · &lt;?php echo $item-&gt;category['title'] ?? ''; ?&gt;
&lt;?php echo H::fields($item, ['budget', 'client']); ?&gt;</code></pre>

<a id="own-source"></a>

## Add your own content source
<p>Content sources (own entries, Joomla articles, image folder …) are pluggable. A plugin of the group <code>jsprocket</code> adds a source in the event <code>onJSprocketProviders</code>; it then appears in every layout that accepts its kind of content, with its own options in the tab <em>Content</em>.</p>
<pre><code>public static function getSubscribedEvents(): array
{
    return ['onJSprocketProviders' =&gt; 'registerProviders'];
}

public function registerProviders(Event $event): void
{
    $event-&gt;getArgument('registry')-&gt;add(new ProviderDefinition(
        name: 'example',
        label: 'PLG_JSPROCKET_EXAMPLE_SOURCE',
        kinds: [ProviderDefinition::KIND_CONTENT],
        provider: static fn () =&gt; new ExampleProvider(),
        form: JPATH_PLUGINS . '/jsprocket/example/forms/source.xml',
    ));
}</code></pre>
<ul>
<li>The provider implements <code>ProviderInterface::getItems()</code> and returns <code>Item</code> objects with the properties listed above – fill what the source has, the rest stays empty.</li>
<li>The options form holds a fieldset <code>provider_&lt;name&gt;</code> inside <code>&lt;fields name="params"&gt;</code>.</li>
<li>Kinds: <code>content</code> (entries with text) or <code>images</code> (pictures only). A layout lists the kinds or source names it accepts in <code>&lt;providers&gt;</code> of its <code>layout.xml</code>.</li>
<li>If the plugin is disabled, widgets keep their settings, show nothing on the site and a notice in the backend.</li>
</ul>

<a id="css"></a>

## Adjust with CSS
<p>Every widget has the classes <code>jsprocket</code>, <code>jps-layout-&lt;layout&gt;</code> and <code>jps-theme-&lt;theme&gt;</code> plus your own <em>CSS class</em>. Most sizes and colours are CSS custom properties, e.g.:</p>
<pre><code>.jsprocket { --jps-card-radius: 0; --jps-duration: 500ms; }
.jps-look-light { --jps-card-bg: #fffdf7; --jps-card-text: #333; }
.jps-layout-timeline { --jps-tl-accent: #e30613; }
.jps-sn-iconnav { --jps-sn-bg: #222; --jps-sn-bg-hover: #e30613; }</code></pre>
<p>Layouts react to the width of their module position (container queries), not only to the window – a slider in a narrow sidebar automatically uses its small layout.</p>

<a id="a11y"></a>

## Accessibility
<ul>
<li>All interactive layouts work with the keyboard and have visible focus outlines.</li>
<li>Moving content (autoplay, ticker) has a pause button.</li>
<li>Videos and maps load only after a click; their buttons have clear names.</li>
<li>Texts in the designs Light and Dark are checked for WCAG AA contrast. If you choose your own colours, check the contrast.</li>
</ul>

<a id="astroid"></a>

## Using Astroid
<p>Set the site font, menu typography, colours and layout width in Astroid. A widget inherits the surrounding template font unless its selected design overrides that element. Match the available module position and the widget’s menu assignment; Astroid controls whether that position is rendered.</p><p>Keep extension template overrides in your active template or child template. Use its Custom CSS settings or a dedicated stylesheet for small adjustments. Generated <code>compiled-*.css</code> files can be regenerated by Astroid, so they are not a durable place for manual edits.</p>
