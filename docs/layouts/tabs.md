# Tabs

<p class="lead">Content in tabs, on top or on the left.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/tabs">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Services or product features in little space</li><li>Step-by-step instructions</li><li>Several short texts with an image each</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/tabs-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Default</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/tabs-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/tabs-segmented.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Segmented bar</strong> <code>segmented</code></figcaption></figure><figure><img src="../img/themes/tabs-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outlined</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/tabs-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent line</strong> <code>accent</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Tabs</strong> and choose a theme: Default, Cards, Segmented bar, Outlined or Accent line.</li><li>Add one entry per tab. The title is the tab label, text and image fill the panel. With <em>Choose icon</em> you add an icon to the tab.</li><li>Choose the position (top or left) and the image position. The theme <em>Default</em> also offers the styles tabs, pills and underline.</li><li>Switch off <em>Background</em> if the content should stand directly on your page.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/tabs">demo page</a>.</p><figure><img src="../img/shots/tabs-default-light.webp" width="1200" height="428" loading="lazy" decoding="async" alt="Default – design Light"><figcaption>Default – design Light</figcaption></figure><figure><img src="../img/shots/tabs-default-dark.webp" width="1200" height="428" loading="lazy" decoding="async" alt="Default – design Dark"><figcaption>Default – design Dark</figcaption></figure><figure><img src="../img/shots/tabs-cards-light.webp" width="1200" height="423" loading="lazy" decoding="async" alt="Cards – design Light"><figcaption>Cards – design Light</figcaption></figure><figure><img src="../img/shots/tabs-segmented-light.webp" width="1200" height="428" loading="lazy" decoding="async" alt="Segmented bar – design Light"><figcaption>Segmented bar – design Light</figcaption></figure><figure><img src="../img/shots/tabs-outline-light.webp" width="1200" height="423" loading="lazy" decoding="async" alt="Outlined – design Light"><figcaption>Outlined – design Light</figcaption></figure><figure><img src="../img/shots/tabs-accent-light.webp" width="1200" height="425" loading="lazy" decoding="async" alt="Accent line – design Light"><figcaption>Accent line – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Tab Position</strong></td><td>Top · Left</td><td>Top</td><td>Tabs on the left move to the top automatically when the space is too narrow.</td></tr><tr><td><strong>Tab Style</strong></td><td>Tabs · Pills · Underline</td><td>Tabs</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Fade</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td>Switches tabs automatically until the visitor selects one.</td></tr><tr><td><strong>Change every … seconds</strong></td><td>Number 1–120</td><td>6</td><td>How long an entry is shown, 1 to 120 seconds. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Image Position</strong></td><td>Top · Left · Right</td><td>Right</td><td></td></tr><tr><td><strong>Title in Panel</strong></td><td>Hide · Show</td><td>Show</td><td>Repeat the tab title as heading inside the panel.</td></tr><tr><td><strong>Background</strong></td><td>No · Yes</td><td>Yes</td><td>No = content without a card behind it. The tabs stay as they are.</td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Tab bar alignment</strong></td><td>Left · Centre · Fill width</td><td>Left</td><td>Applies when the tab bar is horizontal. On narrow screens the tabs remain scrollable.</td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Icon</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>Tabs on the left move to the top automatically when the space is too narrow (e.g. on phones).</li><li>The tabs work with the keyboard (arrow keys) and are announced correctly by screen readers.</li><li>Autoplay switches the tabs until the visitor selects one; a pause button is shown.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/tabs/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>cards</code>, <code>segmented</code>, <code>outline</code>, <code>accent</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
