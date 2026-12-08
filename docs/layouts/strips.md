
# Strips

<p class="lead">Cards side by side in a strip with previous/next.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/strips">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Cards side by side that scroll</li><li>Logo strips of customers or partners</li><li>Teasers of articles</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/strips-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Text on the Image</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/strips-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/strips-inset.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Inset image</strong> <code>inset</code></figcaption></figure><figure><img src="../img/themes/strips-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent stripe</strong> <code>accent</code></figcaption></figure><figure><img src="../img/themes/strips-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outlined</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/strips-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Soft gradient</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Strips</strong>: theme <em>Text on the Image</em> or <em>Cards</em>.</li><li>Add entries or choose Joomla articles as source.</li><li>Set how many entries are visible at once, the image ratio, arrows, dots and autoplay.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/strips">demo page “Strips”</a> – open it to try them live.</p><figure><img src="../img/shots/strips-19.webp" width="1232" height="628" loading="lazy" decoding="async" alt="Text on the image – Theme “Text on the image”, 3 per view, portrait 3:4, arrows and dots."><figcaption><strong>Text on the image</strong> – Theme “Text on the image”, 3 per view, portrait 3:4, arrows and dots.</figcaption></figure><figure><img src="../img/shots/strips-20.webp" width="1232" height="630" loading="lazy" decoding="async" alt="Cards with autoplay – Theme “Cards”, 4 per view, autoplay every four seconds with pause button."><figcaption><strong>Cards with autoplay</strong> – Theme “Cards”, 4 per view, autoplay every four seconds with pause button.</figcaption></figure><figure><img src="../img/shots/strips-21.webp" width="1232" height="359" loading="lazy" decoding="async" alt="Logo strip – 6 per view, titles and buttons hidden, autoplay. Light background and uncropped logos come from the helper classes jps-surface-light jps-logos in the widget’s CSS class option."><figcaption><strong>Logo strip</strong> – 6 per view, titles and buttons hidden, autoplay. Light background and uncropped logos come from the helper classes <code>jps-surface-light jps-logos</code> in the widget’s CSS class option.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Content padding</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Alignment</strong></td><td>Left · Centre</td><td>Left</td><td></td></tr><tr><td><strong>Hover Effect</strong></td><td>Follow design · None · Zoom</td><td>Follow design</td><td></td></tr><tr><td><strong>Visible Entries</strong></td><td>1 · 2 · 3 · 4 · 5 · 6</td><td>3</td><td>Maximum number of entries visible at once. Fewer are shown automatically when the space is narrow.</td></tr><tr><td><strong>Image Ratio</strong></td><td>1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3</td><td>4:3</td><td></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>5</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Text</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>For logo strips: theme Cards, titles hidden (Display → Titles), CSS class <code>jps-logos</code> – logos are shown uncropped without card frame.</li><li>The strip can be moved with the mouse, by swiping and with the keyboard.</li><li>Choose Overlay, Cards, Inset, Accent, Outline or Gradient. Adjust padding, alignment and the available hover effect independently of the theme.</li><li>Navigation background/text can be customised to stay readable with dark cards on a light page. Strips shares carousel assets with Portfolio but remains a separate layout.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/strips/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>cards</code>, <code>inset</code>, <code>accent</code>, <code>outline</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
