
# Mosaic

<p class="lead">Filterable cards or image galleries with grid or Masonry placement and optional image pop-ups.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/mosaic">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Portfolios and references with a filter</li><li>Blog overviews with tags</li><li>Image walls with different tile sizes</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/mosaic-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/mosaic-gallery.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Gallery (image tiles)</strong> <code>gallery</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Mosaic</strong>. Theme <em>Cards</em> shows image, title and text; theme <em>Gallery</em> shows image tiles.</li><li>Give the entries tags: Joomla tags and/or <em>Own Keywords</em> (comma-separated). With Joomla articles as source the article tags are used.</li><li>Switch on the tag filter and, if wanted, sorting and “Load more” (<em>Entries per View</em>).</li><li>Gallery theme: the field <em>Tile Size</em> per entry makes tiles wide, tall or big.</li></ol>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/mosaic">demo page “Mosaic”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-15"></a>

### Cards with filter, sorting and load more

<p>Theme “Cards”, 3 columns, 4:3, filter by own keywords, sort by title or date, six tiles per step.</p><figure class="narrow"><img src="../img/shots/mosaic-15.webp" width="1232" height="1383" loading="lazy" decoding="async" alt="Cards with filter, sorting and load more"><figcaption>Cards with filter, sorting and load more</figcaption></figure>

<a id="example-16"></a>

### Masonry gallery

<p>Theme “Gallery”, masonry with original image ratios, 4 columns, filter on.</p><figure><img src="../img/shots/mosaic-16.webp" width="1232" height="760" loading="lazy" decoding="async" alt="Masonry gallery"><figcaption>Masonry gallery</figcaption></figure>

<a id="example-17"></a>

### Tile grid with big, wide and tall tiles

<p>Theme “Gallery”, square grid; the tile size is set per entry.</p><figure><img src="../img/shots/mosaic-17.webp" width="1232" height="884" loading="lazy" decoding="async" alt="Tile grid with big, wide and tall tiles"><figcaption>Tile grid with big, wide and tall tiles</figcaption></figure>

<a id="example-18"></a>

### Articles with Joomla tags

<p>Source “Joomla articles”: the filter uses the Joomla tags of the articles.</p><figure class="narrow"><img src="../img/shots/mosaic-18.webp" width="1232" height="1235" loading="lazy" decoding="async" alt="Articles with Joomla tags"><figcaption>Articles with Joomla tags</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Lightbox</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Columns</strong></td><td>2 · 3 · 4 · 5 · 6</td><td>3</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Arrangement</strong></td><td>Grid · Masonry</td><td>Grid</td><td>Grid: tiles of equal height. Masonry: tiles keep their natural height. The gallery theme always uses the grid.</td></tr><tr><td><strong>Image Ratio</strong></td><td>Original · 1:1 · 4:3 · 3:2 · 16:9 · 3:4</td><td>4:3</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Tag Filter</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Only These Tags</strong></td><td>Text</td><td>–</td><td>Comma-separated. Leave empty to use all tags of the entries. <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Sorting</strong></td><td>Hide · Show</td><td>Hide</td><td>Lets visitors sort by title or date.</td></tr><tr><td><strong>Entries per View</strong></td><td>Number 0–</td><td>0</td><td>Number of entries shown first. Further entries appear with the button Load More. 0 = show all.</td></tr><tr><td><strong>Tags on Cards</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Tile Size (Mosaic)</strong></td><td>Wide = 2 columns, tall = 2 rows (gallery theme), big = both.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li><em>Only These Tags</em> limits the filter buttons to a few tags, e.g. “Web, Print, Branding”.</li><li>Filtering and sorting run in the browser with a smooth animation; “Load more” loads no new page.</li><li>Gallery opens pictures in the image lightbox by default; the Gallery lightbox option can disable it. Next/previous follows the currently visible filtered pictures. Cards need real article or destination links; empty links and # placeholders do not create a usable button.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/mosaic/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>gallery</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
