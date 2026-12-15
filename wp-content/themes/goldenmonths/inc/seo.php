<?php
/**
 * Built-in SEO: page titles, meta descriptions, canonical links, social
 * sharing tags and structured data (schema.org), all editable in the admin.
 *
 * It switches itself off when an SEO plugin (Rank Math, Yoast, SEOPress,
 * All in One SEO) is active, so the two never print the same tags twice.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when another SEO plugin is in charge.
 */
function gm_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/* -------------------------------------------------------------------------
 * Admin fields: "Search and sharing" box on pages, guides and products
 * ---------------------------------------------------------------------- */

add_action(
	'add_meta_boxes',
	function () {
		if ( gm_seo_plugin_active() ) {
			return;
		}
		foreach ( array( 'page', 'post', 'product' ) as $type ) {
			add_meta_box( 'gm-seo', __( 'Search and sharing', 'goldenmonths' ), 'gm_seo_box', $type, 'normal', 'low' );
		}
	}
);

/**
 * The meta box.
 *
 * @param WP_Post $post Post.
 */
function gm_seo_box( $post ) {
	wp_nonce_field( 'gm_seo', 'gm_seo_nonce' );
	$title = get_post_meta( $post->ID, '_gm_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_gm_seo_desc', true );
	echo '<p><label for="gm_seo_title"><b>' . esc_html__( 'Title in Google', 'goldenmonths' ) . '</b></label><br><input type="text" id="gm_seo_title" name="gm_seo_title" class="widefat" maxlength="70" value="' . esc_attr( $title ) . '" placeholder="' . esc_attr( gm_seo_title_for( $post, false ) ) . '"><br><span class="description">' . esc_html__( 'Up to about 60 characters. Leave empty to use the page name.', 'goldenmonths' ) . '</span></p>';
	echo '<p><label for="gm_seo_desc"><b>' . esc_html__( 'Description in Google', 'goldenmonths' ) . '</b></label><br><textarea id="gm_seo_desc" name="gm_seo_desc" class="widefat" rows="3" maxlength="200" placeholder="' . esc_attr( gm_seo_desc_for( $post, false ) ) . '">' . esc_textarea( $desc ) . '</textarea><br><span class="description">' . esc_html__( 'About 150 characters: what the page offers, in plain words. Leave empty to use the summary.', 'goldenmonths' ) . '</span></p>';
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['gm_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gm_seo_nonce'] ), 'gm_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_gm_seo_title', sanitize_text_field( wp_unslash( $_POST['gm_seo_title'] ?? '' ) ) );
		update_post_meta( $post_id, '_gm_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['gm_seo_desc'] ?? '' ) ) );
	}
);

/* -------------------------------------------------------------------------
 * Title and description for the current page
 * ---------------------------------------------------------------------- */

/**
 * Shorten text to about $len characters at a word break.
 *
 * @param string $text Text.
 * @param int    $len  Length.
 */
function gm_seo_trim( $text, $len = 158 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( html_entity_decode( (string) $text, ENT_QUOTES ) ) ) ) );
	if ( mb_strlen( $text ) <= $len ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $len );
	$cut = mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) );
	return rtrim( $cut, ' ,;:–-' ) . '…';
}

/**
 * Title for a post (without the site name).
 *
 * @param WP_Post $post      Post.
 * @param bool    $use_field Use the saved field.
 */
function gm_seo_title_for( $post, $use_field = true ) {
	$field = $use_field ? get_post_meta( $post->ID, '_gm_seo_title', true ) : '';
	return $field ? $field : wp_strip_all_tags( get_the_title( $post ) );
}

/**
 * Description for a post: field, then summary, then the text itself.
 *
 * @param WP_Post $post      Post.
 * @param bool    $use_field Use the saved field.
 */
