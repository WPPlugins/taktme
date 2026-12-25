<?php
/**
 * Plugin Name:       taktme
 * Plugin URI:        https://taktme.com/en
 * Description:       Shows a sign-up card or button for your class, group or event from taktme.com or freibuchen.de. Title, dates and free spots update by themselves.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Ivan Smakov
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       taktme
 * Domain Path:       /languages
 *
 * @package Taktme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TAKTME_VERSION', '1.0.0' );
define( 'TAKTME_DEFAULT_COLOR', '16794f' );

/**
 * Texts that appear on the visitor's side. They follow the language of the list page,
 * not the language of the WordPress site: the visitor lands on that page after the click.
 *
 * @param string $lang Language of the list page (de, en, fr, it, es).
 * @param string $key  Text key.
 * @return string
 */
function taktme_text( $lang, $key ) {
	$texts = array(
		'join' => array(
			'de' => 'Jetzt eintragen',
			'en' => 'Sign up now',
			'fr' => "S'inscrire maintenant",
			'it' => 'Iscriviti ora',
			'es' => 'Apúntate ahora',
		),
		'alt'  => array(
			'de' => 'Termine, freie Plätze und Anmeldung',
			'en' => 'Dates, free spots and sign-up',
			'fr' => 'Dates, places libres et inscription',
			'it' => 'Date, posti liberi e iscrizione',
			'es' => 'Fechas, plazas libres e inscripción',
		),
	);
	return isset( $texts[ $key ][ $lang ] ) ? $texts[ $key ][ $lang ] : $texts[ $key ]['en'];
}

/**
 * Checks a link to a list, group, course or organiser page on taktme.com or freibuchen.de.
 *
 * @param string $raw Link as pasted by the user.
 * @return array|null { url, lang, card } or null when the link does not point to taktme.com or freibuchen.de.
 */
function taktme_parse_url( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return null;
	}
	if ( ! preg_match( '#^https?://#i', $raw ) ) {
		$raw = 'https://' . $raw;
	}
	$parts = wp_parse_url( $raw );
	if ( empty( $parts['host'] ) ) {
		return null;
	}
	$host = strtolower( preg_replace( '/^www\./i', '', $parts['host'] ) );
	if ( 'freibuchen.de' !== $host && 'taktme.com' !== $host ) {
		return null;
	}
	$path = isset( $parts['path'] ) ? strtolower( rtrim( $parts['path'], '/' ) ) : '';
	// Links copied from the card itself end in /karte; the card is drawn from the list address.
	$path = preg_replace( '#/karte(\.svg)?$#', '', $path );
	if ( ! preg_match( '#^(?:/(en|fr|it|es))?(/l)?/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $path, $m ) ) {
		return null;
	}
	$lang = ! empty( $m[1] ) ? $m[1] : ( 'freibuchen.de' === $host ? 'de' : 'en' );
	// Lists, groups and courses have a card; an organiser page (no joining word in its address) has the button only.
	$card = ! empty( $m[2] ) || (bool) preg_match( '/-(?:mit|with|avec|con)-/', $m[3] );
	return array(
		'url'  => 'https://' . $host . $path,
		'lang' => $lang,
		'card' => $card,
	);
}

/**
 * Six hex characters without '#', or the default green.
 *
 * @param string $raw Colour such as #2C5D68.
 * @return string
 */
function taktme_color( $raw ) {
	$hex = strtolower( ltrim( trim( (string) $raw ), '#' ) );
	return preg_match( '/^[0-9a-f]{6}$/', $hex ) ? $hex : TAKTME_DEFAULT_COLOR;
}

/**
 * White text on dark colours, near-black text on light ones (WCAG contrast).
 *
 * @param string $hex Six hex characters.
 * @return string
 */
function taktme_text_color( $hex ) {
	$lum = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$c    = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
		$c    = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		$lum += $weight * $c;
	}
	$white = 1.05 / ( $lum + 0.05 );
	return $white >= 4.5 ? '#ffffff' : '#1a1a1a';
}

/**
 * Builds the card or the button.
 *
 * @param array $args url, type (card|button), color, label, alt, hide_brand.
 * @return string HTML.
 */
