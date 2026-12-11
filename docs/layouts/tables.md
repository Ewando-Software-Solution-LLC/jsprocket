# Tables

<p class="lead">Pricing and comparison cards with a highlighted plan.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/tables">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Pricing tables</li><li>Comparison of plans or packages</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/tables-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Pricing Cards</strong> <code>default</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Tables</strong>.</li><li>One entry per plan: title = plan name, fields <em>Price</em> and <em>Price Suffix</em> (e.g. “/ month”), <em>Features</em> with one feature per line.</li><li>Start a feature line with <code>-</code> to show it as “not included”.</li><li>Switch on <em>Highlight</em> for the recommended plan and add a <em>Badge</em> such as “Popular”.</li></ol>

<a id="guide-the-highlighted-plan"></a>

## The highlighted plan
<p>A highlighted plan gets a frame in the button colour, a larger card and – if you fill in the field <em>Badge</em> – a label on its upper edge. The buttons of the other plans are then only outlined, so the recommended one stands out. Without a highlighted plan all buttons are filled.</p>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/tables">demo page</a>.</p><figure><img src="../img/shots/tables-default-light.webp" width="1200" height="507" loading="lazy" decoding="async" alt="Pricing Cards – design Light"><figcaption>Pricing Cards – design Light</figcaption></figure><figure><img src="../img/shots/tables-default-dark.webp" width="1200" height="507" loading="lazy" decoding="async" alt="Pricing Cards – design Dark"><figcaption>Pricing Cards – design Dark</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Display mode</strong></td><td>Grid · Slider</td><td>Grid</td><td></td></tr><tr><td><strong>Columns</strong></td><td>1 · 2 · 3 · 4 · 5</td><td>3</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Alignment</strong></td><td>Centre · Left</td><td>Centre</td><td></td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Hide</td><td></td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Price size</strong></td><td>Normal · Small · Large</td><td>Normal</td><td></td></tr><tr><td><strong>Feature icons</strong></td><td>Check / cross in circle · Check / cross only · Hide</td><td>Check / cross in circle</td><td></td></tr><tr><td><strong>Move complete groups</strong></td><td>No · Yes</td><td>Yes</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Loop navigation</strong></td><td>No · Yes</td><td>No</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Arrows</strong></td><td>Hide · Show</td><td>Show</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>Hide · Show</td><td>Show</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Change every … seconds</strong></td><td>Number 1–120</td><td>6</td><td>How long an entry is shown, 1 to 120 seconds. <span class="muted">(only shown when it has an effect)</span></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Price</strong></td><td></td></tr><tr><td><strong>Price Suffix</strong></td><td></td></tr><tr><td><strong>Features</strong></td><td>One feature per line. Start a line with - for a feature that is not included.</td></tr><tr><td><strong>Badge</strong></td><td></td></tr><tr><td><strong>Highlight</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>The link of the entry becomes the button of the plan.</li><li>A price such as “Call” or “On request” is fine – the field is free text.</li><li>Switch on <em>Image</em> in the options of the layout to show the pictures on top of the cards. Keep the important part of the picture near the centre.</li><li>The presentation <em>Slider</em> shows the plans in a row to scroll through.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/tables/&lt;theme&gt;.php</code> (themes: <code>default</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
