
# Module & shortcode

<p class="lead">A widget can appear in a module position, inside articles via shortcode, or both – and the same widget can be used several times on one page.</p>

<a id="module"></a>

## In a module position

<p>Open the widget, tab <strong>Module</strong>:</p>
<ol>
<li>Choose a <strong>module position</strong> of your template (e.g. <code>banner</code>, <code>sidebar-right</code>).</li>
<li>Choose on which pages it appears: on all pages, on no page, only on the pages selected, or on all except those selected.</li>
<li>Choose whether the module title is shown, and save.</li>
</ol>
<p>JSprocket creates the module (<code>mod_jsprocket</code>) and keeps it in sync. You can also edit the module in <strong>Content → Site Modules</strong> – position, status and pages are read back from there, so both places always show the same. If you trash the widget, its module goes to the trash as well.</p>
<p>Leave the position empty if you use the widget only as a shortcode.</p>

<a id="shortcode"></a>

## In an article (shortcode)

<p>Write the shortcode on a line of its own in any article or custom module:</p>
<pre><code>&#123;jsprocket id="12"&#125;</code></pre>
<p>The number is the ID of the widget. Copy the shortcode from the widget list with the copy button. A shortcode alone in a paragraph replaces the whole paragraph, so no empty <code>&lt;p&gt;</code> is left. Unpublished widgets and widgets the visitor may not see are removed silently.</p>
<div class="alert alert-info">All demo pages of this site are normal Joomla articles with shortcodes.</div>

<a id="manual-module"></a>

## Creating the module by hand

<p>You can also create a module of the type <em>JSprocket</em> in the module manager and choose the widget there – useful if one widget should appear in two positions.</p>

<a id="fixed"></a>

## Side navigations

<p><em>Icon Nav</em>, <em>Floating Buttons</em> and <em>Dot Nav</em> are always fixed at the edge of the window, no matter in which position or article they are placed. Use the menu assignment to show them only on certain pages.</p>
