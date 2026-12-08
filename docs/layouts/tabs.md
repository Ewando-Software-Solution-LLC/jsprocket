
# Tabs

<p class="lead">Content in tabs, on top or on the left.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/tabs">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Services or product features in little space</li><li>Step-by-step instructions</li><li>Several short texts with an image each</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/tabs-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Default</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/tabs-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/tabs-segmented.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Segmented bar</strong> <code>segmented</code></figcaption></figure><figure><img src="../img/themes/tabs-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outlined</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/tabs-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent line</strong> <code>accent</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Tabs</strong>.</li><li>Add one entry per tab. The title is the tab label, text and image fill the panel. The field <em>Icon</em> shows a Font Awesome icon in the tab (e.g. <code>fa-solid fa-star</code>).</li><li>Choose position (top or left), style (tabs, pills or underline) and the image position.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/tabs">demo page “Tabs”</a> – open it to try them live.</p><figure><img src="../img/shots/tabs-8.webp" width="1232" height="465" loading="lazy" decoding="async" alt="Tabs on top, image on the right – Style “Tabs”, image right, title shown in the panel, icons from Font Awesome."><figcaption><strong>Tabs on top, image on the right</strong> – Style “Tabs”, image right, title shown in the panel, icons from Font Awesome.</figcaption></figure><figure><img src="../img/shots/tabs-9.webp" width="1232" height="779" loading="lazy" decoding="async" alt="Pills with autoplay, image on top – Style “Pills”, switches automatically every five seconds (with pause button)."><figcaption><strong>Pills with autoplay, image on top</strong> – Style “Pills”, switches automatically every five seconds (with pause button).</figcaption></figure><figure><img src="../img/shots/tabs-10.webp" width="1232" height="229" loading="lazy" decoding="async" alt="Tabs on the left, underline style – Position left, style “Underline”, image left. Falls back to tabs on top on small screens."><figcaption><strong>Tabs on the left, underline style</strong> – Position left, style “Underline”, image left. Falls back to tabs on top on small screens.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Tab Position</strong></td><td>Top · Left</td><td>Top</td><td>Tabs on the left move to the top automatically when the space is too narrow.</td></tr><tr><td><strong>Tab Style</strong></td><td>Tabs · Pills · Underline</td><td>Tabs</td><td></td></tr><tr><td><strong>Fade</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td>Switches tabs automatically until the visitor selects one.</td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>6</td><td>Time until the next entry is shown. <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Image Position</strong></td><td>Top · Left · Right</td><td>Right</td><td></td></tr><tr><td><strong>Title in Panel</strong></td><td>Hide · Show</td><td>Show</td><td>Repeat the tab title as heading inside the panel.</td></tr><tr><td><strong>Content surface</strong></td><td>Follow design · Transparent, without frame · Card with border · Tinted surface</td><td>Follow design</td><td>Style the content area separately from the tab bar.</td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Tab bar alignment</strong></td><td>Left · Centre · Fill width</td><td>Left</td><td>Applies when the tab bar is horizontal. On narrow screens the tabs remain scrollable.</td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Icon</strong></td><td>Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla).</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Tabs on the left move to the top automatically when the space is too narrow (e.g. on phones).</li><li>The tabs work with the keyboard (arrow keys) and are announced correctly by screen readers.</li><li>Autoplay switches the tabs until the visitor selects one; a pause button is shown.</li><li>Recent versions add Cards, Segmented, Outline and Accent themes alongside Default. Panel appearance, padding and tab alignment are independent choices.</li><li>Set the tab-bar background and text colours in custom colour mode. Narrow layouts use a horizontal tab bar; keyboard navigation and autoplay remain available.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/tabs/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>cards</code>, <code>segmented</code>, <code>outline</code>, <code>accent</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