function gm_seo_desc_for( $post, $use_field = true ) {
	$field = $use_field ? get_post_meta( $post->ID, '_gm_seo_desc', true ) : '';
	if ( $field ) {
		return gm_seo_trim( $field, 200 );
	}
	if ( 'product' === $post->post_type && $post->post_excerpt ) {
		return gm_seo_trim( $post->post_excerpt );
	}
	if ( has_excerpt( $post ) ) {
		return gm_seo_trim( get_the_excerpt( $post ) );
	}
	// Pages built from sections: use the first heading and intro the visitor sees.
	$text = '';
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		foreach ( array( 'intro', 'text', 'body', 'lede' ) as $k ) {
			if ( ! empty( $block['attrs'][ $k ] ) && is_string( $block['attrs'][ $k ] ) ) {
				$text = $block['attrs'][ $k ];
				break 2;
			}
		}
	}
	if ( ! $text ) {
		$text = $post->post_content;
	}
	$text = gm_seo_trim( $text );
	return $text ? $text : gm_seo_trim( gm_opt( 'seo_default_desc' ) );
}

/**
 * Title (without site name) and description of the page being viewed.
 *
 * @return array{title:string,desc:string}
 */
function gm_seo_current() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$title = '';
	$desc  = '';
	if ( is_front_page() ) {
		$title = gm_opt( 'seo_home_title' );
		$desc  = gm_opt( 'seo_home_desc' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$page  = get_post( wc_get_page_id( 'shop' ) );
		$title = $page ? gm_seo_title_for( $page ) : '';
		$desc  = $page ? gm_seo_desc_for( $page ) : '';
	} elseif ( is_home() ) {
		$page  = get_post( (int) get_option( 'page_for_posts' ) );
		$title = $page ? gm_seo_title_for( $page ) : '';
		$desc  = $page ? gm_seo_desc_for( $page ) : '';
	} elseif ( is_singular() ) {
		$post  = get_queried_object();
		$title = gm_seo_title_for( $post );
		$desc  = gm_seo_desc_for( $post );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term  = get_queried_object();
		$title = $term->name;
		$desc  = $term->description ? gm_seo_trim( $term->description ) : sprintf( /* translators: %s: topic */ __( '%s: postpartum recovery care from The Golden Months, delivered across India.', 'goldenmonths' ), $term->name );
	} elseif ( is_search() ) {
		$title = sprintf( /* translators: %s: search */ __( 'Search: %s', 'goldenmonths' ), get_search_query() );
	}
	if ( ! $desc ) {
		$desc = gm_seo_trim( gm_opt( 'seo_default_desc' ) );
	}
	$cache = array(
		'title' => $title,
		'desc'  => $desc,
	);
	return $cache;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( gm_seo_plugin_active() ) {
			return $title;
		}
		$seo = gm_seo_current();
		if ( is_front_page() && $seo['title'] ) {
			return $seo['title'];
		}
		if ( $seo['title'] ) {
			$name = get_bloginfo( 'name' );
			// Keep titles short: add the brand only when it fits.
			return mb_strlen( $seo['title'] . ' | ' . $name ) <= 65 ? $seo['title'] . ' | ' . $name : $seo['title'];
		}
		return $title;
	},
	20
);

/* -------------------------------------------------------------------------
 * Head tags
 * ---------------------------------------------------------------------- */

/**
 * Canonical URL of the current view.
 */
function gm_seo_canonical() {
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_singular() ) {
		$url = wp_get_canonical_url();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = get_permalink( wc_get_page_id( 'shop' ) );
	} elseif ( is_home() ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} else {
		return '';
	}
	if ( is_wp_error( $url ) || ! $url ) {
		return '';
	}
	$paged = (int) get_query_var( 'paged' );
	if ( $paged > 1 && ! is_singular() ) {
		$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
	}
	return $url;
}

/**
 * Sharing image for the current view.
 */
