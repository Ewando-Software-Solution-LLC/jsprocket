
# Content sources

<p class="lead">The <strong>content source</strong> decides where the entries of a widget come from. Change it in the tab <em>Widget</em>; the layout and its options stay the same. The options of the chosen source are in the tab <em>Content</em>.</p>

<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Source</th><th scope="col">Edition</th><th scope="col">Good for</th></tr></thead>
<tbody>
<tr><td><a href="#custom">Own entries</a></td><td>JSprocket (free)</td><td>Content that exists only in this widget: slides, FAQs, prices, quotes, contact buttons. Every layout supports it.</td></tr>
<tr><td><a href="#folder">Image folder</a></td><td>JSprocket (free)</td><td>Galleries: every picture of a folder, without typing anything.</td></tr>
<tr><td><a href="#articles">Joomla articles</a></td><td><span class="pro">Pro</span></td><td>Blogs, news, portfolios – new articles appear by themselves.</td></tr>
<tr><td><a href="#categories">Joomla categories</a></td><td><span class="pro">Pro</span></td><td>Services or topics as tiles: each category with its image, description and link to the category page.</td></tr>
<tr><td><a href="#contacts">Joomla contacts</a></td><td><span class="pro">Pro</span></td><td>Team pages, contact persons.</td></tr>
<tr><td><a href="#tags">Tagged content</a></td><td><span class="pro">Pro</span></td><td>Everything about one topic: articles, contacts, categories with the same tag.</td></tr>
<tr><td><a href="#feed">RSS / JSON feed</a></td><td><span class="pro">Pro</span></td><td>News of another site or your own other sites.</td></tr>
</tbody></table></div></div>
<p>Each layout offers the sources that fit it: layouts with fields only own entries have (Counter, Map, Icon Nav …) offer only own entries, the image folder appears only in picture layouts. The page of every layout lists its sources. See all Pro sources in action on the <a href="https://demo.jsprocket.com/index.php/layouts/pro-sources">demo page</a>.</p>

<a id="custom"></a>

## Own entries

<p>You type the entries directly in the widget (tab <em>Content</em>): add, remove and drag them into order. The fields are described in <a href="widgets.md">Widgets &amp; entries</a>.</p>

<a id="folder"></a>

## Image folder

<p>Choose a folder inside <code>/images</code>; every JPG, PNG, WebP, AVIF or GIF in it is shown. Upload new pictures with the media manager and they appear automatically.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Folder</strong></td><td>/images</td><td>/images</td><td>Folder inside /images.</td></tr><tr><td><strong>Include Subfolders</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Order</strong></td><td>File name A–Z · File name Z–A · Newest first · Oldest first · Random</td><td>File name A–Z</td><td></td></tr></tbody></table></div></div>
<div class="alert alert-info">Folder pictures have no title or text. The file name is used as alt text – name your files well (<code>team-summer-party.jpg</code>), or use own entries for pictures that need a real description.</div>

<a id="pro"></a>

## JSprocket Pro

<p>JSprocket Pro is an add-on package with further content sources. Install the free JSprocket first, then JSprocket Pro – nothing else changes, all widgets keep working. Updates of Pro need your download key: enter it under <strong>System → Update Sites</strong> at “JSprocket Pro”.</p>
<p>Widgets keep their source even if Pro is removed or a source plugin is disabled: they keep all settings, show nothing on the site and a notice in the backend.</p>

<a id="articles"></a>

### Joomla articles Pro

<p>Articles from your categories. Title, intro text, picture, link and tags come from the article; the publishing date becomes the date of the entry (e.g. in Events and Timeline). Every entry also knows its category, author, both pictures and – if switched on – its custom fields (see <a href="customizing.md">Templates &amp; overrides</a>).</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Category</strong></td><td>Text</td><td>–</td><td></td></tr><tr><td><strong>Include Subcategories</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Tags</strong></td><td>Text</td><td>–</td><td></td></tr><tr><td><strong>Featured Articles</strong></td><td>Show · Hide · Only Featured</td><td>Show</td><td></td></tr><tr><td><strong>Number of Articles</strong></td><td>Number 1–100</td><td>10</td><td></td></tr><tr><td><strong>Order</strong></td><td>Publish Date · Created Date · Modified Date · Title · Article Order · Hits · Random</td><td>Publish Date</td><td></td></tr><tr><td><strong>Direction</strong></td><td>Descending · Ascending</td><td>Descending</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Image</strong></td><td>Intro Image · Full Article Image · None</td><td>Intro Image</td><td></td></tr><tr><td><strong>Load custom fields</strong></td><td>No · Yes</td><td>No</td><td>Makes the custom fields of the articles available to the layout and to template overrides (one extra database query per article). Layouts that show custom fields need this.</td></tr></tbody></table></div></div>

