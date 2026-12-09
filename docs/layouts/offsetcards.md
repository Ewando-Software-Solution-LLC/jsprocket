
# Offset Cards

<p class="lead">Large images with overlapping content cards: Light, Dark, Outline and Editorial.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/offsetcards">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Product stories with a large image and overlapping text</li><li>Service introductions</li><li>Featured Joomla articles with a calm call to action</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/offsetcards-light.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Light</strong> <code>light</code></figcaption></figure><figure><img src="../img/themes/offsetcards-dark.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Dark</strong> <code>dark</code></figcaption></figure><figure><img src="../img/themes/offsetcards-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outline</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/offsetcards-editorial.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Editorial</strong> <code>editorial</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Offset Cards</strong>. Choose Light, Dark, Outline or Editorial.</li><li>Add your own entries with image, title, text and a real destination, or select Joomla articles as the source with Pro.</li><li>Choose the card position on the left or right. Enable arrows, dots and optionally autoplay or Ken Burns zoom.</li><li>Place the automatically linked module in a position, or use the widget shortcode in an article.</li></ol>

<a id="guide-choose-a-design-and-position"></a>

## Choose a design and position

<p>Light uses a white card, Dark uses charcoal with light text, Outline removes the shadow and emphasises a fine border, and Editorial lowers the card and adds a quiet vertical line. Choose left or right card position separately. On phones the card moves below the image.</p>

<a id="guide-updating-an-older-image-with-card-widget"></a>

## Updating an older Image with card widget

<p>Install the current JSprocket package over the existing installation. The package moves old Features / Image with card widgets into Offset Cards and retains their ID, content, source settings and linked module. Do not delete and recreate the widget. If you have custom template overrides, review the new Offset Cards override path below.</p>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/offsetcards">demo page “Offset Cards”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-6"></a>

### Light — card on the right

<p>White content card, full-width image and optional autoplay.</p>

<a id="example-7"></a>

### Light — card on the left

<p>A restrained white card aligned to the left. Autoplay is off.</p>

<a id="example-84"></a>

### Dark

<p>Charcoal card with white typography and a quiet light button.</p>

<a id="example-85"></a>

### Outline

<p>Fine borders and a white content card without a shadow.</p>

<a id="example-86"></a>

### Editorial

<p>A lower-aligned card with a fine vertical accent.</p>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Animation speed</strong></td><td>Slow · Normal · Fast</td><td>Normal</td><td>How fast slides change and texts or the card fade in. &#039;Slow&#039; feels particularly calm.</td></tr><tr><td><strong>Zoom Effect</strong></td><td>No · Yes</td><td>No</td><td>The image of the active slide slowly zooms in (Ken Burns effect).</td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>6</td><td>Time until the next entry is shown. <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Pause on Hover</strong></td><td>No · Yes</td><td>Yes</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Text Position</strong></td><td>Left · Right</td><td>Left</td><td></td></tr><tr><td><strong>Title Tag</strong></td><td>h2 · h3 · h4 · div</td><td>h2</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>On phones the content card moves below the image for readability.</li><li>Existing Image with card widgets migrate automatically when updating the package. Their IDs, entries, module assignments and settings are retained.</li><li>The old internal layout keys features and sliders remain compatible; their displayed names are Slideshow and Cards.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/offsetcards/&lt;theme&gt;.php</code> (themes: <code>light</code>, <code>dark</code>, <code>outline</code>, <code>editorial</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
