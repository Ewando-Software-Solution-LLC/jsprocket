
# Dot Nav

<p class="lead">Dots at the window edge that jump to the sections of a page and show where the visitor is.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/dotnav">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>One-page sites</li><li>Long landing pages with sections</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/dotnav-dots.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Dots</strong> <code>dots</code></figcaption></figure><figure><img src="../img/themes/dotnav-lines.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Lines</strong> <code>lines</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Give every section of the page an id, e.g. <code>&lt;section id="about"&gt;</code> (article editor in code view, or the id field of a page builder section).</li><li>Create a widget with the layout <strong>Dot Nav</strong>: dots or lines.</li><li>One entry per section: title = name of the section (tooltip), link = the anchor, e.g. <code>#about</code>.</li><li>Keep <em>Highlight current section</em> on: the dot of the section in view is marked while scrolling.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/dotnav">demo page “Dot Nav”</a> – open it to try them live.</p><figure><img src="../img/shots/dotnav-71.webp" width="720" height="420" loading="lazy" decoding="async" alt="Dots on the right – Theme “Dots”: round dots on the right edge with a tooltip; the current section gets a larger dot in the accent colour."><figcaption><strong>Dots on the right</strong> – Theme “Dots”: round dots on the right edge with a tooltip; the current section gets a larger dot in the accent colour.</figcaption></figure><figure><img src="../img/shots/dotnav-72.webp" width="720" height="420" loading="lazy" decoding="async" alt="Lines on the left – Theme “Lines”: short dashes on the left edge, the current one is long. Tooltips are switched off here – the names are still read by screen readers."><figcaption><strong>Lines on the left</strong> – Theme “Lines”: short dashes on the left edge, the current one is long. Tooltips are switched off here – the names are still read by screen readers.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Window edge</strong></td><td>Left · Right</td><td>Right</td><td></td></tr><tr><td><strong>Vertical position (%)</strong></td><td>Number 5–95</td><td>50</td><td>Middle of the bar in percent of the window height: 50 = centred, 30 = upper third.</td></tr><tr><td><strong>Size</strong></td><td>Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Dot colour</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Colour of the current dot</strong></td><td>Colour (empty = default)</td><td>–</td><td>Empty = default (dark buttons, accent colour of the template on hover / for the current dot).</td></tr><tr><td><strong>Tooltips</strong></td><td>Hide · Show</td><td>Show</td><td>Shows the title of the entry next to the button on hover and keyboard focus. Hidden tooltips are still read by screen readers.</td></tr><tr><td><strong>Highlight current section</strong></td><td>No · Yes</td><td>Yes</td><td>Marks the dot of the section that is in view. Works for links to anchors on the same page, e.g. #about (the section needs id=&amp;quot;about&amp;quot;).</td></tr><tr><td><strong>Hide on small screens</strong></td><td>Always show · Hide on phones · Hide on phones and tablets</td><td>Hide on phones</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Five to eight dots are easy to use.</li><li>After a jump the section starts 5rem below the window top, so a sticky header does not cover the heading. Change it with <code>--jps-sn-scroll-offset</code> in your template CSS.</li><li>Hidden on phones by default, because there is little space at the edge of the screen.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/dotnav/&lt;theme&gt;.php</code> (themes: <code>dots</code>, <code>lines</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
