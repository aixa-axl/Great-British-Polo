<?php
/**
 * Great British Polo theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function gbp_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary'      => __( 'Header menu', 'great-british-polo' ),
			'footer_col_1' => __( 'Footer column 1', 'great-british-polo' ),
			'footer_col_2' => __( 'Footer column 2', 'great-british-polo' ),
			'footer_legal' => __( 'Footer legal links', 'great-british-polo' ),
		)
	);

	load_theme_textdomain( 'great-british-polo', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'gbp_theme_setup' );

/**
 * Enqueue compiled Tailwind CSS and the theme script.
 */
function gbp_enqueue_assets() {
	$css_rel  = '/assets/css/style.css';
	$css_abs  = get_stylesheet_directory() . $css_rel;
	$js_rel   = '/assets/js/main.js';
	$js_abs   = get_stylesheet_directory() . $js_rel;
	$version  = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'great-british-polo-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Prata&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'great-british-polo-style',
		get_stylesheet_directory_uri() . $css_rel,
		array( 'great-british-polo-fonts' ),
		file_exists( $css_abs ) ? filemtime( $css_abs ) : $version
	);

	wp_enqueue_script(
		'great-british-polo-main',
		get_stylesheet_directory_uri() . $js_rel,
		array(),
		file_exists( $js_abs ) ? filemtime( $js_abs ) : $version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'gbp_enqueue_assets' );

/**
 * Keep ACF field groups in the theme so deploys do not drop them.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return get_stylesheet_directory() . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = get_stylesheet_directory() . '/acf-json';
		return $paths;
	}
);

/**
 * Header & Footer options page. Field group location uses menu slug header-footer.
 */
function gbp_register_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Header & Footer', 'great-british-polo' ),
			'menu_title' => __( 'Header & Footer', 'great-british-polo' ),
			'menu_slug'  => 'header-footer',
			'capability' => 'edit_theme_options',
			'redirect'   => false,
			'position'   => 59,
		)
	);
}
add_action( 'acf/init', 'gbp_register_acf_options_page' );

/**
 * URL for an ACF image field.
 *
 * @param int|array|false $image Image field value.
 * @param string          $size  Image size.
 * @return string
 */
function gbp_image_url( $image, $size = 'full' ) {
	if ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, $size );
		return $url ? $url : '';
	}

	if ( is_array( $image ) ) {
		if ( 'full' !== $size && ! empty( $image['sizes'][ $size ] ) ) {
			return $image['sizes'][ $size ];
		}
		if ( ! empty( $image['url'] ) ) {
			return $image['url'];
		}
		if ( ! empty( $image['ID'] ) ) {
			$url = wp_get_attachment_image_url( (int) $image['ID'], $size );
			return $url ? $url : '';
		}
	}

	return '';
}

/**
 * Alt text for an ACF image field.
 *
 * @param int|array|false $image Image field value.
 * @return string
 */
function gbp_image_alt( $image ) {
	if ( is_array( $image ) && ! empty( $image['alt'] ) ) {
		return $image['alt'];
	}

	return get_bloginfo( 'name' );
}

/**
 * Print an ACF image (attachment ID or image array).
 *
 * @param int|array|false $image Image field value.
 * @param string          $class CSS classes.
 * @param string          $size  Image size.
 */
function gbp_the_image( $image, $class = '', $size = 'full' ) {
	$url = gbp_image_url( $image, $size );
	if ( ! $url ) {
		return;
	}

	printf(
		'<img src="%s" alt="%s" class="%s" />',
		esc_url( $url ),
		esc_attr( gbp_image_alt( $image ) ),
		esc_attr( $class )
	);
}

/**
 * Wordmark. Uses the options image when set, otherwise the white logo from the design.
 *
 * @param int|array|false $image Image field value.
 * @param string          $class CSS classes.
 */
function gbp_the_logo( $image, $class = '' ) {
	if ( gbp_image_url( $image ) ) {
		gbp_the_image( $image, $class );
		return;
	}

	printf(
		'<img src="%s" alt="%s" class="%s" width="325" height="27" />',
		esc_url( get_stylesheet_directory_uri() . '/assets/images/logo-white.png' ),
		esc_attr( get_bloginfo( 'name' ) ),
		esc_attr( $class )
	);
}

/**
 * Print an ACF link field.
 *
 * @param array|false $link  Link field value.
 * @param string      $class CSS classes.
 */
function gbp_the_link( $link, $class = '' ) {
	if ( empty( $link['url'] ) ) {
		return;
	}

	$title  = ! empty( $link['title'] ) ? $link['title'] : $link['url'];
	$target = ! empty( $link['target'] ) ? $link['target'] : '';
	$rel    = '_blank' === $target ? 'noopener noreferrer' : '';
	?>
	<a
		href="<?php echo esc_url( $link['url'] ); ?>"
		class="<?php echo esc_attr( $class ); ?>"
		<?php echo $target ? 'target="' . esc_attr( $target ) . '"' : ''; ?>
		<?php echo $rel ? 'rel="' . esc_attr( $rel ) . '"' : ''; ?>
	><?php echo esc_html( $title ); ?></a>
	<?php
}

