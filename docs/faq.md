# FAQ & troubleshooting

<a id="not-shown"></a>

## The widget does not appear
<ul>
<li>Is the widget published, and does the visitor have the access level?</li>
<li>Module: is a position set that your template really shows on this page, and is the menu assignment right?</li>
<li>Shortcode: is the plugin <em>Content – JSprocket</em> enabled? Is the ID correct?</li>
<li>Source <em>Joomla articles</em>: are there published articles in the chosen categories?</li>
<li>Side navigations without a link in an entry show nothing – every entry needs a link.</li>
</ul>

<a id="looks"></a>

## It looks different from the demo
<p>Layouts take colours, fonts and buttons from your template. Check the design (Light, Dark or Custom) in <a href="display.md">Display, design &amp; effects</a>. The main website and demo use Astroid Template Two. The main website uses Inter and Inter Display, while the demo uses Ubuntu. Your own template still controls inherited fonts. The demo widgets also use different themes and designs.</p>

<a id="cache"></a>

## Changes do not show
<p>Clear the Joomla cache (<strong>System → Clear Cache</strong>) and, if your template has its own cache (Astroid, Helix), clear that too.</p>

<a id="multiple"></a>

## Can I use a widget twice on one page?
<p>Yes. Every copy gets its own IDs, so sliders and tabs work independently.</p>

<a id="images"></a>

## Which image sizes should I use?
<ul>
<li>Full-width sliders: at least 1920 pixels wide.</li>
<li>Cards and grids: 800–1200 pixels wide in the ratio of the layout (e.g. 4:3).</li>
<li>Photos in quotes: square, 300 × 300 pixels.</li>
<li>WebP or AVIF keep pages fast. Images are loaded lazily, except the first slide.</li>
</ul>

<a id="languages"></a>

## Languages
<p>The backend is available in English and German. Widgets respect the language field, so you can create one widget per language on multilingual sites.</p>

<a id="uninstall"></a>

## What happens when I uninstall?
<p>Uninstall the package <em>JSprocket</em> under <strong>System → Manage → Extensions</strong>. Widgets, entries and their modules are removed. Shortcodes in articles then stay visible as text – remove them before uninstalling.</p>

<a id="new-options"></a>

## A design or colour option is missing
<p>Check your installed JSprocket version. This guide follows the current demo installation; a newer option shown there may not yet be included in the latest public release. Check the <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/releases">public releases</a> and update when that version is available. Some options appear only with certain themes or designs: colours, for example, only with the design <em>Custom</em>.</p>

<a id="help"></a>

## Where can I get support?
<p>Read the relevant guide and check existing <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/issues">GitHub Issues</a>. Free-version questions and public bug reports belong there. Active Pro customers can use <a href="https://jsprocket.com/index.php/pro-support">Pro email support</a>. There is no contact form. Do not post passwords, purchase information or private download IDs in public issues.</p>

<a id="layout-choice"></a>

## Slider, Cards or Slideshow?
<p><strong>Slideshow</strong> changes a large slide or image-and-text showcase. <strong>Slider</strong> scrolls a row of cards and supports tag filters. <strong>Cards</strong> expands image panels. <strong>Offset Cards</strong> places a separate content card over part of a large image. These are layouts inside JSprocket, not separate Joomla module packages.</p>

<a id="filter-vs-source"></a>

## Why does a tag filter only show some articles?
<p>The Pro article source decides which articles are loaded, using category, source tags, access, publishing state and the entry limit. The visitor’s Slider or Mosaic filter only rearranges that loaded selection; it does not fetch every article from Joomla. Check the source settings before changing the front-end filter.</p>

<a id="slider-overlay"></a>

## Why is an overlay waiting or staying visible?
<p>Check Show overlay and Delay after appearance in Display. Hover mode also responds to keyboard focus, and it keeps its text visible on touch or narrow screens. If movement is disabled by the visitor’s reduced-motion preference, the content remains visible.</p>

<a id="no-background"></a>

## How do I remove the background of a widget?
<p>Tabs, Timeline and Progress bars have the switch <strong>Background</strong> in the tab Display, Slideshow has <strong>Background behind the text</strong>. See <a href="display.md">Display, design &amp; effects</a>.</p>

<a id="gallery-mosaic"></a>

## Gallery or Mosaic?
<p><strong>Gallery</strong> shows pictures, each opens large in a lightbox. <strong>Mosaic</strong> shows cards with image, text, tags and a link, with filter buttons for the tags.</p>
