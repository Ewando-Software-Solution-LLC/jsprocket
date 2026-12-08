
# Tables

<p class="lead">Pricing and comparison tables with a highlighted entry.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/tables">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Pricing tables</li><li>Comparison of plans or packages</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/tables-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Pricing Cards</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/tables-minimal.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Minimal</strong> <code>minimal</code></figcaption></figure><figure><img src="../img/themes/tables-header.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Coloured header</strong> <code>header</code></figcaption></figure><figure><img src="../img/themes/tables-outline.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Outlined</strong> <code>outline</code></figcaption></figure><figure><img src="../img/themes/tables-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Soft gradient</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Tables</strong>.</li><li>One entry per plan: title = plan name, fields <em>Price</em> and <em>Price Suffix</em> (e.g. “/ month”), <em>Features</em> with one feature per line.</li><li>Start a feature line with <code>-</code> to show it as “not included”.</li><li>Switch on <em>Highlight</em> for the recommended plan and add a <em>Badge</em> such as “Popular”.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/tables">demo page “Tables”</a> – open it to try them live.</p><figure><img src="../img/shots/tables-30.webp" width="1232" height="629" loading="lazy" decoding="async" alt="Three columns with highlighted plan – Centered, the middle plan is highlighted and has a badge."><figcaption><strong>Three columns with highlighted plan</strong> – Centered, the middle plan is highlighted and has a badge.</figcaption></figure><figure><img src="../img/shots/tables-31.webp" width="1232" height="768" loading="lazy" decoding="async" alt="Four columns with images, left aligned – Image on top, text aligned left."><figcaption><strong>Four columns with images, left aligned</strong> – Image on top, text aligned left.</figcaption></figure><figure><img src="../img/shots/tables-32.webp" width="1232" height="629" loading="lazy" decoding="async" alt="Two columns – Simple comparison of two plans."><figcaption><strong>Two columns</strong> – Simple comparison of two plans.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>2 · 3 · 4 · 5</td><td>3</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Alignment</strong></td><td>Centre · Left</td><td>Centre</td><td></td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Hide</td><td></td></tr><tr><td><strong>Featured plan</strong></td><td>Follow design · Accent border · Tinted surface · Filled contrast surface</td><td>Follow design</td><td>Appearance of entries marked as highlighted. Their content and price remain unchanged.</td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Price size</strong></td><td>Normal · Small · Large</td><td>Normal</td><td></td></tr><tr><td><strong>Feature icons</strong></td><td>Check / cross in circle · Check / cross only · Hide</td><td>Check / cross in circle</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Price (Tables)</strong></td><td></td></tr><tr><td><strong>Price Suffix</strong></td><td></td></tr><tr><td><strong>Features</strong></td><td>One feature per line. Start a line with - for a feature that is not included.</td></tr><tr><td><strong>Badge</strong></td><td></td></tr><tr><td><strong>Highlight</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>The link of the entry becomes the button of the plan.</li><li>A price such as “Call” or “On request” is fine – the field is free text.</li><li>Recent versions add Minimal, Coloured header, Outline and Gradient designs to the pricing cards. Highlight style, content padding, price size and feature icons can be adjusted separately.</li><li>Custom colours include prices, header, badges, included/missing feature icons and the highlighted card. The highlight is a presentation choice, not a different subscription product.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/tables/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>minimal</code>, <code>header</code>, <code>outline</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
