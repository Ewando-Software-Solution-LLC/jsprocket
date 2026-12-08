
# Gallery

<p class="lead">Image gallery as grid or masonry with lightbox and “load more”. Pictures from own entries or a folder.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/gallery">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Photo galleries with a lightbox</li><li>All pictures of a folder without typing anything</li><li>Masonry walls</li></ul><p><strong>Content sources:</strong> Own Entries, Image Folder, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/gallery-grid.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Grid (tile sizes)</strong> <code>grid</code></figcaption></figure><figure><img src="../img/themes/gallery-masonry.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Masonry (original proportions)</strong> <code>masonry</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Gallery</strong>: theme Grid (tiles in a fixed ratio, with tile sizes) or Masonry (original proportions).</li><li>Source <em>Image Folder</em>: choose a folder inside <code>/images</code> – every picture in it is shown, new pictures appear automatically. Source <em>Own Entries</em>: pictures with title and text.</li><li>Set columns, spacing, hover effect and whether the lightbox is used.</li><li>“Load more”: set <em>Pictures Shown</em> (e.g. 12) and <em>Pictures per “Load more”</em> (e.g. 6).</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/gallery">demo page “Gallery”</a> – open it to try them live.</p><figure class="narrow"><img src="../img/shots/gallery-39.webp" width="1232" height="1190" loading="lazy" decoding="async" alt="Grid with tile sizes – own entries – Theme “Grid”, 4 columns, 4:3. Single pictures are big, wide or tall. Titles appear on hover; title and text are shown in the lightbox."><figcaption><strong>Grid with tile sizes – own entries</strong> – Theme “Grid”, 4 columns, 4:3. Single pictures are big, wide or tall. Titles appear on hover; title and text are shown in the lightbox.</figcaption></figure><figure><img src="../img/shots/gallery-40.webp" width="1232" height="660" loading="lazy" decoding="async" alt="Masonry from a folder with “load more” – Source “Image folder” (images/jps-demo-gallery). 12 pictures at first, 8 more per click. No texts – folder galleries only show the pictures."><figcaption><strong>Masonry from a folder with “load more”</strong> – Source “Image folder” (images/jps-demo-gallery). 12 pictures at first, 8 more per click. No texts – folder galleries only show the pictures.</figcaption></figure><figure class="narrow"><img src="../img/shots/gallery-41.webp" width="1232" height="1076" loading="lazy" decoding="async" alt="Square grid from a folder, no spacing – 6 columns, 1:1, no gaps, black and white until hover, 18 pictures at first, 6 more per click."><figcaption><strong>Square grid from a folder, no spacing</strong> – 6 columns, 1:1, no gaps, black and white until hover, 18 pictures at first, 6 more per click.</figcaption></figure><figure><img src="../img/shots/gallery-42.webp" width="1232" height="924" loading="lazy" decoding="async" alt="Masonry with captions – 3 columns, large spacing, captions always visible, 6 pictures at first."><figcaption><strong>Masonry with captions</strong> – 3 columns, large spacing, captions always visible, 6 pictures at first.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>2 · 3 · 4 · 5 · 6</td><td>4</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Image Ratio</strong></td><td>1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3</td><td>1:1</td><td>Only for the grid theme. Masonry always keeps the proportions of the pictures.</td></tr><tr><td><strong>Spacing</strong></td><td>None · Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Pictures Shown</strong></td><td>Number 0–</td><td>0</td><td>Number of pictures shown at first. More can be revealed with the “Load more” button. 0 = show all.</td></tr><tr><td><strong>Pictures per “Load more”</strong></td><td>Number 0–</td><td>0</td><td>How many pictures each click reveals. 0 = same as “Pictures Shown”. <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Lightbox</strong></td><td>No · Yes</td><td>Yes</td><td>A click on a picture opens it large in a popup where visitors can browse through the gallery.</td></tr><tr><td><strong>Text in Lightbox</strong></td><td>Hide · Show</td><td>Show</td><td>Shows title and text of the entry below the large picture (not for folder galleries). <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Title on Picture</strong></td><td>None · On hover · Always</td><td>On hover</td><td>Title and subtitle of own entries on the picture. Folder galleries never show texts.</td></tr><tr><td><strong>Hover Effect</strong></td><td>Zoom · Grayscale to Colour · Darken · None</td><td>Zoom</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Tile Size (Mosaic)</strong></td><td>Only for the grid theme: wide = 2 columns, tall = 2 rows, big = 2 × 2.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Folder galleries never show texts; the file name is used as alt text. For important pictures use own entries with a real description.</li><li>The lightbox works with arrow keys, Escape and swiping.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/gallery/&lt;theme&gt;.php</code> (themes: <code>grid</code>, <code>masonry</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
