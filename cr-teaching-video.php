<?php
/**
 * Plugin Name:       Teaching Video Widget
 * Plugin URI:        https://chamtrul-rinpoche.com/
 * GitHub Plugin URI: AllGoodVajra/cr-teaching-video
 * Update URI:        https://github.com/AllGoodVajra/cr-teaching-video
 * Description:       One Elementor widget that plays YouTube videos, YouTube playlists, Vimeo videos and self-hosted files from a custom field, with a fully stylable lightbox. Works out the platform on its own, so no source field and no Dynamic Visibility are needed.
 * Version:           1.7.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Built for chamtrul-rinpoche.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cr-teaching-video
 *
 * ---------------------------------------------------------------------------
 * HOW TO USE
 *
 * 1. Plugins > Add New > Upload Plugin > choose the zip > Install > Activate.
 * 2. Edit any listing or template with Elementor.
 * 3. Search the widget panel for "Teaching Video" and drag it in.
 *
 * It reads your fields in this order and uses the first one with a value:
 *     video-url  ->  external-url  ->  video
 *
 * Recognises YouTube videos, YouTube playlists, Vimeo (including private-link
 * hashes) and self-hosted mp4 / webm / ogg files. Anything else becomes a
 * tidy outbound button instead of a broken player.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.1.0
 *
 * - Play button icon now comes from the Elementor icon library
 * - Full hover design: overlay colour or gradient, thumbnail zoom, grayscale
 *   and brightness, separate normal and hover states for the play button
 * - Frame padding, background, border, corner rounding and box shadow
 * - Duration badge: typography, colours, padding, rounding, position
 * - Lightbox: width, backdrop colour and blur, corner rounding, caption
 *   typography, and a fully styled close button with its own hover state
 * - Self-hosted video files play in a native player
 * - Per-provider CSS classes so playlists can look different from single videos
 *
 * Note for anyone upgrading from 1.0.0: the play arrow colour control was
 * renamed, so re-pick that one colour after updating. Everything else carries
 * over untouched.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.4.0
 *
 * - Vimeo thumbnails. The poster image is fetched from Vimeo and cached for a
 *   month, with a per-page limit so a large grid never stalls.
 * - Optional duration badge straight from Vimeo when the Length field is empty.
 * - A "Refresh video thumbnails" link on the Plugins screen.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.7.2
 *
 * - Update checks ignore an old GitHub token in wp-config.php that GitHub
 *   rejects, now that the repository is public.
 *
 * WHAT IS NEW IN 1.7.1
 *
 * - The parts list can be told never to grow taller than the player (from the
 *   1.6.4 work that was never installed). Style tab > playlist > "Never taller
 *   than the player". On by default on desktop, off on tablet and phone.
 *
 * WHAT IS NEW IN 1.7.0
 *
 * - Updates come from GitHub (AllGoodVajra/cr-teaching-video). No widget changes.
 *
 * WHAT IS NEW IN 1.6.4
 *
 * - The parts list can be told never to grow taller than the player. It becomes
 *   exactly as tall as the player at every screen width and the parts scroll
 *   inside it, which a pixel height could not do, since the player is as tall
 *   as a share of its own width and both change with the window.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.6.3
 *
 * - Every on/off switch can now actually be switched off. Elementor saves an
 *   empty value for a switch that is off, which was indistinguishable from
 *   "never set", so any switch that started on could not be turned off. That
 *   affected eleven of them, including "Show the number".
 * - "Tallest the list may get" works. The previous version wrote an inline
 *   max-height onto the list, and an inline style beats anything the Style
 *   tab writes, so the control could never win. The list is capped from the
 *   Style tab like every other control now.
 * - New heading above the parts, showing the title of the teaching or wording
 *   of your own, with its own full set of style controls. It sits above the
 *   scrolling area, so it stays put while the parts scroll under it.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.6.2
 *
 * - Fixed: playlist list collapsing to 0px height when pl_maxh was left at 0.
 * - Fixed: multi-part teachings defaulting to 'link' instead of showing the
 *   playlist on inline players.
 * - Added inline style override and script guard to uncollapse any playlists
 *   affected by cached max-height: 0px.
 * - Enhanced repeater subfield reading to support array format with url keys.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.6.1
 *
 * - Players are now built with DOM calls instead of being written out as
 *   HTML text. Caching plugins that lazy-load iframes rewrite anything
 *   shaped like an iframe tag in the page source, including inside a
 *   JavaScript string, which broke the whole script and with it the
 *   lightbox. Nothing in the script looks like a tag any more.
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.6.0
 *
 * - A teaching filmed over several sittings is one post with several parts,
 *   read from a JetEngine repeater field called "parts"
 * - Parts can mix YouTube, Vimeo and self-hosted files in one teaching, in
 *   whatever order the repeater rows are in
 * - One player with a list of parts beside it, switching in place with no
 *   page reload, and a web address per part such as ?part=3
 * - In a listing, a teaching in parts links to its own page and carries a
 *   parts count on the thumbnail, so a card reads as one teaching
 * - Optionally starts the next part when one finishes
 * - Vimeo posters for parts that are not on screen are collected after the
 *   page has loaded, so a long teaching never holds up an archive
 * - Courtesy line built in, from source-name and source-url
 * - Self-hosted files now use the thumbnail as a poster instead of showing
 *   a black rectangle before play
 *
 * ---------------------------------------------------------------------------
 * WHAT IS NEW IN 1.5.0
 *
 * Full styling control, everywhere.
 *
 * The lightbox is added to the end of the page, outside the widget, so until
 * now Elementor could not reach it and only a handful of hand-written options
 * were available. It now carries the widget's element id, and every style rule
 * is scoped to that id, which means ordinary Elementor controls work on it:
 * borders, box shadows, gradients, CSS filters, typography, responsive values
 * and hover states.
 *
 * - Close button: icon from the icon library, six positions, its own x and y
 *   offsets, size, icon size, padding, corner rounding per corner, background
 *   or gradient, border, box shadow, CSS filters, opacity, rotate and scale on
 *   hover, and an adjustable transition speed. All responsive.
 * - Lightbox: vertical position, padding, width, shape, frame colour, corner
 *   rounding, border, box shadow. Backdrop takes a colour or a gradient.
 * - Lightbox title: full typography, colour, text shadow, alignment, margin.
 * - Play button: padding, real box shadow control, CSS filters and rotate, on
 *   both normal and hover.
 * - Thumbnail: the two fixed sliders are replaced by Elementor's CSS Filters
 *   (blur, brightness, contrast, saturation, hue), plus rotate, on both states.
 * - Duration badge: box shadow, text shadow and CSS filters.
 *
 * Note for anyone upgrading from 1.4.0: the close button, the thumbnail
 * grayscale and brightness sliders and the play button drop shadow were
 * replaced by richer controls, so those three need setting again. The built-in
 * defaults are sensible, so nothing looks broken in the meantime.
 *
 * ---------------------------------------------------------------------------
 * UPDATES
 *
 * Put the plugin in a GitHub repository, change the "GitHub Plugin URI"
 * header above to your-name/repo-name, and publish releases tagged v1.3.0,
 * v1.4.0 and so on. New releases then show up on the WordPress Updates screen
 * like any other plugin, and update with one click.
 *
 * The repository may be private. Add a read-only token to wp-config.php:
 *
 *     define( 'CR_TV_GITHUB_TOKEN', 'github_pat_...' );
 *
 * Use a fine-grained token limited to this one repository, with Contents set
 * to Read-only. Never commit the token to the repository itself.
 *
 * Requires Elementor 3.5 or newer.
 * ---------------------------------------------------------------------------
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CR_TEACHING_VIDEO_VERSION', '1.7.2' );

/* ========================================================================== *
 * 1. THE URL READER
 * ========================================================================== */

if ( ! function_exists( 'cr_video_parse_url' ) ) {
	/**
	 * Turns any supported address into something playable.
	 *
	 * @param string $url     Whatever is stored in the field.
	 * @param bool   $privacy Use youtube-nocookie.com instead of youtube.com.
	 * @return array|null     provider, embed, thumb, raw, file
	 */
	function cr_video_parse_url( $url, $privacy = true ) {

		$url = is_string( $url ) ? trim( html_entity_decode( $url, ENT_QUOTES ) ) : '';

		if ( '' === $url ) {
			return null;
		}

		$out = array(
			'provider' => 'link',   // youtube | youtube-playlist | vimeo | file | link
			'embed'    => '',
			'thumb'    => '',
			'file'     => '',
			'id'       => '',
			'hash'     => '',
			'raw'      => $url,
		);

		$parts = wp_parse_url( $url );

		if ( empty( $parts['host'] ) ) {
			return $out;
		}

		$host  = strtolower( $parts['host'] );
		$path  = isset( $parts['path'] ) ? $parts['path'] : '';
		$query = array();

		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
		}

		/* ---------------- Self-hosted video files ---------------- */

		if ( preg_match( '/\.(mp4|webm|ogv|ogg|mov|m4v)$/i', $path ) ) {
			$out['provider'] = 'file';
			$out['file']     = $url;
			return $out;
		}

		/* ---------------- YouTube, including playlists ---------------- */

		$is_youtube = ( false !== strpos( $host, 'youtube.com' ) )
			|| ( false !== strpos( $host, 'youtu.be' ) )
			|| ( false !== strpos( $host, 'youtube-nocookie.com' ) );

		if ( $is_youtube ) {

			$video_id = '';
			$list_id  = isset( $query['list'] ) ? $query['list'] : '';

			if ( false !== strpos( $host, 'youtu.be' ) ) {
				$video_id = trim( $path, '/' );
			} elseif ( preg_match( '#^/(?:embed|v|shorts|live)/([^/?\#]+)#', $path, $m ) ) {
				$video_id = ( 'videoseries' === $m[1] ) ? '' : $m[1];
			} elseif ( ! empty( $query['v'] ) ) {
				$video_id = $query['v'];
			}

			$video_id = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $video_id );
			$list_id  = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $list_id );

			if ( '' === $video_id && '' === $list_id ) {
				return $out;
			}

			$domain = $privacy ? 'https://www.youtube-nocookie.com' : 'https://www.youtube.com';
			$args   = array(
				'rel'            => 0,
				'modestbranding' => 1,
			);

			// Start time: handles ?t=11s, ?t=90, ?start=90, ?t=1h2m3s
			$start = 0;
			foreach ( array( 'start', 't' ) as $key ) {
				if ( empty( $query[ $key ] ) ) {
					continue;
				}
				if ( preg_match( '/^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s?)?$/', (string) $query[ $key ], $tm ) ) {
					$start = ( isset( $tm[1] ) ? (int) $tm[1] : 0 ) * 3600
						+ ( isset( $tm[2] ) ? (int) $tm[2] : 0 ) * 60
						+ ( isset( $tm[3] ) ? (int) $tm[3] : 0 );
				}
				if ( $start > 0 ) {
					break;
				}
			}
			if ( $start > 0 ) {
				$args['start'] = $start;
			}

			if ( '' !== $video_id ) {
				$base            = $domain . '/embed/' . $video_id;
				$out['thumb']    = 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg';
				$out['provider'] = ( '' !== $list_id ) ? 'youtube-playlist' : 'youtube';
				if ( '' !== $list_id ) {
					$args['list'] = $list_id;
				}
			} else {
				$base            = $domain . '/embed/videoseries';
				$args['list']    = $list_id;
				$out['provider'] = 'youtube-playlist';
			}

			$out['embed'] = add_query_arg( $args, $base );
			$out['id']    = ( '' !== $video_id ) ? $video_id : $list_id;

			return $out;
		}

		/* ---------------- Vimeo, including Meridian Trust ---------------- */

		if ( false !== strpos( $host, 'vimeo.com' ) ) {

			$id   = '';
			$hash = isset( $query['h'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', (string) $query['h'] ) : '';

			if ( preg_match( '#/video/(\d+)#', $path, $m ) ) {
				$id = $m[1];
			} elseif ( preg_match( '#/(\d+)(?:/([A-Za-z0-9]+))?#', $path, $m ) ) {
				$id = $m[1];
				if ( '' === $hash && ! empty( $m[2] ) ) {
					$hash = $m[2];
				}
			}

			if ( '' === $id ) {
				return $out;
			}

			$base = 'https://player.vimeo.com/video/' . $id;
			$args = array();

			if ( '' !== $hash ) {
				$args['h'] = $hash;
			}

			$out['provider'] = 'vimeo';
			$out['embed']    = empty( $args ) ? $base : add_query_arg( $args, $base );
			$out['id']       = $id;
			$out['hash']     = $hash;

			return $out;
		}

		/* ---------------- Anything else: an outbound link ---------------- */

		return $out;
	}
}


/* ========================================================================== *
 * 1b. VIMEO LOOKUP
 *
 * Vimeo has no predictable thumbnail address the way YouTube does, so the
 * poster image has to be asked for. The answer is cached for a month, and no
 * more than a handful of lookups happen on any single page load, so a grid of
 * forty videos never turns into forty waiting HTTP requests.
 * ========================================================================== */

if ( ! function_exists( 'cr_video_cache_version' ) ) {
	function cr_video_cache_version() {
		return (int) get_option( 'cr_tv_cache_ver', 1 );
	}
}

if ( ! function_exists( 'cr_video_format_duration' ) ) {
	function cr_video_format_duration( $seconds ) {
		$seconds = (int) $seconds;
		if ( $seconds <= 0 ) {
			return '';
		}
		$h = intdiv( $seconds, 3600 );
		$m = intdiv( $seconds % 3600, 60 );
		$s = $seconds % 60;
		return $h
			? sprintf( '%d:%02d:%02d', $h, $m, $s )
			: sprintf( '%02d:%02d', $m, $s );
	}
}

