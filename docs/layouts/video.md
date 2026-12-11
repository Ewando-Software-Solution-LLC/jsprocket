# Video (privacy-friendly)

<p class="lead">YouTube, Vimeo or your own video file – external videos only after a click.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/video">Open the demo page</a></p>

<a id="good"></a>

## Good for
<ul><li>YouTube and Vimeo videos without loading anything before a click (privacy)</li><li>Own video files</li><li>Video galleries</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Themes
<div class="themes"><figure><img src="../img/themes/video-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Large (one below the other)</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/video-grid.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Grid (video gallery)</strong> <code>grid</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step
<ol><li>Create a widget with the layout <strong>Video</strong>.</li><li>One entry per video: field <em>Video</em> = YouTube or Vimeo link, or a file such as <code>images/videos/film.mp4</code>. <em>Preview image</em> is shown until the visitor starts the video.</li><li>Choose aspect ratio, theme (large or grid) and where title and text are shown.</li></ol>

<a id="examples"></a>

## Examples
<p>Try navigation, filters and pop-ups on the <a href="https://demo.jsprocket.com/index.php/layouts/video">demo page</a>.</p><figure class="narrow"><img src="../img/shots/video-default-light.webp" width="1200" height="1300" loading="lazy" decoding="async" alt="Large – design Light"><figcaption>Large – design Light</figcaption></figure><figure class="narrow"><img src="../img/shots/video-default-dark.webp" width="1200" height="1300" loading="lazy" decoding="async" alt="Large – design Dark"><figcaption>Large – design Dark</figcaption></figure><figure><img src="../img/shots/video-grid-light.webp" width="1200" height="414" loading="lazy" decoding="async" alt="Grid – design Light"><figcaption>Grid – design Light</figcaption></figure>

<a id="options"></a>

## Options of the layout
<p>In the widget, tab <strong>Display</strong>. Colours, corners and mouse effects are in the tab <strong>Design</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Aspect ratio</strong></td><td>16:9 · 4:3 · 21:9 · 1:1 · 9:16 (portrait, e.g. Shorts)</td><td>16:9</td><td></td></tr><tr><td><strong>Columns</strong></td><td>2 · 3 · 4</td><td>3</td><td> <span class="muted">(only shown when it has an effect)</span></td></tr><tr><td><strong>Player controls</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Muted</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Loop</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Autoplay own files</strong></td><td>No · Yes</td><td>No</td><td>Only for video files on your own site; they then play muted. YouTube and Vimeo always start with a click, because nothing may be loaded from them before.</td></tr><tr><td><strong>Title and text</strong></td><td>Below the video · Above the video · Hide</td><td>Below the video</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout
<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Video</strong></td><td>YouTube or Vimeo link, or a video file of this site, e.g. images/videos/film.mp4. The image of the entry is the preview picture.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips
<ul><li>YouTube and Vimeo are loaded only after the visitor clicks and agrees. The notice text and the link to your privacy policy are set in the global <strong>Options</strong> (tab Privacy).</li><li>Visitors can choose “always load” – this is stored in their browser and can be revoked below the video.</li><li>Video and text form one card: white with the design Light, black with Dark, in your colours with Custom.</li></ul>

<a id="override"></a>

## Customising
<p>Template override for a theme: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/video/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>grid</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
