# Headlines

<p class="lead">A news ticker with slide, fade or continuous scrolling.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/headlines">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>A news ticker below the header</li><li>Short announcements</li><li>The latest articles in one line</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/headlines-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Default</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/headlines-light.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Newsroom</strong> <code>light</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Headlines</strong> and choose the theme Default or Newsroom. Entries need only a title and a link; with Joomla articles as source (Pro) everything is filled automatically.</li><li>Choose the animation: slide, fade or marquee (continuous scrolling).</li><li>Optionally add a label in front (e.g. “News”) and the date.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/headlines">demo page</a>.</p><figure><img src="../img/shots/headlines-default-light.webp" width="1200" height="92" loading="lazy" decoding="async" alt="Default – design Light"><figcaption>Default – design Light</figcaption></figure><figure><img src="../img/shots/headlines-default-dark.webp" width="1200" height="92" loading="lazy" decoding="async" alt="Default – design Dark"><figcaption>Default – design Dark</figcaption></figure><figure><img src="../img/shots/headlines-light-light.webp" width="1200" height="104" loading="lazy" decoding="async" alt="Newsroom – design Light"><figcaption>Newsroom – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Label</strong></td><td>Text</td><td>–</td><td>Text in front of the headlines. Leave empty for no label.</td></tr><tr><td><strong>Animation</strong></td><td>Slide up · Fade · Continuous band</td><td>Slide up</td><td></td></tr><tr><td><strong>Change every … seconds</strong></td><td>Number 1–120</td><td>6</td><td>How long an entry is shown, 1 to 120 seconds. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Speed</strong></td><td>Slow · Normal · Fast</td><td>Normal</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Date</strong></td><td>Hide · Show</td><td>Hide</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>The marquee stops on hover and has a pause button. Visitors with “reduce motion” see the headlines one after another without scrolling.</li><li>On phones the date is hidden, so the headline has enough space. Very long headlines are shortened.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/headlines/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>light</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
