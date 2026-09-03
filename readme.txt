=== Teaching Video Widget ===
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.4.0
License: GPLv2 or later

One Elementor widget that plays YouTube videos, YouTube playlists, Vimeo
videos and self-hosted files from a custom field, with a fully stylable
lightbox built in.

== What it does ==

* Reads the video address from your custom fields, trying video-url, then
  external-url, then video, and uses the first one that has a value.
* Recognises the platform on its own. YouTube watch links, youtu.be links,
  Shorts, embed links, playlists, Vimeo links, Vimeo private-link hashes and
  mp4 / webm / ogg files all work without you choosing anything.
* Handles start times such as &t=11s.
* Lightbox mode shows a thumbnail and loads nothing from YouTube or Vimeo
  until someone clicks, which keeps listing pages fast.
* Serves YouTube from youtube-nocookie.com by default, so no tracking
  cookies are set until someone presses play.
* Falls back to a styled outbound button for addresses that cannot be embedded.
* Pulls the duration badge from your length field.
* Works inside a JetEngine Listing Grid as well as on single templates.

== Styling ==

Frame and thumbnail: padding, background, border, corner rounding, box
shadow, and separate normal and hover states for the overlay colour or
gradient, grayscale, brightness and zoom.

Play button: any icon from the Elementor icon library, size, icon size,
position, corner rounding, border, shadow, and separate normal and hover
colours and scale. Can be set to appear only on hover.

Duration badge: position, offset, typography, size, padding, rounding,
colours and border.

Lightbox: width, shape, corner rounding, surrounding space, backdrop colour
and blur, autoplay, close-on-backdrop, caption colour and size, and a close
button with its own size, position, rounding, border and hover colours.

Outbound button: typography, padding, rounding, border and hover colours.

== Installation ==

1. Plugins > Add New > Upload Plugin
2. Choose the zip file, Install Now, then Activate
3. Edit any listing or template with Elementor and search the widget panel
   for "Teaching Video"

== Upgrading from 1.0.0 ==

Deactivate and delete the old copy first, then upload this one. All settings
carry over except the play arrow colour, which moved to its own control, so
re-pick that one colour.

== Updates from GitHub ==

Set the "GitHub Plugin URI" header to your owner/repo, publish releases tagged
v1.3.0 and so on, and new versions appear on the WordPress Updates screen.

The repository may be private. Add a read-only token to wp-config.php:

    define( 'CR_TV_GITHUB_TOKEN', 'github_pat_...' );

Use a fine-grained token limited to that one repository with Contents set to
Read-only, and never commit it to the repository. If the token is missing or
has expired, a warning appears on the Plugins screen rather than updates
quietly stopping.

== Notes ==

Vimeo thumbnails are fetched from Vimeo's own API at 1280 wide and cached for
a month, because Vimeo has no predictable thumbnail address the way YouTube
does. No more than four lookups happen on any one page load, so a large grid
never stalls waiting for them; the rest fill in as pages are viewed. Use the
"Refresh video thumbnails" link on the Plugins screen to clear the cache.

The image is served from Vimeo's own CDN rather than copied onto your site,
which is the same way the YouTube thumbnails already work.

Each item also gets a CSS class naming its source (cr-video--youtube,
cr-video--youtube-playlist, cr-video--vimeo, cr-video--file), so playlists
can be styled differently from single videos if you want.

Requires Elementor 3.5 or newer.
