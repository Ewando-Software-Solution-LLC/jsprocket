
# Events

<p class="lead">Events as a list, cards or month calendar.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/events">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Event lists</li><li>Workshop dates</li><li>A month calendar</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/events-list.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>List</strong> <code>list</code></figcaption></figure><figure><img src="../img/themes/events-cards.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Cards</strong> <code>cards</code></figcaption></figure><figure><img src="../img/themes/events-calendar.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Month calendar</strong> <code>calendar</code></figcaption></figure><figure><img src="../img/themes/events-ticket.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Ticket</strong> <code>ticket</code></figcaption></figure><figure><img src="../img/themes/events-accent.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Accent stripe</strong> <code>accent</code></figcaption></figure><figure><img src="../img/themes/events-minimal.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Minimal</strong> <code>minimal</code></figcaption></figure><figure><img src="../img/themes/events-gradient.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Soft gradient</strong> <code>gradient</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Events</strong>: list, cards or month calendar.</li><li>One entry per event: title, <em>Start Date</em> (with time), optional <em>End Date</em>, fields <em>Place</em> and <em>Event type</em>, a link for registration.</li><li>With Joomla articles as source the publishing date is the event date.</li><li>Switch on the <em>View switch</em> to let visitors choose between list, cards, month and day.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/events">demo page “Events”</a> – open it to try them live.</p><figure><img src="../img/shots/events-57.webp" width="1232" height="888" loading="lazy" decoding="async" alt="List – Theme “List”, past dates hidden, picture on the left."><figcaption><strong>List</strong> – Theme “List”, past dates hidden, picture on the left.</figcaption></figure><figure class="narrow"><img src="../img/shots/events-58.webp" width="1232" height="1222" loading="lazy" decoding="async" alt="Cards – Theme “Cards”, 3 columns, the past date is shown dimmed."><figcaption><strong>Cards</strong> – Theme “Cards”, 3 columns, the past date is shown dimmed.</figcaption></figure><figure><img src="../img/shots/events-59.webp" width="1232" height="730" loading="lazy" decoding="async" alt="Month calendar with view switch – Theme “Month calendar”: visitors can switch between list, cards, month and day; their choice is remembered. A click on a day opens the day view."><figcaption><strong>Month calendar with view switch</strong> – Theme “Month calendar”: visitors can switch between list, cards, month and day; their choice is remembered. A click on a day opens the day view.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Start view</strong></td><td>List · Cards · Month calendar</td><td>List</td><td>For Ticket, Accent stripe, Minimal and Soft gradient. The original themes keep their own start view.</td></tr><tr><td><strong>Spacing</strong></td><td>Normal · Compact · Spacious</td><td>Normal</td><td></td></tr><tr><td><strong>Date appearance</strong></td><td>Follow design · Date badge · Plain date</td><td>Follow design</td><td></td></tr><tr><td><strong>Time and location appearance</strong></td><td>Small badges · Plain text</td><td>Small badges</td><td></td></tr><tr><td><strong>Past events</strong></td><td>Hide · Show (dimmed)</td><td>Hide</td><td>Hidden events disappear automatically after their (end) date – also on cached pages.</td></tr><tr><td><strong>View switch for visitors</strong></td><td>No · Yes</td><td>No</td><td>Buttons for list, cards, month and day. The theme is the start view, the visitor&#039;s choice is remembered.</td></tr><tr><td><strong>Image</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Columns</strong></td><td>1 · 2 · 3 · 4</td><td>3</td><td>Columns of the cards.</td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Place</strong></td><td></td></tr><tr><td><strong>Event type</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Past events disappear automatically after their end date – also on cached pages.</li><li>List, Cards and Calendar are joined by Ticket, Accent, Minimal and Gradient themes. A selected theme can keep its styling while visitors switch between list, cards, month and day views.</li><li>Choose the initial view, date/meta appearance and custom date/meta colours independently. Lists use the available widget width; cards can also be one column.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/events/&lt;theme&gt;.php</code> (themes: <code>list</code>, <code>cards</code>, <code>calendar</code>, <code>ticket</code>, <code>accent</code>, <code>minimal</code>, <code>gradient</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
