
# Slider

<p class="lead">Responsive scrolling cards with tag filters, hover effects, animated overlays and optional content pop-ups.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/slider">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>Article teasers that visitors can swipe through</li><li>Tagged Joomla portfolios</li><li>Product or service cards with direct links or full-content pop-ups</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/slider-classic.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Classic</strong> <code>classic</code></figcaption></figure><figure><img src="../img/themes/slider-overlay_dark.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Dark Overlay</strong> <code>overlay_dark</code></figcaption></figure><figure><img src="../img/themes/slider-overlay_light.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Light Overlay</strong> <code>overlay_light</code></figcaption></figure><figure><img src="../img/themes/slider-editorial.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Editorial</strong> <code>editorial</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Slider</strong>. Choose Classic, Dark overlay, Light overlay or Editorial.</li><li>Use own entries in Free, or select <strong>Joomla articles</strong> with Pro. Select categories and, optionally, Joomla tags in the source options.</li><li>Set one to four cards per row and the image ratio. Tablet and phone views automatically reduce the number of visible cards.</li><li>Enable the tag filter to show the tags of the loaded entries. Choose whether a click opens the article, a full-content pop-up, or no destination.</li><li>Choose individual steps or groups, optional centered cards, arrows, dots, wraparound navigation and autoplay.</li></ol>

<a id="guide-which-animation-should-i-change"></a>

## Which animation should I change?

<p>For the initial appearance, open Display → Animation and choose Scroll effect and Effect speed. For tag buttons, use Animate filter changes and Filter animation speed in the layout options. For the image panel, choose Show overlay, direction, duration and delay. These settings are independent.</p><p>Fast/Normal/Slow filtering uses 220/380/600 ms, plus a short stagger between visible cards. Overlays accept 150–1500 ms duration and 0–1000 ms appearance delay. Autoplay Interval controls the pause between automatic advances; it is not an animation speed.</p>

<a id="guide-build-a-light-overlay-with-a-delayed-entrance"></a>

## Build a Light overlay with a delayed entrance

<ol><li>Select the Light overlay theme and choose Show overlay → When card appears.</li><li>Select Slide in from below. For an example matching the demo, use 500 ms duration, 650 ms delay and 85% background opacity.</li><li>Keep the panel at Bottom, or choose Center/Cover image. Adjust text alignment separately.</li><li>Save and test a tag change: the cards move and the overlay enters again, including on an article that remains in both filters.</li></ol>

<a id="guide-build-a-hover-overlay"></a>

## Build a hover overlay

<p>Select Dark overlay or Light overlay, then Show overlay → On hover or keyboard focus. Choose a direction or Fade in, and set background opacity independently of the text. The demo’s Dark overlay covers the image at 88% opacity, with 108% image zoom and 75% brightness on hover. Keyboard focus also reveals it; touch users can read the panel without hovering.</p>

<a id="examples"></a>

## Examples from the demo

<p>These are the current examples on the <a href="https://demo.jsprocket.com/index.php/layouts/slider">demo page “Slider”</a>. Open the live demo to try navigation, filters and pop-ups.</p>

<a id="example-87"></a>

### Classic

<p>Three clean article cards with a subtle hover zoom, a gentle lift and direct article links.</p>

<a id="example-88"></a>

### Dark overlay

<p>Hover or use keyboard focus to reveal a charcoal overlay. Image zoom, soft dimming and 88% background opacity. Full articles open in a pop-up.</p>

<a id="example-89"></a>

### Light overlay

<p>A white panel slides up after the card appears, with a delay of 650 ms and 85% background opacity. Browse two cards at a time.</p>

<a id="example-90"></a>

### Editorial — centered

<p>Borderless cards with centered browsing, subtle image zoom and direct article links.</p>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>1 · 2 · 3 · 4</td><td>3</td><td></td></tr><tr><td><strong>Image Ratio</strong></td><td>4/3 · 3/2 · 16/9 · 1/1</td><td>4/3</td><td></td></tr><tr><td><strong>Tag Filter</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Animate filter changes</strong></td><td>No · Yes</td><td>Yes</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Filter animation speed</strong></td><td>Fast · Normal · Slow</td><td>Normal</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Centre active card</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Move complete groups</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Loop navigation</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Arrows</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Show category or subtitle</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Text</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Interval (seconds)</strong></td><td>Number 3–60</td><td>6</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Click action</strong></td><td>Open page · Open content pop-up · None</td><td>Open page</td><td></td></tr><tr><td><strong>Modal Style</strong></td><td>Split (image | text) · Centered window · Full screen</td><td>Split (image | text)</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Title Tag</strong></td><td>h2 · h3 · h4</td><td>h3</td><td></td></tr><tr><td><strong>Image hover effect</strong></td><td>None · Zoom · Dim · Zoom and dim</td><td>None</td><td></td></tr><tr><td><strong>Image zoom (%)</strong></td><td>Number 100–140</td><td>108</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Image brightness on hover (%)</strong></td><td>Number 30–100</td><td>70</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Lift card on hover</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Show overlay</strong></td><td>Always visible · When card appears · On hover or keyboard focus</td><td>Always visible</td><td>Light and Dark overlay designs: show the text panel permanently, when the card enters the visible area, or on hover/keyboard focus. Touch devices always show hover panels.</td></tr><tr><td><strong>Overlay animation</strong></td><td>Fade in · Slide in from below · Slide in from above · Slide in from the left · Slide in from the right</td><td>Slide in from below</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Overlay position</strong></td><td>Bottom · Center · Cover image</td><td>Bottom</td><td></td></tr><tr><td><strong>Overlay text alignment</strong></td><td>Left · Center</td><td>Left</td><td></td></tr><tr><td><strong>Overlay background opacity (%)</strong></td><td>Number 0–100</td><td>100</td><td>0 = transparent, 100 = opaque. Only the background changes; text stays fully readable. Applies to Light and Dark overlay designs.</td></tr><tr><td><strong>Overlay animation duration (ms)</strong></td><td>Number 150–1500</td><td>450</td><td> <span class="muted">(only shown for some settings)</span></td></tr><tr><td><strong>Delay after appearance (ms)</strong></td><td>Number 0–1000</td><td>100</td><td> <span class="muted">(only shown for some settings)</span></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>The source tag selection controls which articles are loaded. The visible tag buttons only filter those already loaded entries.</li><li>Changing a tag filter animates the cards into their new positions, similar to Mosaic. In Display, use Animate filter changes to turn it off or choose a separate filter animation speed. Appearance-triggered overlays replay with their configured delay; rapid clicks keep the latest selection.</li><li>Visitors can swipe on touch screens, drag with the mouse, use arrows or dots, and use left/right arrow keys when the track has focus.</li><li>Autoplay is off by default. When enabled it pauses on hover or focus; a pause button is shown and reduced-motion preferences are respected.</li><li>Slider works without a separate UIkit installation. Existing Cards remains the expanding image accordion.</li><li>In Display → Animation, choose the scroll effect (fade, slide up, zoom, left or right) and its speed, as with the other layouts. The complete slider appears as one unit.</li><li>Image hover effects offer zoom, dimming or both, with adjustable strength and an optional gentle card lift.</li><li>Light and Dark overlay panels can be always visible, animate when a card appears, or reveal on hover/keyboard focus. Choose direction, duration, appearance delay, panel position and background opacity. Text remains fully opaque; on touch devices hover panels stay visible.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/slider/&lt;theme&gt;.php</code> (themes: <code>classic</code>, <code>overlay_dark</code>, <code>overlay_light</code>, <code>editorial</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
