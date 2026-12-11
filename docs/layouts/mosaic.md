# Mosaic

<p class="lead">Cards with image, text, tags and link, with filter buttons for the tags.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/mosaic">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Portfolios and references with a filter</li><li>Blog overviews with tags</li><li>Joomla articles of several categories, sorted by the visitor</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/mosaic-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>default</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Mosaic</strong>.</li><li>Add your own entries with image, text, tags and link – or, with Pro, select <strong>Joomla articles</strong>: image, text and tags then come from the article, and the card links to it.</li><li>Give own entries tags: Joomla tags and/or <em>Own Keywords</em> (comma-separated).</li><li>Switch on the tag filter and, if wanted, sorting and “Load more” (<em>Entries per View</em>).</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/mosaic">demo page</a>.</p><figure class="narrow"><img src="../img/shots/mosaic-default-light.webp" width="1200" height="1068" loading="lazy" decoding="async" alt="Cards – design Light"><figcaption>Cards – design Light</figcaption></figure><figure class="narrow"><img src="../img/shots/mosaic-default-dark.webp" width="1200" height="1068" loading="lazy" decoding="async" alt="Cards – design Dark"><figcaption>Cards – design Dark</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>2 · 3 · 4 · 5 · 6</td><td>3</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Arrangement</strong></td><td>Grid · Masonry</td><td>Grid</td><td>Grid: tiles of equal height. Masonry: tiles keep their natural height.</td></tr><tr><td><strong>Image Ratio</strong></td><td>Original · 1:1 · 4:3 · 3:2 · 16:9 · 3:4</td><td>4:3</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Tag Filter</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Only These Tags</strong></td><td>Text</td><td>–</td><td>Comma-separated. Leave empty to use all tags of the entries. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Sorting</strong></td><td>Hide · Show</td><td>Hide</td><td>Lets visitors sort by title or date.</td></tr><tr><td><strong>Entries per View</strong></td><td>Number 0–</td><td>0</td><td>Number of entries shown first. Further entries appear with the button Load More. 0 = show all.</td></tr><tr><td><strong>Tags on Cards</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Tile Size</strong></td><td>Wide = 2 columns.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li><em>Only These Tags</em> limits the filter buttons to a few tags, e.g. “Web, Print, Branding”.</li><li>Filtering and sorting run in the browser with a smooth animation; “Load more” loads no new page.</li><li>The field <em>Tile Size</em> makes single cards two columns wide.</li><li>For pictures only, use the layout <a href="gallery.md">Gallery</a>.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/mosaic/&lt;theme&gt;.php</code> (themes: <code>default</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
