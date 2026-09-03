# Teaching Video Widget

An Elementor widget for [chamtrul-rinpoche.com](https://chamtrul-rinpoche.com/).
It plays YouTube videos, YouTube playlists, Vimeo videos and self-hosted files
from a custom field, and opens them in a lightbox on your own site.

It works out the platform from the address on its own, so there is no source
field to fill in and no conditional visibility to configure.

## What it reads

The widget looks at these custom fields in order and uses the first one that
has a value:

    video-url  →  external-url  →  video

It understands `watch?v=`, `youtu.be/`, `/shorts/`, `/embed/`, `playlist?list=`,
`player.vimeo.com/video/`, Vimeo private-link hashes, and `.mp4` / `.webm` /
`.ogg` files. Start times such as `&t=11s` are carried through.

Anything it cannot embed becomes a styled outbound button rather than a broken
player.

## Installing

Download the zip from the [latest release](../../releases/latest), then in
WordPress go to **Plugins → Add New → Upload Plugin**.

## Keeping it updated

1. Change the `GitHub Plugin URI` header in `cr-teaching-video.php` to your own
   `owner/repo`, or add `define( 'CR_TV_GITHUB_REPO', 'owner/repo' );` to
   `wp-config.php`.
2. Publish a release here with a tag such as `v1.4.0`, matching the `Version`
   header in the plugin file.
3. The site picks it up within six hours, or immediately if you use the
   **Check for updates** link on the Plugins screen.

### Private repositories

This works with a private repo. Add a read-only token to `wp-config.php`:

```php
define( 'CR_TV_GITHUB_TOKEN', 'github_pat_...' );
```

Create it under **Settings → Developer settings → Personal access tokens →
Fine-grained tokens**, limited to this one repository, with **Contents:
Read-only**. Nothing else is needed.

Never commit the token to this repository. If it is missing or expires, the
Plugins screen shows a warning instead of updates quietly stopping.

Pushing a `v*` tag runs the workflow in `.github/workflows/release.yml`, which
builds the zip and attaches it to the release automatically.

## Releasing a new version

```bash
# bump both the Version header and CR_TEACHING_VIDEO_VERSION first
git commit -am "Version 1.3.0"
git tag v1.3.0
git push origin main --tags
```

## Requirements

WordPress 6.0, PHP 7.4, Elementor 3.5 or newer.

## Licence

GPL-2.0-or-later.
