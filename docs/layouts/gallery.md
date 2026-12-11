# Gallery

<p class="lead">Image gallery as a grid or in original proportions, with lightbox and “load more”. Pictures from own entries or a folder.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/gallery">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Photo galleries with a lightbox</li><li>All pictures of a folder without typing anything</li><li>Picture walls in which every picture keeps its proportions</li></ul><p><strong>Content sources:</strong> Own Entries, Image Folder, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/gallery-grid.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Grid (tile sizes)</strong> <code>grid</code></figcaption></figure><figure><img src="../img/themes/gallery-masonry.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Original proportions</strong> <code>masonry</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Gallery</strong>: theme Grid (tiles in a fixed ratio, with tile sizes) or Original proportions.</li><li>Source <em>Image Folder</em>: choose a folder inside <code>/images</code> – every picture in it is shown, new pictures appear automatically. Source <em>Own Entries</em>: pictures with title and text.</li><li>Set columns, spacing and whether the lightbox is used. The effect for the mouse over a picture is in the tab <strong>Design</strong>.</li><li>“Load more”: set <em>Pictures Shown</em> (e.g. 12) and <em>Pictures per “Load more”</em> (e.g. 6).</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/gallery">demo page</a>.</p><figure><img src="../img/shots/gallery-grid-light.webp" width="1200" height="906" loading="lazy" decoding="async" alt="Grid – design Light"><figcaption>Grid – design Light</figcaption></figure><figure><img src="../img/shots/gallery-grid-dark.webp" width="1200" height="906" loading="lazy" decoding="async" alt="Grid – design Dark"><figcaption>Grid – design Dark</figcaption></figure><figure><img src="../img/shots/gallery-masonry-light.webp" width="1200" height="432" loading="lazy" decoding="async" alt="Original proportions – design Light"><figcaption>Original proportions – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>2 · 3 · 4 · 5 · 6</td><td>4</td><td>Maximum number of columns. Fewer columns are used automatically when the space is narrow.</td></tr><tr><td><strong>Image Ratio</strong></td><td>1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3</td><td>1:1</td><td>Only for the grid theme. Masonry always keeps the proportions of the pictures. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Spacing</strong></td><td>None · Small · Medium · Large</td><td>Medium</td><td></td></tr><tr><td><strong>Pictures Shown</strong></td><td>Number 0–</td><td>0</td><td>Number of pictures shown at first. More can be revealed with the “Load more” button. 0 = show all.</td></tr><tr><td><strong>Pictures per “Load more”</strong></td><td>Number 0–</td><td>0</td><td>How many pictures each click reveals. 0 = same as “Pictures Shown”. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Lightbox</strong></td><td>No · Yes</td><td>Yes</td><td>A click on a picture opens it large in a popup where visitors can browse through the gallery.</td></tr><tr><td><strong>Text in Lightbox</strong></td><td>Hide · Show</td><td>Show</td><td>Shows title and text of the entry below the large picture (not for folder galleries). <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Title on Picture</strong></td><td>None · On hover · Always</td><td>On hover</td><td>Title and subtitle of own entries on the picture. Folder galleries never show texts.</td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Tile Size</strong></td><td>Only for the grid theme: wide = 2 columns, tall = 2 rows, big = 2 × 2.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>Folder galleries never show texts; the file name is used as alt text. For important pictures use own entries with a real description.</li><li>The lightbox works with arrow keys, Escape and swiping.</li><li>The gallery shows pictures only, so the designs Light and Dark look almost the same. For cards with text and tags use <a href="mosaic.md">Mosaic</a>.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/gallery/&lt;theme&gt;.php</code> (themes: <code>grid</code>, <code>masonry</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
