# Widgets & entries

<p class="lead">A <strong>widget</strong> is one block of content with one layout, for example “Customer quotes” as a carousel. It holds its entries (or the settings of another content source), its options and its link to a module.</p>

<a id="list"></a>

## The widget list
<p><strong>Components → JSprocket</strong> lists all widgets with status, title, layout (with a preview of the theme), shortcode and module. The copy button next to the shortcode puts it on the clipboard. Use the filters to find widgets by layout, source, status, access or language; the note field (e.g. “Home page”) is searchable too.</p>

<a id="tab-widget"></a>

## Tab “Widget”
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Field</th><th scope="col">Meaning</th></tr></thead>
<tbody>
<tr><td>Title</td><td>Name of the widget in the backend and – if shown – title of its module.</td></tr>
<tr><td>Layout</td><td>Slider, tabs, gallery … Changing the layout reloads the form with the options of the new layout. Entries are kept.</td></tr>
<tr><td>Theme</td><td>How the layout is arranged, chosen with preview pictures. Colours are set separately in the tab <em>Design</em>.</td></tr>
<tr><td>Content source</td><td><em>Own entries</em>, <em>Image folder</em> or a source of JSprocket Pro – only the sources that make sense for the layout are offered. See <a href="sources.md">Content sources</a>.</td></tr>
<tr><td>Status, Access, Language, Note</td><td>As everywhere in Joomla. Access and language are respected when the widget is shown.</td></tr>
</tbody></table></div></div>

<a id="tab-content"></a>

## Tab “Content”
<p>With the source <em>Own entries</em> you add, remove and sort the entries here (drag them by the handle). With any other source this tab holds the settings of that source (folder, categories, feed address …).</p>

<a id="entry-fields"></a>

### Fields of an entry
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Field</th><th scope="col">Used for</th></tr></thead>
<tbody>
<tr><td>Title</td><td>Heading of the slide, tab, card … Some layouts use it differently, e.g. the name of the person in <em>Quotes</em> or the tooltip in <em>Icon Nav</em>.</td></tr>
<tr><td>Subtitle</td><td>Small line above or below the title (role, category, date text).</td></tr>
<tr><td>Image</td><td>Chosen with the Joomla media manager. Width and height are stored, so the page does not jump while loading.</td></tr>
<tr><td>Image description (alt text)</td><td>Describes the picture for screen readers and search engines. Leave it empty only for purely decorative pictures.</td></tr>
<tr><td>Text</td><td>Editor field; content plugins run on it if <em>Run content plugins</em> is on.</td></tr>
<tr><td>Link URL, Link text, Open link</td><td>Button or link of the entry. Link text empty = no button in most layouts. “New window” adds <code>rel="noopener"</code>.</td></tr>
<tr><td>Joomla tags, Own keywords</td><td>Used as filters in <em>Slider</em>, <em>Mosaic</em> and <em>Portfolio</em>.</td></tr>
<tr><td>Start date, End date</td><td>Used by <em>Events</em>, <em>Headlines</em> (date) and <em>Timeline</em>.</td></tr>
<tr><td>Preview image</td><td>In <em>Video</em> and <em>Map</em> the image is the preview picture, shown until the visitor loads the video or map.</td></tr>
<tr><td>Status</td><td>Unpublished entries are kept but not shown.</td></tr>
<tr><td>Layout fields</td><td>Some layouts add fields, e.g. price and features (Tables), rating (Quotes), icon (Tabs, Icon Nav), number (Counter). Icons are chosen from a list, see <a href="#icons">Choosing an icon</a>. The fields are listed on the page of each layout.</td></tr>
</tbody></table></div></div>

<p>Each layout shows only the fields it uses. The number field of <em>Counter</em>, for example, comes without an image.</p>

<a id="icons"></a>

### Choosing an icon
<p>Click <strong>Choose icon</strong> to open the list. <em>Popular</em> holds a selection, <em>All</em>, <em>Outline</em> and <em>Brands</em> the complete Font Awesome Free set that Joomla ships (about 2,000 icons). Type a word such as “phone” to search all of them. <em>Remove</em> clears the icon.</p>

<a id="tab-display"></a>

## Tab “Display”
<p>Layout options (columns, autoplay, height …) followed by the options every layout has: number of entries, text length, image/title/button on or off, the heading level and scroll effects. Options that have no effect with the chosen theme are hidden. Details: <a href="display.md">Display, design &amp; effects</a>.</p>

<a id="tab-design"></a>

## Tab “Design”
<p>One choice: the site default, Light, Dark or Custom. Below it you set the corners and what happens when the mouse is over a card. Details: <a href="display.md">Display, design &amp; effects</a>.</p>

<a id="tab-module"></a>

## Tab “Module”
<p>Every widget can have one module. Choose a position and the menu items – JSprocket creates and updates the module for you. Details: <a href="placing.md">Module &amp; shortcode</a>.</p>
