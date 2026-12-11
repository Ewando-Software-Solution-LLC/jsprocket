# Getting started

<p class="lead">JSprocket shows your content as sliders, tabs, accordions, galleries, tickers, pricing tables, timelines and more – 23 layouts in one extension for Joomla 5 and 6. You build a <strong>widget</strong> once and show it in a module position or anywhere in an article.</p>

<a id="parts"></a>

## What is installed
<p>JSprocket is a package of three extensions that work together:</p>
<div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table>
<thead><tr><th scope="col">Extension</th><th scope="col">What it does</th></tr></thead>
<tbody>
<tr><td><strong>Component</strong> <code>com_jsprocket</code></td><td>Components → JSprocket. Here you create and edit widgets: layout, design, entries and options. All layouts, styles and scripts live here.</td></tr>
<tr><td><strong>Module</strong> <code>mod_jsprocket</code></td><td>Shows a widget in a module position of your template. You normally never create it by hand – the widget creates and updates its module for you (tab <em>Module</em>).</td></tr>
<tr><td><strong>Content plugin</strong> <code>plg_content_jsprocket</code></td><td>Replaces the shortcode <code>&#123;jsprocket id="12"&#125;</code> in articles and custom modules with the widget.</td></tr>
</tbody></table></div></div>

<a id="editions"></a>

## JSprocket and JSprocket Pro
<p><strong>JSprocket</strong> is free: all 23 layouts with every option, own entries and image folders – nothing is locked. <strong>JSprocket Pro</strong> is an add-on package that adds content sources: Joomla articles (with custom fields), Joomla categories, Joomla contacts, tagged content and RSS / JSON feeds. See <a href="sources.md">Content sources</a>.</p>

<a id="requirements"></a>

## Requirements
<ul>
<li>Joomla 5.0 or newer, Joomla 6</li>
<li>PHP 8.2 or newer</li>
<li>Your Joomla template supplies the page layout and inherited fonts. Slideshow and Offset Cards use Joomla’s Bootstrap 5 carousel assets; check those layouts with your template.</li>
<li>No separate UIkit installation or jQuery is required. Layout-specific styles and scripts load on the pages where a widget is used.</li>
</ul>

<a id="install"></a>

## Installation and updates
<ol>
<li>Download <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/releases/latest/download/pkg_jsprocket.zip"><code>pkg_jsprocket.zip</code></a> from the latest public GitHub release. The filename stays the same; the package manifest contains its actual version. Versioned archives remain available on the <a href="https://github.com/Ewando-Software-Solution-LLC/jsprocket/releases">releases page</a>.</li>
<li>In the Joomla backend go to <strong>System → Install → Extensions</strong> and upload the file.</li>
<li>The package installs and enables component, module and plugin. You find JSprocket under <strong>Components → JSprocket</strong>.</li>
</ol>
<p>Updates are shown in Joomla under <strong>System → Update → Extensions</strong>, or install the new package on top of the old version. Your widgets and entries stay untouched.</p>
<p><strong>JSprocket Pro:</strong> install <code>pkg_jsprocket_pro.zip</code> the same way, after JSprocket. Its content sources are active at once. For updates enter your download key under <strong>System → Update Sites</strong> at “JSprocket Pro”.</p>

<a id="first-widget"></a>

## Your first widget in six steps
<ol>
<li>Open <strong>Components → JSprocket</strong> and click <strong>New</strong>.</li>
<li>Choose a layout – for example <em>Tabs</em>. Every layout shows a small preview of its designs.</li>
<li>Give the widget a title, pick a <strong>theme</strong> (how the layout is arranged) and the <strong>content source</strong>: own entries, an image folder or – with JSprocket Pro – Joomla articles, categories, contacts, tagged content or a feed.</li>
<li>Tab <strong>Content</strong>: add a few entries (title, text, image) – or set the options of the source, e.g. the category of the articles.</li>
<li>Tab <strong>Design</strong>: choose Light, Dark or Custom. Skip this step to use the site default.</li>
<li>Tab <strong>Module</strong>: choose a module position and save. The widget now appears on your site. Alternatively copy the shortcode from the widget list into an article.</li>
</ol>

<a id="next"></a>

## Where to go next
<ul>
<li><a href="widgets.md">Widgets &amp; entries</a> – all fields of the widget and its entries</li>
<li><a href="sources.md">Content sources</a> – own entries and image folders, with Pro also articles, categories, contacts, tags and feeds</li>
<li><a href="display.md">Display, design &amp; effects</a> – design, colours, scroll effects and the global options</li>
<li><a href="placing.md">Module &amp; shortcode</a> – module positions and shortcodes</li>
<li>One page per layout with screenshots and every option – see the menu <em>Documentation</em>.</li>
</ul>

<a id="pro-account"></a>

## Pro downloads and your account
<p>Purchase and manage Pro through the <a href="https://jsprocket.com/index.php/buy-pro">JSprocket website</a>. Your customer account contains your available downloads, download IDs, subscriptions and profile. See <a href="pro-support.md">Pro downloads, updates &amp; support</a> for the complete workflow.</p>