function gm_seo_image() {
	$id = 0;
	if ( is_singular() && has_post_thumbnail() ) {
		$id = get_post_thumbnail_id();
	} elseif ( is_tax( 'product_cat' ) ) {
		$id = (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
	}
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'gm-wide' );
		if ( $src ) {
			return array( $src[0], $src[1], $src[2] );
		}
	}
	$file = GM_DIR . '/assets/img/kit-open.jpg';
	return file_exists( $file ) ? array( GM_URI . '/assets/img/kit-open.jpg', 1448, 1086 ) : array();
}

add_action(
	'wp_head',
	function () {
		if ( gm_seo_plugin_active() ) {
			return;
		}
		$seo   = gm_seo_current();
		$title = wp_get_document_title();
		$url   = gm_seo_canonical();
		$img   = gm_seo_image();
		$out   = array();
		if ( $seo['desc'] ) {
			$out[] = '<meta name="description" content="' . esc_attr( $seo['desc'] ) . '">';
		}
		// WordPress prints the canonical link on single pages itself.
		if ( $url && ! is_singular() ) {
			$out[] = '<link rel="canonical" href="' . esc_url( $url ) . '">';
		}
		$out[] = '<meta property="og:locale" content="en_IN">';
		$out[] = '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
		$out[] = '<meta property="og:type" content="' . ( is_singular( 'product' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' ) ) . '">';
		$out[] = '<meta property="og:title" content="' . esc_attr( $title ) . '">';
		if ( $seo['desc'] ) {
			$out[] = '<meta property="og:description" content="' . esc_attr( $seo['desc'] ) . '">';
		}
		if ( $url ) {
			$out[] = '<meta property="og:url" content="' . esc_url( $url ) . '">';
		}
		if ( $img ) {
			$out[] = '<meta property="og:image" content="' . esc_url( $img[0] ) . '">';
			$out[] = '<meta property="og:image:width" content="' . (int) $img[1] . '">';
			$out[] = '<meta property="og:image:height" content="' . (int) $img[2] . '">';
		}
		if ( is_singular( 'product' ) && function_exists( 'wc_get_product' ) ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product ) {
				$out[] = '<meta property="product:price:amount" content="' . esc_attr( wc_format_decimal( $product->get_price(), 2 ) ) . '">';
				$out[] = '<meta property="product:price:currency" content="' . esc_attr( get_woocommerce_currency() ) . '">';
			}
		}
		if ( is_singular( 'post' ) ) {
			$out[] = '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">';
			$out[] = '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">';
		}
		$out[] = '<meta name="twitter:card" content="summary_large_image">';
		echo "\n" . implode( "\n", $out ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	2
);

/* -------------------------------------------------------------------------
 * Structured data (JSON-LD)
 * ---------------------------------------------------------------------- */

/**
 * Collected by gm_breadcrumbs() and gm_faq_list() as the page renders.
 *
 * @param string $key   breadcrumbs|faq.
 * @param mixed  $value Value to add (omit to read).
 */
function gm_seo_collect( $key, $value = null ) {
	static $data = array(
		'breadcrumbs' => array(),
		'faq'         => array(),
	);
	if ( null !== $value ) {
		if ( 'breadcrumbs' === $key ) {
			$data['breadcrumbs'] = $value;
		} else {
			$data['faq'] = array_merge( $data['faq'], $value );
		}
	}
	return $data[ $key ];
}

/**
 * Organization node, shared by every page.
 */
function gm_seo_org() {
	$same = array_values( array_filter( array( gm_opt( 'instagram' ), gm_opt( 'facebook' ), gm_opt( 'youtube' ) ) ) );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
		'logo'  => array(
			'@type' => 'ImageObject',
			'url'   => get_site_icon_url( 512 ) ? get_site_icon_url( 512 ) : GM_URI . '/assets/img/kit-open.jpg',
		),
	);
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	$phone = gm_opt( 'whatsapp' ) ? gm_opt( 'whatsapp' ) : gm_opt( 'phone' );
	if ( $phone ) {
		$org['contactPoint'] = array(
			'@type'             => 'ContactPoint',
			'telephone'         => preg_replace( '/[^\d+]/', '', $phone ),
			'contactType'       => 'customer service',
			'areaServed'        => 'IN',
			'availableLanguage' => array( 'English', 'Hindi' ),
		);
	}
	return $org;
}

add_action(
	'wp_footer',
	function () {
		if ( gm_seo_plugin_active() ) {
			return;
		}
		$graph   = array( gm_seo_org() );
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => get_bloginfo( 'name' ),
			'inLanguage'      => 'en-IN',
			'publisher'       => array( '@id' => home_url( '/#organization' ) ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);

		$crumbs = gm_seo_collect( 'breadcrumbs' );
		if ( count( $crumbs ) > 1 ) {
			$items = array();
			foreach ( array_values( $crumbs ) as $i => $c ) {
				$item = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => wp_strip_all_tags( $c[0] ),
				);
				$link = ! empty( $c[1] ) ? $c[1] : gm_seo_canonical();
				if ( $link ) {
					$item['item'] = $link;
				}
				$items[] = $item;
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);
		}

		if ( is_singular( 'post' ) ) {
			$post    = get_queried_object();
			$img     = gm_seo_image();
			$graph[] = array(
				'@type'            => 'Article',
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => gm_seo_desc_for( $post ),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'mainEntityOfPage' => get_permalink( $post ),
				'image'            => $img ? $img[0] : '',
				'author'           => array( '@id' => home_url( '/#organization' ) ),
				'publisher'        => array( '@id' => home_url( '/#organization' ) ),
				'inLanguage'       => 'en-IN',
			);
		}

		$faq = gm_seo_collect( 'faq' );
		if ( $faq ) {
			$q = array();
			foreach ( $faq as $f ) {
				$q[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $f['q'] ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( $f['a'] ),
					),
				);
			}
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $q,
			);
		}

		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . '</script>' . "\n";
	},
	20
);

