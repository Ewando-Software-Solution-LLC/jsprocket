
# Quotes

<p class="lead">Testimonials and quotes. Text = quote, title = name, subtitle = role or company, image = photo.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/quotes">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Customer testimonials</li><li>Reviews with star ratings</li><li>Quotes of team members</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/quotes-carousel.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Carousel</strong> <code>carousel</code></figcaption></figure><figure><img src="../img/themes/quotes-grid.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Grid</strong> <code>grid</code></figcaption></figure><figure><img src="../img/themes/quotes-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Testimonial cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/quotes-bubble.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Speech bubbles</strong> <code>bubble</code></figcaption></figure><figure><img src="../img/themes/quotes-editorial.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Editorial</strong> <code>editorial</code></figcaption></figure><figure><img src="../img/themes/quotes-spotlight.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Spotlight</strong> <code>spotlight</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Quotes</strong>: carousel or grid.</li><li>One entry per quote: text = quote, title = name, subtitle = role or company, image = photo, field <em>Rating</em> = 1–5 stars.</li></ol>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/quotes">demo page “Quotes”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-36"></a>

### Carousel with photo and rating

<p>One quote per slide, autoplay, arrows and indicators.</p><figure><img src="../img/shots/quotes-36.webp" width="1232" height="374" loading="lazy" decoding="async" alt="Carousel with photo and rating"><figcaption>Carousel with photo and rating</figcaption></figure>

<a id="example-37"></a>

### Two quotes per slide

<p>No autoplay, no rating, no photos.</p><figure><img src="../img/shots/quotes-37.webp" width="1232" height="317" loading="lazy" decoding="async" alt="Two quotes per slide"><figcaption>Two quotes per slide</figcaption></figure>

<a id="example-38"></a>

### Grid

<p>Three quotes side by side.</p><figure><img src="../img/shots/quotes-38.webp" width="1232" height="325" loading="lazy" decoding="async" alt="Grid"><figcaption>Grid</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Presentation</strong></td><td>Carousel · Grid</td><td>Carousel</td><td>Choose carousel or grid for the new visual designs. The original Carousel and Grid themes keep their own presentation.</td></tr><tr><td><strong>Quotes per View</strong></td><td>1 · 2 · 3</td><td>1</td><td>Carousel: quotes per slide. Grid: number of columns.</td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>7</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Rating Stars</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Alignment</strong></td><td>Follow design · Left · Centre</td><td>Follow design</td><td></td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Portrait shape</strong></td><td>Round · Rounded · Square</td><td>Round</td><td></td></tr><tr><td><strong>Portrait size</strong></td><td>Normal · Small · Large</td><td>Normal</td><td></td></tr><tr><td><strong>Decorative quotation mark</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Rating (Quotes)</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Square photos (e.g. 300 × 300 pixels) look best; they are shown round.</li><li>Choose Carousel or Grid, or the newer Cards, Bubble, Editorial and Spotlight themes. Design choices do not change the stored quote or author fields.</li><li>Use the palette and layout-specific colours for readable cards, author details and ratings on light or dark pages.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/quotes/&lt;theme&gt;.php</code> (themes: <code>carousel</code>, <code>grid</code>, <code>cards</code>, <code>bubble</code>, <code>editorial</code>, <code>spotlight</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
