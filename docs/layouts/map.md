
# Map / directions

<p class="lead">Google Maps or OpenStreetMap with address card – loaded only after a click.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/map">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Contact page with a map and directions</li><li>Several locations with a switch</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/map-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Map with address card</strong> <code>default</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Map</strong>.</li><li>One entry per location: title, fields <em>Address</em>, <em>Coordinates</em>, <em>Phone</em> and <em>E-mail</em>.</li><li>Choose the map service: Google Maps (finds the address) or OpenStreetMap (needs coordinates).</li></ol>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/map">demo page “Map / directions”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-50"></a>

### Google Maps with address card

<p>Card on the left with address, phone, e-mail and “Get directions”.</p><figure><img src="../img/shots/map-50.webp" width="1232" height="482" loading="lazy" decoding="async" alt="Google Maps with address card"><figcaption>Google Maps with address card</figcaption></figure>

<a id="example-51"></a>

### OpenStreetMap with two locations

<p>Buttons switch between the locations, card on the right, black and white.</p><figure><img src="../img/shots/map-51.webp" width="1232" height="508" loading="lazy" decoding="async" alt="OpenStreetMap with two locations"><figcaption>OpenStreetMap with two locations</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Map service</strong></td><td>Google Maps · OpenStreetMap</td><td>Google Maps</td><td>OpenStreetMap needs coordinates, Google Maps also finds the address.</td></tr><tr><td><strong>Map type</strong></td><td>Road map · Satellite</td><td>Road map</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Zoom</strong></td><td>Number 1–20</td><td>15</td><td>1 = world, 15 = streets, 20 = buildings.</td></tr><tr><td><strong>Height (px)</strong></td><td>Number 250–900</td><td>450</td><td></td></tr><tr><td><strong>Address card</strong></td><td>Left · Right · Hide</td><td>Left</td><td></td></tr><tr><td><strong>Route button</strong></td><td>Text</td><td>–</td><td>Text of the button that opens the route planner. Empty = “Get directions”.</td></tr><tr><td><strong>Black and white</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Frame</strong></td><td>Rounded with shadow · Plain</td><td>Rounded with shadow</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Address</strong></td><td>Street, postcode and town – shown in the card and used to find the place (Google Maps).</td></tr><tr><td><strong>Coordinates</strong></td><td>Latitude, longitude, e.g. 50.110556, 8.682222 (right-click the place in Google Maps or OpenStreetMap to copy them). Required for OpenStreetMap.</td></tr><tr><td><strong>Phone</strong></td><td></td></tr><tr><td><strong>E-mail</strong></td><td></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>Coordinates: right-click the place in Google Maps or OpenStreetMap and copy the two numbers, e.g. <code>50.110556, 8.682222</code>.</li><li>The map is loaded only after a click (privacy) – like videos.</li><li>With two or more entries visitors switch between the locations with buttons.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/map/&lt;theme&gt;.php</code> (themes: <code>default</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
