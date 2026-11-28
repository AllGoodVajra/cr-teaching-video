=== Teaching Video Widget ===
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.7.2
License: GPLv2 or later

One Elementor widget that plays YouTube videos, YouTube playlists, Vimeo
videos and self-hosted files from a custom field, with a fully stylable
lightbox built in. A teaching filmed over several sittings is held in one
post and played as a list of parts.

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

== Teachings in several parts ==

A teaching filmed over a morning and an afternoon, or over four days, is one
post rather than four. The parts live in a JetEngine repeater field called
"parts", with a title, an address and a length on each row. Row order is play
order.

One player is shown with the list of parts beside it, and clicking a part
swaps the player without reloading the page. Parts can mix YouTube, Vimeo and
self-hosted files inside the same teaching, since each row is read on its own.

A post whose parts field has only one row is treated as an ordinary single
video, with no playlist around it.

Each part can have its own web address, such as ?part=3, so one session can be
shared or bookmarked. Finishing a part can start the next one, which is off
until you turn it on.

In a listing grid, set "When a teaching has several parts" to "Link to the
teaching page". The card then shows the first part's picture with a parts
count on it, and clicking through leads to the page where the playlist lives.
Set the same control to "Show the playlist here" on the single template.

Vimeo pictures for the parts that are not on screen are collected after the
page has finished loading rather than while it is being built, so an archive
full of long teachings stays quick.

== Crediting whoever filmed it ==

Turn on the courtesy line and give it your name and address fields, by default
source-name and source-url, and the video shows something like "Courtesy of
the Meridian Trust" with a link. Styled from the Style tab like everything
else.

== Styling ==

Everything you can see is styled from the Elementor Style tab, with
responsive values and separate normal and hover states throughout.

Frame and thumbnail: padding, background, border, corner rounding, box
shadow, overlay colour or gradient, Elementor's full CSS Filters (blur,
brightness, contrast, saturation, hue), zoom and rotate.

Play button: any icon from the Elementor icon library, size, icon size,
position, padding, corner rounding, border, box shadow, CSS filters, colours,
scale and rotate. Can be set to appear only on hover.

Duration badge: position, offset, typography, padding, rounding, colours,
border, box shadow, text shadow and CSS filters.

Lightbox: vertical position, surrounding space, video width and shape, frame
colour, corner rounding, border and box shadow. The backdrop takes a colour
or a gradient, plus a blur. Autoplay and close-on-backdrop are switches.

Parts list heading: the title of the teaching or wording of your own, at any
heading level, with alignment, typography, colour, background, border, corner
rounding, shadow, filters and spacing. It sits above the scrolling area, so it
stays in place while the parts scroll under it.

Parts list: which side of the player it sits on, per device, its width, whether
it matches the player height or runs its own length, maximum height, spacing, background, border, corner rounding and shadow.

Parts list items: spacing, alignment, corner rounding, and separate resting,
hover and playing states for background, border, shadow and filters. The
number, title, length and picture each have their own typography, colours and
sizing, and the part that is playing can carry any icon from the icon library.

Parts count badge: position, offset, typography, colours, background, padding,
rounding, border, shadow, text shadow and filters.

Courtesy line: alignment, typography, colour, link colour with its own hover,
text shadow, and spacing.

Lightbox close button: an icon from the icon library, six positions with
their own horizontal and vertical offsets, size, icon size, padding, corner
rounding per corner, background colour or gradient, border, box shadow, CSS
filters, opacity, and rotate and scale on hover, with an adjustable
transition speed.

Lightbox title: full typography, colour, text shadow, alignment and margin.

Outbound button: typography, padding, rounding, border and hover colours.

== Installation ==

1. Plugins > Add New > Upload Plugin
2. Choose the zip file, Install Now, then Activate
3. Edit any listing or template with Elementor and search the widget panel
   for "Teaching Video"

== Upgrading from 1.6.1 ==

Straight replacement, nothing to re-set.

Fixes an issue where the playlist of parts was collapsed to 0px height when
the "Tallest the list may get" slider was left at 0, leaving only the first
video visible. Also ensures inline video players on single templates
automatically show the playlist when a teaching comes in parts.

== Upgrading from 1.6.3 ==

Straight replacement, nothing to re-set.

There is a new setting in the Parts list section, "Never taller than the
player". It is on for desktop and off for tablet and phone, which matches where
the list sits beside the player and where it drops underneath.

With it on, the list is exactly as tall as the player however wide the window
is, and the parts scroll inside it. A pixel height could never do that, because
the player is as tall as a share of its own width, so it grows and shrinks with
the window while a fixed number does not. If there are fewer parts than fit,
the panel simply has space below the last one.

"Tallest the list may get" still works and is what applies wherever this new
setting is off, which is why both are kept.

== Upgrading from 1.6.2 ==

Straight replacement. Two things behave differently on purpose.

Every on/off switch can now be turned off. Elementor stores an empty value for
a switch that is off, which the widget could not tell apart from a switch that
had never been touched, so anything that started switched on stayed on however
often you clicked it. Eleven switches were affected, "Show the number" among
them. If you had switched something off and it kept coming back, it will stay
off now.

"Tallest the list may get" starts empty and the list runs its full length until
you give it a height. The old setting is not carried over, because earlier
versions saved a zero there that collapsed the list, so it starts clean rather
than inheriting a bad value. Set it again if you want the list to scroll.

== Upgrading from 1.6.0 ==

Straight replacement, nothing to re-set. Clear your caching plugin afterwards,
since the old pages hold the broken copy of the script.

1.6.0 did not survive LiteSpeed Cache. Its iframe lazy-loading rewrites
anything shaped like an iframe tag in the page source, and it does not stop at
real markup, so it also rewrote the players written inside the script. That
left the script unreadable to the browser, and since one bad line stops the
whole file, the lightbox stopped opening. The players are now assembled from
DOM calls, so there is no tag-shaped text left for a cache plugin to find.

== Upgrading from 1.5.0 ==

Nothing needs re-setting. Posts without a parts field behave exactly as they
did, including the ones holding a YouTube playlist address.

Once the parts field exists, check the "When a teaching has several parts"
setting on each place the widget is used: "Link to the teaching page" on a
listing grid, "Show the playlist here" on the single template.

== Upgrading from 1.4.0 ==

The lightbox is added to the end of the page, outside the widget, which is why
Elementor could not reach it before. It now carries the widget's element id and
every rule is scoped to that id, so ordinary Elementor controls work on it.

Three sets of controls were replaced by richer ones and need setting again:
the lightbox close button, the thumbnail grayscale and brightness sliders, and
the play button drop shadow. The built-in defaults are sensible, so nothing
looks broken while you get to it.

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

Starting the next part automatically talks to YouTube and Vimeo with plain
browser messages rather than loading either of their API scripts, so turning
it on costs nothing in page weight.

Requires Elementor 3.5 or newer.
