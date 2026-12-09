
# Accordion

<p class="lead">Collapsible content for FAQs and articles, with Accordion, Cards, Lines and Accent designs.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/lists">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>FAQ pages</li><li>Service descriptions</li><li>A list of the latest articles that open on click</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/lists-accordion.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accordion</strong> <code>accordion</code></figcaption></figure><figure><img src="../img/themes/lists-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Separate cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/lists-lines.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Lines</strong> <code>lines</code></figcaption></figure><figure><img src="../img/themes/lists-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent stripe</strong> <code>accent</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Accordion</strong> (theme Accordion).</li><li>Add entries: title = question or heading, text = answer. Images are optional.</li><li>Decide whether the first entry is open and whether several entries may be open at the same time.</li></ol>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/lists">demo page “Accordion”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-11"></a>

### Accordion with image on the left

<p>First entry open, heading h3, image left.</p><figure><img src="../img/shots/lists-11.webp" width="1232" height="735" loading="lazy" decoding="async" alt="Accordion with image on the left"><figcaption>Accordion with image on the left</figcaption></figure>

<a id="example-12"></a>

### Accordion with image on the right

<p>All entries closed, heading h4, image right.</p><figure><img src="../img/shots/lists-12.webp" width="1232" height="414" loading="lazy" decoding="async" alt="Accordion with image on the right"><figcaption>Accordion with image on the right</figcaption></figure>

<a id="example-13"></a>

### FAQ – text only

<p>Images and buttons hidden with the display options.</p><figure><img src="../img/shots/lists-13.webp" width="1232" height="414" loading="lazy" decoding="async" alt="FAQ – text only"><figcaption>FAQ – text only</figcaption></figure>

<a id="example-14"></a>

### Latest articles

<p>Source “Joomla articles”, image on top, text shortened to 160 characters.</p><figure class="narrow"><img src="../img/shots/lists-14.webp" width="1232" height="1482" loading="lazy" decoding="async" alt="Latest articles"><figcaption>Latest articles</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>First Entry Open</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Allow Several Open</strong></td><td>No · Yes</td><td>No</td><td>Entries stay open when another one is opened.</td></tr><tr><td><strong>Image Position</strong></td><td>Top · Left · Right</td><td>Left</td><td></td></tr><tr><td><strong>Title</strong></td><td>h2 · h3 · h4 · h5 · h6</td><td>h3</td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Choose the heading level (h2–h6) so it fits the headings around the widget – important for accessibility and SEO.</li><li>For a plain FAQ switch off <em>Image</em> and <em>Link Button</em> under Display.</li><li>Choose Accordion, Cards, Lines or Accent as the theme. They share the accordion behaviour; the new themes change the visual treatment.</li><li>For a dark FAQ choose a dark scheme, then use preset or custom colours. The heading hierarchy and open/multiple-open settings still apply.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/lists/&lt;theme&gt;.php</code> (themes: <code>accordion</code>, <code>cards</code>, <code>lines</code>, <code>accent</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
