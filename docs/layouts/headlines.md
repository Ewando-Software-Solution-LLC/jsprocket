
# Headlines

<p class="lead">Compact news ticker that cycles through headlines.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/headlines">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>A news ticker below the header</li><li>Short announcements</li><li>The latest articles in one line</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/headlines-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Default</strong> <code>default</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Headlines</strong>. Entries need only a title and a link; with Joomla articles as source everything is filled automatically.</li><li>Choose the animation: slide, fade or marquee (continuous scrolling).</li><li>Optionally add a label in front (e.g. “News”) and the date.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/headlines">demo page “Headlines”</a> – open it to try them live.</p><figure><img src="../img/shots/headlines-26.webp" width="1232" height="84" loading="lazy" decoding="async" alt="Slide with date and arrows – Mode “Slide up”, label “News”, date shown, previous/next and pause."><figcaption><strong>Slide with date and arrows</strong> – Mode “Slide up”, label “News”, date shown, previous/next and pause.</figcaption></figure><figure><img src="../img/shots/headlines-27.webp" width="1232" height="84" loading="lazy" decoding="async" alt="Fade – Mode “Fade”, no arrows, no date."><figcaption><strong>Fade</strong> – Mode “Fade”, no arrows, no date.</figcaption></figure><figure><img src="../img/shots/headlines-28.webp" width="1232" height="95" loading="lazy" decoding="async" alt="Marquee – Mode “Marquee”: runs continuously, pauses on hover and focus."><figcaption><strong>Marquee</strong> – Mode “Marquee”: runs continuously, pauses on hover and focus.</figcaption></figure><figure><img src="../img/shots/headlines-29.webp" width="1232" height="84" loading="lazy" decoding="async" alt="Latest articles – Source “Joomla articles”, slide mode with date."><figcaption><strong>Latest articles</strong> – Source “Joomla articles”, slide mode with date.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Label</strong></td><td>Text</td><td>–</td><td>Text in front of the headlines. Leave empty for no label.</td></tr><tr><td><strong>Animation</strong></td><td>Slide up · Fade · Continuous band</td><td>Slide up</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 2–60</td><td>5</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Speed</strong></td><td>Slow · Normal · Fast</td><td>Normal</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Date</strong></td><td>Hide · Show</td><td>Hide</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>The marquee stops on hover and has a pause button. Visitors with “reduce motion” see the headlines one after another without scrolling.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/headlines/&lt;theme&gt;.php</code> (themes: <code>default</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
