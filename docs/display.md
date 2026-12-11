# Display, design & effects

<p class="lead">Every widget has the same common options: what is shown (tab <em>Display</em>), how it looks (tab <em>Design</em>) and how it appears. Defaults for all widgets are set in the global options.</p>

<a id="display"></a>

## General options
<p>Tab <strong>Display</strong>, next to the options of the layout. Each layout offers the ones that have an effect.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Option</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Display Limit</td><td>Maximum number of entries. 0 = all.</td></tr>
<tr><td>Text Length</td><td>Shortens the text to this number of characters (at a word boundary). 0 = full text.</td></tr>
<tr><td>Strip HTML</td><td>Plain text only – useful for article intros in small cards.</td></tr>
<tr><td>Run Content Plugins</td><td>Processes the text with content plugins (e-mail cloaking, other shortcodes).</td></tr>
<tr><td>Image, Titles, Link Button</td><td>Show or hide these parts in all entries. Hidden titles stay readable for screen readers.</td></tr>
<tr><td>Heading (H1 to H6)</td><td>Level of the entry titles in the page structure, important for search engines and screen readers. <em>Automatic</em> uses H2 for Slideshow and Offset Cards and H3 for the other layouts. The font size stays the same.</td></tr>
<tr><td>CSS Class</td><td>Extra classes for the widget. Included: <code>jps-logos</code> (logos uncropped, without card frame).</td></tr>
</tbody></table></div></div>

<a id="design"></a>

## Design
<p>Tab <strong>Design</strong>. The theme of a layout decides how things are arranged; the design decides the colours. They can be combined freely.</p>
<ul>
<li><strong>Site default</strong> – like all widgets, set in the global options.</li>
<li><strong>Light</strong> – ready-made, with white cards.</li>
<li><strong>Dark</strong> – ready-made, with dark cards. The page around the widget stays as it is.</li>
<li><strong>Custom</strong> – your own colours.</li>
</ul>
<p><em>Icon Nav</em>, <em>Floating Buttons</em> and <em>Dot Nav</em> have no cards and therefore no design. They have their own colour options in the tab <em>Display</em>.</p>

<a id="corners"></a>

### Corners and mouse effect
<p>Available in every design:</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Option</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Cards and pictures (px)</td><td>Corner radius. 0 = square, 8 = slightly rounded, 20 = very round. Empty = as in the design.</td></tr>
<tr><td>Buttons and filters (px)</td><td>Corner radius of buttons and filter buttons.</td></tr>
<tr><td>Mouse over a card: Effect</td><td>The card lifts up, the picture zooms in, the shadow gets stronger, the picture turns from grey to colour, or nothing. Offered where the layout has cards that can react.</td></tr>
<tr><td>Mouse over a card: Speed</td><td>Slow, normal or fast.</td></tr>
</tbody></table></div></div>

<a id="custom"></a>

### Custom design
<p>Change only what you want to change. An empty field uses the look of your template, and readable text colours are chosen automatically.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Group</th><th scope="col">Options</th></tr></thead>
<tbody>
<tr><td>Card</td><td>Background, text colour, shadow (none, soft, strong)</td></tr>
<tr><td>Button</td><td>Background and text colour, normal and with the mouse over it. Active filters, dots and icons follow the button colour.</td></tr>
<tr><td>Animation</td><td>How the cards appear</td></tr>
<tr><td>Own CSS</td><td>For experts, see <a href="#own-css">Own CSS</a></td></tr>
</tbody></table></div></div>

<a id="own-css"></a>

### Own CSS
<p>The CSS field of the Custom design applies only to this widget. Write rules without a prefix:</p>
<pre><code>.btn { text-transform: uppercase; }</code></pre>

<a id="background"></a>

### Without a background
<p><em>Tabs</em>, <em>Timeline</em> and <em>Progress bars</em> have the switch <strong>Background</strong> in the tab <em>Display</em>. <em>No</em> removes the card; the text then takes the colour of your page, so it stays readable in the dark design, too. In <em>Slideshow</em> you can also set the colour and opacity of the box behind the text.</p>

<a id="autoplay"></a>

## Automatic change
<p>Where a layout can move on by itself, switch on <em>Autoplay</em> and set <strong>Change every … seconds</strong> (1 to 120, default 6). Visitors get a pause button.</p>

<a id="effects"></a>

## Animation
<p>Tab <strong>Display</strong>:</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Option</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Scroll effect</td><td>How the widget appears when it is scrolled into view: upwards, fade, zoom, from the left, from the right, or none. With the Custom design this is the option <em>When the cards appear</em>.</td></tr>
<tr><td>One after another</td><td>Entries appear with a short delay between them. Sliders and carousels always appear as a whole.</td></tr>
<tr><td>Speed</td><td>Duration of the scroll effect.</td></tr>
<tr><td>Animation speed</td><td>Speed of the transitions inside the widget: switching tabs, opening panels and so on.</td></tr>
</tbody></table></div></div>
<p>All movement is switched off for visitors who chose “reduce motion” in their operating system.</p>

<a id="slider-animations"></a>

## Slider: three independent kinds of animation
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>What should move?</th><th>Setting</th><th>When it runs</th></tr></thead><tbody>
<tr><td>The complete slider when it first appears</td><td><strong>Scroll effect</strong> and <strong>Speed</strong></td><td>When the widget enters the visible page area.</td></tr>
<tr><td>Cards when a visitor selects another tag</td><td><strong>Animate filter changes</strong> and <strong>Filter animation speed</strong></td><td>At each filter change.</td></tr>
<tr><td>The text panel over an image (theme Overlay)</td><td><strong>Show overlay</strong>, <strong>Overlay animation</strong>, duration and delay</td><td>Always visible, when a card appears, or on hover and keyboard focus.</td></tr>
</tbody></table></div></div>

<a id="global"></a>

## Global options
<p>The button <strong>Options</strong> in the widget list opens the settings for all widgets:</p>
<ul>
<li><strong>General</strong> – default module position for new widgets.</li>
<li><strong>Design</strong> – the site default: Light, Dark or Custom with its colours, corners and the mouse effect. Single widgets can have another design.</li>
<li><strong>Animation</strong> – the defaults for the scroll effect.</li>
<li><strong>Privacy</strong> – YouTube, Vimeo, Google Maps and OpenStreetMap are loaded only after a click. Set the notice text, your privacy policy (menu item or address) and whether visitors may choose “always load”.</li>
<li><strong>Permissions</strong> – who may create, edit and delete widgets.</li>
</ul>

<a id="dark"></a>

## Light and dark templates
<p>Light and Dark are fixed: they do not switch along when visitors change your template between light and dark mode. Check text contrast when you choose colours of your own.</p>
