# Counter

<p class="lead">Large numbers that count up while scrolling.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/counter">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Key figures (“1,250 customers”)</li><li>Statistics on the home page</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/counter-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/counter-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent stripe</strong> <code>accent</code></figcaption></figure><figure><img src="../img/themes/counter-split.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Icon beside number</strong> <code>split</code></figcaption></figure><figure><img src="../img/themes/counter-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Gradient</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Counter</strong> and choose a theme: Cards, Accent stripe, Icon beside number or Gradient.</li><li>One entry per number: field <em>Number</em> (e.g. <code>1250</code> or <code>4.8</code>), title = label below the number, optional <em>prefix</em> (€), <em>suffix</em> (+, %) and icon.</li><li>Click <em>Choose icon</em> to add an icon.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/counter">demo page</a>.</p><figure><img src="../img/shots/counter-cards-light.webp" width="1200" height="270" loading="lazy" decoding="async" alt="Cards – design Light"><figcaption>Cards – design Light</figcaption></figure><figure><img src="../img/shots/counter-cards-dark.webp" width="1200" height="270" loading="lazy" decoding="async" alt="Cards – design Dark"><figcaption>Cards – design Dark</figcaption></figure><figure><img src="../img/shots/counter-accent-light.webp" width="1200" height="274" loading="lazy" decoding="async" alt="Accent stripe – design Light"><figcaption>Accent stripe – design Light</figcaption></figure><figure><img src="../img/shots/counter-split-light.webp" width="1200" height="215" loading="lazy" decoding="async" alt="Icon beside number – design Light"><figcaption>Icon beside number – design Light</figcaption></figure><figure><img src="../img/shots/counter-gradient-light.webp" width="1200" height="270" loading="lazy" decoding="async" alt="Gradient – design Light"><figcaption>Gradient – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>Automatic · 1 · 2 · 3 · 4 · 5 · 6</td><td>Automatic</td><td>Automatic = one column per number, at most 4.</td></tr><tr><td><strong>Count-up animation</strong></td><td>None · Fast · Normal · Slow</td><td>Normal</td><td></td></tr><tr><td><strong>Icons</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Alignment</strong></td><td>Centre · Left</td><td>Centre</td><td></td></tr><tr><td><strong>Number size</strong></td><td>Normal · Small · Large</td><td>Normal</td><td></td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Icon style</strong></td><td>Round background · Rounded background · Icon only</td><td>Round background</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Number</strong></td><td>e.g. 1250 or 4.8 – the title is the label below the number.</td></tr><tr><td><strong>Before the number</strong></td><td></td></tr><tr><td><strong>After the number</strong></td><td></td></tr><tr><td><strong>Icon</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>The final number is in the HTML (search engines, no JavaScript); it counts up once it is visible.</li><li>Thousands separators follow the site language.</li><li>Test long numbers and labels on a phone.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/counter/&lt;theme&gt;.php</code> (themes: <code>cards</code>, <code>accent</code>, <code>split</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
