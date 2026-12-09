
# Headlines

<p class="lead">News tickers with slide, fade or continuous scrolling and five visual designs.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/headlines">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>A news ticker below the header</li><li>Short announcements</li><li>The latest articles in one line</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/headlines-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Default</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/headlines-light.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Light newsroom</strong> <code>light</code></figcaption></figure><figure><img src="../img/themes/headlines-dark.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Dark edition</strong> <code>dark</code></figcaption></figure><figure><img src="../img/themes/headlines-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outline</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/headlines-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Monochrome</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Headlines</strong>. Entries need only a title and a link; with Joomla articles as source everything is filled automatically.</li><li>Choose the animation: slide, fade or marquee (continuous scrolling).</li><li>Optionally add a label in front (e.g. “News”) and the date.</li></ol>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/headlines">demo page “Headlines”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-26"></a>

### Slide with date and arrows

<p>Mode “Slide up”, label “News”, date shown, previous/next and pause.</p>

<a id="example-27"></a>

### Fade

<p>Mode “Fade”, no arrows, no date.</p>

<a id="example-28"></a>

### Marquee

<p>Mode “Marquee”: runs continuously, pauses on hover and focus.</p>

<a id="example-29"></a>

### Latest articles

<p>Source “Joomla articles”, slide mode with date.</p>

<a id="example-79"></a>

### Light newsroom

<p>White with soft grey details, a clear label and quiet navigation.</p>

<a id="example-80"></a>

### Dark edition

<p>Charcoal with white text and subtle grey details.</p>

<a id="example-81"></a>

### Outline

<p>A fine grey border, a transparent surface and understated navigation.</p>

<a id="example-82"></a>

### Monochrome

<p>Black and white. A clean, continuous ticker for announcements and updates.</p>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Label</strong></td><td>Text</td><td>–</td><td>Text in front of the headlines. Leave empty for no label.</td></tr><tr><td><strong>Animation</strong></td><td>Slide up · Fade · Continuous band</td><td>Slide up</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>5</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Speed</strong></td><td>Slow · Normal · Fast</td><td>Normal</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Date</strong></td><td>Hide · Show</td><td>Hide</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>The marquee stops on hover and has a pause button. Visitors with “reduce motion” see the headlines one after another without scrolling.</li><li>Choose Default, Light newsroom, Dark edition, Outline or Monochrome. The historical theme identifier gradient now selects the neutral Monochrome design; existing widgets keep that identifier for compatibility.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/headlines/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>light</code>, <code>dark</code>, <code>outline</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
