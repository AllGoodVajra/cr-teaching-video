<?php
/**
 * Plugin Name:       Teaching Video Widget
 * Plugin URI:        https://chamtrul-rinpoche.com/
 * GitHub Plugin URI: your-github-username/cr-teaching-video
 * Update URI:        https://github.com/
 * Description:       One Elementor widget that plays YouTube videos, YouTube playlists, Vimeo videos and self-hosted files from a custom field, with a fully stylable lightbox. Works out the platform on its own, so no source field and no Dynamic Visibility are needed.
 * Version:           1.4.0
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

define( 'CR_TEACHING_VIDEO_VERSION', '1.4.0' );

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
	 * @param string $id   Numeric Vimeo id.
	 * @param string $hash Private-link hash, when the video has one.
	 * @return array|null  thumb, duration, title
	 */
	function cr_video_vimeo_meta( $id, $hash = '' ) {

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
  filter:grayscale(var(--cr-gray,0)) brightness(var(--cr-bright,1));
  transform:scale(var(--cr-zoom,1));
  transition:transform var(--cr-speed,.35s) ease, filter var(--cr-speed,.35s) ease}
.cr-video__frame > iframe,
.cr-video__frame > video{position:absolute;top:0;left:0;width:100%;height:100%;
  border:0;display:block;margin:0;border-radius:inherit;background:#000}
button.cr-video__frame{cursor:pointer;appearance:none;-webkit-appearance:none;
  font:inherit;color:inherit;text-align:left}
button.cr-video__frame:focus-visible{outline:3px solid var(--cr-accent,#c8813a);
  outline-offset:3px}
button.cr-video__frame:hover .cr-video__media img{
  filter:grayscale(var(--cr-gray-h,var(--cr-gray,0))) brightness(var(--cr-bright-h,var(--cr-bright,1)));
  transform:scale(var(--cr-zoom-h,1))}

.cr-video__overlay{position:absolute;top:0;left:0;width:100%;height:100%;
  background:rgba(0,0,0,.18);opacity:1;pointer-events:none;border-radius:inherit;
  transition:opacity var(--cr-speed,.35s) ease, background var(--cr-speed,.35s) ease}
.cr-video__overlay--hover{opacity:0}
button.cr-video__frame:hover .cr-video__overlay--base{opacity:0}
button.cr-video__frame:hover .cr-video__overlay--hover{opacity:1}

.cr-video__play{position:absolute;z-index:3;display:grid;place-items:center;
  width:var(--cr-play-size,68px);height:var(--cr-play-size,68px);
  border-radius:var(--cr-play-radius,50%);
  background:var(--cr-play-bg,rgba(255,255,255,.92));
  color:var(--cr-play-color,#141414);
  border:var(--cr-play-bw,0px) solid var(--cr-play-bc,transparent);
  box-shadow:var(--cr-play-shadow,0 4px 20px rgba(0,0,0,.35));
  transition:transform var(--cr-speed,.35s) ease, background var(--cr-speed,.35s) ease,
    color var(--cr-speed,.35s) ease, border-color var(--cr-speed,.35s) ease,
    opacity var(--cr-speed,.35s) ease;
  pointer-events:none}
.cr-video__icon{display:grid;place-items:center;line-height:1;color:inherit;
  font-size:calc(var(--cr-play-size,68px) * var(--cr-play-icon,42) / 100)}
.cr-video__icon svg{width:1em;height:1em;fill:currentColor;display:block}
.cr-video__icon i{font-size:1em;line-height:1;color:currentColor;width:auto;height:auto}
.cr-video__icon img{width:1em;height:1em;display:block}
.cr-video__play--triangle .cr-video__icon{transform:translateX(6%)}

.cr-video--pos-center .cr-video__play{top:50%;left:50%;
  transform:translate(-50%,-50%) scale(var(--cr-play-scale,1))}
.cr-video--pos-center button.cr-video__frame:hover .cr-video__play{
  transform:translate(-50%,-50%) scale(var(--cr-play-scale-h,1.08))}
.cr-video--pos-tl .cr-video__play{top:var(--cr-play-off,14px);left:var(--cr-play-off,14px);
  transform:scale(var(--cr-play-scale,1))}
.cr-video--pos-tr .cr-video__play{top:var(--cr-play-off,14px);right:var(--cr-play-off,14px);
  transform:scale(var(--cr-play-scale,1))}
.cr-video--pos-bl .cr-video__play{bottom:var(--cr-play-off,14px);left:var(--cr-play-off,14px);
  transform:scale(var(--cr-play-scale,1))}
.cr-video--pos-br .cr-video__play{bottom:var(--cr-play-off,14px);right:var(--cr-play-off,14px);
  transform:scale(var(--cr-play-scale,1))}
.cr-video--pos-tl button.cr-video__frame:hover .cr-video__play,
.cr-video--pos-tr button.cr-video__frame:hover .cr-video__play,
.cr-video--pos-bl button.cr-video__frame:hover .cr-video__play,
.cr-video--pos-br button.cr-video__frame:hover .cr-video__play{
  transform:scale(var(--cr-play-scale-h,1.08))}
button.cr-video__frame:hover .cr-video__play{
  background:var(--cr-play-bg-h,var(--cr-play-bg,rgba(255,255,255,.92)));
  color:var(--cr-play-color-h,var(--cr-play-color,#141414));
  border-color:var(--cr-play-bc-h,var(--cr-play-bc,transparent))}
.cr-video--play-reveal .cr-video__play{opacity:0}
.cr-video--play-reveal button.cr-video__frame:hover .cr-video__play,
.cr-video--play-reveal button.cr-video__frame:focus-visible .cr-video__play{opacity:1}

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

.cr-lightbox{position:fixed;inset:0;z-index:99999;display:none;
  align-items:center;justify-content:center;padding:var(--cr-lb-pad,24px)}
.cr-lightbox.is-open{display:flex}
.cr-lightbox__backdrop{position:absolute;inset:0;cursor:pointer;
  background:var(--cr-lb-backdrop,rgba(6,6,8,.9));
  -webkit-backdrop-filter:blur(var(--cr-lb-blur,0px));
  backdrop-filter:blur(var(--cr-lb-blur,0px))}
.cr-lightbox__inner{position:relative;width:100%;max-width:var(--cr-lb-max,1140px)}
.cr-lightbox__frame{position:relative;width:100%;padding-top:var(--cr-lb-ratio,56.25%);
  background:#000;border-radius:var(--cr-lb-radius,6px);overflow:hidden;
  box-shadow:var(--cr-lb-shadow,0 30px 80px rgba(0,0,0,.55))}
.cr-lightbox__frame iframe,.cr-lightbox__frame video{position:absolute;top:0;left:0;
  width:100%;height:100%;border:0;background:#000}
.cr-lightbox__close{position:absolute;z-index:2;
  width:var(--cr-lb-close-size,38px);height:var(--cr-lb-close-size,38px);
  top:calc(-8px - var(--cr-lb-close-size,38px));right:0;
  border:var(--cr-lb-close-bw,0px) solid var(--cr-lb-close-bc,transparent);
  border-radius:var(--cr-lb-close-radius,50%);
  background:var(--cr-lb-close-bg,rgba(255,255,255,.14));
  color:var(--cr-lb-close-fg,#fff);
  font-size:calc(var(--cr-lb-close-size,38px) * .55);
  line-height:1;cursor:pointer;display:grid;place-items:center;
  transition:background .25s ease,color .25s ease,transform .25s ease}
.cr-lightbox--close-inside .cr-lightbox__close{top:12px;right:12px}
.cr-lightbox__close:hover{
  background:var(--cr-lb-close-bg-h,rgba(255,255,255,.26));
  color:var(--cr-lb-close-fg-h,var(--cr-lb-close-fg,#fff));
  transform:scale(1.06)}
.cr-lightbox__close:focus-visible{outline:3px solid #fff;outline-offset:2px}
.cr-lightbox__caption{margin:14px 0 0;text-align:center;
  color:var(--cr-lb-cap-color,#e9e9ea);
  font-size:var(--cr-lb-cap-size,15px)}
@media (max-width:600px){
  .cr-lightbox{padding:14px}
}
@media (prefers-reduced-motion:reduce){
  .cr-video__play,.cr-video__overlay,.cr-video__media img,.cr-lightbox__close{transition:none}
}';

		$js = '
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

  function applyVars(t){
    box.removeAttribute("style");
    var raw=t.getAttribute("data-cr-lb");
    if(raw){
      try{
        var vars=JSON.parse(raw);
        Object.keys(vars).forEach(function(k){ box.style.setProperty(k,vars[k]); });
      }catch(err){}
    }
    box.classList.toggle("cr-lightbox--close-inside", t.getAttribute("data-cr-lb-close")==="inside");
    box.dataset.crNobackdrop = t.getAttribute("data-cr-lb-backdropclose")==="no" ? "1" : "0";
  }

  function open(t){
    build();
    applyVars(t);
    lastFocus=document.activeElement;

    var src=t.getAttribute("data-cr-embed");
    var file=t.getAttribute("data-cr-file");
    var title=t.getAttribute("data-cr-title")||"";
    var auto=t.getAttribute("data-cr-autoplay")!=="no";
    var frame=box.querySelector(".cr-lightbox__frame");

    if(file){
      frame.innerHTML=\'<video src="\'+file+\'" controls playsinline \'+(auto?"autoplay":"")+\'></video>\';
    }else{
      var sep = src.indexOf("?")===-1 ? "?" : "&";
      frame.innerHTML=\'<iframe src="\'+src+(auto?sep+"autoplay=1":"")+\'" title="\'+title
        +\'" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"\'
        +\' referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>\';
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

				/** Slider setting to a CSS length, or '' when unset. */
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
					$this->controls_lightbox();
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

					$this->add_control(
						'thumb_gray',
						array(
							'label'      => __( 'Grayscale', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( '%' ),
							'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
							'default'    => array( 'unit' => '%', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-gray:{{SIZE}}%;',
							),
						)
					);

					$this->add_control(
						'thumb_bright',
						array(
							'label'     => __( 'Brightness', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.3, 'max' => 1.8, 'step' => 0.02 ) ),
							'default'   => array( 'size' => 1 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-bright:{{SIZE}};',
							),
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

					$this->add_control(
						'thumb_gray_h',
						array(
							'label'      => __( 'Grayscale', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( '%' ),
							'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
							'default'    => array( 'unit' => '%', 'size' => 0 ),
							'selectors'  => array(
								'{{WRAPPER}} .cr-video' => '--cr-gray-h:{{SIZE}}%;',
							),
						)
					);

					$this->add_control(
						'thumb_bright_h',
						array(
							'label'     => __( 'Brightness', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SLIDER,
							'range'     => array( 'px' => array( 'min' => 0.3, 'max' => 1.8, 'step' => 0.02 ) ),
							'default'   => array( 'size' => 1 ),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-bright-h:{{SIZE}};',
							),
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

					$this->add_control(
						'play_shadow',
						array(
							'label'     => __( 'Drop shadow', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => '0 4px 20px rgba(0,0,0,.35)',
							'options'   => array(
								'none'                        => __( 'None', 'cr-teaching-video' ),
								'0 2px 8px rgba(0,0,0,.25)'   => __( 'Soft', 'cr-teaching-video' ),
								'0 4px 20px rgba(0,0,0,.35)'  => __( 'Medium', 'cr-teaching-video' ),
								'0 10px 34px rgba(0,0,0,.55)' => __( 'Strong', 'cr-teaching-video' ),
							),
							'selectors' => array(
								'{{WRAPPER}} .cr-video' => '--cr-play-shadow:{{VALUE}};',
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

					$this->add_control(
						'lb_max',
						array(
							'label'      => __( 'Video width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', 'vw', '%' ),
							'range'      => array(
								'px' => array( 'min' => 320, 'max' => 1920 ),
								'vw' => array( 'min' => 30, 'max' => 100 ),
							),
							'default'    => array( 'unit' => 'px', 'size' => 1140 ),
							'separator'  => 'before',
						)
					);

					$this->add_control(
						'lb_ratio',
						array(
							'label'      => __( 'Video shape', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( '%' ),
							'range'      => array( '%' => array( 'min' => 30, 'max' => 180, 'step' => 0.01 ) ),
							'default'    => array( 'unit' => '%', 'size' => 56.25 ),
							'description' => __( 'Height as a percentage of width. 56.25 is 16:9.', 'cr-teaching-video' ),
						)
					);

					$this->add_control(
						'lb_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 6 ),
						)
					);

					$this->add_control(
						'lb_pad',
						array(
							'label'      => __( 'Space around the video', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 24 ),
						)
					);

					$this->add_control(
						'lb_backdrop',
						array(
							'label'     => __( 'Background colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => 'rgba(6,6,8,0.9)',
							'separator' => 'before',
						)
					);

					$this->add_control(
						'lb_blur',
						array(
							'label'      => __( 'Background blur', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 24 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 0 ),
						)
					);

					$this->add_control(
						'lb_close_heading',
						array(
							'label'     => __( 'Close button', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$this->add_control(
						'lb_close_pos',
						array(
							'label'   => __( 'Position', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'outside',
							'options' => array(
								'outside' => __( 'Above the video', 'cr-teaching-video' ),
								'inside'  => __( 'Inside the top right corner', 'cr-teaching-video' ),
							),
						)
					);

					$this->add_control(
						'lb_close_size',
						array(
							'label'      => __( 'Size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 20, 'max' => 90 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 38 ),
						)
					);

					$this->add_control(
						'lb_close_radius',
						array(
							'label'      => __( 'Corner rounding', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px', '%' ),
							'range'      => array( '%' => array( 'min' => 0, 'max' => 50 ) ),
							'default'    => array( 'unit' => '%', 'size' => 50 ),
						)
					);

					$this->add_control(
						'lb_close_bw',
						array(
							'label'      => __( 'Border width', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 0, 'max' => 8 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 0 ),
						)
					);

					$this->start_controls_tabs( 'lb_close_tabs' );

					$this->start_controls_tab(
						'lb_close_normal',
						array( 'label' => __( 'Normal', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'lb_close_bg',
						array(
							'label'   => __( 'Background', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::COLOR,
							'default' => 'rgba(255,255,255,0.14)',
						)
					);

					$this->add_control(
						'lb_close_fg',
						array(
							'label'   => __( 'Icon colour', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::COLOR,
							'default' => '#ffffff',
						)
					);

					$this->add_control(
						'lb_close_bc',
						array(
							'label' => __( 'Border colour', 'cr-teaching-video' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
						)
					);

					$this->end_controls_tab();

					$this->start_controls_tab(
						'lb_close_hover',
						array( 'label' => __( 'Hover', 'cr-teaching-video' ) )
					);

					$this->add_control(
						'lb_close_bg_h',
						array(
							'label'   => __( 'Background', 'cr-teaching-video' ),
							'type'    => \Elementor\Controls_Manager::COLOR,
							'default' => 'rgba(255,255,255,0.26)',
						)
					);

					$this->add_control(
						'lb_close_fg_h',
						array(
							'label' => __( 'Icon colour', 'cr-teaching-video' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
						)
					);

					$this->end_controls_tab();
					$this->end_controls_tabs();

					$this->add_control(
						'lb_caption',
						array(
							'label'        => __( 'Show the title under the video', 'cr-teaching-video' ),
							'type'         => \Elementor\Controls_Manager::SWITCHER,
							'default'      => 'yes',
							'return_value' => 'yes',
							'separator'    => 'before',
						)
					);

					$this->add_control(
						'lb_cap_color',
						array(
							'label'     => __( 'Title colour', 'cr-teaching-video' ),
							'type'      => \Elementor\Controls_Manager::COLOR,
							'default'   => '#e9e9ea',
							'condition' => array( 'lb_caption' => 'yes' ),
						)
					);

					$this->add_control(
						'lb_cap_size',
						array(
							'label'      => __( 'Title size', 'cr-teaching-video' ),
							'type'       => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array( 'px' ),
							'range'      => array( 'px' => array( 'min' => 10, 'max' => 40 ) ),
							'default'    => array( 'unit' => 'px', 'size' => 15 ),
							'condition'  => array( 'lb_caption' => 'yes' ),
						)
					);

					$this->end_controls_section();
				}

				/* ---------------- style: outbound button ---------------- */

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

				protected function render() {

					$s       = $this->get_settings_for_display();
					$post_id = $this->current_post_id();
					$url     = '';

					if ( 'manual' === $s['url_mode'] ) {
						$url = isset( $s['manual_url'] ) ? $s['manual_url'] : '';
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

					$title = $post_id ? get_the_title( $post_id ) : '';
					$ratio_setting = $this->sget( $s, 'ratio', '56.25' );
					$ratio         = ( 'custom' === $ratio_setting ) ? '' : floatval( $ratio_setting ) . '%';

					/* --- Not embeddable: offer a clean way out --- */

					if ( 'link' === $video['provider'] ) {
						printf(
							'<div class="cr-video cr-video--link"><a class="cr-video__external" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s <span aria-hidden="true">&#8599;</span></a></div>',
							esc_url( $video['raw'] ),
							esc_html( $s['link_text'] )
						);
						return;
					}

					$wrap_classes = array(
						'cr-video',
						'cr-video--' . $video['provider'],
						'cr-video--pos-' . $this->sget( $s, 'play_position', 'center' ),
						'cr-video--badge-' . $this->sget( $s, 'badge_position', 'br' ),
					);
					if ( 'yes' === $this->sget( $s, 'play_reveal' ) ) {
						$wrap_classes[] = 'cr-video--play-reveal';
					}

					$style_attr = $ratio ? ' style="--cr-ratio:' . esc_attr( $ratio ) . '"' : '';

					/* --- Inline player --- */

					if ( 'inline' === $s['display'] ) {
						echo '<div class="' . esc_attr( implode( ' ', $wrap_classes ) ) . '"' . $style_attr . '><div class="cr-video__frame">';

						if ( 'file' === $video['provider'] ) {
							printf(
								'<video src="%1$s" controls playsinline preload="metadata"></video>',
								esc_url( $video['file'] )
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

						echo '</div></div>';
						return;
					}

					/* --- Thumbnail that opens the lightbox --- */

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
						&& 'yes' === $this->sget( $s, 'vimeo_thumbs', 'yes' ) ) {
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

					$badge = '';
					if ( 'yes' === $s['show_badge'] && $post_id && ! empty( $s['badge_field'] ) ) {
						$badge = get_post_meta( $post_id, trim( $s['badge_field'] ), true );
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

					/* Lightbox styling travels with the trigger, because the
					   lightbox itself lives at the end of the page. */
					$lb = array_filter(
						array(
							'--cr-lb-max'          => $this->len( $this->sget( $s, 'lb_max', array() ) ),
							'--cr-lb-ratio'        => $this->len( $this->sget( $s, 'lb_ratio', array() ) ),
							'--cr-lb-radius'       => $this->len( $this->sget( $s, 'lb_radius', array() ) ),
							'--cr-lb-pad'          => $this->len( $this->sget( $s, 'lb_pad', array() ) ),
							'--cr-lb-backdrop'     => $this->sget( $s, 'lb_backdrop' ),
							'--cr-lb-blur'         => $this->len( $this->sget( $s, 'lb_blur', array() ) ),
							'--cr-lb-close-size'   => $this->len( $this->sget( $s, 'lb_close_size', array() ) ),
							'--cr-lb-close-radius' => $this->len( $this->sget( $s, 'lb_close_radius', array() ) ),
							'--cr-lb-close-bw'     => $this->len( $this->sget( $s, 'lb_close_bw', array() ) ),
							'--cr-lb-close-bg'     => $this->sget( $s, 'lb_close_bg' ),
							'--cr-lb-close-fg'     => $this->sget( $s, 'lb_close_fg' ),
							'--cr-lb-close-bc'     => $this->sget( $s, 'lb_close_bc' ),
							'--cr-lb-close-bg-h'   => $this->sget( $s, 'lb_close_bg_h' ),
							'--cr-lb-close-fg-h'   => $this->sget( $s, 'lb_close_fg_h' ),
							'--cr-lb-cap-color'    => $this->sget( $s, 'lb_cap_color' ),
							'--cr-lb-cap-size'     => $this->len( $this->sget( $s, 'lb_cap_size', array() ) ),
						),
						function ( $v ) {
							return '' !== $v && null !== $v;
						}
					);

					$trigger_attrs = array(
						'type'                      => 'button',
						'class'                     => 'cr-video__frame',
						'data-cr-title'             => $title,
						'data-cr-lb'                => wp_json_encode( $lb ),
						'data-cr-lb-close'          => $this->sget( $s, 'lb_close_pos', 'outside' ),
						'data-cr-lb-backdropclose'  => ( 'yes' === $this->sget( $s, 'lb_backdrop_close', 'yes' ) ) ? 'yes' : 'no',
						'data-cr-autoplay'          => ( 'yes' === $this->sget( $s, 'lb_autoplay', 'yes' ) ) ? 'yes' : 'no',
						'data-cr-caption'           => ( 'yes' === $this->sget( $s, 'lb_caption', 'yes' ) ) ? 'yes' : 'no',
						'aria-label'                => $title
							/* translators: %s: video title */
							? sprintf( __( 'Play video: %s', 'cr-teaching-video' ), $title )
							: __( 'Play video', 'cr-teaching-video' ),
					);

					if ( 'file' === $video['provider'] ) {
						$trigger_attrs['data-cr-file'] = $video['file'];
					} else {
						$trigger_attrs['data-cr-embed'] = $video['embed'];
					}

					$attr_html = '';
					foreach ( $trigger_attrs as $k => $v ) {
						$attr_html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
					}

					echo '<div class="' . esc_attr( implode( ' ', $wrap_classes ) ) . '"' . $style_attr . '>';
					echo '<button' . $attr_html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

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

					echo '</button></div>';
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
	'admin_init',
	function () {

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