if ( ! function_exists( 'cr_video_vimeo_meta' ) ) {
	/**
	 * Thumbnail, duration and title for a Vimeo video.
	 *
	 * @param string $id         Numeric Vimeo id.
	 * @param string $hash       Private-link hash, when the video has one.
	 * @param bool   $cache_only Answer from the cache or not at all. Used for
	 *                           the parts of a playlist that are not on screen
	 *                           yet, so a seven-part teaching cannot spend the
	 *                           whole page's lookup budget before it is needed.
	 * @return array|null  thumb, duration, title
	 */
	function cr_video_vimeo_meta( $id, $hash = '', $cache_only = false ) {

		static $budget = null;

		$id = preg_replace( '/[^0-9]/', '', (string) $id );

		if ( '' === $id ) {
			return null;
		}

		$key    = 'cr_tv_vim' . cr_video_cache_version() . '_' . md5( $id . '|' . $hash );
		$cached = get_transient( $key );

		if ( is_array( $cached ) ) {
			return $cached;
		}
		if ( 'none' === $cached ) {
			return null;
		}

		if ( $cache_only ) {
			return null;
		}

		if ( null === $budget ) {
			/**
			 * How many Vimeo lookups one page load may make. Anything beyond
			 * this falls back to the featured image and is picked up on a
			 * later visit, once the earlier ones are cached.
			 */
			$budget = (int) apply_filters( 'cr_video_vimeo_lookup_budget', 4 );
		}

		if ( $budget < 1 ) {
			return null;
		}

		$budget--;

		$page = 'https://vimeo.com/' . $id . ( '' !== $hash ? '/' . $hash : '' );

		$response = wp_remote_get(
			'https://vimeo.com/api/oembed.json?width=1280&url=' . rawurlencode( $page ),
			array(
				'timeout' => 8,
				'headers' => array( 'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url() ),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			set_transient( $key, 'none', 6 * HOUR_IN_SECONDS );
			return null;
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( empty( $body['thumbnail_url'] ) && empty( $body['duration'] ) ) {
			set_transient( $key, 'none', 6 * HOUR_IN_SECONDS );
			return null;
		}

		$data = array(
			'thumb'    => isset( $body['thumbnail_url'] ) ? (string) $body['thumbnail_url'] : '',
			'duration' => isset( $body['duration'] ) ? (int) $body['duration'] : 0,
			'title'    => isset( $body['title'] ) ? (string) $body['title'] : '',
		);

		set_transient( $key, $data, 30 * DAY_IN_SECONDS );

		return $data;
	}
}

/* ========================================================================== *
 * 1c. THE PARTS REPEATER
 *
 * A teaching filmed in several sittings is one post with several parts, held
 * in a JetEngine repeater field. This reads that field without caring how
 * JetEngine happened to store it, because that has changed between versions
 * and can differ again depending on how a row was written.
 * ========================================================================== */

if ( ! function_exists( 'cr_video_parse_hms' ) ) {
	/**
	 * Turn "1:02:03", "8:15" or "45" into seconds. Returns 0 when unreadable,
	 * so a missing or mistyped length never breaks a running total.
	 *
	 * @param string $value Duration written the way a person would write it.
	 * @return int Seconds.
	 */
	function cr_video_parse_hms( $value ) {

		$value = trim( (string) $value );

		if ( '' === $value || ! preg_match( '/^[0-9:.\s]+$/', $value ) ) {
			return 0;
		}

		$bits  = array_reverse( array_map( 'intval', explode( ':', $value ) ) );
		$total = 0;
		$mult  = array( 1, 60, 3600 );

		foreach ( $bits as $i => $bit ) {
			if ( ! isset( $mult[ $i ] ) ) {
				break;
			}
			$total += $bit * $mult[ $i ];
		}

		return $total;
	}
}

if ( ! function_exists( 'cr_video_row_value' ) ) {
	/**
	 * Pull one value out of a repeater row, trying a few spellings of the key.
	 * JetEngine sub-fields are named by hand, so a hyphen can easily become an
	 * underscore without anyone noticing until the front end goes blank.
	 *
	 * @param array $row     One repeater row.
	 * @param array $aliases Key names to try, best first.
	 * @return string
	 */
	function cr_video_row_value( $row, $aliases ) {

		foreach ( $aliases as $key ) {
			if ( ! isset( $row[ $key ] ) ) {
				continue;
			}
			$val = $row[ $key ];
			if ( is_array( $val ) ) {
				if ( isset( $val['url'] ) && is_scalar( $val['url'] ) && '' !== trim( (string) $val['url'] ) ) {
					return trim( (string) $val['url'] );
				}
			} elseif ( is_scalar( $val ) && '' !== trim( (string) $val ) ) {
				return trim( (string) $val );
			}
		}

		return '';
	}
}

if ( ! function_exists( 'cr_video_get_parts' ) ) {
	/**
	 * Read the parts of a teaching.
	 *
	 * Row order is play order and is never sorted. Rows without an address are
	 * dropped, because an empty row is a half-finished edit rather than a part.
	 *
	 * @param int    $post_id Post to read.
	 * @param string $field   Repeater field name.
	 * @return array List of arrays with title, url and length.
	 */
	function cr_video_get_parts( $post_id, $field = 'parts' ) {

		$post_id = (int) $post_id;
		$field   = trim( (string) $field );

		if ( ! $post_id || '' === $field ) {
			return array();
		}

		$raw = get_post_meta( $post_id, $field, true );

		// JetEngine has stored repeaters as a real array, as JSON and as a
		// serialized string at different times. Accept all three.
		if ( is_string( $raw ) ) {
			$raw = trim( $raw );
			if ( '' === $raw ) {
				return array();
			}
			$decoded = json_decode( $raw, true );
			if ( is_array( $decoded ) ) {
				$raw = $decoded;
			} else {
				$unserialized = maybe_unserialize( $raw );
				$raw          = is_array( $unserialized ) ? $unserialized : array();
			}
		}

		if ( ! is_array( $raw ) || empty( $raw ) ) {
			return array();
		}

		$parts = array();

		foreach ( $raw as $row ) {

			if ( ! is_array( $row ) ) {
				continue;
			}

			$url = cr_video_row_value( $row, array( 'part-url', 'part_url', 'url', 'video-url', 'video_url', 'link' ) );

			if ( '' === $url ) {
				continue;
			}

			$parts[] = array(
				'title'  => cr_video_row_value( $row, array( 'part-title', 'part_title', 'title', 'name', 'label' ) ),
				'url'    => $url,
				'length' => cr_video_row_value( $row, array( 'part-length', 'part_length', 'length', 'duration', 'time' ) ),
			);
		}

		/**
		 * Last chance to change the parts of a teaching before they are drawn.
		 *
		 * @param array $parts   Rows with title, url and length.
		 * @param int   $post_id Post the rows belong to.
		 */
		return apply_filters( 'cr_video_parts', $parts, $post_id );
	}
}

if ( ! function_exists( 'cr_video_parts_runtime' ) ) {
	/**
	 * Combined running time of a set of parts, already formatted.
	 * Returns an empty string unless every part has a readable length, since a
	 * total that quietly leaves one part out is worse than no total at all.
	 *
	 * @param array $parts Rows from cr_video_get_parts().
	 * @return string
	 */
	function cr_video_parts_runtime( $parts ) {

		$total = 0;

		foreach ( $parts as $part ) {
			$seconds = cr_video_parse_hms( $part['length'] );
			if ( $seconds < 1 ) {
				return '';
			}
			$total += $seconds;
		}

		return $total > 0 ? cr_video_format_duration( $total ) : '';
	}
}

/* ========================================================================== *
 * 2. STYLES AND LIGHTBOX SCRIPT
 * ========================================================================== */

if ( ! function_exists( 'cr_video_assets' ) ) {
	function cr_video_assets() {

		$css = '
.cr-video{position:relative;width:100%;margin:0;box-sizing:border-box}
.cr-video *{box-sizing:border-box}
.cr-video__frame{position:relative;display:block;width:100%;padding:0;border:0;
  padding-top:var(--cr-ratio,56.25%);background:var(--cr-bg,#0f0f0f);
  border-radius:var(--cr-radius,4px);overflow:hidden;isolation:isolate}
.cr-video__media{position:absolute;top:0;left:0;width:100%;height:100%;
  overflow:hidden;border-radius:inherit}
.cr-video__media img{width:100%;height:100%;object-fit:cover;display:block;margin:0;
  transform:rotate(var(--cr-rot,0deg)) scale(var(--cr-zoom,1));
  transition:transform var(--cr-speed,.35s) ease, filter var(--cr-speed,.35s) ease,
    opacity var(--cr-speed,.35s) ease}
.cr-video__frame > iframe,
.cr-video__frame > video{position:absolute;top:0;left:0;width:100%;height:100%;
  border:0;display:block;margin:0;border-radius:inherit;background:#000}
:is(button,a).cr-video__frame{cursor:pointer;appearance:none;-webkit-appearance:none;
  font:inherit;color:inherit;text-align:left;text-decoration:none}
:is(button,a).cr-video__frame:focus-visible{outline:3px solid var(--cr-accent,#c8813a);
  outline-offset:3px}
:is(button,a).cr-video__frame:hover .cr-video__media img{
  transform:rotate(var(--cr-rot-h,var(--cr-rot,0deg))) scale(var(--cr-zoom-h,1))}

.cr-video__overlay{position:absolute;top:0;left:0;width:100%;height:100%;
  background:rgba(0,0,0,.18);opacity:1;pointer-events:none;border-radius:inherit;
  transition:opacity var(--cr-speed,.35s) ease, background var(--cr-speed,.35s) ease}
.cr-video__overlay--hover{opacity:0}
:is(button,a).cr-video__frame:hover .cr-video__overlay--base{opacity:0}
:is(button,a).cr-video__frame:hover .cr-video__overlay--hover{opacity:1}

.cr-video__play{position:absolute;z-index:3;display:grid;place-items:center;
  box-sizing:border-box;
  width:var(--cr-play-size,68px);height:var(--cr-play-size,68px);
  border-radius:var(--cr-play-radius,50%);
  background:var(--cr-play-bg,rgba(255,255,255,.92));
  color:var(--cr-play-color,#141414);
  border:var(--cr-play-bw,0px) solid var(--cr-play-bc,transparent);
  box-shadow:var(--cr-play-shadow,0 4px 20px rgba(0,0,0,.35));
  transition:transform var(--cr-speed,.35s) ease, background var(--cr-speed,.35s) ease,
    color var(--cr-speed,.35s) ease, border-color var(--cr-speed,.35s) ease,
    box-shadow var(--cr-speed,.35s) ease, filter var(--cr-speed,.35s) ease,
    opacity var(--cr-speed,.35s) ease;
  pointer-events:none}
.cr-video__icon{display:grid;place-items:center;line-height:1;color:inherit;
  font-size:calc(var(--cr-play-size,68px) * var(--cr-play-icon,42) / 100)}
.cr-video__icon svg{width:1em;height:1em;fill:currentColor;display:block}
.cr-video__icon i{font-size:1em;line-height:1;color:currentColor;width:auto;height:auto}
.cr-video__icon img{width:1em;height:1em;display:block}
.cr-video__play--triangle .cr-video__icon{transform:translateX(6%)}

.cr-video--pos-center .cr-video__play{top:50%;left:50%;
  transform:translate(-50%,-50%) rotate(var(--cr-play-rot,0deg)) scale(var(--cr-play-scale,1))}
.cr-video--pos-center :is(button,a).cr-video__frame:hover .cr-video__play{
  transform:translate(-50%,-50%) rotate(var(--cr-play-rot-h,var(--cr-play-rot,0deg))) scale(var(--cr-play-scale-h,1.08))}
.cr-video--pos-tl .cr-video__play{top:var(--cr-play-off,14px);left:var(--cr-play-off,14px);
  transform:rotate(var(--cr-play-rot,0deg)) scale(var(--cr-play-scale,1))}
.cr-video--pos-tr .cr-video__play{top:var(--cr-play-off,14px);right:var(--cr-play-off,14px);
  transform:rotate(var(--cr-play-rot,0deg)) scale(var(--cr-play-scale,1))}
.cr-video--pos-bl .cr-video__play{bottom:var(--cr-play-off,14px);left:var(--cr-play-off,14px);
  transform:rotate(var(--cr-play-rot,0deg)) scale(var(--cr-play-scale,1))}
.cr-video--pos-br .cr-video__play{bottom:var(--cr-play-off,14px);right:var(--cr-play-off,14px);
  transform:rotate(var(--cr-play-rot,0deg)) scale(var(--cr-play-scale,1))}
.cr-video--pos-tl :is(button,a).cr-video__frame:hover .cr-video__play,
.cr-video--pos-tr :is(button,a).cr-video__frame:hover .cr-video__play,
.cr-video--pos-bl :is(button,a).cr-video__frame:hover .cr-video__play,
.cr-video--pos-br :is(button,a).cr-video__frame:hover .cr-video__play{
  transform:rotate(var(--cr-play-rot-h,var(--cr-play-rot,0deg))) scale(var(--cr-play-scale-h,1.08))}
:is(button,a).cr-video__frame:hover .cr-video__play{
  background:var(--cr-play-bg-h,var(--cr-play-bg,rgba(255,255,255,.92)));
  color:var(--cr-play-color-h,var(--cr-play-color,#141414));
  border-color:var(--cr-play-bc-h,var(--cr-play-bc,transparent))}
.cr-video--play-reveal .cr-video__play{opacity:0}
.cr-video--play-reveal :is(button,a).cr-video__frame:hover .cr-video__play,
.cr-video--play-reveal :is(button,a).cr-video__frame:focus-visible .cr-video__play{opacity:1}

.cr-video__badge{position:absolute;z-index:4;
  font-size:var(--cr-badge-size,12px);font-weight:600;line-height:1;
  letter-spacing:.02em;font-variant-numeric:tabular-nums;
  padding:var(--cr-badge-pad,5px 8px);
  border-radius:var(--cr-badge-radius,3px);
  background:var(--cr-badge-bg,rgba(0,0,0,.78));
  color:var(--cr-badge-fg,#fff)}
.cr-video--badge-br .cr-video__badge{right:var(--cr-badge-off,10px);bottom:var(--cr-badge-off,10px)}
.cr-video--badge-bl .cr-video__badge{left:var(--cr-badge-off,10px);bottom:var(--cr-badge-off,10px)}
.cr-video--badge-tr .cr-video__badge{right:var(--cr-badge-off,10px);top:var(--cr-badge-off,10px)}
.cr-video--badge-tl .cr-video__badge{left:var(--cr-badge-off,10px);top:var(--cr-badge-off,10px)}

.cr-video__external{display:inline-flex;align-items:center;gap:8px;
  padding:11px 18px;border-radius:4px;text-decoration:none;font-weight:600;
  background:var(--cr-accent,#c8813a);color:#fff;
  transition:background .25s ease,color .25s ease,border-color .25s ease}
.cr-video__external:hover,.cr-video__external:focus{color:#fff}
.cr-video__notice{padding:14px 16px;border:1px dashed #b6b6b6;border-radius:4px;
  color:#767676;font-size:13px;background:#fafafa}

/* -------------------------------------------------------------------------
   A teaching in several parts. One player, one list of parts beside it.
   The direction is a normal Elementor control, so the list sits to the right
   on a desktop and underneath on a phone without any breakpoint written here.
   ------------------------------------------------------------------------- */
.cr-playlist{display:flex;flex-direction:row;gap:18px;align-items:flex-start;width:100%}
.cr-playlist__player{flex:1 1 auto;min-width:0;width:100%}
.cr-playlist__list{flex:0 0 auto;box-sizing:border-box;width:320px;
  display:flex;flex-direction:column;min-height:0;
  align-self:var(--cr-pl-self,auto);
  margin:0;padding:0;list-style:none}

/* The heading sits above the scrolling area, so it stays put while the parts
   scroll under it. */
.cr-playlist__heading{flex:0 0 auto;margin:0 0 10px;
  font-size:17px;line-height:1.35;font-weight:600;color:inherit}

/* Holds the scrolling parts.

   The player is as tall as a share of its own width, so its height changes with
   the window and cannot be written down as a number. To keep the list from
   growing past it, the parts inside are lifted out of the flow, which leaves
   this box contributing no height of its own. The player is then the only thing
   setting the height of the row, the list is stretched to match it, and the
   parts fill whatever is left under the heading.

   The floor only exists for the case where that goes wrong. If the list is ever
   matched to the player while sitting above or below it, there is no height to
   take, and without a floor the parts would collapse to nothing and paint over
   whatever follows. Four ems keeps one part on screen and the rest reachable,
   which reads as a setting to fix rather than as content that vanished. It is
   far below any real player, so it never binds when things are set up right. */
.cr-playlist__scroll{flex:1 1 auto;position:relative;
  min-height:var(--cr-pl-scroll-min,0)}

/* Only this part scrolls. With nothing set it runs its full length, so an
   untouched widget renders exactly as it did before. */
.cr-playlist__items{display:flex;flex-direction:column;gap:8px;
  min-height:0;overflow-y:auto;
  position:var(--cr-pl-items-pos,static);inset:0;
  max-height:var(--cr-pl-items-mh,var(--cr-pl-mh,none))}
.cr-playlist__item{position:relative;display:flex;align-items:center;gap:12px;
  width:100%;box-sizing:border-box;margin:0;padding:10px;
  text-align:left;cursor:pointer;font:inherit;color:inherit;
  appearance:none;-webkit-appearance:none;
  background:transparent;border:0;border-radius:4px;
  transition:background-color .25s ease,color .25s ease,border-color .25s ease,
    box-shadow .25s ease,opacity .25s ease,transform .25s ease}
.cr-playlist__item:focus-visible{outline:3px solid var(--cr-accent,#c8813a);
  outline-offset:2px}
.cr-playlist__num{flex:0 0 auto;font-variant-numeric:tabular-nums;line-height:1.2}
.cr-playlist__thumb{flex:0 0 auto;position:relative;display:block;overflow:hidden;
  width:92px;aspect-ratio:16 / 9;border-radius:3px;background:#141414}
.cr-playlist__thumb img{width:100%;height:100%;display:block;object-fit:cover}
.cr-playlist__thumb:empty{background:#141414}
.cr-playlist__body{flex:1 1 auto;min-width:0;display:flex;flex-direction:column;gap:2px}
.cr-playlist__title{display:block;overflow-wrap:anywhere}
.cr-playlist__len{display:block;font-size:.85em;opacity:.75;
  font-variant-numeric:tabular-nums}
.cr-playlist__mark{flex:0 0 auto;display:none;line-height:1}
.cr-playlist__item.is-active .cr-playlist__mark{display:inline-flex}
.cr-playlist__mark svg{width:1em;height:1em;display:block;fill:currentColor}
.cr-playlist__mark i{font-size:1em;line-height:1;font-style:normal}
.cr-playlist__mark img{width:1em;height:1em;display:block}

/* The parts count on a listing card, positioned like the duration badge. */
.cr-video__parts{position:absolute;z-index:4;
  padding:3px 9px;border-radius:3px;
  background:rgba(12,12,14,.82);color:#fff;
  font-size:12px;line-height:1.5;letter-spacing:.02em}
.cr-video--parts-tl .cr-video__parts{left:var(--cr-parts-off,10px);top:var(--cr-parts-off,10px)}
.cr-video--parts-tr .cr-video__parts{right:var(--cr-parts-off,10px);top:var(--cr-parts-off,10px)}
.cr-video--parts-bl .cr-video__parts{left:var(--cr-parts-off,10px);bottom:var(--cr-parts-off,10px)}
.cr-video--parts-br .cr-video__parts{right:var(--cr-parts-off,10px);bottom:var(--cr-parts-off,10px)}

/* Courtesy line, for the films that belong to someone else. */
.cr-video__credit{margin:10px 0 0;font-size:13px;line-height:1.6;color:#5b5b5b}
.cr-video__credit a{color:inherit;text-decoration:underline;
  transition:color .25s ease,text-decoration-color .25s ease}

.cr-lightbox{position:fixed;inset:0;z-index:99999;display:none;
  align-items:center;justify-content:center;padding:24px}
.cr-lightbox.is-open{display:flex}
.cr-lightbox__backdrop{position:absolute;inset:0;cursor:pointer;
  background:rgba(6,6,8,.9);
  -webkit-backdrop-filter:blur(var(--cr-lb-blur,0px));
  backdrop-filter:blur(var(--cr-lb-blur,0px))}
.cr-lightbox__inner{position:relative;width:100%;max-width:1140px}
.cr-lightbox__frame{position:relative;width:100%;padding-top:56.25%;
  background:#000;border-radius:6px;overflow:hidden;
  box-shadow:0 30px 80px rgba(0,0,0,.55)}
.cr-lightbox__frame iframe,.cr-lightbox__frame video{position:absolute;top:0;left:0;
  width:100%;height:100%;border:0;background:#000}

/* Close button. Everything here can be overridden by the widget, which writes
   rules scoped to .cr-lightbox[data-cr-owner="<element id>"]. */
.cr-lightbox__close{position:absolute;z-index:3;
  box-sizing:border-box;
  display:inline-flex;align-items:center;justify-content:center;
  min-width:var(--cr-cl-size,38px);min-height:var(--cr-cl-size,38px);
  width:auto;height:auto;padding:0;margin:0;
  border:0;border-radius:50%;
  background:rgba(255,255,255,.14);
  color:#fff;
  font-size:var(--cr-cl-icon,calc(var(--cr-cl-size,38px) * .5));
  line-height:1;cursor:pointer;
  transition:background var(--cr-cl-dur,.25s) ease,
    background-color var(--cr-cl-dur,.25s) ease,
    color var(--cr-cl-dur,.25s) ease,
    border-color var(--cr-cl-dur,.25s) ease,
    border-width var(--cr-cl-dur,.25s) ease,
    box-shadow var(--cr-cl-dur,.25s) ease,
    filter var(--cr-cl-dur,.25s) ease,
    opacity var(--cr-cl-dur,.25s) ease,
    transform var(--cr-cl-dur,.25s) ease}
.cr-lightbox__close svg{width:1em;height:1em;fill:currentColor;display:block}
.cr-lightbox__close i{font-size:1em;line-height:1;font-style:normal;
  width:auto;height:auto;color:currentColor}
.cr-lightbox__close img{width:1em;height:1em;display:block}
.cr-lightbox__close:hover{
  transform:rotate(var(--cr-cl-rot,0deg)) scale(var(--cr-cl-scale,1.06))}
.cr-lightbox__close:focus-visible{outline:3px solid #fff;outline-offset:2px}

/* Close button positions. The x and y offsets are set by the widget. */
.cr-lightbox--cl-in-tr .cr-lightbox__close{right:var(--cr-cl-x,12px);top:var(--cr-cl-y,12px)}
.cr-lightbox--cl-in-tl .cr-lightbox__close{left:var(--cr-cl-x,12px);top:var(--cr-cl-y,12px)}
.cr-lightbox--cl-out-tr .cr-lightbox__close{right:var(--cr-cl-x,0px);bottom:calc(100% + var(--cr-cl-y,10px))}
.cr-lightbox--cl-out-tl .cr-lightbox__close{left:var(--cr-cl-x,0px);bottom:calc(100% + var(--cr-cl-y,10px))}
.cr-lightbox--cl-scr-tr .cr-lightbox__close{position:fixed;right:var(--cr-cl-x,20px);top:var(--cr-cl-y,20px)}
.cr-lightbox--cl-scr-tl .cr-lightbox__close{position:fixed;left:var(--cr-cl-x,20px);top:var(--cr-cl-y,20px)}

.cr-lightbox__caption{margin:14px 0 0;text-align:center;color:#e9e9ea;font-size:15px}
.cr-video__lbicon{display:none !important}
@media (max-width:600px){
  .cr-lightbox{padding:14px}
}
@media (prefers-reduced-motion:reduce){
  .cr-video__play,.cr-video__overlay,.cr-video__media img,.cr-lightbox__close{transition:none}
}';

		$js = '
/* Players are built with DOM calls, never by writing HTML into innerHTML.
   Optimisers that lazy-load iframes rewrite anything shaped like an iframe
   tag in the page source, including inside a JavaScript string, which turns
   this whole file into a syntax error. Nothing here looks like a tag. */
var crvMake = {

  params: function(url, params){
    var out=String(url||""), k;
    for(k in params){
      if(!Object.prototype.hasOwnProperty.call(params,k)) continue;
      out += (out.indexOf("?")===-1?"?":"&")+k+"="+params[k];
    }
    return out;
  },

  embed: function(src, title){
    var f=document.createElement("iframe");
    f.setAttribute("src", src);
    f.setAttribute("title", title||"");
    f.setAttribute("referrerpolicy","strict-origin-when-cross-origin");
    f.setAttribute("allow","accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share");
    f.setAttribute("allowfullscreen","");
    return f;
  },

  file: function(src, autoplay, poster){
    var v=document.createElement("video");
    v.setAttribute("src", src);
    v.setAttribute("playsinline","");
    v.controls=true;
    if(poster) v.setAttribute("poster", poster);
    if(autoplay) v.autoplay=true;
    return v;
  },

  put: function(frame, el){
    while(frame.firstChild){ frame.removeChild(frame.firstChild); }
    frame.appendChild(el);
    return el;
  }
};

(function(){
  var box=null, lastFocus=null;

  function build(){
    if(box) return box;
    box=document.createElement("div");
    box.className="cr-lightbox";
    box.setAttribute("role","dialog");
    box.setAttribute("aria-modal","true");
    box.setAttribute("aria-label","Video player");
    box.innerHTML=""
      +\'<div class="cr-lightbox__backdrop" data-cr-close></div>\'
      +\'<div class="cr-lightbox__inner">\'
      +  \'<button type="button" class="cr-lightbox__close" data-cr-close aria-label="Close video">&#10005;</button>\'
      +  \'<div class="cr-lightbox__frame"></div>\'
      +  \'<p class="cr-lightbox__caption"></p>\'
      +\'</div>\';
    document.body.appendChild(box);
    box.addEventListener("click",function(e){
      if(!e.target.hasAttribute("data-cr-close")) return;
      if(e.target.classList.contains("cr-lightbox__backdrop") && box.dataset.crNobackdrop==="1") return;
      close();
    });
    return box;
  }

  /* The lightbox lives at the end of the page, outside the widget, so Elementor
     cannot reach it with the usual wrapper selector. Instead the widget writes
     rules scoped to .cr-lightbox[data-cr-owner="<element id>"] and we stamp that
     id on the lightbox each time it opens. */
  function applyOwner(t){
    box.removeAttribute("style");
    box.className="cr-lightbox";
    var pos=t.getAttribute("data-cr-lb-close")||"in-tr";
    box.classList.add("cr-lightbox--cl-"+pos);
    box.setAttribute("data-cr-owner", t.getAttribute("data-cr-owner")||"");
    box.dataset.crNobackdrop = t.getAttribute("data-cr-lb-backdropclose")==="no" ? "1" : "0";

    var btn=box.querySelector(".cr-lightbox__close");
    var wrap=t.closest ? t.closest(".cr-video") : null;
    var src=wrap ? wrap.querySelector(".cr-video__lbicon") : null;
    btn.innerHTML = (src && src.innerHTML.replace(/\s/g,"")) ? src.innerHTML : "&#10005;";
    var lbl=t.getAttribute("data-cr-lb-closelabel");
    btn.setAttribute("aria-label", lbl || "Close video");
  }

  function open(t){
    build();
    applyOwner(t);
    lastFocus=document.activeElement;

    var src=t.getAttribute("data-cr-embed");
    var file=t.getAttribute("data-cr-file");
    var title=t.getAttribute("data-cr-title")||"";
    var auto=t.getAttribute("data-cr-autoplay")!=="no";
    var frame=box.querySelector(".cr-lightbox__frame");

    if(file){
      crvMake.put(frame, crvMake.file(file, auto, ""));
    }else{
      crvMake.put(frame, crvMake.embed(crvMake.params(src, auto?{autoplay:1}:{}), title));
    }

    var cap=box.querySelector(".cr-lightbox__caption");
    var showCap = t.getAttribute("data-cr-caption")!=="no" && title;
    cap.textContent = showCap ? title : "";
    cap.style.display = showCap ? "" : "none";

    box.classList.add("is-open");
    document.body.style.overflow="hidden";
    box.querySelector(".cr-lightbox__close").focus();
    document.addEventListener("keydown",onKey);
  }

  function close(){
    if(!box) return;
    box.classList.remove("is-open");
    box.querySelector(".cr-lightbox__frame").innerHTML="";
    document.body.style.overflow="";
    document.removeEventListener("keydown",onKey);
    if(lastFocus && lastFocus.focus) lastFocus.focus();
  }

  function onKey(e){
    if(e.key==="Escape"){ close(); return; }
    if(e.key!=="Tab") return;
    var f=box.querySelectorAll("button, iframe, video");
    if(!f.length) return;
    var first=f[0], last=f[f.length-1];
    if(e.shiftKey && document.activeElement===first){ e.preventDefault(); last.focus(); }
    else if(!e.shiftKey && document.activeElement===last){ e.preventDefault(); first.focus(); }
  }

  document.addEventListener("click",function(e){
    var t=e.target.closest ? e.target.closest("[data-cr-embed],[data-cr-file]") : null;
    if(!t) return;
    e.preventDefault();
    open(t);
  });
})();

/* A teaching in several parts. The list swaps the player in place, so nothing
   reloads. Part items deliberately use data-cr-part-embed rather than
   data-cr-embed, so the lightbox handler above never sees them. */
(function(){

  function qs(el,sel){ return el ? el.querySelector(sel) : null; }
  function items(pl){ return pl ? pl.querySelectorAll(".cr-playlist__item") : []; }

  /* YouTube and Vimeo both answer plain postMessage, so finishing a part can
     start the next one without loading either of their API scripts. */
  function armPlayer(frame,pl){
    var f=qs(frame,"iframe");
    if(!f) return;
    var send=function(){
      try{
        f.contentWindow.postMessage(JSON.stringify({event:"listening",id:1,channel:"widget"}),"*");
        f.contentWindow.postMessage(JSON.stringify({method:"addEventListener",value:"ended"}),"*");
        f.contentWindow.postMessage(JSON.stringify({method:"addEventListener",value:"finish"}),"*");
      }catch(err){}
    };
    f.addEventListener("load",send);
    setTimeout(send,800);
    setTimeout(send,2500);
  }

  function indexOfActive(pl){
    var list=items(pl),i;
    for(i=0;i<list.length;i++){ if(list[i].classList.contains("is-active")) return i; }
    return -1;
  }

  function setActive(pl,item,autoplay,updateUrl){

    if(!pl||!item) return;

    var list=items(pl), idx=-1, i, on;
    for(i=0;i<list.length;i++){
      on=(list[i]===item);
      if(on) idx=i;
      list[i].classList.toggle("is-active",on);
      if(on){ list[i].setAttribute("aria-current","true"); }
      else{ list[i].removeAttribute("aria-current"); }
    }

    var frame=qs(pl,".cr-playlist__frame");
    if(!frame) return;

    var embed=item.getAttribute("data-cr-part-embed")||"";
    var file=item.getAttribute("data-cr-part-file")||"";
    var title=item.getAttribute("data-cr-part-title")||"";
    var poster=item.getAttribute("data-cr-part-poster")||"";
    var next=(pl.getAttribute("data-cr-autonext")==="yes");

    if(file){
      var v=crvMake.put(frame, crvMake.file(file, autoplay, poster));
      if(next){ v.addEventListener("ended",function(){ advance(pl); }); }
    }else{
      var p={};
      if(autoplay) p.autoplay=1;
      if(next) p.enablejsapi=1;
      crvMake.put(frame, crvMake.embed(crvMake.params(embed,p), title));
      if(next) armPlayer(frame,pl);
    }

    if(updateUrl && pl.getAttribute("data-cr-deeplink")==="yes"
      && window.history && history.replaceState){
      try{
        var u=new URL(window.location.href);
        u.searchParams.set("part",String(idx+1));
        history.replaceState({},"",u.toString());
      }catch(err){}
    }
  }

  function advance(pl){
    var list=items(pl), i=indexOfActive(pl);
    if(i<0||i+1>=list.length) return;
    setActive(pl,list[i+1],true,true);
    if(list[i+1].scrollIntoView){
      list[i+1].scrollIntoView({block:"nearest",inline:"nearest"});
    }
  }

  document.addEventListener("click",function(e){
    var item=e.target.closest ? e.target.closest(".cr-playlist__item") : null;
    if(!item) return;
    e.preventDefault();
    setActive(item.closest(".cr-playlist"),item,true,true);
  });

  window.addEventListener("message",function(e){
    var d=e.data;
    if(typeof d==="string"){ try{ d=JSON.parse(d); }catch(err){ return; } }
    if(!d||typeof d!=="object") return;

    var done=false;
    if(d.event==="onStateChange" && Number(d.info)===0) done=true;
    if(d.event==="infoDelivery" && d.info && Number(d.info.playerState)===0) done=true;
    if(d.event==="ended"||d.event==="finish") done=true;
    if(!done) return;

    var frames=document.querySelectorAll(".cr-playlist__frame iframe"),i;
    for(i=0;i<frames.length;i++){
      if(frames[i].contentWindow===e.source){
        advance(frames[i].closest(".cr-playlist"));
        return;
      }
    }
  });

  function initDeepLink(){
    var m=/[?&]part=(\d+)/.exec(window.location.search||"");
    if(!m) return;
    var n=parseInt(m[1],10);
    var pls=document.querySelectorAll(".cr-playlist"),i,list;
    for(i=0;i<pls.length;i++){
      if(pls[i].getAttribute("data-cr-deeplink")!=="yes") continue;
      list=items(pls[i]);
      if(n>=1&&n<=list.length&&!list[n-1].classList.contains("is-active")){
        setActive(pls[i],list[n-1],false,false);
      }
    }
  }

  function armExisting(){
    var pls=document.querySelectorAll(".cr-playlist"),i,frame,v;
    for(i=0;i<pls.length;i++){
      if(pls[i].getAttribute("data-cr-autonext")!=="yes") continue;
      frame=qs(pls[i],".cr-playlist__frame");
      if(!frame) continue;
      v=qs(frame,"video");
      if(v){ (function(p){ v.addEventListener("ended",function(){ advance(p); }); })(pls[i]); }
      else{ armPlayer(frame,pls[i]); }
    }
  }

  /* Vimeo posters for the parts that are not on screen are never fetched while
     the page is being built, or one long teaching would spend the whole lookup
     budget. They are asked for here instead, once, after the page is up. */
  function warmOne(pl){

    var url=pl.getAttribute("data-cr-ajax")||"";
    if(!url) return;

    var nonce=pl.getAttribute("data-cr-nonce")||"";
    var nodes=pl.querySelectorAll(".cr-playlist__item[data-cr-vimeo]");
    var want=[],i,holder;

    for(i=0;i<nodes.length;i++){
      holder=qs(nodes[i],".cr-playlist__thumb");
      if(!holder||holder.firstChild) continue;
      want.push(nodes[i].getAttribute("data-cr-vimeo"));
    }

    if(!want.length||!window.fetch) return;

    fetch(url,{
      method:"POST",
      credentials:"same-origin",
      headers:{"Content-Type":"application/x-www-form-urlencoded"},
      body:"action=cr_tv_thumbs&nonce="+encodeURIComponent(nonce)
        +"&ids="+encodeURIComponent(want.slice(0,12).join(","))
    })
    .then(function(r){ return r.json(); })
    .then(function(j){
      if(!j||!j.success||!j.data) return;
      var n2=pl.querySelectorAll(".cr-playlist__item[data-cr-vimeo]"),k,h,img,x;
      for(x=0;x<n2.length;x++){
        k=n2[x].getAttribute("data-cr-vimeo");
        h=qs(n2[x],".cr-playlist__thumb");
        if(!h||h.firstChild||!j.data[k]) continue;
        img=document.createElement("img");
        img.src=j.data[k]; img.alt=""; img.loading="lazy"; img.decoding="async";
        h.appendChild(img);
        if(!n2[x].getAttribute("data-cr-part-poster")){
          n2[x].setAttribute("data-cr-part-poster",j.data[k]);
        }
      }
    })
    .catch(function(){});
  }

  function warmThumbs(){
    var pls=document.querySelectorAll(".cr-playlist[data-cr-ajax]"),i;
    for(i=0;i<pls.length;i++){ warmOne(pls[i]); }
  }

  function boot(){ initDeepLink(); armExisting(); warmThumbs(); }

  if(document.readyState==="loading"){
    document.addEventListener("DOMContentLoaded",boot);
  }else{
    boot();
  }
})();';

		return array(
			'css' => $css,
			'js'  => $js,
		);
	}
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$a = cr_video_assets();

		wp_register_style( 'cr-video', false, array(), CR_TEACHING_VIDEO_VERSION );
		wp_enqueue_style( 'cr-video' );
		wp_add_inline_style( 'cr-video', $a['css'] );

		wp_register_script( 'cr-video', false, array(), CR_TEACHING_VIDEO_VERSION, true );
		wp_enqueue_script( 'cr-video' );
		wp_add_inline_script( 'cr-video', $a['js'] );
	},
	20
);

/* ========================================================================== *
 * 2b. VIMEO POSTERS FOR PARTS THAT WERE NOT ON SCREEN
 *
 * Building a page never waits for the posters of parts nobody is looking at
 * yet. The list asks for them here instead, once the page is already up, so a
 * seven-part teaching cannot slow down the archive it sits in.
 * ========================================================================== */

if ( ! function_exists( 'cr_video_ajax_thumbs' ) ) {
	function cr_video_ajax_thumbs() {

		check_ajax_referer( 'cr_tv_thumbs', 'nonce' );

		$raw = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ids'] ) ) : '';
		$ids = array_slice( array_filter( array_map( 'trim', explode( ',', $raw ) ) ), 0, 12 );

		if ( empty( $ids ) ) {
			wp_send_json_success( array() );
		}

		// Nothing is waiting on a page render here, so this request may make
		// more lookups than a page build is allowed to.
		add_filter(
			'cr_video_vimeo_lookup_budget',
			function () {
				return 12;
			},
			99
		);

		$out = array();

		foreach ( $ids as $pair ) {

			$bits = explode( ':', $pair );
			$id   = preg_replace( '/[^0-9]/', '', $bits[0] );
			$hash = isset( $bits[1] ) ? preg_replace( '/[^a-zA-Z0-9]/', '', $bits[1] ) : '';

			if ( '' === $id ) {
				continue;
			}

			$meta = cr_video_vimeo_meta( $id, $hash );

			if ( ! empty( $meta['thumb'] ) ) {
				$out[ $pair ] = $meta['thumb'];
			}
		}

		wp_send_json_success( $out );
	}
}

add_action( 'wp_ajax_cr_tv_thumbs', 'cr_video_ajax_thumbs' );
add_action( 'wp_ajax_nopriv_cr_tv_thumbs', 'cr_video_ajax_thumbs' );

/* ========================================================================== *
 * 3. THE WIDGET
 * ========================================================================== */

add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {

		if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
			return;
		}

		if ( ! class_exists( 'CR_Teaching_Video_Widget' ) ) {

			class CR_Teaching_Video_Widget extends \Elementor\Widget_Base {

				public function get_name() {
					return 'cr-teaching-video';
				}

				public function get_title() {
					return __( 'Teaching Video', 'cr-teaching-video' );
				}

				public function get_icon() {
					return 'eicon-youtube';
				}

				public function get_categories() {
					return array( 'general' );
				}

				public function get_keywords() {
					return array( 'video', 'youtube', 'vimeo', 'playlist', 'teaching', 'lightbox' );
				}

				/* ---------------- helpers ---------------- */

				private function current_post_id() {
					if ( function_exists( 'jet_engine' ) ) {
						$engine = jet_engine();
						if ( isset( $engine->listings ) && isset( $engine->listings->data ) ) {
							$object = $engine->listings->data->get_current_object();
							if ( $object instanceof \WP_Post ) {
								return $object->ID;
							}
							if ( is_object( $object ) && isset( $object->ID ) ) {
								return (int) $object->ID;
							}
						}
					}
					return get_the_ID();
				}

				/** A setting, or a fallback when a widget was saved before the control existed. */
				private function sget( $s, $key, $fallback = '' ) {
					return ( isset( $s[ $key ] ) && '' !== $s[ $key ] ) ? $s[ $key ] : $fallback;
				}

				/**
				 * Read a switch.
				 *
				 * Elementor stores an empty string when a switch is turned OFF, which
				 * is indistinguishable from "not set" to sget() and so came back as the
				 * fallback. A switch that defaulted to on could therefore never be
				 * turned off. Only a control that has never been saved at all is
				 * missing from the settings, so that is what the default answers.
				 *
				 * @param array  $s       Settings.
				 * @param string $key     Control id.
				 * @param bool   $default Value for a widget saved before this control existed.
				 * @return bool
				 */
				private function son( $s, $key, $default = false ) {

					if ( ! array_key_exists( $key, $s ) ) {
						return $default;
					}

					return 'yes' === $s[ $key ];
				}

				/** Slider setting to a CSS length, or '' when unset. */
				/**
				 * Selector for a part of the lightbox.
				 *
				 * The lightbox is appended to the end of the page, so {{WRAPPER}}
				 * never reaches it. Elementor replaces {{ID}} with this element's
				 * id, and the script stamps the same id on the lightbox when it
				 * opens, which lets every ordinary Elementor style control work.
				 *
				 * @param string $child Optional descendant selector.
				 * @return string
				 */
				private function lb( $child = '' ) {
					$root = '.cr-lightbox[data-cr-owner="{{ID}}"]';
					return $child ? $root . ' ' . $child : $root;
				}

				private function len( $setting, $fallback = '' ) {
					if ( ! is_array( $setting ) || ! isset( $setting['size'] ) || '' === $setting['size'] ) {
						return $fallback;
					}
					$unit = isset( $setting['unit'] ) && $setting['unit'] ? $setting['unit'] : 'px';
					return $setting['size'] . $unit;
				}

				/* ---------------- controls ---------------- */

				protected function register_controls() {
					$this->controls_content();
					$this->controls_frame();
					$this->controls_play();
					$this->controls_badge();
					$this->controls_playlist();
					$this->controls_playlist_header();
					$this->controls_playlist_item();
					$this->controls_parts_count();
					$this->controls_lightbox();
					$this->controls_credit();
					$this->controls_link();
				}

				private function controls_content() {

					$this->start_controls_section(
						'section_source',
						array( 'label' => __( 'Video', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'url_mode',
						array(
							'label'   => __( 'Where is the link?', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'field',
							'options' => array(
								'field'  => __( 'In a custom field', 'cr-teaching-video' ),
								'manual' => __( 'Type it here', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_control(
						'field_keys',
						array(
							'label'       => __( 'Field names, in order of preference', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'video-url, external-url, video',
							'description' => __( 'The first field with a value wins. Separate names with commas.', 'cr-teaching-video' ),
							'label_block' => true,
							'condition'   => array( 'url_mode' => 'field' ),
						)
					);

					$this->add_control(
						'manual_url',
						array(
							'label'       => __( 'Video address', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'placeholder' => 'https://www.youtube.com/watch?v=...',
							'label_block' => true,
							'dynamic'     => array( 'active' => true ),
							'condition'   => array( 'url_mode' => 'manual' ),
						)
					);

					$this->add_control(
						'parts_heading',
						array(
							'label'     => __( 'Teachings in several parts', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'parts_enable',
						array(
							'label'        => __( 'Look for parts', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'description'  => __( 'When the post has a parts field with rows in it, those are used instead of the single video fields above. A post with one row is treated as an ordinary single video.', 'cr-teaching-video' ),
							'label_on'     => __( 'Yes', 'cr-teaching-video' ),
							'label_off'    => __( 'No', 'cr-teaching-video' ),
							'return_value' => 'yes',
						)
					);

					$this->add_control(
						'parts_field',
						array(
							'label'       => __( 'Parts field name', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'parts',
							'label_block' => true,
							'condition'   => array( 'parts_enable' => 'yes' ),
						)
					);

					$this->add_control(
						'multi_behavior',
						array(
							'label'       => __( 'When a teaching has several parts', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SELECT,
							'default'     => 'playlist',
							'options'     => array(
								'playlist' => __( 'Show the playlist here', 'cr-teaching-video' ),
								'link'     => __( 'Link to the teaching page', 'cr-teaching-video' ),
								'first'    => __( 'Play the first part only', 'cr-teaching-video' ),
							),
							'description' => __( 'Use "Show the playlist here" on the single template and "Link to the teaching page" on a listing grid.', 'cr-teaching-video' ),
							'condition'   => array( 'parts_enable' => 'yes' ),
						)
					);

					$this->add_control(
						'multi_newtab',
						array(
							'label'        => __( 'Open that link in a new tab', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => '',
							'return_value' => 'yes',
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'link',
							),
						)
					);

					$this->add_control(
						'parts_autonext',
						array(
							'label'        => __( 'Start the next part automatically', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => '',
							'return_value' => 'yes',
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_control(
						'parts_deeplink',
						array(
							'label'        => __( 'Give each part its own web address', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'description'  => __( 'Adds ?part=3 to the address so one session can be shared.', 'cr-teaching-video' ),
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_control(
						'pl_header_show',
						array(
							'label'        => __( 'Heading above the parts', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_control(
						'pl_header_source',
						array(
							'label'     => __( 'What it says', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => 'title',
							'options'   => array(
								'title'  => __( 'The title of this teaching', 'cr-teaching-video' ),
								'custom' => __( 'Wording I type below', 'cr-teaching-video' ),
							),
							'condition' => array(
								'parts_enable'    => 'yes',
								'multi_behavior'  => 'playlist',
								'pl_header_show'  => 'yes',
							),
						)
					);

					$this->add_control(
						'pl_header_text',
						array(
							'label'       => __( 'Wording', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'In this teaching',
							'label_block' => true,
							'dynamic'     => array( 'active' => true ),
							'condition'   => array(
								'parts_enable'     => 'yes',
								'multi_behavior'   => 'playlist',
								'pl_header_show'   => 'yes',
								'pl_header_source' => 'custom',
							),
						)
					);

					$this->add_control(
						'pl_header_tag',
						array(
							'label'       => __( 'Heading level', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SELECT,
							'default'     => 'h3',
							'options'     => array(
								'h2'   => 'H2',
								'h3'   => 'H3',
								'h4'   => 'H4',
								'h5'   => 'H5',
								'h6'   => 'H6',
								'p'    => __( 'Paragraph', 'cr-teaching-video' ),
								'div'  => __( 'Plain text', 'cr-teaching-video' ),
								'span' => __( 'Plain text, inline', 'cr-teaching-video' ),
							),
							'description' => __( 'The page already has a main heading, so H3 usually sits correctly under it.', 'cr-teaching-video' ),
							'condition'   => array(
								'parts_enable'    => 'yes',
								'multi_behavior'  => 'playlist',
								'pl_header_show'  => 'yes',
							),
						)
					);

					$this->add_control(
						'parts_thumbs',
						array(
							'label'        => __( 'Show a picture on each part', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => '',
							'return_value' => 'yes',
							'description'  => __( 'Vimeo pictures are collected after the page has loaded, so they appear a moment later and never hold the page up.', 'cr-teaching-video' ),
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_control(
						'parts_count_show',
						array(
							'label'        => __( 'Show a parts count on the thumbnail', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'condition'    => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => array( 'link', 'first' ),
							),
						)
					);

					$this->add_control(
						'parts_count_text',
						array(
							'label'       => __( 'Wording', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => '%d parts',
							'description' => __( 'Write %d where the number should go.', 'cr-teaching-video' ),
							'label_block' => true,
							'condition'   => array(
								'parts_enable'     => 'yes',
								'parts_count_show' => 'yes',
								'multi_behavior'   => array( 'link', 'first' ),
							),
						)
					);

					$this->add_control(
						'display',
						array(
							'label'       => __( 'How should it appear?', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SELECT,
							'default'     => 'lightbox',
							'options'     => array(
								'lightbox' => __( 'Thumbnail, opens in a lightbox', 'cr-teaching-video' ),
								'inline'   => __( 'Player embedded in the page', 'cr-teaching-video' ),
							),
							'description' => __( 'Lightbox loads nothing until someone clicks, which keeps listing pages fast.', 'cr-teaching-video' ),
							'separator'   => 'before',
						)
					);

					$this->add_control(
						'thumb_source',
						array(
							'label'     => __( 'Thumbnail', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => 'featured',
							'options'   => array(
								'featured' => __( 'Featured image, then YouTube', 'cr-teaching-video' ),
								'auto'     => __( 'YouTube, then featured image', 'cr-teaching-video' ),
								'custom'   => __( 'Always this image', 'cr-teaching-video' ),
							),
							'condition' => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'custom_thumb',
						array(
							'label'     => __( 'Image', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::MEDIA,
							'condition' => array(
								'display'      => 'lightbox',
								'thumb_source' => 'custom',
							),
						)
					);

					$this->add_control(
						'ratio',
						array(
							'label'     => __( 'Shape', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => '56.25',
							'options'   => array(
								'56.25'  => __( '16:9 widescreen', 'cr-teaching-video' ),
								'75'     => __( '4:3', 'cr-teaching-video' ),
								'100'    => __( 'Square', 'cr-teaching-video' ),
								'42.85'  => __( '21:9 cinematic', 'cr-teaching-video' ),
								'133.33' => __( '3:4 portrait', 'cr-teaching-video' ),
								'177.77' => __( '9:16 vertical', 'cr-teaching-video' ),
								'custom' => __( 'Custom', 'cr-teaching-video' ),
							),
							'separator' => 'before',
						)
					);

					$this->add_responsive_control(
						'ratio_custom',
						array(
							'label'       => __( 'Height as a percentage of width', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SLIDER,
							'size_units'  => array( '%' ),
							'range'       => array( '%' => array( 'min' => 20, 'max' => 200, 'step' => 0.01 ) ),
							'default'     => array( 'unit' => '%', 'size' => 56.25 ),
							'description' => __( '56.25 is 16:9. 100 is a square.', 'cr-teaching-video' ),
							'condition'   => array( 'ratio' => 'custom' ),
							'selectors'   => array(
								'{{WRAPPER}} .cr-video' => '--cr-ratio:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'show_badge',
						array(
							'label'        => __( 'Show the duration', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'separator'    => 'before',
						)
					);

					$this->add_control(
						'badge_field',
						array(
							'label'     => __( 'Duration comes from', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::TEXT,
							'default'   => 'length',
							'condition' => array( 'show_badge' => 'yes' ),
						)
					);

					$this->add_control(
						'vimeo_thumbs',
						array(
							'label'        => __( 'Fetch Vimeo thumbnails', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'description'  => __( 'Vimeo has no fixed thumbnail address, so it has to be asked for. The answer is cached for a month. Turn this off to use only the featured image.', 'cr-teaching-video' ),
							'separator'    => 'before',
							'condition'    => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'duration_fallback',
						array(
							'label'        => __( 'Use the real duration when Length is empty', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => '',
							'return_value' => 'yes',
							'description'  => __( 'Reads the running time from Vimeo and shows it in the badge. Useful while a library is still being filled in.', 'cr-teaching-video' ),
							'condition'    => array(
								'display'    => 'lightbox',
								'show_badge' => 'yes',
							),
						)
					);

					$this->add_control(
						'privacy',
						array(
							'label'        => __( 'Privacy-friendly YouTube', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'description'  => __( 'Serves the player from youtube-nocookie.com so YouTube does not set cookies until someone presses play.', 'cr-teaching-video' ),
							'return_value' => 'yes',
							'separator'    => 'before',
						)
					);

					$this->add_control(
						'credit_heading',
						array(
							'label'     => __( 'Courtesy line', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'credit_show',
						array(
							'label'        => __( 'Credit whoever filmed it', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => '',
							'return_value' => 'yes',
							'description'  => __( 'Shown only when the post has something in the name field below.', 'cr-teaching-video' ),
						)
					);

					$this->add_control(
						'credit_prefix',
						array(
							'label'       => __( 'Wording before the name', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'Courtesy of',
							'label_block' => true,
							'condition'   => array( 'credit_show' => 'yes' ),
						)
					);

					$this->add_control(
						'credit_name_field',
						array(
							'label'       => __( 'Name field', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'source-name',
							'label_block' => true,
							'condition'   => array( 'credit_show' => 'yes' ),
						)
					);

					$this->add_control(
						'credit_url_field',
						array(
							'label'       => __( 'Address field', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => 'source-url',
							'description' => __( 'Optional. When it has a value the name becomes a link.', 'cr-teaching-video' ),
							'label_block' => true,
							'condition'   => array( 'credit_show' => 'yes' ),
						)
					);

					$this->add_control(
						'credit_newtab',
						array(
							'label'        => __( 'Open the credit link in a new tab', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'condition'    => array( 'credit_show' => 'yes' ),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: frame ---------------- */

				private function controls_frame() {

					$this->start_controls_section(
						'section_style_frame',
						array(
							'label' => __( 'Frame and thumbnail', 'cr-teaching-video' ),
							'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
						)
					);

					$this->add_responsive_control(
						'wrap_padding',
						array(
							'label'      => __( 'Padding around the video', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'wrap_bg',
						array(
							'label'     => __( 'Colour behind that padding', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => 'background-color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'wrap_radius',
						array(
							'label'      => __( 'Outer corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'      => 'frame_border',
							'selector'  => '{{WRAPPER}} .cr-video__frame',
							'separator' => 'before',
						)
					);

					$this->add_control(
						'radius',
						array(
							'label'      => __( 'Video corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 4 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-radius:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'frame_shadow',
							'selector' => '{{WRAPPER}} .cr-video__frame',
						)
					);

					$this->add_control(
						'bg_color',
						array(
							'label'     => __( 'Colour behind the video', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => '',
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-bg:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'speed',
						array(
							'label'      => __( 'Hover transition speed', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 's' ),
							'range'      => array( 's' => array( 'min' => 0, 'max' => 1.5, 'step' => 0.05 ) ),
							'default'    => array( 'unit' => 's', 'size' => 0.35 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-speed:{{SIZE}}{{UNIT}};',
							),
							'separator'  => 'before',
						)
					);

					/* Normal / hover tabs for the thumbnail treatment */

					$this->start_controls_tabs( 'thumb_tabs' );

					$this->start_controls_tab(
						'thumb_tab_normal',
						array( 'label' => __( 'Normal', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'           => 'overlay_bg',
							'label'          => __( 'Overlay', 'cr-teaching-video' ),
							'types'          => array( 'classic', 'gradient' ),
							'selector'       => '{{WRAPPER}} .cr-video__overlay--base',
							'fields_options' => array(
								'background' => array( 'default' => 'classic' ),
								'color'      => array( 'default' => 'rgba(0,0,0,0.18)' ),
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'thumb_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__media img',
						)
					);

					$this->add_control(
						'thumb_zoom',
						array(
							'label'     => __( 'Zoom', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 1, 'max' => 1.6, 'step' => 0.01 ) ),
							'default'   => array( 'size' => 1 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-zoom:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'thumb_rot',
						array(
							'label'      => __( 'Rotate', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'deg' ),
							'range'      => array( 'deg' => array( 'min' => -180, 'max' => 180 ) ),
							'default'    => array( 'unit' => 'deg', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-rot:{{SIZE}}deg;',
							),
						)
					);

					$this->end_controls_tab();

					$this->start_controls_tab(
						'thumb_tab_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'           => 'overlay_bg_hover',
							'label'          => __( 'Overlay', 'cr-teaching-video' ),
							'types'          => array( 'classic', 'gradient' ),
							'selector'       => '{{WRAPPER}} .cr-video__overlay--hover',
							'fields_options' => array(
								'background' => array( 'default' => 'classic' ),
								'color'      => array( 'default' => 'rgba(0,0,0,0.34)' ),
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'thumb_filter_h',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} :is(button,a).cr-video__frame:hover .cr-video__media img',
						)
					);

					$this->add_control(
						'thumb_zoom_h',
						array(
							'label'     => __( 'Zoom', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 1, 'max' => 1.6, 'step' => 0.01 ) ),
							'default'   => array( 'size' => 1.06 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-zoom-h:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'thumb_rot_h',
						array(
							'label'      => __( 'Rotate', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'deg' ),
							'range'      => array( 'deg' => array( 'min' => -180, 'max' => 180 ) ),
							'default'    => array( 'unit' => 'deg', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-rot-h:{{SIZE}}deg;',
							),
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					$this->end_controls_section();
				}

				/* ---------------- style: play button ---------------- */

				private function controls_play() {

					$this->start_controls_section(
						'section_style_play',
						array(
							'label'     => __( 'Play button', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'play_icon_choice',
						array(
							'label'       => __( 'Icon', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::ICONS,
							'default'     => array(
								'value'   => '',
								'library' => '',
							),
							'description' => __( 'Leave empty to use the built-in triangle.', 'cr-teaching-video' ),
						)
					);

					$this->add_control(
						'play_position',
						array(
							'label'   => __( 'Position', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'center',
							'options' => array(
								'center' => __( 'Centre', 'cr-teaching-video' ),
								'tl'     => __( 'Top left', 'cr-teaching-video' ),
								'tr'     => __( 'Top right', 'cr-teaching-video' ),
								'bl'     => __( 'Bottom left', 'cr-teaching-video' ),
								'br'     => __( 'Bottom right', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_responsive_control(
						'play_offset',
						array(
							'label'      => __( 'Distance from the edge', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 14 ),
							'condition'  => array( 'play_position!' => 'center' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-off:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'play_reveal',
						array(
							'label'        => __( 'Only show on hover', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'return_value' => 'yes',
							'default'      => '',
						)
					);

					$this->add_responsive_control(
						'play_size',
						array(
							'label'      => __( 'Button size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 24, 'max' => 180 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 68 ),
							'separator'  => 'before',
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-size:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'play_icon_size',
						array(
							'label'       => __( 'Icon size', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SLIDER,
							'range'       => array( 'px' => array( 'min' => 10, 'max' => 90, 'step' => 1 ) ),
							'default'     => array( 'size' => 42 ),
							'description' => __( 'As a percentage of the button size, so the icon stays in proportion whatever size the button is.', 'cr-teaching-video' ),
							'selectors'   => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-icon:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'play_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( '%' => array( 'min' => 0, 'max' => 50 ) ),
							'default'    => array( 'unit' => '%', 'size' => 50 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-radius:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'play_bw',
						array(
							'label'      => __( 'Border width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 12 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-bw:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'play_padding',
						array(
							'label'       => __( 'Padding', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units'  => array( 'px', 'em', '%' ),
							'description' => __( 'Grows the button inwards, so the icon sits further from the edge.', 'cr-teaching-video' ),
							'selectors'   => array(
								'{{WRAPPER}} .cr-video__play' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->start_controls_tabs( 'play_tabs' );

					$this->start_controls_tab(
						'play_tab_normal',
						array( 'label' => __( 'Normal', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'play_bg',
						array(
							'label'     => __( 'Button colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-bg:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_color',
						array(
							'label'     => __( 'Icon colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_bc',
						array(
							'label'     => __( 'Border colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-bc:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_scale',
						array(
							'label'     => __( 'Scale', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.6, 'max' => 1.6, 'step' => 0.02 ) ),
							'default'   => array( 'size' => 1 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-scale:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'play_rot',
						array(
							'label'      => __( 'Rotate', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'deg' ),
							'range'      => array( 'deg' => array( 'min' => -360, 'max' => 360 ) ),
							'default'    => array( 'unit' => 'deg', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-rot:{{SIZE}}deg;',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'play_shadow_g',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__play',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'play_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__play',
						)
					);

					$this->end_controls_tab();

					$this->start_controls_tab(
						'play_tab_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'play_bg_h',
						array(
							'label'     => __( 'Button colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-bg-h:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_color_h',
						array(
							'label'     => __( 'Icon colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-color-h:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_bc_h',
						array(
							'label'     => __( 'Border colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-bc-h:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'play_scale_h',
						array(
							'label'     => __( 'Scale', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.6, 'max' => 1.8, 'step' => 0.02 ) ),
							'default'   => array( 'size' => 1.08 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-scale-h:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'play_rot_h',
						array(
							'label'      => __( 'Rotate', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'deg' ),
							'range'      => array( 'deg' => array( 'min' => -360, 'max' => 360 ) ),
							'default'    => array( 'unit' => 'deg', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-rot-h:{{SIZE}}deg;',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'play_shadow_g_h',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} :is(button,a).cr-video__frame:hover .cr-video__play',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'play_filter_h',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} :is(button,a).cr-video__frame:hover .cr-video__play',
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					$this->end_controls_section();
				}

				/* ---------------- style: duration badge ---------------- */

				private function controls_badge() {

					$this->start_controls_section(
						'section_style_badge',
						array(
							'label'     => __( 'Duration badge', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array(
								'display'    => 'lightbox',
								'show_badge' => 'yes',
							),
						)
					);

					$this->add_control(
						'badge_position',
						array(
							'label'   => __( 'Position', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'br',
							'options' => array(
								'br' => __( 'Bottom right', 'cr-teaching-video' ),
								'bl' => __( 'Bottom left', 'cr-teaching-video' ),
								'tr' => __( 'Top right', 'cr-teaching-video' ),
								'tl' => __( 'Top left', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_responsive_control(
						'badge_offset',
						array(
							'label'      => __( 'Distance from the edge', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 10 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-badge-off:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'badge_size',
						array(
							'label'      => __( 'Text size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em', 'rem' ),
							'range'      => array( 'px' => array( 'min' => 8, 'max' => 32 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 12 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-badge-size:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'badge_typo',
							'label'    => __( 'Typography', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__badge',
							'exclude'  => array( 'font_size' ),
						)
					);

					$this->add_responsive_control(
						'badge_padding',
						array(
							'label'      => __( 'Padding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'default'    => array(
								'top'      => 5,
								'right'    => 8,
								'bottom'   => 5,
								'left'     => 8,
								'unit'     => 'px',
								'isLinked' => false,
							),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__badge' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'badge_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 3 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-badge-radius:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'badge_bg',
						array(
							'label'     => __( 'Background', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-badge-bg:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'badge_fg',
						array(
							'label'     => __( 'Text colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-badge-fg:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'badge_border',
							'selector' => '{{WRAPPER}} .cr-video__badge',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'badge_shadow',
							'selector' => '{{WRAPPER}} .cr-video__badge',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'     => 'badge_text_shadow',
							'selector' => '{{WRAPPER}} .cr-video__badge',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'badge_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__badge',
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: lightbox ---------------- */

				private function controls_lightbox() {

					$this->start_controls_section(
						'section_style_lightbox',
						array(
							'label'     => __( 'Lightbox', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'lb_autoplay',
						array(
							'label'        => __( 'Start playing on open', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
						)
					);

					$this->add_control(
						'lb_backdrop_close',
						array(
							'label'        => __( 'Close when the background is clicked', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
						)
					);

					$this->add_responsive_control(
						'lb_valign',
						array(
							'label'     => __( 'Vertical position', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::CHOOSE,
							'options'   => array(
								'flex-start' => array(
									'title' => __( 'Top', 'cr-teaching-video' ),
									'icon'  => 'eicon-v-align-top',
								),
								'center'     => array(
									'title' => __( 'Middle', 'cr-teaching-video' ),
									'icon'  => 'eicon-v-align-middle',
								),
								'flex-end'   => array(
									'title' => __( 'Bottom', 'cr-teaching-video' ),
									'icon'  => 'eicon-v-align-bottom',
								),
							),
							'default'   => 'center',
							'separator' => 'before',
							'selectors' => array(
								$this->lb() => 'align-items:{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_pad',
						array(
							'label'      => __( 'Space around the video', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', 'vh', 'vw', '%' ),
							'selectors'  => array(
								$this->lb() => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_max',
						array(
							'label'      => __( 'Video width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'vw', '%' ),
							'range'      => array(
								'px' => array( 'min' => 320, 'max' => 1920 ),
								'vw' => array( 'min' => 30, 'max' => 100 ),
								'%'  => array( 'min' => 30, 'max' => 100 ),
							),
							'default'    => array( 'unit' => 'px', 'size' => 1140 ),
							'selectors'  => array(
								$this->lb( '.cr-lightbox__inner' ) => 'max-width:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_ratio',
						array(
							'label'       => __( 'Video shape', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SLIDER,
							'size_units'  => array( '%' ),
							'range'       => array( '%' => array( 'min' => 30, 'max' => 180, 'step' => 0.01 ) ),
							'default'     => array( 'unit' => '%', 'size' => 56.25 ),
							'description' => __( 'Height as a percentage of width. 56.25 is 16:9, 75 is 4:3.', 'cr-teaching-video' ),
							'selectors'   => array(
								$this->lb( '.cr-lightbox__frame' ) => 'padding-top:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'lb_frame_bg',
						array(
							'label'     => __( 'Colour behind the video', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => '#000000',
							'selectors' => array(
								$this->lb( '.cr-lightbox__frame' ) => 'background-color:{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								$this->lb( '.cr-lightbox__frame' ) => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'lb_frame_border',
							'selector' => $this->lb( '.cr-lightbox__frame' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'lb_frame_shadow',
							'selector' => $this->lb( '.cr-lightbox__frame' ),
						)
					);

					$this->add_control(
						'lb_bd_heading',
						array(
							'label'     => __( 'Background behind everything', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'      => 'lb_bd',
							'types'     => array( 'classic', 'gradient' ),
							'selector'  => $this->lb( '.cr-lightbox__backdrop' ),
							'exclude'   => array( 'image' ),
							'fields_options' => array(
								'background' => array( 'default' => 'classic' ),
								'color'      => array( 'default' => 'rgba(6,6,8,0.9)' ),
							),
						)
					);

					$this->add_responsive_control(
						'lb_blur',
						array(
							'label'      => __( 'Blur what is behind', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 0 ),
							'selectors'  => array(
								$this->lb() => '--cr-lb-blur:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->end_controls_section();

					$this->controls_lightbox_close();
					$this->controls_lightbox_caption();
				}

				/* ---------------- style: lightbox close button ---------------- */

				private function controls_lightbox_close() {

					$this->start_controls_section(
						'section_style_lb_close',
						array(
							'label'     => __( 'Lightbox close button', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'lb_close_icon',
						array(
							'label'       => __( 'Icon', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::ICONS,
							'description' => __( 'Leave empty to use a plain cross.', 'cr-teaching-video' ),
							'default'     => array(
								'value'   => 'fas fa-times',
								'library' => 'fa-solid',
							),
						)
					);

					$this->add_control(
						'lb_close_label',
						array(
							'label'       => __( 'Screen reader label', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => __( 'Close video', 'cr-teaching-video' ),
							'label_block' => true,
						)
					);

					$this->add_control(
						'lb_close_pos',
						array(
							'label'     => __( 'Position', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => 'in-tr',
							'separator' => 'before',
							'options'   => array(
								'in-tr'  => __( 'Inside the video, top right', 'cr-teaching-video' ),
								'in-tl'  => __( 'Inside the video, top left', 'cr-teaching-video' ),
								'out-tr' => __( 'Above the video, right', 'cr-teaching-video' ),
								'out-tl' => __( 'Above the video, left', 'cr-teaching-video' ),
								'scr-tr' => __( 'Corner of the screen, right', 'cr-teaching-video' ),
								'scr-tl' => __( 'Corner of the screen, left', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_x',
						array(
							'label'      => __( 'Distance from the side', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em', '%' ),
							'range'      => array( 'px' => array( 'min' => -80, 'max' => 200 ) ),
							'selectors'  => array(
								$this->lb() => '--cr-cl-x:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_y',
						array(
							'label'      => __( 'Distance from the top', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em', '%' ),
							'range'      => array( 'px' => array( 'min' => -80, 'max' => 200 ) ),
							'selectors'  => array(
								$this->lb() => '--cr-cl-y:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_size',
						array(
							'label'       => __( 'Button size', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SLIDER,
							'size_units'  => array( 'px', 'em' ),
							'range'       => array( 'px' => array( 'min' => 16, 'max' => 120 ) ),
							'default'     => array( 'unit' => 'px', 'size' => 38 ),
							'description' => __( 'This is a minimum. Padding can make the button bigger.', 'cr-teaching-video' ),
							'separator'   => 'before',
							'selectors'   => array(
								$this->lb() => '--cr-cl-size:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_icon_size',
						array(
							'label'      => __( 'Icon size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em' ),
							'range'      => array( 'px' => array( 'min' => 6, 'max' => 80 ) ),
							'selectors'  => array(
								$this->lb() => '--cr-cl-icon:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_padding',
						array(
							'label'      => __( 'Padding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', '%' ),
							'selectors'  => array(
								$this->lb( '.cr-lightbox__close' ) => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_close_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'default'    => array(
								'unit'     => '%',
								'top'      => 50,
								'right'    => 50,
								'bottom'   => 50,
								'left'     => 50,
								'isLinked' => true,
							),
							'selectors'  => array(
								$this->lb( '.cr-lightbox__close' ) => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'lb_close_dur',
						array(
							'label'      => __( 'Hover transition speed', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 's' ),
							'range'      => array( 's' => array( 'min' => 0, 'max' => 2, 'step' => 0.05 ) ),
							'default'    => array( 'unit' => 's', 'size' => 0.25 ),
							'selectors'  => array(
								$this->lb() => '--cr-cl-dur:{{SIZE}}s;',
							),
						)
					);

					$this->start_controls_tabs( 'lb_close_tabs' );

					/* ---- normal ---- */

					$this->start_controls_tab(
						'lb_close_normal',
						array( 'label' => __( 'Normal', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'           => 'lb_close_bgg',
							'types'          => array( 'classic', 'gradient' ),
							'exclude'        => array( 'image' ),
							'selector'       => $this->lb( '.cr-lightbox__close' ),
							'fields_options' => array(
								'background' => array( 'default' => 'classic' ),
								'color'      => array( 'default' => 'rgba(255,255,255,0.14)' ),
							),
						)
					);

					$this->add_control(
						'lb_close_fg',
						array(
							'label'     => __( 'Icon colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => '#ffffff',
							'selectors' => array(
								$this->lb( '.cr-lightbox__close' ) => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'lb_close_opacity',
						array(
							'label'     => __( 'Opacity', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ) ),
							'selectors' => array(
								$this->lb( '.cr-lightbox__close' ) => 'opacity:{{SIZE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'lb_close_border',
							'selector' => $this->lb( '.cr-lightbox__close' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'lb_close_shadow',
							'selector' => $this->lb( '.cr-lightbox__close' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'lb_close_filter',
							'selector' => $this->lb( '.cr-lightbox__close' ),
						)
					);

					$this->end_controls_tab();

					/* ---- hover ---- */

					$this->start_controls_tab(
						'lb_close_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'           => 'lb_close_bgg_h',
							'types'          => array( 'classic', 'gradient' ),
							'exclude'        => array( 'image' ),
							'selector'       => $this->lb( '.cr-lightbox__close:hover' ),
							'fields_options' => array(
								'background' => array( 'default' => 'classic' ),
								'color'      => array( 'default' => 'rgba(255,255,255,0.26)' ),
							),
						)
					);

					$this->add_control(
						'lb_close_fg_h',
						array(
							'label'     => __( 'Icon colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								$this->lb( '.cr-lightbox__close:hover' ) => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'lb_close_opacity_h',
						array(
							'label'     => __( 'Opacity', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ) ),
							'selectors' => array(
								$this->lb( '.cr-lightbox__close:hover' ) => 'opacity:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'lb_close_scale',
						array(
							'label'     => __( 'Scale', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.5, 'max' => 2, 'step' => 0.01 ) ),
							'default'   => array( 'size' => 1.06 ),
							'selectors' => array(
								$this->lb() => '--cr-cl-scale:{{SIZE}};',
							),
						)
					);

					$this->add_control(
						'lb_close_rot',
						array(
							'label'      => __( 'Rotate', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'deg' ),
							'range'      => array( 'deg' => array( 'min' => -360, 'max' => 360 ) ),
							'default'    => array( 'unit' => 'deg', 'size' => 0 ),
							'selectors'  => array(
								$this->lb() => '--cr-cl-rot:{{SIZE}}deg;',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'lb_close_border_h',
							'selector' => $this->lb( '.cr-lightbox__close:hover' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'lb_close_shadow_h',
							'selector' => $this->lb( '.cr-lightbox__close:hover' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'lb_close_filter_h',
							'selector' => $this->lb( '.cr-lightbox__close:hover' ),
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					$this->end_controls_section();
				}

				/* ---------------- style: lightbox caption ---------------- */

				private function controls_lightbox_caption() {

					$this->start_controls_section(
						'section_style_lb_caption',
						array(
							'label'     => __( 'Lightbox title', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array( 'display' => 'lightbox' ),
						)
					);

					$this->add_control(
						'lb_caption',
						array(
							'label'        => __( 'Show the title under the video', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'      => 'lb_cap_typo',
							'selector'  => $this->lb( '.cr-lightbox__caption' ),
							'condition' => array( 'lb_caption' => 'yes' ),
						)
					);

					$this->add_control(
						'lb_cap_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => '#e9e9ea',
							'condition' => array( 'lb_caption' => 'yes' ),
							'selectors' => array(
								$this->lb( '.cr-lightbox__caption' ) => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'      => 'lb_cap_shadow',
							'selector'  => $this->lb( '.cr-lightbox__caption' ),
							'condition' => array( 'lb_caption' => 'yes' ),
						)
					);

					$this->add_responsive_control(
						'lb_cap_align',
						array(
							'label'     => __( 'Alignment', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::CHOOSE,
							'options'   => array(
								'left'   => array(
									'title' => __( 'Left', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-left',
								),
								'center' => array(
									'title' => __( 'Centre', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-center',
								),
								'right'  => array(
									'title' => __( 'Right', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-right',
								),
							),
							'default'   => 'center',
							'condition' => array( 'lb_caption' => 'yes' ),
							'selectors' => array(
								$this->lb( '.cr-lightbox__caption' ) => 'text-align:{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'lb_cap_margin',
						array(
							'label'      => __( 'Margin', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', '%' ),
							'condition'  => array( 'lb_caption' => 'yes' ),
							'selectors'  => array(
								$this->lb( '.cr-lightbox__caption' ) => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: outbound button ---------------- */

				/* ---------------- style: the parts list ---------------- */

				private function controls_playlist() {

					$this->start_controls_section(
						'section_style_playlist',
						array(
							'label'     => __( 'Parts list', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_responsive_control(
						'pl_dir',
						array(
							'label'          => __( 'Where the list sits', 'cr-teaching-video' ),
							'type'           => \Elementor\Controls_Manager::SELECT,
							'default'        => 'row',
							'tablet_default' => 'column',
							'mobile_default' => 'column',
							'options'        => array(
								'row'            => __( 'Beside the player, on the right', 'cr-teaching-video' ),
								'row-reverse'    => __( 'Beside the player, on the left', 'cr-teaching-video' ),
								'column'         => __( 'Under the player', 'cr-teaching-video' ),
								'column-reverse' => __( 'Above the player', 'cr-teaching-video' ),
							),
							'selectors'      => array(
								'{{WRAPPER}} .cr-playlist' => 'flex-direction:{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'pl_width',
						array(
							'label'          => __( 'List width', 'cr-teaching-video' ),
							'type'           => \Elementor\Controls_Manager::SLIDER,
							'size_units'     => array( 'px', '%', 'vw' ),
							'range'          => array(
								'px' => array( 'min' => 140, 'max' => 720 ),
								'%'  => array( 'min' => 10, 'max' => 100 ),
							),
							'default'        => array( 'unit' => 'px', 'size' => 320 ),
							'tablet_default' => array( 'unit' => '%', 'size' => 100 ),
							'mobile_default' => array( 'unit' => '%', 'size' => 100 ),
							'selectors'      => array(
								'{{WRAPPER}} .cr-playlist__list' => 'width:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pl_gap',
						array(
							'label'      => __( 'Space between player and list', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'rem' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 90 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 18 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist' => 'gap:{{SIZE}}{{UNIT}};',
							),
						)
					);

					/* A new control id on purpose. The old pl_maxh was saved as 0 by
					   earlier versions, which collapsed the list, and a control that no
					   longer exists writes no CSS, so those saved zeros go quiet on
					   their own with nothing to migrate. */
					$this->add_responsive_control(
						'pl_maxheight',
						array(
							'label'       => __( 'Tallest the list may get', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::SLIDER,
							'size_units'  => array( 'px', 'vh' ),
							'range'       => array(
								'px' => array( 'min' => 120, 'max' => 1200 ),
								'vh' => array( 'min' => 10, 'max' => 100 ),
							),
							'description' => __( 'Leave this empty and the list runs its full length. Give it a height and anything taller scrolls inside the list, with the heading staying put above it. Ignored while "Never taller than the player" is on, since the player is setting the height then.', 'cr-teaching-video' ),
							'selectors'   => array(
								'{{WRAPPER}} .cr-playlist' => '--cr-pl-mh:{{SIZE}}{{UNIT}};',
							),
						)
					);

					/* The list cannot be told to be the player's height as a number,
					   because the player is as tall as a share of its own width and both
					   change with the window. Instead the parts are lifted out of the
					   flow, which leaves the player as the only child setting the height
					   of the row, and the list is stretched to it.

					   This only makes sense while the list sits beside the player. Above
					   or below it there is nothing to take the height from, so the
					   control is hidden in that case and both smaller screens are set to
					   "no" out of the box, since that is where the list drops underneath.
					   "No" is written out in full rather than left absent, so a desktop
					   "yes" cannot leak down into those breakpoints. */
					$this->add_responsive_control(
						'pl_match',
						array(
							'label'                => __( 'Never taller than the player', 'cr-teaching-video' ),
							'type'                 => \Elementor\Controls_Manager::SELECT,
							'default'              => 'yes',
							'tablet_default'       => 'no',
							'mobile_default'       => 'no',
							'options'              => array(
								'yes' => __( 'Match the height of the player', 'cr-teaching-video' ),
								'no'  => __( 'Run its own length', 'cr-teaching-video' ),
							),
							'description'          => __( 'The list becomes exactly as tall as the player at every screen width and the parts scroll inside it. Turn this off wherever the list sits above or below the player instead of beside it.', 'cr-teaching-video' ),
							'condition'            => array(
								'pl_dir' => array( 'row', 'row-reverse' ),
							),
							'selectors_dictionary' => array(
								'yes' => '--cr-pl-self:stretch;--cr-pl-items-pos:absolute;--cr-pl-items-mh:none;--cr-pl-scroll-min:4em',
								'no'  => '--cr-pl-self:auto;--cr-pl-items-pos:static;--cr-pl-items-mh:var(--cr-pl-mh,none);--cr-pl-scroll-min:0',
							),
							'selectors'            => array(
								'{{WRAPPER}} .cr-playlist' => '{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'pl_igap',
						array(
							'label'      => __( 'Space between parts', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'rem' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 8 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__items' => 'gap:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pl_align',
						array(
							'label'     => __( 'Vertical alignment', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => 'flex-start',
							'options'   => array(
								'flex-start' => __( 'Top', 'cr-teaching-video' ),
								'center'     => __( 'Middle', 'cr-teaching-video' ),
								'flex-end'   => __( 'Bottom', 'cr-teaching-video' ),
								'stretch'    => __( 'Same height', 'cr-teaching-video' ),
							),
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist' => 'align-items:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'pl_bg',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-playlist__list',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'pl_border',
							'label'    => __( 'Border', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__list',
						)
					);

					$this->add_responsive_control(
						'pl_radius',
						array(
							'label'      => __( 'Rounded corners', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__list' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'pl_shadow',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__list',
						)
					);

					$this->add_responsive_control(
						'pl_padding',
						array(
							'label'      => __( 'Inner spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__list' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pl_margin',
						array(
							'label'      => __( 'Outer spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__list' => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: heading above the parts ---------------- */

				private function controls_playlist_header() {

					$this->start_controls_section(
						'section_style_playlist_header',
						array(
							'label'     => __( 'Parts list heading', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
								'pl_header_show' => 'yes',
							),
						)
					);

					$this->add_responsive_control(
						'plh_align',
						array(
							'label'     => __( 'Alignment', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::CHOOSE,
							'options'   => array(
								'left'   => array(
									'title' => __( 'Left', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-left',
								),
								'center' => array(
									'title' => __( 'Centre', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-center',
								),
								'right'  => array(
									'title' => __( 'Right', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-right',
								),
							),
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__heading' => 'text-align:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'plh_typo',
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_control(
						'plh_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__heading' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'     => 'plh_tshadow',
							'label'    => __( 'Text shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'plh_bg',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'plh_border',
							'label'    => __( 'Border', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_responsive_control(
						'plh_radius',
						array(
							'label'      => __( 'Rounded corners', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__heading' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'plh_shadow',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'plh_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__heading',
						)
					);

					$this->add_responsive_control(
						'plh_padding',
						array(
							'label'      => __( 'Inner spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__heading' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'plh_margin',
						array(
							'label'      => __( 'Outer spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'default'    => array( 'unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 10, 'left' => 0, 'isLinked' => false ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__heading' => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: one part in the list ---------------- */

				private function controls_playlist_item() {

					$this->start_controls_section(
						'section_style_playlist_item',
						array(
							'label'     => __( 'Parts list items', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array(
								'parts_enable'   => 'yes',
								'multi_behavior' => 'playlist',
							),
						)
					);

					$this->add_responsive_control(
						'pli_padding',
						array(
							'label'      => __( 'Inner spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'default'    => array( 'unit' => 'px', 'top' => 10, 'right' => 10, 'bottom' => 10, 'left' => 10, 'isLinked' => true ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__item' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pli_gap',
						array(
							'label'      => __( 'Space between number, picture and text', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'rem' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 12 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__item' => 'gap:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pli_align',
						array(
							'label'     => __( 'Vertical alignment', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => 'center',
							'options'   => array(
								'flex-start' => __( 'Top', 'cr-teaching-video' ),
								'center'     => __( 'Middle', 'cr-teaching-video' ),
								'flex-end'   => __( 'Bottom', 'cr-teaching-video' ),
							),
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item' => 'align-items:{{VALUE}};',
							),
						)
					);

					$this->add_responsive_control(
						'pli_radius',
						array(
							'label'      => __( 'Rounded corners', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__item' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'pli_dur',
						array(
							'label'      => __( 'Fade speed', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 's' ),
							'range'      => array( 's' => array( 'min' => 0, 'max' => 1.5, 'step' => 0.05 ) ),
							'default'    => array( 'unit' => 's', 'size' => 0.25 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__item' => 'transition-duration:{{SIZE}}s;',
							),
						)
					);

					$this->start_controls_tabs( 'pli_tabs' );

					/* --- resting --- */

					$this->start_controls_tab(
						'pli_tab_normal',
						array( 'label' => __( 'Resting', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'pli_bg',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'pli_border',
							'label'    => __( 'Border', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'pli_shadow',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'pli_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item',
						)
					);

					$this->end_controls_tab();

					/* --- hover --- */

					$this->start_controls_tab(
						'pli_tab_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'pli_bg_h',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item:hover',
						)
					);

					$this->add_control(
						'pli_bc_h',
						array(
							'label'     => __( 'Border colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item:hover' => 'border-color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'pli_scale_h',
						array(
							'label'     => __( 'Scale', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.9, 'max' => 1.2, 'step' => 0.01 ) ),
							'default'   => array( 'size' => 1 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item:hover' => 'transform:scale({{SIZE}});',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'pli_shadow_h',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item:hover',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'pli_filter_h',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item:hover',
						)
					);

					$this->end_controls_tab();

					/* --- the one that is playing --- */

					$this->start_controls_tab(
						'pli_tab_active',
						array( 'label' => __( 'Playing', 'cr-teaching-video' ) )
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'pli_bg_a',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item.is-active',
						)
					);

					$this->add_control(
						'pli_bc_a',
						array(
							'label'     => __( 'Border colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item.is-active' => 'border-color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'pli_shadow_a',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item.is-active',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'pli_filter_a',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__item.is-active',
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					/* --- the number --- */

					$this->add_control(
						'pln_heading',
						array(
							'label'     => __( 'Number', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'pln_show',
						array(
							'label'        => __( 'Show the number', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'      => 'pln_typo',
							'selector'  => '{{WRAPPER}} .cr-playlist__num',
							'condition' => array( 'pln_show' => 'yes' ),
						)
					);

					$this->add_control(
						'pln_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__num' => 'color:{{VALUE}};',
							),
							'condition' => array( 'pln_show' => 'yes' ),
						)
					);

					$this->add_control(
						'pln_color_a',
						array(
							'label'     => __( 'Colour while playing', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item.is-active .cr-playlist__num' => 'color:{{VALUE}};',
							),
							'condition' => array( 'pln_show' => 'yes' ),
						)
					);

					$this->add_responsive_control(
						'pln_width',
						array(
							'label'      => __( 'Reserved width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__num' => 'min-width:{{SIZE}}{{UNIT}};',
							),
							'condition'  => array( 'pln_show' => 'yes' ),
						)
					);

					/* --- the title --- */

					$this->add_control(
						'plt_heading',
						array(
							'label'     => __( 'Title', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'plt_typo',
							'selector' => '{{WRAPPER}} .cr-playlist__title',
						)
					);

					$this->add_control(
						'plt_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__title' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'plt_color_h',
						array(
							'label'     => __( 'Colour on hover', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item:hover .cr-playlist__title' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'plt_color_a',
						array(
							'label'     => __( 'Colour while playing', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item.is-active .cr-playlist__title' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'     => 'plt_tshadow',
							'label'    => __( 'Text shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-playlist__title',
						)
					);

					/* --- the length --- */

					$this->add_control(
						'pld_heading',
						array(
							'label'     => __( 'Length', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'pld_show',
						array(
							'label'        => __( 'Show the length', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'      => 'pld_typo',
							'selector'  => '{{WRAPPER}} .cr-playlist__len',
							'condition' => array( 'pld_show' => 'yes' ),
						)
					);

					$this->add_control(
						'pld_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__len' => 'color:{{VALUE}};opacity:1;',
							),
							'condition' => array( 'pld_show' => 'yes' ),
						)
					);

					$this->add_control(
						'pld_color_a',
						array(
							'label'     => __( 'Colour while playing', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__item.is-active .cr-playlist__len' => 'color:{{VALUE}};opacity:1;',
							),
							'condition' => array( 'pld_show' => 'yes' ),
						)
					);

					/* --- the picture --- */

					$this->add_control(
						'plth_heading',
						array(
							'label'     => __( 'Picture', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
							'condition' => array( 'parts_thumbs' => 'yes' ),
						)
					);

					$this->add_responsive_control(
						'plth_width',
						array(
							'label'      => __( 'Width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( 'px' => array( 'min' => 40, 'max' => 320 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 92 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__thumb' => 'width:{{SIZE}}{{UNIT}};',
							),
							'condition'  => array( 'parts_thumbs' => 'yes' ),
						)
					);

					$this->add_responsive_control(
						'plth_radius',
						array(
							'label'      => __( 'Rounded corners', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__thumb' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
							'condition'  => array( 'parts_thumbs' => 'yes' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'      => 'plth_border',
							'label'     => __( 'Border', 'cr-teaching-video' ),
							'selector'  => '{{WRAPPER}} .cr-playlist__thumb',
							'condition' => array( 'parts_thumbs' => 'yes' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'      => 'plth_filter',
							'label'     => __( 'Filters', 'cr-teaching-video' ),
							'selector'  => '{{WRAPPER}} .cr-playlist__thumb img',
							'condition' => array( 'parts_thumbs' => 'yes' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'      => 'plth_filter_a',
							'label'     => __( 'Filters while playing', 'cr-teaching-video' ),
							'selector'  => '{{WRAPPER}} .cr-playlist__item.is-active .cr-playlist__thumb img',
							'condition' => array( 'parts_thumbs' => 'yes' ),
						)
					);

					/* --- the mark on whichever part is playing --- */

					$this->add_control(
						'plm_heading',
						array(
							'label'     => __( 'Mark on the part that is playing', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'plm_icon',
						array(
							'label'   => __( 'Icon', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::ICONS,
							'default' => array(
								'value'   => 'fas fa-volume-up',
								'library' => 'fa-solid',
							),
						)
					);

					$this->add_responsive_control(
						'plm_size',
						array(
							'label'      => __( 'Size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'em' ),
							'range'      => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 14 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-playlist__mark' => 'font-size:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'plm_color',
						array(
							'label'     => __( 'Colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-playlist__mark' => 'color:{{VALUE}};',
							),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: parts count on a card ---------------- */

				private function controls_parts_count() {

					$this->start_controls_section(
						'section_style_parts_count',
						array(
							'label'     => __( 'Parts count badge', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array(
								'parts_enable'     => 'yes',
								'parts_count_show' => 'yes',
								'multi_behavior'   => array( 'link', 'first' ),
							),
						)
					);

					$this->add_control(
						'pc_position',
						array(
							'label'   => __( 'Position', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'tr',
							'options' => array(
								'tl' => __( 'Top left', 'cr-teaching-video' ),
								'tr' => __( 'Top right', 'cr-teaching-video' ),
								'bl' => __( 'Bottom left', 'cr-teaching-video' ),
								'br' => __( 'Bottom right', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_responsive_control(
						'pc_offset',
						array(
							'label'      => __( 'Distance from the corner', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 10 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-parts-off:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'pc_typo',
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->add_control(
						'pc_color',
						array(
							'label'     => __( 'Text colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__parts' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Background::get_type(),
						array(
							'name'     => 'pc_bg',
							'label'    => __( 'Background', 'cr-teaching-video' ),
							'types'    => array( 'classic', 'gradient' ),
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->add_responsive_control(
						'pc_padding',
						array(
							'label'      => __( 'Inner spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__parts' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'pc_radius',
						array(
							'label'      => __( 'Rounded corners', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', '%' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__parts' => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'pc_border',
							'label'    => __( 'Border', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Box_Shadow::get_type(),
						array(
							'name'     => 'pc_shadow',
							'label'    => __( 'Drop shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'     => 'pc_tshadow',
							'label'    => __( 'Text shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Css_Filter::get_type(),
						array(
							'name'     => 'pc_filter',
							'label'    => __( 'Filters', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__parts',
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: courtesy line ---------------- */

				private function controls_credit() {

					$this->start_controls_section(
						'section_style_credit',
						array(
							'label'     => __( 'Courtesy line', 'cr-teaching-video' ),
							'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
							'condition' => array( 'credit_show' => 'yes' ),
						)
					);

					$this->add_responsive_control(
						'cred_align',
						array(
							'label'     => __( 'Alignment', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::CHOOSE,
							'options'   => array(
								'left'   => array(
									'title' => __( 'Left', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-left',
								),
								'center' => array(
									'title' => __( 'Centre', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-center',
								),
								'right'  => array(
									'title' => __( 'Right', 'cr-teaching-video' ),
									'icon'  => 'eicon-text-align-right',
								),
							),
							'selectors' => array(
								'{{WRAPPER}} .cr-video__credit' => 'text-align:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'cred_typo',
							'selector' => '{{WRAPPER}} .cr-video__credit',
						)
					);

					$this->add_control(
						'cred_color',
						array(
							'label'     => __( 'Text colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__credit' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'cred_link',
						array(
							'label'     => __( 'Link colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__credit a' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'cred_link_h',
						array(
							'label'     => __( 'Link colour on hover', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__credit a:hover' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Text_Shadow::get_type(),
						array(
							'name'     => 'cred_tshadow',
							'label'    => __( 'Text shadow', 'cr-teaching-video' ),
							'selector' => '{{WRAPPER}} .cr-video__credit',
						)
					);

					$this->add_responsive_control(
						'cred_margin',
						array(
							'label'      => __( 'Outer spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__credit' => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_responsive_control(
						'cred_padding',
						array(
							'label'      => __( 'Inner spacing', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__credit' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->end_controls_section();
				}

				private function controls_link() {

					$this->start_controls_section(
						'section_style_link',
						array(
							'label' => __( 'Outbound button', 'cr-teaching-video' ),
							'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
						)
					);

					$this->add_control(
						'link_text',
						array(
							'label'       => __( 'Button text', 'cr-teaching-video' ),
							'type'        => \Elementor\Controls_Manager::TEXT,
							'default'     => __( 'Watch on the original site', 'cr-teaching-video' ),
							'label_block' => true,
							'description' => __( 'Shown when the address is not YouTube, Vimeo or a video file, so it cannot be embedded.', 'cr-teaching-video' ),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Typography::get_type(),
						array(
							'name'     => 'link_typo',
							'selector' => '{{WRAPPER}} .cr-video__external',
						)
					);

					$this->add_responsive_control(
						'link_padding',
						array(
							'label'      => __( 'Padding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::DIMENSIONS,
							'size_units' => array( 'px', 'em' ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__external' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							),
						)
					);

					$this->add_control(
						'link_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video__external' => 'border-radius:{{SIZE}}{{UNIT}};',
							),
						)
					);

					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						array(
							'name'     => 'link_border',
							'selector' => '{{WRAPPER}} .cr-video__external',
						)
					);

					$this->start_controls_tabs( 'link_tabs' );

					$this->start_controls_tab(
						'link_tab_normal',
						array( 'label' => __( 'Normal', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'link_bg',
						array(
							'label'     => __( 'Background', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__external' => 'background-color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'link_fg',
						array(
							'label'     => __( 'Text colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__external' => 'color:{{VALUE}};',
							),
						)
					);

					$this->end_controls_tab();

					$this->start_controls_tab(
						'link_tab_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'link_bg_h',
						array(
							'label'     => __( 'Background', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__external:hover' => 'background-color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'link_fg_h',
						array(
							'label'     => __( 'Text colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__external:hover' => 'color:{{VALUE}};',
							),
						)
					);

					$this->add_control(
						'link_bc_h',
						array(
							'label'     => __( 'Border colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'selectors' => array(
								'{{WRAPPER}} .cr-video__external:hover' => 'border-color:{{VALUE}};',
							),
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					$this->end_controls_section();
				}

				/* ---------------- render ---------------- */

				/**
				 * The courtesy line, for films that belong to someone else.
				 */
				private function credit_html( $s, $post_id ) {

					if ( 'yes' !== $this->sget( $s, 'credit_show' ) || ! $post_id ) {
						return '';
					}

					$name_key = trim( (string) $this->sget( $s, 'credit_name_field', 'source-name' ) );
					$name     = $name_key ? get_post_meta( $post_id, $name_key, true ) : '';
					$name     = is_string( $name ) ? trim( $name ) : '';

					if ( '' === $name ) {
						return '';
					}

					$url_key = trim( (string) $this->sget( $s, 'credit_url_field', 'source-url' ) );
					$url     = $url_key ? get_post_meta( $post_id, $url_key, true ) : '';
					$url     = is_string( $url ) ? trim( $url ) : '';

					$prefix = trim( (string) $this->sget( $s, 'credit_prefix', '' ) );
					$out    = ( '' !== $prefix ) ? esc_html( $prefix ) . ' ' : '';

					if ( '' !== $url ) {
						$target = $this->son( $s, 'credit_newtab', true )
							? ' target="_blank" rel="noopener noreferrer"'
							: '';
						$out   .= '<a href="' . esc_url( $url ) . '"' . $target . '>' . esc_html( $name ) . '</a>';
					} else {
						$out .= esc_html( $name );
					}

					return '<div class="cr-video__credit">' . $out . '</div>';
				}

				/**
				 * Turn an attribute list into markup. Every value is escaped.
				 */
				private function attrs( $attrs ) {

					$html = '';

					foreach ( $attrs as $k => $v ) {
						if ( null === $v || false === $v ) {
							continue;
						}
						$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
					}

					return $html;
				}

				/**
				 * A teaching filmed in several sittings: one player and a list of
				 * parts beside it. Clicking a part swaps the player in place.
				 */
				private function render_playlist( $s, $parts, $post_id ) {

					$privacy     = $this->son( $s, 'privacy', true );
					$autonext    = $this->son( $s, 'parts_autonext' );
					$deeplink    = $this->son( $s, 'parts_deeplink', true );
					$want_thumbs = $this->son( $s, 'parts_thumbs' );
					$show_num    = $this->son( $s, 'pln_show', true );
					$show_len    = $this->son( $s, 'pld_show', true );

					$rows       = array();
					$needs_ajax = false;

					foreach ( $parts as $i => $part ) {

						$parsed = cr_video_parse_url( $part['url'], $privacy );

						// A row that cannot be read is skipped rather than shown as a
						// broken player, since the rest of the teaching still works.
						if ( empty( $parsed ) || 'link' === $parsed['provider'] ) {
							continue;
						}

						$thumb     = '';
						$vimeo_key = '';

						if ( $want_thumbs ) {
							if ( 'vimeo' === $parsed['provider'] ) {
								$vimeo_key = $parsed['id'] . ( '' !== $parsed['hash'] ? ':' . $parsed['hash'] : '' );

								// Only the part actually on screen may spend a lookup
								// while the page is being built. The rest are collected
								// afterwards, so an archive full of long teachings does
								// not sit waiting on Vimeo.
								$meta = cr_video_vimeo_meta( $parsed['id'], $parsed['hash'], ! empty( $rows ) );

								if ( ! empty( $meta['thumb'] ) ) {
									$thumb = $meta['thumb'];
								} else {
									$needs_ajax = true;
								}
							} else {
								$thumb = $parsed['thumb'];
							}
						}

						$rows[] = array(
							'parsed' => $parsed,
							/* translators: %d: position of this part in the teaching */
							'title'  => ( '' !== $part['title'] ) ? $part['title'] : sprintf( __( 'Part %d', 'cr-teaching-video' ), $i + 1 ),
							'length' => $part['length'],
							'thumb'  => $thumb,
							'vimeo'  => $vimeo_key,
						);
					}

					if ( empty( $rows ) ) {
						if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
							echo '<div class="cr-video__notice">'
								. esc_html__( 'This teaching has parts, but none of their addresses could be read.', 'cr-teaching-video' )
								. '</div>';
						}
						return;
					}

					$ratio_setting = $this->sget( $s, 'ratio', '56.25' );
					$ratio         = ( 'custom' === $ratio_setting ) ? '' : floatval( $ratio_setting ) . '%';
					$style_attr    = $ratio ? ' style="--cr-ratio:' . esc_attr( $ratio ) . '"' : '';

					$first = $rows[0];

					$wrap_classes = array(
						'cr-video',
						'cr-video--playlist',
						'cr-video--' . $first['parsed']['provider'],
					);

					$pl_attrs = array(
						'class'            => 'cr-playlist',
						'data-cr-autonext' => $autonext ? 'yes' : 'no',
						'data-cr-deeplink' => $deeplink ? 'yes' : 'no',
					);

					if ( $needs_ajax ) {
						$pl_attrs['data-cr-ajax']  = admin_url( 'admin-ajax.php' );
						$pl_attrs['data-cr-nonce'] = wp_create_nonce( 'cr_tv_thumbs' );
					}

					echo '<div class="' . esc_attr( implode( ' ', $wrap_classes ) ) . '"' . $style_attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '<div' . $this->attrs( $pl_attrs ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

					/* --- the player --- */

					echo '<div class="cr-playlist__player"><div class="cr-video__frame cr-playlist__frame">';

					if ( 'file' === $first['parsed']['provider'] ) {
						printf(
							'<video src="%1$s" controls playsinline preload="metadata"%2$s></video>',
							esc_url( $first['parsed']['file'] ),
							$first['thumb'] ? ' poster="' . esc_url( $first['thumb'] ) . '"' : '' // phpcs:ignore WordPress.Security.EscapeOutput
						);
					} else {
						$src = $first['parsed']['embed'];
						if ( $autonext ) {
							$src .= ( false === strpos( $src, '?' ) ? '?' : '&' ) . 'enablejsapi=1';
						}
						printf(
							'<iframe src="%1$s" title="%2$s" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"'
							. ' allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"'
							. ' allowfullscreen></iframe>',
							esc_url( $src ),
							esc_attr( $first['title'] )
						);
					}

					echo '</div></div>';

					/* --- the list of parts --- */

					$mark_icon = isset( $s['plm_icon'] ) ? $s['plm_icon'] : array();
					$has_mark  = is_array( $mark_icon ) && ! empty( $mark_icon['value'] );

					echo '<div class="cr-playlist__list">';

					/* A heading above the parts, so the column says what it is. */
					if ( $this->son( $s, 'pl_header_show', true ) ) {

						$head_text = ( 'custom' === $this->sget( $s, 'pl_header_source', 'title' ) )
							? trim( (string) $this->sget( $s, 'pl_header_text', '' ) )
							: ( $post_id ? get_the_title( $post_id ) : '' );

						if ( '' !== $head_text ) {

							$head_tag = $this->sget( $s, 'pl_header_tag', 'h3' );

							if ( ! in_array( $head_tag, array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ), true ) ) {
								$head_tag = 'h3';
							}

							echo '<' . $head_tag . ' class="cr-playlist__heading">' // phpcs:ignore WordPress.Security.EscapeOutput
								. esc_html( $head_text )
								. '</' . $head_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
						}
					}

					echo '<div class="cr-playlist__scroll"><div class="cr-playlist__items">';

					foreach ( $rows as $i => $row ) {

						$item_attrs = array(
							'type'               => 'button',
							'class'              => 'cr-playlist__item' . ( 0 === $i ? ' is-active' : '' ),
							'data-cr-part-title' => $row['title'],
							'aria-current'       => ( 0 === $i ) ? 'true' : null,
						);

						// Deliberately not data-cr-embed, which is what opens the
						// lightbox. A part switches the player it sits beside.
						if ( 'file' === $row['parsed']['provider'] ) {
							$item_attrs['data-cr-part-file'] = $row['parsed']['file'];
						} else {
							$item_attrs['data-cr-part-embed'] = $row['parsed']['embed'];
						}

						if ( '' !== $row['thumb'] ) {
							$item_attrs['data-cr-part-poster'] = $row['thumb'];
						}
						if ( '' !== $row['vimeo'] ) {
							$item_attrs['data-cr-vimeo'] = $row['vimeo'];
						}

						echo '<button' . $this->attrs( $item_attrs ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

						if ( $show_num ) {
							echo '<span class="cr-playlist__num">' . esc_html( $i + 1 ) . '</span>';
						}

						if ( $want_thumbs ) {
							echo '<span class="cr-playlist__thumb">';
							if ( '' !== $row['thumb'] ) {
								printf(
									'<img src="%s" alt="" loading="lazy" decoding="async">',
									esc_url( $row['thumb'] )
								);
							}
							echo '</span>';
						}

						echo '<span class="cr-playlist__body">';
						echo '<span class="cr-playlist__title">' . esc_html( $row['title'] ) . '</span>';

						if ( $show_len && '' !== $row['length'] ) {
							echo '<span class="cr-playlist__len">' . esc_html( $row['length'] ) . '</span>';
						}

						echo '</span>';

						if ( $has_mark ) {
							echo '<span class="cr-playlist__mark" aria-hidden="true">';
							\Elementor\Icons_Manager::render_icon( $mark_icon, array( 'aria-hidden' => 'true' ) );
							echo '</span>';
						}

						echo '</button>';
					}

					echo '</div></div>'; // items, scroll
					echo '</div>'; // list
					echo '</div>'; // cr-playlist

					echo $this->credit_html( $s, $post_id ); // phpcs:ignore WordPress.Security.EscapeOutput

					echo '</div>'; // cr-video
				}

				protected function render() {

					$s       = $this->get_settings_for_display();
					$post_id = $this->current_post_id();

					/* --- Does this teaching come in parts? --- */

					$parts = array();

					if ( $this->son( $s, 'parts_enable', true )
						&& $post_id
						&& 'manual' !== $s['url_mode'] ) {
						$parts = cr_video_get_parts( $post_id, $this->sget( $s, 'parts_field', 'parts' ) );
					}

					// One row is a video that happens to live in a repeater, not a
					// playlist. Playlist chrome around a single video looks broken.
					$is_playlist = ( count( $parts ) > 1 );
					$behavior    = $this->sget( $s, 'multi_behavior', 'playlist' );

					if ( $is_playlist && ( 'playlist' === $behavior || ( 'inline' === $s['display'] && 'first' !== $behavior ) ) ) {
						$this->render_playlist( $s, $parts, $post_id );
						return;
					}

					/* --- Otherwise one video, found the way it always was --- */

					$url = '';

					if ( 'manual' === $s['url_mode'] ) {
						$url = isset( $s['manual_url'] ) ? $s['manual_url'] : '';
					} elseif ( ! empty( $parts ) ) {
						$url = $parts[0]['url'];
					} elseif ( $post_id ) {
						$keys = array_filter( array_map( 'trim', explode( ',', (string) $s['field_keys'] ) ) );
						foreach ( $keys as $key ) {
							$value = get_post_meta( $post_id, $key, true );
							if ( is_string( $value ) && '' !== trim( $value ) ) {
								$url = trim( $value );
								break;
							}
						}
					}

					$video = cr_video_parse_url( $url, 'yes' === $s['privacy'] );

					if ( empty( $video ) ) {
						if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
							echo '<div class="cr-video__notice">'
								. esc_html__( 'No video address found in the fields listed above. On the live site nothing is shown here.', 'cr-teaching-video' )
								. '</div>';
						}
						return;
					}

					$title         = $post_id ? get_the_title( $post_id ) : '';
					$ratio_setting = $this->sget( $s, 'ratio', '56.25' );
					$ratio         = ( 'custom' === $ratio_setting ) ? '' : floatval( $ratio_setting ) . '%';
					$credit        = $this->credit_html( $s, $post_id );

					/* --- Not embeddable: offer a clean way out --- */

					if ( 'link' === $video['provider'] ) {
						printf(
							'<div class="cr-video cr-video--link"><a class="cr-video__external" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s <span aria-hidden="true">&#8599;</span></a>%3$s</div>',
							esc_url( $video['raw'] ),
							esc_html( $s['link_text'] ),
							$credit // phpcs:ignore WordPress.Security.EscapeOutput
						);
						return;
					}

					$wrap_classes = array(
						'cr-video',
						'cr-video--' . $video['provider'],
						'cr-video--pos-' . $this->sget( $s, 'play_position', 'center' ),
						'cr-video--badge-' . $this->sget( $s, 'badge_position', 'br' ),
						'cr-video--parts-' . $this->sget( $s, 'pc_position', 'tr' ),
					);
					if ( $this->son( $s, 'play_reveal' ) ) {
						$wrap_classes[] = 'cr-video--play-reveal';
					}
					if ( $is_playlist ) {
						$wrap_classes[] = 'cr-video--has-parts';
					}

					$style_attr = $ratio ? ' style="--cr-ratio:' . esc_attr( $ratio ) . '"' : '';

					/* --- Featured image and thumbnail, shared by both modes --- */

					$featured = ( $post_id && has_post_thumbnail( $post_id ) )
						? get_the_post_thumbnail_url( $post_id, 'large' )
						: '';

					$vimeo_meta = null;

					// Vimeo posters have to be asked for, so only do it when the
					// thumbnail would actually be used.
					$needs_provider_thumb = ( 'custom' !== $s['thumb_source'] )
						&& ( 'auto' === $s['thumb_source'] || '' === $featured );

					if ( 'vimeo' === $video['provider']
						&& '' === $video['thumb']
						&& $needs_provider_thumb
						&& $this->son( $s, 'vimeo_thumbs', true ) ) {
						$vimeo_meta = cr_video_vimeo_meta( $video['id'], $video['hash'] );
						if ( ! empty( $vimeo_meta['thumb'] ) ) {
							$video['thumb'] = $vimeo_meta['thumb'];
						}
					}

					$thumb = '';
					switch ( $s['thumb_source'] ) {
						case 'custom':
							$thumb = ! empty( $s['custom_thumb']['url'] ) ? $s['custom_thumb']['url'] : $featured;
							break;
						case 'auto':
							$thumb = $video['thumb'] ? $video['thumb'] : $featured;
							break;
						default:
							$thumb = $featured ? $featured : $video['thumb'];
					}

					/* --- Inline player --- */

					if ( 'inline' === $s['display'] ) {

						echo '<div class="' . esc_attr( implode( ' ', $wrap_classes ) ) . '"' . $style_attr . '><div class="cr-video__frame">'; // phpcs:ignore WordPress.Security.EscapeOutput

						if ( 'file' === $video['provider'] ) {
							// A self-hosted file shows a black rectangle until someone
							// presses play, unless it is given a poster.
							printf(
								'<video src="%1$s" controls playsinline preload="metadata"%2$s></video>',
								esc_url( $video['file'] ),
								$thumb ? ' poster="' . esc_url( $thumb ) . '"' : '' // phpcs:ignore WordPress.Security.EscapeOutput
							);
						} else {
							printf(
								'<iframe src="%1$s" title="%2$s" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"'
								. ' allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"'
								. ' allowfullscreen></iframe>',
								esc_url( $video['embed'] ),
								esc_attr( $title )
							);
						}

						echo '</div>';
						echo $credit; // phpcs:ignore WordPress.Security.EscapeOutput
						echo '</div>';
						return;
					}

					/* --- Thumbnail --- */

					$badge = '';
					if ( 'yes' === $s['show_badge'] && $post_id && ! empty( $s['badge_field'] ) ) {
						$badge = get_post_meta( $post_id, trim( $s['badge_field'] ), true );
					}

					// A teaching in parts rarely carries its own length, so add the
					// parts together when every one of them is known.
					if ( 'yes' === $s['show_badge']
						&& '' === trim( (string) $badge )
						&& $is_playlist ) {
						$badge = cr_video_parts_runtime( $parts );
					}

					if ( 'yes' === $s['show_badge']
						&& '' === trim( (string) $badge )
						&& 'yes' === $this->sget( $s, 'duration_fallback' )
						&& 'vimeo' === $video['provider'] ) {
						if ( null === $vimeo_meta ) {
							$vimeo_meta = cr_video_vimeo_meta( $video['id'], $video['hash'] );
						}
						if ( ! empty( $vimeo_meta['duration'] ) ) {
							$badge = cr_video_format_duration( $vimeo_meta['duration'] );
						}
					}

					/* The lightbox lives at the end of the page, so Elementor styles it
					   through rules scoped to this element's id. The script stamps that id
					   on the lightbox each time it opens. */
					$lb_pos = $this->sget( $s, 'lb_close_pos', 'in-tr' );
					$lb_map = array( 'outside' => 'out-tr', 'inside' => 'in-tr' );
					if ( isset( $lb_map[ $lb_pos ] ) ) {
						$lb_pos = $lb_map[ $lb_pos ];
					}

					// A teaching in several parts belongs on its own page, where the
					// whole playlist lives and the address can be shared. Only a single
					// video opens in the lightbox.
					$as_link = ( $is_playlist && 'link' === $behavior && $post_id && get_permalink( $post_id ) );

					if ( $as_link ) {

						$newtab = ( 'yes' === $this->sget( $s, 'multi_newtab' ) );

						$trigger_attrs = array(
							'class'      => 'cr-video__frame',
							'href'       => get_permalink( $post_id ),
							'target'     => $newtab ? '_blank' : null,
							'rel'        => $newtab ? 'noopener noreferrer' : null,
							'aria-label' => $title
								/* translators: %s: teaching title */
								? sprintf( __( 'Watch: %s', 'cr-teaching-video' ), $title )
								: __( 'Watch this teaching', 'cr-teaching-video' ),
						);

						$tag = 'a';

					} else {

						$trigger_attrs = array(
							'type'                     => 'button',
							'class'                    => 'cr-video__frame',
							'data-cr-title'            => $title,
							'data-cr-owner'            => $this->get_id(),
							'data-cr-lb-close'         => $lb_pos,
							'data-cr-lb-closelabel'    => $this->sget( $s, 'lb_close_label', __( 'Close video', 'cr-teaching-video' ) ),
							'data-cr-lb-backdropclose' => $this->son( $s, 'lb_backdrop_close', true ) ? 'yes' : 'no',
							'data-cr-autoplay'         => $this->son( $s, 'lb_autoplay', true ) ? 'yes' : 'no',
							'data-cr-caption'          => $this->son( $s, 'lb_caption', true ) ? 'yes' : 'no',
							'aria-label'               => $title
								/* translators: %s: video title */
								? sprintf( __( 'Play video: %s', 'cr-teaching-video' ), $title )
								: __( 'Play video', 'cr-teaching-video' ),
						);

						if ( 'file' === $video['provider'] ) {
							$trigger_attrs['data-cr-file'] = $video['file'];
						} else {
							$trigger_attrs['data-cr-embed'] = $video['embed'];
						}

						$tag = 'button';
					}

					echo '<div class="' . esc_attr( implode( ' ', $wrap_classes ) ) . '"' . $style_attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '<' . $tag . $this->attrs( $trigger_attrs ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

					if ( $thumb ) {
						printf(
							'<span class="cr-video__media"><img src="%1$s" alt="" loading="lazy" decoding="async"></span>',
							esc_url( $thumb )
						);
					}

					echo '<span class="cr-video__overlay cr-video__overlay--base"></span>';
					echo '<span class="cr-video__overlay cr-video__overlay--hover"></span>';

					$icon     = isset( $s['play_icon_choice'] ) ? $s['play_icon_choice'] : array();
					$has_icon = is_array( $icon ) && ! empty( $icon['value'] );

					echo '<span class="cr-video__play' . ( $has_icon ? '' : ' cr-video__play--triangle' ) . '" aria-hidden="true">';
					echo '<span class="cr-video__icon">';
					if ( $has_icon ) {
						\Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
					} else {
						echo '<svg viewBox="0 0 24 24" focusable="false"><path d="M8 5v14l11-7z"></path></svg>';
					}
					echo '</span></span>';

					if ( is_string( $badge ) && '' !== trim( $badge ) ) {
						echo '<span class="cr-video__badge">' . esc_html( trim( $badge ) ) . '</span>';
					}

					// How many sittings this teaching was filmed over, so a card in a
					// listing reads as one teaching rather than one recording.
					if ( $is_playlist
						&& $this->son( $s, 'parts_count_show', true )
						&& in_array( $behavior, array( 'link', 'first' ), true ) ) {

						$wording = (string) $this->sget( $s, 'parts_count_text', '%d parts' );
						$wording = ( false === strpos( $wording, '%d' ) ) ? $wording . ' %d' : $wording;

						echo '<span class="cr-video__parts">'
							. esc_html( sprintf( $wording, count( $parts ) ) )
							. '</span>';
					}

					echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

					/* The close button's icon is stored here and copied into the
					   lightbox when it opens, so it can come from the icon library
					   like any other Elementor icon. Hidden, so screen readers and
					   search engines never see it twice. */
					$close_icon = isset( $s['lb_close_icon'] ) ? $s['lb_close_icon'] : array();
					if ( ! $as_link && is_array( $close_icon ) && ! empty( $close_icon['value'] ) ) {
						echo '<span class="cr-video__lbicon" hidden>';
						\Elementor\Icons_Manager::render_icon( $close_icon, array( 'aria-hidden' => 'true' ) );
						echo '</span>';
					}

					echo $credit; // phpcs:ignore WordPress.Security.EscapeOutput

					echo '</div>';
				}
			}
		}

		$widgets_manager->register( new CR_Teaching_Video_Widget() );
	}
);


/* ========================================================================== *
 * 4. UPDATES FROM GITHUB
 *
 * Point the "GitHub Plugin URI" header at your repository and this plugin
 * appears in the normal WordPress Updates screen whenever you publish a new
 * release, exactly like a plugin from the WordPress directory.
 *
 * Leave the header as it is and nothing happens: no requests, no updates.
 * ========================================================================== */

if ( ! class_exists( 'CR_TV_GitHub_Updater' ) ) {

	class CR_TV_GitHub_Updater {

		private $file;
		private $slug;    // cr-teaching-video/cr-teaching-video.php
		private $folder;  // cr-teaching-video
		private $repo;    // owner/name
		private $version;
		private $cache_key;
		private $token;

		public function __construct( $file, $repo, $version ) {
			$this->file      = $file;
			$this->slug      = plugin_basename( $file );
			$this->folder    = dirname( $this->slug );
			$this->repo      = trim( (string) $repo, "/ \t\n\r" );
			$this->version   = $version;
			$this->cache_key = 'cr_tv_gh_' . md5( $this->repo );
			$this->token     = defined( 'CR_TV_GITHUB_TOKEN' ) ? trim( (string) CR_TV_GITHUB_TOKEN ) : '';

			// The repository is public now. An old token left in wp-config.php
			// that GitHub rejects would block every check, so once it has been
			// seen to fail while the public address works, it is left out.
			if ( '' !== $this->token && get_transient( $this->cache_key . '_skip_token' ) ) {
				$this->token = '';
			}

			add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'inject' ) );
			add_filter( 'plugins_api', array( $this, 'details' ), 10, 3 );
			add_filter( 'upgrader_source_selection', array( $this, 'fix_folder' ), 10, 4 );
			add_filter( 'upgrader_pre_download', array( $this, 'pre_download' ), 10, 4 );
			add_filter( 'plugin_row_meta', array( $this, 'row_meta' ), 10, 2 );
			add_action( 'upgrader_process_complete', array( $this, 'flush' ), 10, 2 );
			add_action( 'admin_init', array( $this, 'manual_check' ) );
		}

		private function ua() {
			return 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url();
		}

		private function api_headers() {
			$headers = array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => $this->ua(),
			);
			if ( '' !== $this->token ) {
				$headers['Authorization'] = 'Bearer ' . $this->token;
			}
			return $headers;
		}

		/** The latest release, cached for six hours. */
		private function remote() {

			$cached = get_transient( $this->cache_key );

			if ( 'none' === $cached ) {
				return null;
			}
			if ( is_array( $cached ) ) {
				return $cached;
			}

			$response = wp_remote_get(
				'https://api.github.com/repos/' . $this->repo . '/releases/latest',
				array(
					'timeout' => 10,
					'headers' => $this->api_headers(),
				)
			);

			if ( '' !== $this->token && ! is_wp_error( $response )
				&& in_array( (int) wp_remote_retrieve_response_code( $response ), array( 401, 403 ), true ) ) {
				$this->token = '';
				$retry       = wp_remote_get(
					'https://api.github.com/repos/' . $this->repo . '/releases/latest',
					array(
						'timeout' => 10,
						'headers' => $this->api_headers(),
					)
				);
				if ( ! is_wp_error( $retry ) && 200 === (int) wp_remote_retrieve_response_code( $retry ) ) {
					set_transient( $this->cache_key . '_skip_token', 1, WEEK_IN_SECONDS );
					$response = $retry;
				}
			}

			if ( ! is_wp_error( $response ) && 404 === (int) wp_remote_retrieve_response_code( $response ) && '' === $this->token ) {
				// No release published yet: fall back to the newest tag.
				$tags = wp_remote_get(
					'https://api.github.com/repos/' . $this->repo . '/tags?per_page=1',
					array( 'timeout' => 10, 'headers' => $this->api_headers() )
				);
				if ( ! is_wp_error( $tags ) && 200 === (int) wp_remote_retrieve_response_code( $tags ) ) {
					$list = json_decode( wp_remote_retrieve_body( $tags ), true );
					if ( ! empty( $list[0]['name'] ) && ! empty( $list[0]['zipball_url'] ) ) {
						$data = array(
							'version'   => ltrim( (string) $list[0]['name'], 'vV' ),
							'zip'       => (string) $list[0]['zipball_url'],
							'notes'     => '',
							'published' => '',
							'url'       => 'https://github.com/' . $this->repo,
						);
						set_transient( $this->cache_key, $data, 3 * HOUR_IN_SECONDS );
						return $data;
					}
				}
			}

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
				// A private repository with a missing, wrong or expired token
				// answers 401 or 404. Say so rather than failing in silence.
				if ( in_array( $code, array( 401, 403, 404 ), true ) ) {
					set_transient( $this->cache_key . '_err', $code, DAY_IN_SECONDS );
				}
				set_transient( $this->cache_key, 'none', 2 * HOUR_IN_SECONDS );
				return null;
			}

			delete_transient( $this->cache_key . '_err' );

			$body = json_decode( wp_remote_retrieve_body( $response ), true );

			if ( empty( $body['tag_name'] ) ) {
				set_transient( $this->cache_key, 'none', 2 * HOUR_IN_SECONDS );
				return null;
			}

			$data = array(
				'version'   => ltrim( (string) $body['tag_name'], 'vV' ),
				'zip'       => '',
				'notes'     => isset( $body['body'] ) ? (string) $body['body'] : '',
				'published' => isset( $body['published_at'] ) ? (string) $body['published_at'] : '',
				'url'       => isset( $body['html_url'] ) ? (string) $body['html_url'] : '',
			);

			// A zip attached to the release is preferred, because it already has
			// the right folder name inside. The source zip is the fallback.
			//
			// On a private repository the public browser_download_url is not
			// reachable, so the asset's API address is used instead. That one
			// accepts the token and hands back a signed link.
			if ( ! empty( $body['assets'] ) && is_array( $body['assets'] ) ) {
				foreach ( $body['assets'] as $asset ) {
					if ( empty( $asset['browser_download_url'] )
						|| ! preg_match( '/\.zip$/i', $asset['browser_download_url'] ) ) {
						continue;
					}
					$data['zip'] = ( '' !== $this->token && ! empty( $asset['url'] ) )
						? $asset['url']
						: $asset['browser_download_url'];
					break;
				}
			}
			if ( '' === $data['zip'] && ! empty( $body['zipball_url'] ) ) {
				$data['zip'] = $body['zipball_url'];
			}

			set_transient( $this->cache_key, $data, 6 * HOUR_IN_SECONDS );

			return $data;
		}

		/** Tell WordPress an update is waiting. */
		public function inject( $transient ) {

			if ( ! is_object( $transient ) ) {
				return $transient;
			}

			$data = $this->remote();

			if ( ! $data || '' === $data['zip'] ) {
				return $transient;
			}

			$item = (object) array(
				'id'            => 'github.com/' . $this->repo,
				'slug'          => $this->folder,
				'plugin'        => $this->slug,
				'new_version'   => $data['version'],
				'url'           => $data['url'],
				'package'       => $data['zip'],
				'tested'        => get_bloginfo( 'version' ),
				'requires_php'  => '7.4',
				'icons'         => array(),
				'banners'       => array(),
				'compatibility' => new stdClass(),
			);

			if ( version_compare( $data['version'], $this->version, '>' ) ) {
				$transient->response[ $this->slug ] = $item;
				unset( $transient->no_update[ $this->slug ] );
			} else {
				$transient->no_update[ $this->slug ] = $item;
			}

			return $transient;
		}

		/** Fill in the "View details" panel. */
		public function details( $result, $action, $args ) {

			if ( 'plugin_information' !== $action ) {
				return $result;
			}
			if ( empty( $args->slug ) || $args->slug !== $this->folder ) {
				return $result;
			}

			$data = $this->remote();

			if ( ! $data ) {
				return $result;
			}

			if ( ! function_exists( 'get_plugin_data' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}

			$plugin = get_plugin_data( $this->file, false, false );

			return (object) array(
				'name'           => $plugin['Name'],
				'slug'           => $this->folder,
				'version'        => $data['version'],
				'author'         => $plugin['Author'],
				'homepage'       => $plugin['PluginURI'],
				'download_link'  => $data['zip'],
				'trunk'          => $data['zip'],
				'requires'       => '6.0',
				'requires_php'   => '7.4',
				'tested'         => get_bloginfo( 'version' ),
				'last_updated'   => $data['published'],
				'sections'       => array(
					'description' => wpautop( esc_html( $plugin['Description'] ) ),
					'changelog'   => wpautop( esc_html( $data['notes'] ) ),
				),
			);
		}

		/**
		 * WordPress downloads update files without our authorisation header, so
		 * on a private repository it would be handed a 404. Fetch the file here
		 * instead and pass back a local path.
		 */
		public function pre_download( $reply, $package, $upgrader, $hook_extra = array() ) {

			if ( '' === $this->token || ! is_string( $package ) || '' === $package ) {
				return $reply;
			}
			if ( false === strpos( $package, 'github.com' ) ) {
				return $reply;
			}
			if ( ! empty( $hook_extra['plugin'] ) && $hook_extra['plugin'] !== $this->slug ) {
				return $reply;
			}

			$tmp = wp_tempnam( 'cr-teaching-video.zip' );

			if ( ! $tmp ) {
				return new WP_Error( 'cr_tv_tmp', __( 'Could not create a temporary file for the update.', 'cr-teaching-video' ) );
			}

			$headers = array(
				'Accept'        => 'application/octet-stream',
				'User-Agent'    => $this->ua(),
				'Authorization' => 'Bearer ' . $this->token,
			);

			// Ask without following the redirect, because GitHub hands back a
			// pre-signed link that rejects a request carrying a second set of
			// credentials.
			$probe = wp_remote_get(
				$package,
				array(
					'timeout'     => 30,
					'redirection' => 0,
					'headers'     => $headers,
				)
			);

			if ( is_wp_error( $probe ) ) {
				unlink( $tmp );
				return $probe;
			}

			$code     = (int) wp_remote_retrieve_response_code( $probe );
			$location = wp_remote_retrieve_header( $probe, 'location' );

			if ( in_array( $code, array( 301, 302, 303, 307, 308 ), true ) && $location ) {
				$final       = is_array( $location ) ? end( $location ) : $location;
				$final_heads = array( 'User-Agent' => $this->ua() );
			} elseif ( 200 === $code ) {
				$final       = $package;
				$final_heads = $headers;
			} else {
				unlink( $tmp );
				return new WP_Error(
					'cr_tv_download',
					sprintf(
						/* translators: %d: HTTP status code */
						__( 'GitHub answered %d when asked for the update file. Check that CR_TV_GITHUB_TOKEN is set and has not expired.', 'cr-teaching-video' ),
						$code
					)
				);
			}

			$result = wp_remote_get(
				$final,
				array(
					'timeout'  => 300,
					'stream'   => true,
					'filename' => $tmp,
					'headers'  => $final_heads,
				)
			);

			if ( is_wp_error( $result ) ) {
				unlink( $tmp );
				return $result;
			}

			if ( 200 !== (int) wp_remote_retrieve_response_code( $result ) ) {
				unlink( $tmp );
				return new WP_Error( 'cr_tv_download', __( 'The update file could not be downloaded from GitHub.', 'cr-teaching-video' ) );
			}

			return $tmp;
		}

		/**
		 * GitHub's own source zip unpacks to a folder like
		 * "owner-cr-teaching-video-a1b2c3", which WordPress would install as a
		 * separate plugin. Rename it back before the files are moved into place.
		 */
		public function fix_folder( $source, $remote_source, $upgrader, $args = array() ) {

			global $wp_filesystem;

			if ( ! $wp_filesystem ) {
				return $source;
			}

			$name      = basename( untrailingslashit( $source ) );
			$repo_name = substr( $this->repo, strpos( $this->repo, '/' ) + 1 );

			$is_ours = ( ! empty( $args['plugin'] ) && $args['plugin'] === $this->slug )
				|| ( '' !== $repo_name && false !== stripos( $name, $repo_name ) );

			if ( ! $is_ours || $name === $this->folder ) {
				return $source;
			}

			$desired = trailingslashit( $remote_source ) . $this->folder;

			if ( $wp_filesystem->move( $source, $desired, true ) ) {
				return trailingslashit( $desired );
			}

			return new WP_Error(
				'cr_tv_rename_failed',
				__( 'The update was downloaded but its folder could not be renamed.', 'cr-teaching-video' )
			);
		}

		/** A "Check for updates" link on the Plugins screen. */
		public function row_meta( $links, $file ) {
			if ( $file !== $this->slug || ! current_user_can( 'update_plugins' ) ) {
				return $links;
			}
			$links[] = sprintf(
				'<a href="%s">%s</a>',
				esc_url(
					wp_nonce_url(
						add_query_arg( 'cr-tv-check', '1', admin_url( 'plugins.php' ) ),
						'cr-tv-check'
					)
				),
				esc_html__( 'Check for updates', 'cr-teaching-video' )
			);
			$links[] = sprintf(
				'<a href="%s" target="_blank" rel="noopener">%s</a>',
				esc_url( 'https://github.com/' . $this->repo ),
				esc_html__( 'Source on GitHub', 'cr-teaching-video' )
			);
			return $links;
		}

		public function manual_check() {
			if ( empty( $_GET['cr-tv-check'] ) || ! current_user_can( 'update_plugins' ) ) {
				return;
			}
			if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), 'cr-tv-check' ) ) {
				return;
			}
			delete_transient( $this->cache_key );
			delete_transient( $this->cache_key . '_err' );
			delete_site_transient( 'update_plugins' );
			wp_safe_redirect( admin_url( 'plugins.php?cr-tv-checked=1' ) );
			exit;
		}

		public function flush( $upgrader, $options ) {
			if ( isset( $options['action'], $options['type'] )
				&& 'update' === $options['action'] && 'plugin' === $options['type'] ) {
				delete_transient( $this->cache_key );
			}
		}
	}
}

add_action(
	'init',
	function () {

		// Registered on init, not admin_init, so the automatic background
		// updates (which run from WP-Cron, outside the admin) also see it.
		if ( ! is_admin() && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return;
		}

		// Set the repository either in wp-config.php with
		// define( 'CR_TV_GITHUB_REPO', 'your-name/cr-teaching-video' );
		// or in the "GitHub Plugin URI" header at the top of this file.
		$repo = defined( 'CR_TV_GITHUB_REPO' ) ? CR_TV_GITHUB_REPO : '';

		if ( '' === $repo ) {
			$header = get_file_data( __FILE__, array( 'repo' => 'GitHub Plugin URI' ) );
			$repo   = isset( $header['repo'] ) ? $header['repo'] : '';
		}

		$repo = trim( preg_replace( '#^https?://github\.com/#i', '', (string) $repo ), '/ ' );

		// The placeholder is ignored, so an unconfigured copy stays silent.
		if ( '' === $repo || false !== stripos( $repo, 'your-github-username' ) || false === strpos( $repo, '/' ) ) {
			return;
		}

		new CR_TV_GitHub_Updater( __FILE__, $repo, CR_TEACHING_VIDEO_VERSION );
	},
	5
);

add_action(
	'admin_notices',
	function () {

		if ( ! current_user_can( 'update_plugins' ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( $screen && in_array( $screen->id, array( 'plugins', 'update-core' ), true ) ) {
			$repo = defined( 'CR_TV_GITHUB_REPO' ) ? CR_TV_GITHUB_REPO : '';
			if ( '' === $repo ) {
				$header = get_file_data( __FILE__, array( 'repo' => 'GitHub Plugin URI' ) );
				$repo   = isset( $header['repo'] ) ? $header['repo'] : '';
			}
			$repo = trim( preg_replace( '#^https?://github\.com/#i', '', (string) $repo ), '/ ' );

			if ( '' !== $repo && false === stripos( $repo, 'your-github-username' ) ) {
				$err = get_transient( 'cr_tv_gh_' . md5( $repo ) . '_err' );
				if ( $err ) {
					printf(
						'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
						esc_html__( 'Teaching Video Widget:', 'cr-teaching-video' ),
						esc_html(
							sprintf(
								/* translators: %d: HTTP status code */
								__( 'GitHub answered %d when checking for updates. If the repository is private, add or renew CR_TV_GITHUB_TOKEN in wp-config.php.', 'cr-teaching-video' ),
								(int) $err
							)
						)
					);
				}
			}
		}

		if ( ! empty( $_GET['cr-tv-checked'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>'
				. esc_html__( 'Teaching Video Widget: checked GitHub for a newer release.', 'cr-teaching-video' )
				. '</p></div>';
		}
	}
);

/* ========================================================================== *
 * 5. CLEARING THE CACHED VIMEO THUMBNAILS
 *
 * Bumping a version number invalidates every cached lookup at once, which
 * works whatever object cache the site is running.
 * ========================================================================== */

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return $links;
		}
		$links[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( wp_nonce_url( add_query_arg( 'cr-tv-flush', '1', admin_url( 'plugins.php' ) ), 'cr-tv-flush' ) ),
			esc_html__( 'Refresh video thumbnails', 'cr-teaching-video' )
		);
		return $links;
	}
);

add_action(
	'admin_init',
	function () {
		if ( empty( $_GET['cr-tv-flush'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), 'cr-tv-flush' ) ) {
			return;
		}
		update_option( 'cr_tv_cache_ver', cr_video_cache_version() + 1 );
		wp_safe_redirect( admin_url( 'plugins.php?cr-tv-flushed=1' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! empty( $_GET['cr-tv-flushed'] ) && current_user_can( 'manage_options' ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>'
				. esc_html__( 'Teaching Video Widget: cached Vimeo thumbnails cleared. They will be fetched again as pages are viewed.', 'cr-teaching-video' )
				. '</p></div>';
		}
	}
);

/* ========================================================================== *
 * 6. FRIENDLY NOTICE IF ELEMENTOR IS NOT RUNNING
 * ========================================================================== */

add_action(
	'admin_notices',
	function () {
		if ( did_action( 'elementor/loaded' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Teaching Video Widget</strong> needs Elementor to be active. Activate Elementor and the widget will appear in the editor panel.</p></div>';
	}
);
