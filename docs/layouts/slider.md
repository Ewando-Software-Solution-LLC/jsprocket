# Slider

<p class="lead">A row of cards to swipe through, with tag filters and optional content pop-ups.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/slider">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>Article teasers that visitors can swipe through</li><li>Tagged Joomla portfolios</li><li>Product or service cards with direct links or full-content pop-ups</li></ul><p><strong>Content sources:</strong> Own Entries, Joomla Articles <span class="pro">Pro</span>, Joomla categories <span class="pro">Pro</span>, Joomla contacts <span class="pro">Pro</span>, Tagged content <span class="pro">Pro</span>, RSS / JSON feed <span class="pro">Pro</span> (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/slider-classic.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Classic</strong> <code>classic</code></figcaption></figure><figure><img src="../img/themes/slider-overlay_light.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Overlay</strong> <code>overlay_light</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Slider</strong>. Choose <em>Classic</em> (text below the image) or <em>Overlay</em> (text panel on the image).</li><li>Use own entries in Free, or select <strong>Joomla articles</strong> with Pro. Select categories and, optionally, Joomla tags in the source options.</li><li>Set one to four cards per row and the image ratio. Tablet and phone views automatically reduce the number of visible cards.</li><li>Enable the tag filter to show the tags of the loaded entries. Choose whether a click opens the link, a full-content pop-up, or nothing.</li><li>Choose individual steps or groups, optional centered cards, arrows, dots, wraparound navigation and autoplay.</li></ol>

<a id="guide-which-animation-should-i-change"></a>

## Which animation should I change?
<p>For the first appearance use <em>Scroll effect</em> and <em>Speed</em>. For the tag buttons use <em>Animate filter changes</em> and <em>Filter animation speed</em>. For the text panel use <em>Show overlay</em>, animation, duration and delay. These settings are independent. <em>Change every … seconds</em> is the pause between automatic moves, not an animation speed.</p>

<a id="guide-text-panel-that-slides-in"></a>

## Text panel that slides in
<ol><li>Select the theme <strong>Overlay</strong> and choose Show overlay → <em>When card appears</em>.</li><li>Choose <em>Slide in from below</em>, for example with 500 ms duration, 650 ms delay and 85&nbsp;% background opacity.</li><li>Choose the position: bottom, centre or the whole image.</li></ol><p>With <em>On hover or keyboard focus</em> the panel appears only when the mouse is over the card. On touch devices it always stays visible. The colour of the panel comes from the tab Design.</p>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/slider">demo page</a>.</p><figure><img src="../img/shots/slider-classic-light.webp" width="1200" height="736" loading="lazy" decoding="async" alt="Classic – design Light"><figcaption>Classic – design Light</figcaption></figure><figure><img src="../img/shots/slider-classic-dark.webp" width="1200" height="736" loading="lazy" decoding="async" alt="Classic – design Dark"><figcaption>Classic – design Dark</figcaption></figure><figure><img src="../img/shots/slider-overlay_light-light.webp" width="1200" height="601" loading="lazy" decoding="async" alt="Overlay – design Light"><figcaption>Overlay – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Columns</strong></td><td>1 · 2 · 3 · 4</td><td>3</td><td></td></tr><tr><td><strong>Image Ratio</strong></td><td>4/3 · 3/2 · 16/9 · 1/1</td><td>4/3</td><td></td></tr><tr><td><strong>Tag Filter</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Animate filter changes</strong></td><td>No · Yes</td><td>Yes</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Filter animation speed</strong></td><td>Fast · Normal · Slow</td><td>Normal</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Centre active card</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Move complete groups</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Loop navigation</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Arrows</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Indicators (Dots)</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Autoplay</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Show category or subtitle</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Text</strong></td><td>No · Yes</td><td>Yes</td><td></td></tr><tr><td><strong>Change every … seconds</strong></td><td>Number 1–120</td><td>6</td><td>How long an entry is shown, 1 to 120 seconds. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Click action</strong></td><td>Open page · Open content pop-up · None</td><td>Open page</td><td></td></tr><tr><td><strong>Modal Style</strong></td><td>Split (image | text) · Centered window · Full screen</td><td>Split (image | text)</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Image hover effect</strong></td><td>None · Zoom · Dim · Zoom and dim</td><td>None</td><td></td></tr><tr><td><strong>Image zoom (%)</strong></td><td>Number 100–140</td><td>108</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Image brightness on hover (%)</strong></td><td>Number 30–100</td><td>70</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Show overlay</strong></td><td>Always visible · When card appears · On hover or keyboard focus</td><td>Always visible</td><td>Show the text panel permanently, when the card enters the visible area, or on hover/keyboard focus. Touch devices always show hover panels. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Overlay animation</strong></td><td>Fade in · Slide in from below · Slide in from above · Slide in from the left · Slide in from the right</td><td>Slide in from below</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Overlay position</strong></td><td>Bottom · Center · Cover image</td><td>Bottom</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Overlay text alignment</strong></td><td>Left · Center</td><td>Left</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Overlay background opacity (%)</strong></td><td>Number 0–100</td><td>100</td><td>0 = transparent, 100 = opaque. Only the background changes; text stays fully readable. Applies to the theme Overlay. <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Overlay animation duration (ms)</strong></td><td>Number 150–1500</td><td>450</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Delay after appearance (ms)</strong></td><td>Number 0–1000</td><td>100</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>The source tag selection (Pro) controls which articles are loaded. The visible tag buttons only filter those already loaded entries.</li><li>Visitors can swipe on touch screens, drag with the mouse, use arrows or dots, and use the arrow keys when the slider has focus.</li><li>Autoplay is off by default. A pause button is shown, and it pauses on hover or focus.</li><li>The active filter and dot have the colour of the buttons (tab Design).</li><li>Image hover effects offer zoom, dimming or both.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/slider/&lt;theme&gt;.php</code> (themes: <code>classic</code>, <code>overlay_light</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
