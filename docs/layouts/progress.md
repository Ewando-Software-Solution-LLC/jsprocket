# Progress bars

<p class="lead">Percentages as bars or rings, e.g. skills or ratings.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/progress">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Skills</li><li>Ratings and survey results</li><li>Project progress</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/progress-bars.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Bars</strong> <code>bars</code></figcaption></figure><figure><img src="../img/themes/progress-rings.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Rings</strong> <code>rings</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Progress</strong>: bars or rings.</li><li>One entry per value: title, field <em>Percent</em>, optional <em>Value text</em> (e.g. “4.8 / 5”) and colour.</li><li>Switch off <em>Background</em> to show only the bars or rings, without a card behind them.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/progress">demo page</a>.</p><figure><img src="../img/shots/progress-bars-light.webp" width="1200" height="519" loading="lazy" decoding="async" alt="Bars – design Light"><figcaption>Bars – design Light</figcaption></figure><figure><img src="../img/shots/progress-bars-dark.webp" width="1200" height="519" loading="lazy" decoding="async" alt="Bars – design Dark"><figcaption>Bars – design Dark</figcaption></figure><figure><img src="../img/shots/progress-rings-light.webp" width="1200" height="321" loading="lazy" decoding="async" alt="Rings – design Light"><figcaption>Rings – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Background</strong></td><td>No · Yes</td><td>Yes</td><td>No = only the bars or rings with their text, no card behind them.</td></tr><tr><td><strong>Columns</strong></td><td>Automatic · 1 · 2 · 3 · 4 · 5 · 6</td><td>Automatic</td><td>Automatic = bars one below the other, rings side by side (at most 4).</td></tr><tr><td><strong>Size</strong></td><td>Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Value</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Count-up animation</strong></td><td>None · Fast · Normal · Slow</td><td>Normal</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Percent</strong></td><td></td></tr><tr><td><strong>Value text</strong></td><td>Shown instead of the percentage, e.g. “4.8 / 5”.</td></tr><tr><td><strong>Colour</strong></td><td>Empty = accent colour.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>Bars and rings are announced as progress bars with their value by screen readers.</li><li>A longer value text inside a ring is set smaller automatically.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/progress/&lt;theme&gt;.php</code> (themes: <code>bars</code>, <code>rings</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
