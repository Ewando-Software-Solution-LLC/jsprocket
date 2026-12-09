
# Display, design & effects

<p class="lead">Below the options of the layout (tab <em>Display</em>) every widget has the same groups: display, design and effects. Defaults for all widgets are set in the global options.</p>

<a id="display"></a>

## Display

<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Option</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Display limit</td><td>Maximum number of entries. 0 = all.</td></tr>
<tr><td>Text length</td><td>Shortens the text to this number of characters (at a word boundary). 0 = full text.</td></tr>
<tr><td>Strip HTML</td><td>Plain text only – useful for article intros in small cards.</td></tr>
<tr><td>Run content plugins</td><td>Processes the text with content plugins (e-mail cloaking, other shortcodes).</td></tr>
<tr><td>Image, Titles, Link button</td><td>Show or hide these parts in all entries. Hidden titles stay readable for screen readers.</td></tr>
<tr><td>CSS class</td><td>Extra classes for the widget. Included: <code>jps-surface-dark</code> / <code>jps-surface-light</code> (dark or light background), <code>jps-logos</code> (logos uncropped, without card frame).</td></tr>
</tbody></table></div></div>

<a id="design"></a>

## Design

<p>Two looks, chosen globally and per widget:</p>
<ul>
<li><strong>Modern</strong> – more whitespace, soft surfaces, rounded corners, pill buttons and segmented controls. Colours and fonts still come from your template.</li>
<li><strong>Template (Bootstrap)</strong> – the plain Bootstrap look of your template, nothing added.</li>
</ul>
<p>With <em>Modern</em> you can fine-tune: corner radius, accent colour, button style (tinted, filled, outline, text) and shape, the style of arrow buttons and their icon, and shadows. “Use global” takes the value from the global options.</p>

<a id="effects"></a>

## Effects

<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Option</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Scroll effect</td><td>Entries fade or slide in when they are scrolled into view: up, fade, zoom, from the left, from the right, or none.</td></tr>
<tr><td>One after another</td><td>Entries appear with a short delay between them.</td></tr>
<tr><td>Effect speed</td><td>Fast, normal or slow.</td></tr>
<tr><td>Animation speed</td><td>Speed of the transitions inside the widget: switching tabs, opening panels, hover effects.</td></tr>
</tbody></table></div></div>
<p>All movement is switched off for visitors who chose “reduce motion” in their operating system.</p>

<a id="global"></a>

## Global options

<p>The button <strong>Options</strong> in the widget list opens the settings for all widgets:</p>
<ul>
<li><strong>General</strong> – default module position for new widgets.</li>
<li><strong>Design</strong> and <strong>Effects</strong> – the defaults described above.</li>
<li><strong>Privacy</strong> – YouTube, Vimeo, Google Maps and OpenStreetMap are loaded only after a click. Set the notice text, your privacy policy (menu item or address) and whether visitors may choose “always load”.</li>
<li><strong>Permissions</strong> – who may create, edit and delete widgets.</li>
</ul>

<a id="dark"></a>

## Dark mode

<p>Inherited colours can follow your template, while an explicit light or dark design keeps its chosen appearance. Shared palettes and custom colours are available for the layouts listed below. Slider’s Light and Dark overlay themes and the Offset Cards designs are independent choices. Check text contrast after changing your template, theme or custom colours.</p>

<a id="palettes"></a>

## Colours, backgrounds and dark designs

<p>Recent versions add shared palette controls to <strong>Accordion, Tabs, Tables, Quotes, Counter, Events, Portfolio and Strips</strong>. They are independent of whether the surrounding template uses light or dark mode. Other layouts keep their existing appearance controls.</p>
<ol><li>Select the layout’s <strong>theme</strong> in the Widget tab. A theme changes the arrangement or visual treatment; it is separate from the palette.</li><li>In Display, choose the design mode and the <strong>Colours &amp; background</strong> settings. Available schemes include Template, Light, Dark, Charcoal and Navy.</li><li>Choose the outer background separately: inherit/no extra surface, transparent, solid or gradient. A dark card does not require a dark background around the entire widget.</li><li><strong>Preset colours</strong> uses the scheme’s colours and ignores custom colour fields. <strong>Custom colours</strong> starts with the chosen scheme and applies your individual overrides. <strong>Use global</strong> inherits the component’s global choices.</li><li>Save the widget. To go back to global colours, use the colour reset control and save again. It resets colour settings rather than deleting entries or changing the content source.</li></ol>
<p>Common overrides include headings, text, subtitles, surfaces, borders, links, buttons and hover/active states. Additional fields depend on the layout: tab/strip navigation colours, pricing and badge colours, quote ratings, counter details, event date/meta colours and portfolio article-dialog colours.</p>
<p>Check contrast when you choose custom colours. An inherited background is useful when your Astroid section already supplies a background; adding another solid surface is optional.</p>

<a id="slider-animations"></a>

## Slider: three independent kinds of animation

<p>Open <strong>Components → JSprocket → your Slider widget → Display</strong>. The widget’s scroll effect, changing its tag filter and revealing an overlay are separate controls.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>What should move?</th><th>Setting</th><th>When it runs</th></tr></thead><tbody>
<tr><td>The complete slider when it first appears</td><td><strong>Animation → Scroll effect</strong> and <strong>Effect speed</strong></td><td>When the widget enters the visible page area. Choose none, fade, up, zoom, left or right.</td></tr>
<tr><td>Cards when a visitor selects All, Design or another tag</td><td><strong>Animate filter changes</strong> and <strong>Filter animation speed</strong></td><td>Each actual filter change. Fast = 220 ms, Normal = 380 ms, Slow = 600 ms, with a short stagger between visible cards.</td></tr>
<tr><td>The text panel over an image</td><td><strong>Show overlay</strong>, <strong>Overlay animation</strong>, duration and delay</td><td>Always visible, when a card appears, or on hover/keyboard focus. Appearance-triggered overlays replay after filtering.</td></tr>
</tbody></table></div></div>
<p>Image hover effects offer zoom, dimming or both; card lift is optional. These do not replace the filter or scroll effect. Reduced-motion preferences turn movement off. On touch devices and narrow screens, hover panels stay visible so their content remains accessible.</p>
<p><strong>Background opacity</strong> affects only the overlay surface: 0% is transparent and 100% is opaque. Text keeps its full opacity. A delay of 650 ms means the overlay waits before moving in; it does not change the duration of the card filter transition.</p>
