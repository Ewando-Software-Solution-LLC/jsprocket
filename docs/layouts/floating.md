
# Floating Buttons

<p class="lead">Coloured buttons at the window edge: only the icon is visible, on hover the button slides out with its text.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/floating">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>A contact button that is always visible</li><li>Call, WhatsApp or newsletter buttons</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/floating-slide.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Slide out from the edge</strong> <code>slide</code></figcaption></figure><figure><img src="../img/themes/floating-expand.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Round, grow into a pill</strong> <code>expand</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Floating Buttons</strong>: slide out from the edge, or round buttons that grow into a pill.</li><li>One entry per button: title = text, icon, link and – if wanted – an own <em>Button colour</em>.</li><li>Set the width when open, the window edge and the vertical position.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/floating">demo page “Floating Buttons”</a> – open it to try them live.</p><figure><img src="../img/shots/floating-69.webp" width="720" height="420" loading="lazy" decoding="async" alt="Slide out on the right – Theme “Slide out from the edge”: attached to the right edge, 240 pixels wide when open. One colour per button (accent colour, green, orange)."><figcaption><strong>Slide out on the right</strong> – Theme “Slide out from the edge”: attached to the right edge, 240 pixels wide when open. One colour per button (accent colour, green, orange).</figcaption></figure><figure><img src="../img/shots/floating-70.webp" width="720" height="420" loading="lazy" decoding="async" alt="Round buttons on the left – Theme “Round, grow into a pill”: small round buttons with some space to the edge, they grow to 200 pixels. Hidden on phones."><figcaption><strong>Round buttons on the left</strong> – Theme “Round, grow into a pill”: small round buttons with some space to the edge, they grow to 200 pixels. Hidden on phones.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Window edge</strong></td><td>Left · Right</td><td>Right</td><td></td></tr><tr><td><strong>Vertical position (%)</strong></td><td>Number 5–95</td><td>50</td><td>Middle of the bar in percent of the window height: 50 = centred, 30 = upper third.</td></tr><tr><td><strong>Size</strong></td><td>Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Width when open (px)</strong></td><td>Number 140–480</td><td>240</td><td>Width of a button with its text, 140–480 pixels.</td></tr><tr><td><strong>Button colour</strong></td><td>Colour (empty = default)</td><td>–</td><td>Default for all buttons (empty = accent colour of the template). Every entry can have its own colour.</td></tr><tr><td><strong>Text and icon colour</strong></td><td>Colour (empty = default)</td><td>#ffffff</td><td></td></tr><tr><td><strong>Hide on small screens</strong></td><td>Always show · Hide on phones · Hide on phones and tablets</td><td>Always show</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Icon</strong></td><td>Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla).</td></tr><tr><td><strong>Button colour</strong></td><td>Own colour for this button (Floating Buttons). Empty = button colour of the widget.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>On touch screens the first tap opens the button and the second tap follows the link.</li><li>White text needs a dark button: choose colours with a contrast of at least 4.5:1.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/floating/&lt;theme&gt;.php</code> (themes: <code>slide</code>, <code>expand</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