/**
 * Shared args for wp_nav_menu().
 *
 * @param string $location Theme location.
 * @param string $class    Menu class.
 * @return array
 */
function gbp_menu_args( $location, $class ) {
	return array(
		'theme_location' => $location,
		'container'      => false,
		'menu_class'     => $class,
		'fallback_cb'    => false,
		'depth'          => 2,
	);
}

/**
 * True when the first page section is full-bleed media the header should sit on.
 *
 * @return bool
 */
function gbp_header_overlays_media() {
	if ( ! function_exists( 'get_field' ) || ! is_singular() ) {
		return false;
	}

	$sections = get_field( 'page_sections' );
	if ( empty( $sections[0]['acf_fc_layout'] ) ) {
		return false;
	}

	return in_array( $sections[0]['acf_fc_layout'], array( 'hero', 'hero_image', 'gallery_banner', 'gallery_cta', 'image_cta', 'image_panel', 'framed_hero', 'featured_story', 'statement_image' ), true );
}

/**
 * Button classes from the Figma button component.
 *
 * @param string $variant night, saddle, forest, or sage.
 * @return string
 */
function gbp_button_class( $variant = 'night' ) {
	$backgrounds = array(
		'night'  => 'bg-night',
		'saddle' => 'bg-saddle',
		'forest' => 'bg-forest',
		'sage'   => 'bg-sage',
	);
	$background  = isset( $backgrounds[ $variant ] ) ? $backgrounds[ $variant ] : $backgrounds['night'];

	return 'gbp-btn inline-flex items-center justify-center border-2 border-champagne px-[38px] py-3 text-center font-sans text-[16px] uppercase leading-[1.2] text-champagne no-underline transition-opacity ' . $background;
}

/**
 * Print an ACF link as a design-system button.
 *
 * @param array|false $link    Link field value.
 * @param string      $variant night, saddle, forest, or sage.
 */
function gbp_the_button( $link, $variant = 'night' ) {
	gbp_the_link( $link, gbp_button_class( $variant ) );
}

/**
 * Social rows from Header & Footer → Header, or the three design icons when none are saved yet.
 *
 * @return array
 */
function gbp_social_links() {
	$rows = function_exists( 'get_field' ) ? get_field( 'header_social', 'option' ) : array();
	if ( ! is_array( $rows ) || ! $rows ) {
		$rows = function_exists( 'get_field' ) ? get_field( 'footer_social', 'option' ) : array();
	}
	if ( is_array( $rows ) && $rows ) {
		return $rows;
	}

	return array(
		array(
			'label' => 'Instagram',
			'url'   => '',
		),
		array(
			'label' => 'LinkedIn',
			'url'   => '',
		),
		array(
			'label' => 'Facebook',
			'url'   => '',
		),
	);
}

/**
 * Header nav rows from Header & Footer → Header.
 *
 * @return array
 */
function gbp_header_nav_links() {
	$rows = function_exists( 'get_field' ) ? get_field( 'header_nav_links', 'option' ) : array();
	if ( is_array( $rows ) && $rows ) {
		return $rows;
	}

	return array();
}

/**
 * Print the header nav from ACF, the primary menu, or design placeholders.
 *
 * @param string $class Menu class.
 */