<a id="categories"></a>

### Joomla categories Pro

<p>Article categories as entries: title, description, the category image (category options → <em>Image</em>), a link to the category page and – if switched on – the number of articles (“6 articles”) as subtitle. Choose the categories directly, or choose a parent category and switch on “Show their subcategories instead” – new subcategories then appear by themselves. Without a choice, all categories of the top level are shown.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Categories</strong></td><td>Text</td><td>–</td><td>These categories are shown. Empty = all categories of the top level.</td></tr><tr><td><strong>Show their subcategories instead</strong></td><td>No · Yes</td><td>No</td><td>Shows the direct subcategories of the chosen categories (e.g. all topics below “Services”) instead of the categories themselves.</td></tr><tr><td><strong>Hide empty categories</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Number of categories</strong></td><td>Number 1–100</td><td>12</td><td></td></tr><tr><td><strong>Order</strong></td><td>Category order (as in the category manager) · Title · Newest first · Random</td><td>Category order (as in the category manager)</td><td></td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Number of articles</strong></td><td>Hide · Show</td><td>Show</td><td>Shows “6 articles” as subtitle (published articles directly in the category).</td></tr></tbody></table></div></div>

<a id="contacts"></a>

### Joomla contacts Pro

<p>Contacts of the component “Contacts”: name (title), position (subtitle), picture, the text “Miscellaneous information” and a link to the contact page. Phone, mobile, website and address are available to template overrides as <code>$item-&gt;get('telephone')</code> etc.; the e-mail address only with the option “Pass on e-mail address”.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Category</strong></td><td>Text</td><td>–</td><td></td></tr><tr><td><strong>Include subcategories</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Tags</strong></td><td>Text</td><td>–</td><td></td></tr><tr><td><strong>Featured contacts</strong></td><td>Show · Hide · Only featured</td><td>Show</td><td></td></tr><tr><td><strong>Number of contacts</strong></td><td>Number 1–100</td><td>12</td><td></td></tr><tr><td><strong>Order</strong></td><td>Contact ordering · Name · Sort name (first sort field) · Created · Random</td><td>Contact ordering</td><td></td></tr><tr><td><strong>Direction</strong></td><td>Ascending · Descending</td><td>Ascending</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Pass on e-mail address</strong></td><td>No · Yes</td><td>No</td><td>Makes the e-mail address available to template overrides. Off by default, so no address ends up in the page by accident.</td></tr><tr><td><strong>Load custom fields</strong></td><td>No · Yes</td><td>No</td><td>Makes the custom fields of the contacts available to layouts and template overrides (one extra database query per contact).</td></tr></tbody></table></div></div>

<a id="tags"></a>

### Tagged content Pro

<p>Everything with one or all of the chosen Joomla tags – articles, contacts, categories and the content of other extensions that use Joomla tags, mixed and newest first. Restrict it to some content types if needed.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Tags</strong></td><td>Text</td><td>–</td><td></td></tr><tr><td><strong>Match</strong></td><td>Any of the tags · All of the tags</td><td>Any of the tags</td><td></td></tr><tr><td><strong>Content types</strong></td><td>Text</td><td>–</td><td>Only these types, e.g. only articles. Empty = all types.</td></tr><tr><td><strong>Number of entries</strong></td><td>Number 1–100</td><td>12</td><td></td></tr><tr><td><strong>Order</strong></td><td>Newest first · Title · Random</td><td>Newest first</td><td></td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr></tbody></table></div></div>

<a id="feed"></a>

### RSS / JSON feed Pro

<p>Entries of an RSS 2.0, Atom or JSON Feed. Your server loads the feed and keeps it for the cache time – visitors are never connected to the other site, except for pictures if “Images” is on. The HTML of the feed is cleaned (no scripts, frames or event handlers) and only http(s) links are used.</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Feed address</strong></td><td>Text</td><td>–</td><td>Full address of the feed, starting with https:// (RSS 2.0, Atom or JSON Feed).</td></tr><tr><td><strong>Number of entries</strong></td><td>Number 1–50</td><td>10</td><td></td></tr><tr><td><strong>Cache time (minutes)</strong></td><td>Number 5–1440</td><td>60</td><td>How long the loaded feed is kept, 5–1440 minutes. Clear the Joomla cache to load it at once.</td></tr><tr><td><strong>Images</strong></td><td>Hide · Show</td><td>Show</td><td>Picture of the entry (enclosure, media tag or the first picture in the text). Pictures are loaded from the other site.</td></tr><tr><td><strong>Open links in a new window</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr></tbody></table></div></div>
<p>Access level, language and publishing dates are always respected for articles, categories, contacts and tagged content: visitors only see what they may see.</p>
