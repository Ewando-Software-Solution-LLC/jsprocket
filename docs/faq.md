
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

<p>Layouts take colours, fonts and buttons from your template. Check the design (<em>Modern</em> or <em>Template</em>) and the accent colour in <a href="display.md">Display, design &amp; effects</a>. The main website and demo use Astroid Template Two. The main website uses Inter and Inter Display, while the demo uses Ubuntu. Your own template still controls inherited fonts. Recent demo widgets also select different themes, palettes and custom colours; matching a layout alone does not reproduce those choices.</p>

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

<p>Check your installed JSprocket version. This guide follows the current demo installation; a newer option shown there may not yet be included in the latest public release. Check the <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/releases">public releases</a> and update when that version is available. The shared palette controls currently apply to Lists, Tabs, Tables, Quotes, Counter, Events, Portfolio and Strips.</p>

<a id="help"></a>

## Where can I get support?

<p>Read the relevant guide and check existing <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/issues">GitHub Issues</a>. Free-version questions and public bug reports belong there. Active Pro customers can use <a href="https://jsprocket.com/index.php/pro-support">Pro email support</a>. There is no contact form. Do not post passwords, purchase information or private download IDs in public issues.</p>
