
# Icon Nav

<p class="lead">Icon buttons fixed at the left or right window edge, with a tooltip – for contact, social media or jump links.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/iconnav">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Phone, e-mail and social media always at hand</li><li>Quick links to important pages</li><li>“Back to top” button</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/iconnav-buttons.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Single buttons</strong> <code>buttons</code></figcaption></figure><figure><img src="../img/themes/iconnav-bar.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Joined bar at the edge</strong> <code>bar</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Icon Nav</strong>: single buttons or a joined bar at the edge.</li><li>One entry per button: title (shown as tooltip and read by screen readers), field <em>Icon</em>, link (<code>tel:</code>, <code>mailto:</code>, a page or an anchor such as <code>#contact</code>).</li><li>Choose the window edge, vertical position, size, shape and colours.</li><li>Put the widget into any module position on the pages where it should appear – the bar always sits at the window edge.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/iconnav">demo page “Icon Nav”</a> – open it to try them live.</p><figure><img src="../img/shots/iconnav-67.webp" width="720" height="420" loading="lazy" decoding="async" alt="Single buttons on the left – Theme “Single buttons”: rounded dark buttons with some space to the edge, accent colour on hover. Links to phone, e-mail, a page and the blog."><figcaption><strong>Single buttons on the left</strong> – Theme “Single buttons”: rounded dark buttons with some space to the edge, accent colour on hover. Links to phone, e-mail, a page and the blog.</figcaption></figure><figure><img src="../img/shots/iconnav-68.webp" width="720" height="420" loading="lazy" decoding="async" alt="Joined bar on the right – Theme “Joined bar”: one bar attached to the right edge, own colours (dark blue, orange on hover), placed at 40% of the window height."><figcaption><strong>Joined bar on the right</strong> – Theme “Joined bar”: one bar attached to the right edge, own colours (dark blue, orange on hover), placed at 40% of the window height.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Window edge</strong></td><td>Left · Right</td><td>Left</td><td></td></tr><tr><td><strong>Vertical position (%)</strong></td><td>Number 5–95</td><td>50</td><td>Middle of the bar in percent of the window height: 50 = centred, 30 = upper third.</td></tr><tr><td><strong>Size</strong></td><td>Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Shape</strong></td><td>Rounded · Square · Round</td><td>Rounded</td><td></td></tr><tr><td><strong>Background</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Icon colour</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Background on hover</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Icon colour on hover</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Tooltips</strong></td><td>Hide · Show</td><td>Show</td><td>Shows the title of the entry next to the button on hover and keyboard focus. Hidden tooltips are still read by screen readers.</td></tr><tr><td><strong>Hide on small screens</strong></td><td>Always show · Hide on phones · Hide on phones and tablets</td><td>Always show</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Icon</strong></td><td>Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla).</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Entries without a link are not shown.</li><li>Keep enough contrast between background and icon colour (at least 3:1).</li><li>On phones the bar can be hidden (<em>Hide on small screens</em>), so it does not cover the text.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/iconnav/&lt;theme&gt;.php</code> (themes: <code>buttons</code>, <code>bar</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
