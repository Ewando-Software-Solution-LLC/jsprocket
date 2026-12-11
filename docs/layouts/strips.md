# Strips

<p class="lead">Cards side by side in a strip with previous/next.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/strips">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Cards side by side that scroll</li><li>Logo strips of customers or partners</li><li>Teasers of articles</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/strips-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Text on the Image</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/strips-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/strips-inset.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Inset image</strong> <code>inset</code></figcaption></figure><figure><img src="../img/themes/strips-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent stripe</strong> <code>accent</code></figcaption></figure><figure><img src="../img/themes/strips-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outlined</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/strips-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Gradient</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Strips</strong> and choose a theme: Text on the Image, Cards, Inset image, Accent stripe, Outlined or Gradient.</li><li>Add entries or choose Joomla articles as source.</li><li>Set how many entries are visible at once, the image ratio, arrows, dots and autoplay.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/strips">demo page</a>.</p><figure><img src="../img/shots/strips-default-light.webp" width="1200" height="390" loading="lazy" decoding="async" alt="Text on the Image – design Light"><figcaption>Text on the Image – design Light</figcaption></figure><figure><img src="../img/shots/strips-default-dark.webp" width="1200" height="390" loading="lazy" decoding="async" alt="Text on the Image – design Dark"><figcaption>Text on the Image – design Dark</figcaption></figure><figure><img src="../img/shots/strips-cards-light.webp" width="1200" height="605" loading="lazy" decoding="async" alt="Cards – design Light"><figcaption>Cards – design Light</figcaption></figure><figure><img src="../img/shots/strips-inset-light.webp" width="1200" height="599" loading="lazy" decoding="async" alt="Inset image – design Light"><figcaption>Inset image – design Light</figcaption></figure><figure><img src="../img/shots/strips-accent-light.webp" width="1200" height="624" loading="lazy" decoding="async" alt="Accent stripe – design Light"><figcaption>Accent stripe – design Light</figcaption></figure><figure><img src="../img/shots/strips-outline-light.webp" width="1200" height="606" loading="lazy" decoding="async" alt="Outlined – design Light"><figcaption>Outlined – design Light</figcaption></figure><figure><img src="../img/shots/strips-gradient-light.webp" width="1200" height="605" loading="lazy" decoding="async" alt="Gradient – design Light"><figcaption>Gradient – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Content padding</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Alignment</strong></td><td>Left · Centre</td><td>Left</td><td></td></tr><tr><td><strong>Visible Entries</strong></td><td>1 · 2 · 3 · 4 · 5 · 6</td><td>3</td><td>Maximum number of entries visible at once. Fewer are shown automatically when the space is narrow.</td></tr><tr><td><strong>Image Ratio</strong></td><td>1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3</td><td>4:3</td><td></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Change every … seconds</strong></td><td>Number 1–120</td><td>6</td><td>How long an entry is shown, 1 to 120 seconds. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Text</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>For logo strips: theme Cards, titles hidden (Display → Titles), CSS class <code>jps-logos</code> – logos are shown uncropped without card frame.</li><li>The strip can be moved with the mouse, by swiping and with the keyboard.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/strips/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>cards</code>, <code>inset</code>, <code>accent</code>, <code>outline</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