function gbp_the_header_nav( $class ) {
	$rows = gbp_header_nav_links();
	if ( $rows ) {
		$is_stack = false !== strpos( $class, 'gbp-menu-stack' );
		echo '<ul class="' . esc_attr( $class ) . '">';
		foreach ( $rows as $index => $row ) {
			$link     = isset( $row['link'] ) ? $row['link'] : null;
			$children = isset( $row['children'] ) && is_array( $row['children'] ) ? $row['children'] : array();
			$child_links = array();

			foreach ( $children as $child ) {
				$child_link = isset( $child['link'] ) ? $child['link'] : null;
				if ( ! empty( $child_link['url'] ) ) {
					$child_links[] = $child_link;
				}
			}

			$has_children = (bool) $child_links;
			if ( empty( $link['url'] ) && ! $has_children ) {
				continue;
			}

			$item_class = $has_children ? 'gbp-has-children' : '';
			echo '<li' . ( $item_class ? ' class="' . esc_attr( $item_class ) . '"' : '' ) . '>';

			$chevron = '<span class="gbp-nav-chevron" aria-hidden="true"><svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';

			if ( $has_children ) {
				echo '<div class="gbp-nav-parent">';
				if ( ! empty( $link['url'] ) ) {
					gbp_the_link( $link, 'text-inherit no-underline' );
				} elseif ( ! empty( $link['title'] ) ) {
					echo '<span class="text-inherit">' . esc_html( $link['title'] ) . '</span>';
				}
				if ( $is_stack ) {
					echo '<button type="button" class="gbp-nav-toggle" data-nav-dropdown-toggle aria-expanded="false" aria-controls="gbp-submenu-' . esc_attr( (string) $index ) . '">';
					echo '<span class="sr-only">' . esc_html__( 'Toggle submenu', 'great-british-polo' ) . '</span>';
					echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo '</button>';
				} else {
					echo $chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				echo '</div>';
			} elseif ( ! empty( $link['url'] ) ) {
				gbp_the_link( $link, 'text-inherit no-underline' );
			} elseif ( ! empty( $link['title'] ) ) {
				echo '<span class="text-inherit">' . esc_html( $link['title'] ) . '</span>';
			}

			if ( $has_children ) {
				$submenu_id = 'gbp-submenu-' . $index;
				echo '<ul class="gbp-submenu"' . ( $is_stack ? ' id="' . esc_attr( $submenu_id ) . '" hidden' : '' ) . '>';
				foreach ( $child_links as $child_link ) {
					echo '<li>';
					gbp_the_link( $child_link, 'text-inherit no-underline' );
					echo '</li>';
				}
				echo '</ul>';
			}

			echo '</li>';
		}
		echo '</ul>';
		return;
	}

	gbp_the_menu( 'primary', $class );
}

/**
 * Theme SVG for a known social network.
 *
 * @param string $label   Network name.
 * @param string $variant light (white) or dark (night).
 * @return string
 */
function gbp_social_icon_uri( $label, $variant = 'light' ) {
	$map = array(
		'instagram' => 'social/instagram.svg',
		'linkedin'  => 'social/linkedin.svg',
		'facebook'  => 'social/facebook.svg',
	);
	$dark_map = array(
		'instagram' => 'social/instagram-night.svg',
		'linkedin'  => 'social/linkedin-night.svg',
		'facebook'  => 'social/facebook-night.svg',
	);
	$key = strtolower( trim( (string) $label ) );

	if ( 'dark' === $variant && isset( $dark_map[ $key ] ) ) {
		return get_stylesheet_directory_uri() . '/assets/images/' . $dark_map[ $key ];
	}

	if ( ! isset( $map[ $key ] ) ) {
		return '';
	}

	return get_stylesheet_directory_uri() . '/assets/images/' . $map[ $key ];
}

/**
 * Print the social icon row.
 *
 * @param array $args {
 *     Optional. Arguments.
 *     @type string     $class   List class. Default white-header/footer style.
 *     @type int        $size    Icon width/height in px. Default 20.
 *     @type string     $variant light or dark. Default light.
 *     @type array|null $links   Optional social rows (label, url, icon). Defaults to site social links.
 * }
 */
function gbp_the_social_icons( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => 'm-0 flex list-none items-center gap-3 p-0',
			'size'    => 20,
			'variant' => 'light',
			'links'   => null,
		)
	);

	$size    = max( 1, (int) $args['size'] );
	$variant = ( 'dark' === $args['variant'] ) ? 'dark' : 'light';
	$links   = ( is_array( $args['links'] ) && $args['links'] ) ? $args['links'] : gbp_social_links();

	echo '<ul class="' . esc_attr( $args['class'] ) . '">';
	foreach ( $links as $item ) {
		$label = isset( $item['label'] ) ? $item['label'] : '';
		$url   = isset( $item['url'] ) ? $item['url'] : '';
		$icon  = '';

		// Uploaded custom icons stay as-is; theme SVGs follow the colour variant.
		if ( empty( $item['icon'] ) ) {
			$icon = gbp_social_icon_uri( $label, $variant );
		} else {
			$icon = gbp_image_url( $item['icon'] );
		}

		if ( ! $icon ) {
			continue;
		}

		$img = sprintf(
			'<img src="%s" alt="" width="%d" height="%d" class="block" />',
			esc_url( $icon ),
			$size,
			$size
		);

		echo '<li>';
		if ( $url ) {
			printf(
				'<a href="%s" class="block" target="_blank" rel="noopener noreferrer">%s<span class="sr-only">%s</span></a>',
				esc_url( $url ),
				$img,
				esc_html( $label )
			);
		} else {
			echo $img;
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Print a list of ACF link rows. Returns true when at least one link printed.
 *
 * @param array|false $rows  Repeater rows with a link sub field.
 * @param string      $class List class.
 * @return bool
 */
function gbp_the_link_rows( $rows, $class ) {
	if ( ! is_array( $rows ) || ! $rows ) {
		return false;
	}

	$printed = false;
	ob_start();
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $rows as $row ) {
		$link = isset( $row['link'] ) ? $row['link'] : null;
		if ( empty( $link['url'] ) ) {
			continue;
		}
		$printed = true;
		echo '<li>';
		gbp_the_link( $link, 'text-inherit no-underline' );
		echo '</li>';
	}
	echo '</ul>';
	$html = ob_get_clean();

	if ( ! $printed ) {
		return false;
	}

	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return true;
}

/**
 * Print a theme menu when one is assigned. No placeholder labels.
 *
 * @param string $location Theme location.
 * @param string $class    Menu class.
 */
function gbp_the_menu( $location, $class ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu( gbp_menu_args( $location, $class ) );
}