function taktme_render( $args ) {
	$target = taktme_parse_url( isset( $args['url'] ) ? $args['url'] : '' );
	if ( ! $target ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p class="taktme-notice">' . esc_html__( 'taktme: please paste the link to your list, group or page on taktme.com or freibuchen.de.', 'taktme' ) . '</p>';
		}
		return '';
	}

	$color = taktme_color( isset( $args['color'] ) ? $args['color'] : '' );
	$type  = ( isset( $args['type'] ) && 'button' === $args['type'] ) || ! $target['card'] ? 'button' : 'card';

	if ( 'card' === $type ) {
		$query = array( 'farbe' => $color );
		if ( ! empty( $args['hide_brand'] ) ) {
			// Honoured by the server only for organisers with Plus.
			$query['marke'] = '0';
		}
		$alt = isset( $args['alt'] ) && '' !== trim( $args['alt'] ) ? $args['alt'] : taktme_text( $target['lang'], 'alt' );
		return sprintf(
			'<a class="taktme-card" href="%1$s"><img src="%2$s" width="320" alt="%3$s" loading="lazy" referrerpolicy="no-referrer" style="max-width:100%%;height:auto;border:0" /></a>',
			esc_url( $target['url'] . '/karte' ),
			esc_url( add_query_arg( $query, $target['url'] . '/karte.svg' ) ),
			esc_attr( $alt )
		);
	}

	$label = isset( $args['label'] ) && '' !== trim( $args['label'] ) ? $args['label'] : taktme_text( $target['lang'], 'join' );
	return sprintf(
		'<a class="taktme-button" href="%1$s" style="display:inline-block;padding:12px 20px;background:#%2$s;color:%3$s;border-radius:8px;text-decoration:none;font:600 16px/1.2 system-ui,sans-serif">%4$s</a>',
		esc_url( $target['url'] ),
		esc_attr( $color ),
		esc_attr( taktme_text_color( $color ) ),
		esc_html( $label )
	);
}

/**
 * Shortcode [taktme url="…" type="card|button" color="#2C5D68" label="…" alt="…" hide_brand="1"].
 * [freibuchen …] works the same way.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function taktme_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'url'        => '',
			'type'       => 'card',
			'color'      => TAKTME_DEFAULT_COLOR,
			'label'      => '',
			'alt'        => '',
			'hide_brand' => '',
		),
		$atts,
		'taktme'
	);
	$atts['hide_brand'] = in_array( strtolower( (string) $atts['hide_brand'] ), array( '1', 'yes', 'true', 'ja' ), true );
	return taktme_render( $atts );
}

/**
 * Registers the shortcodes and the block.
 */
function taktme_register() {
	add_shortcode( 'taktme', 'taktme_shortcode' );
	add_shortcode( 'freibuchen', 'taktme_shortcode' );

	register_block_type(
		__DIR__ . '/blocks/signup',
		array( 'render_callback' => 'taktme_render_block' )
	);
	wp_set_script_translations( 'taktme-signup-editor-script', 'taktme', __DIR__ . '/languages' );
}
add_action( 'init', 'taktme_register' );

/**
 * Server-side render of the block.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function taktme_render_block( $attributes ) {
	$html = taktme_render(
		array(
			'url'        => isset( $attributes['url'] ) ? $attributes['url'] : '',
			'type'       => isset( $attributes['type'] ) ? $attributes['type'] : 'card',
			'color'      => isset( $attributes['color'] ) ? $attributes['color'] : TAKTME_DEFAULT_COLOR,
			'label'      => isset( $attributes['label'] ) ? $attributes['label'] : '',
			'alt'        => isset( $attributes['alt'] ) ? $attributes['alt'] : '',
			'hide_brand' => ! empty( $attributes['hideBrand'] ),
		)
	);
	if ( '' === $html ) {
		return '';
	}
	return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}

/**
 * A link to create a free list, next to "Deactivate" on the Plugins screen.
 *
 * @param array $links Action links.
 * @return array
 */
function taktme_action_links( $links ) {
	$german = 0 === strpos( determine_locale(), 'de' );
	$url    = $german ? 'https://freibuchen.de/neu' : 'https://taktme.com/en/neu';
	$links[] = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Create a free list', 'taktme' ) . '</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'taktme_action_links' );