// Product structured data (printed by WooCommerce): add the brand and the seller.
add_filter(
	'woocommerce_structured_data_product',
	function ( $markup ) {
		$markup['brand'] = array(
			'@type' => 'Brand',
			'name'  => get_bloginfo( 'name' ),
		);
		if ( isset( $markup['offers'][0] ) ) {
			$markup['offers'][0]['seller']        = array( '@id' => home_url( '/#organization' ) );
			$markup['offers'][0]['itemCondition'] = 'https://schema.org/NewCondition';
		}
		return $markup;
	}
);

/* -------------------------------------------------------------------------
 * Sitemap (WordPress's own, at /wp-sitemap.xml) and indexing rules
 * ---------------------------------------------------------------------- */

/**
 * Pages that should never be in Google: bag, checkout, account, wishlist.
 */
function gm_seo_private_page_ids() {
	$ids = array();
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $p ) {
			$ids[] = wc_get_page_id( $p );
		}
	}
	foreach ( array( 'wishlist', 'sample-page', 'refund_returns' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[] = $page->ID;
		}
	}
	return array_filter( array_map( 'intval', $ids ) );
}

add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), gm_seo_private_page_ids() );
		}
		return $args;
	},
	10,
	2
);

add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		unset( $taxonomies['post_tag'], $taxonomies['post_format'], $taxonomies['product_tag'], $taxonomies['product_shipping_class'] );
		return $taxonomies;
	}
);

// Keep the wishlist and search results out of Google (WooCommerce already does this for bag, checkout and account).
add_filter(
	'wp_robots',
	function ( $robots ) {
		$wish = get_page_by_path( 'wishlist' );
		if ( is_search() || ( $wish && is_page( $wish->ID ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

// Author archives aren't used: send them to the home page.
add_action(
	'template_redirect',
	function () {
		if ( is_author() || is_attachment() ) {
			wp_safe_redirect( is_attachment() && wp_get_attachment_url( get_queried_object_id() ) ? wp_get_attachment_url( get_queried_object_id() ) : home_url( '/' ), 301 );
			exit;
		}
	}
);
