
# Video (privacy-friendly)

<p class="lead">YouTube, Vimeo or your own video file – external videos only after a click.</p><p class="actions"><a class="md-button" href="https://demo.jsprocket.com/index.php/layouts/video">Open the demo page</a></p>

<a id="good"></a>

## Good for

<ul><li>YouTube and Vimeo videos without loading anything before a click (privacy)</li><li>Own video files</li><li>Video galleries</li></ul><p><strong>Content sources:</strong> Own Entries (see <a href="../sources.md">Content sources</a>).</p>

<a id="themes"></a>

## Designs (themes)

<div class="themes"><figure><img src="../img/themes/video-default.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Large (one below the other)</strong> <code>default</code></figcaption></figure><figure><img src="../img/themes/video-grid.svg" width="320" height="200" alt="" loading="lazy"><figcaption><strong>Grid (video gallery)</strong> <code>grid</code></figcaption></figure></div>

<a id="setup"></a>

## Step by step

<ol><li>Create a widget with the layout <strong>Video</strong>.</li><li>One entry per video: field <em>Video</em> = YouTube or Vimeo link, or a file such as <code>images/videos/film.mp4</code>. The image of the entry is the preview picture.</li><li>Choose aspect ratio, theme (large or grid) and where title and text are shown.</li></ol>

<a id="examples"></a>

## Examples

<p>The pictures show the widgets of the <a href="https://demo.jsprocket.com/index.php/layouts/video">demo page “Video (privacy-friendly)”</a> – open it to try them live.</p><figure><img src="../img/shots/video-47.webp" width="1232" height="745" loading="lazy" decoding="async" alt="One large video – Theme “Large”, 16:9, rounded with shadow, title and text below the video."><figcaption><strong>One large video</strong> – Theme “Large”, 16:9, rounded with shadow, title and text below the video.</figcaption></figure><figure><img src="../img/shots/video-48.webp" width="1232" height="334" loading="lazy" decoding="async" alt="Video gallery – Theme “Grid”, 3 columns – YouTube, Vimeo and a video without preview picture."><figcaption><strong>Video gallery</strong> – Theme “Grid”, 3 columns – YouTube, Vimeo and a video without preview picture.</figcaption></figure><figure><img src="../img/shots/video-49.webp" width="1232" height="478" loading="lazy" decoding="async" alt="Cinema format, plain – 21:9, plain frame, without title and text."><figcaption><strong>Cinema format, plain</strong> – 21:9, plain frame, without title and text.</figcaption></figure>

<a id="options"></a>

## Options of the layout

<p>In the widget, tab <strong>Display</strong>. The options every layout has are on <a href="../display.md">Display, design &amp; effects</a>.</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Option</th><th>Values</th><th>Default</th><th>Description</th></tr></thead><tbody><tr><td><strong>Aspect ratio</strong></td><td>16:9 · 4:3 · 21:9 · 1:1 · 9:16 (portrait, e.g. Shorts)</td><td>16:9</td><td></td></tr><tr><td><strong>Columns</strong></td><td>2 · 3 · 4</td><td>3</td><td></td></tr><tr><td><strong>Player controls</strong></td><td>Hide · Show</td><td>Show</td><td></td></tr><tr><td><strong>Muted</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Loop</strong></td><td>No · Yes</td><td>No</td><td></td></tr><tr><td><strong>Autoplay own files</strong></td><td>No · Yes</td><td>No</td><td>Only for video files on your own site; they then play muted. YouTube and Vimeo always start with a click, because nothing may be loaded from them before.</td></tr><tr><td><strong>Frame</strong></td><td>Rounded with shadow · Plain</td><td>Rounded with shadow</td><td></td></tr><tr><td><strong>Title and text</strong></td><td>Below the video · Above the video · Hide</td><td>Below the video</td><td></td></tr></tbody></table></div></div>

<a id="fields"></a>

## Entry fields of this layout

<p>In addition to title, subtitle, image, text and link (see <a href="../widgets.md#entry-fields">Fields of an entry</a>), every entry has these fields:</p><div class="md-typeset__scrollwrap"><div class="md-typeset__table"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><strong>Video</strong></td><td>YouTube or Vimeo link, or a video file of this site, e.g. images/videos/film.mp4. The image of the entry is the preview picture.</td></tr></tbody></table></div></div>

<a id="tips"></a>

## Tips

<ul><li>YouTube and Vimeo are loaded only after the visitor clicks and agrees. The notice text and the link to your privacy policy are set in the global <strong>Options</strong> (tab Privacy).</li><li>Visitors can choose “always load” – this is stored in their browser and can be revoked below the video.</li></ul>

<a id="override"></a>

## Customising

<p>Template override for a design: <code>templates/&lt;template&gt;/html/layouts/com_jsprocket/video/&lt;theme&gt;.php</code> (themes: <code>default</code>, <code>grid</code>). More in <a href="../customizing.md">Templates &amp; overrides</a>.</p>
