<?php
/**
 * Registers every section in block-defs.php as a dynamic block ("gm/<name>").
 * One generic editor script (assets/js/blocks-editor.js) builds the side-panel
 * fields from the same definitions, so adding a field is a one-line change here.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

require GM_DIR . '/inc/block-defs.php';

/**
 * Block attribute schema from field definitions.
 *
 * @param array $fields Fields.
 * @return array
 */
function gm_attrs_from_fields( $fields ) {
	$map   = array(
		'text'        => 'string',
		'textarea'    => 'string',
		'html'        => 'string',
		'url'         => 'string',
		'video'       => 'string',
		'select'      => 'string',
		'toggle'      => 'boolean',
		'number'      => 'number',
		'product'     => 'number',
		'product_cat' => 'number',
		'post_cat'    => 'number',
		'products'    => 'array',
		'image'       => 'object',
		'repeater'    => 'array',
	);
	$attrs = array();
	foreach ( $fields as $key => $field ) {
		$attrs[ $key ] = array(
			'type'    => $map[ $field['type'] ] ?? 'string',
			'default' => $field['default'] ?? null,
		);
	}
	return $attrs;
}

/**
 * Turn field definitions into the shape the editor script needs.
 *
 * @param array $fields Fields.
 * @return array
 */
function gm_fields_for_js( $fields ) {
	$out = array();
	foreach ( $fields as $key => $field ) {
		$f = array(
			'key'     => $key,
			'type'    => $field['type'],
			'label'   => $field['label'] ?? $key,
			'default' => $field['default'] ?? null,
		);
		if ( isset( $field['options'] ) ) {
			$f['options'] = array();
			foreach ( $field['options'] as $value => $label ) {
				$f['options'][] = array( 'value' => (string) $value, 'label' => $label );
			}
		}
		if ( 'repeater' === $field['type'] ) {
			$f['item']   = $field['item'] ?? 'Item';
			$f['fields'] = gm_fields_for_js( $field['fields'] );
		}
		$out[] = $f;
	}
	return $out;
}

add_action(
	'init',
	function () {
		wp_register_script(
			'gm-blocks-editor',
			GM_URI . '/assets/js/blocks-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-api-fetch', 'wp-i18n', 'wp-data' ),
			gm_asset_version( 'assets/js/blocks-editor.js' ),
			true
		);

		$js_defs = array();
		foreach ( gm_block_definitions() as $slug => $def ) {
			register_block_type(
				'gm/' . $slug,
				array(
					'api_version'     => 3,
					'title'           => $def['title'],
					'category'        => 'golden-months',
					'attributes'      => gm_attrs_from_fields( $def['fields'] ),
					'editor_script'   => 'gm-blocks-editor',
					'supports'        => array( 'html' => false, 'align' => false, 'customClassName' => false ),
					'render_callback' => function ( $attributes ) use ( $slug ) {
						return gm_render_section( $slug, $attributes );
					},
				)
			);
			$js_defs[] = array(
				'name'        => 'gm/' . $slug,
				'title'       => $def['title'],
				'icon'        => $def['icon'] ?? 'layout',
				'description' => $def['description'] ?? '',
				'fields'      => gm_fields_for_js( $def['fields'] ),
			);
		}

		wp_add_inline_script(
			'gm-blocks-editor',
			'window.gmBlocks = ' . wp_json_encode(
				array(
					'blocks'   => $js_defs,
					'themeUrl' => GM_URI . '/assets/img/',
					'hasShop'  => class_exists( 'WooCommerce' ),
				)
			) . ';',
			'before'
		);
	}
);

add_filter(
	'block_categories_all',
	function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'golden-months',
				'title' => __( 'The Golden Months sections', 'goldenmonths' ),
				'icon'  => null,
			)
		);
		return $categories;
	}
);

/**
 * Render a section template with its attributes.
 *
 * @param string $slug Section name.
 * @param array  $a    Attributes (defaults already applied by WordPress).
 * @return string
 */
function gm_render_section( $slug, $a ) {
	$file = GM_DIR . '/template-parts/blocks/' . $slug . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	// Fill in missing keys inside repeater rows so templates never hit undefined indexes.
	$defs = gm_block_definitions()[ $slug ]['fields'] ?? array();
	$a    = gm_fill_defaults( $defs, $a );
	ob_start();
	include $file;
	return ob_get_clean();
}

/**
 * Merge field defaults into attribute values, including repeater rows.
 *
 * @param array $fields Field definitions.
 * @param array $values Values.
 * @return array
 */
function gm_fill_defaults( $fields, $values ) {
	foreach ( $fields as $key => $field ) {
		if ( ! array_key_exists( $key, $values ) || null === $values[ $key ] ) {
			$values[ $key ] = $field['default'] ?? '';
		}
		if ( 'repeater' === $field['type'] && is_array( $values[ $key ] ) ) {
			$blank = array();
			foreach ( $field['fields'] as $sub_key => $sub ) {
				$blank[ $sub_key ] = 'repeater' === $sub['type'] ? array() : ( $sub['default'] ?? '' );
			}
			foreach ( $values[ $key ] as $i => $row ) {
				$row                    = is_array( $row ) ? $row + $blank : $blank;
				$values[ $key ][ $i ]   = gm_fill_defaults( $field['fields'], $row );
			}
		}
	}
	return $values;
}

/**
 * Section heading group (small label + heading + optional intro), as used across the design.
 *
 * @param array  $a      Attributes with eyebrow/heading/text.
 * @param string $tag    Heading tag.
 * @param string $class  Wrapper class.
 * @param bool   $dark   On a dark background.
 * @return string
 */
function gm_section_head( $a, $tag = 'h2', $class = 'head', $dark = false ) {
	$out = '<div class="' . esc_attr( $class ) . '">';
	if ( ! empty( $a['eyebrow'] ) ) {
		$out .= '<p class="eyebrow">' . esc_html( $a['eyebrow'] ) . '</p>';
	}
	if ( ! empty( $a['heading'] ) ) {
		$out .= '<' . $tag . ' class="h2">' . esc_html( $a['heading'] ) . '</' . $tag . '>';
	}
	if ( ! empty( $a['text'] ) ) {
		$out .= '<p class="intro">' . esc_html( $a['text'] ) . '</p>';
	}
	return $out . '</div>';
}

/**
 * Head row with heading on the left and a link on the right.
 *
 * @param array $a Attributes with eyebrow/heading/link_label/link_url.
 * @return string
 */
function gm_section_head_row( $a ) {
	$out  = '<div class="head-row">';
	$out .= gm_section_head( array( 'eyebrow' => $a['eyebrow'] ?? '', 'heading' => $a['heading'] ?? '' ) );
	if ( ! empty( $a['link_label'] ) && ! empty( $a['link_url'] ) ) {
		$out .= '<a class="head-link" href="' . esc_url( gm_url( $a['link_url'] ) ) . '">' . esc_html( $a['link_label'] ) . '</a>';
	}
	return $out . '</div>';
}

/**
 * Render a list of questions as accordions.
 *
 * @param array $faqs Rows with q, a, open.
 * @return string
 */
function gm_faq_list( $faqs ) {
	if ( function_exists( 'gm_seo_collect' ) ) {
		gm_seo_collect( 'faq', array_values( array_filter( (array) $faqs, fn( $f ) => ! empty( $f['q'] ) ) ) );
	}
	$out = '<div class="acc-list">';
	foreach ( (array) $faqs as $f ) {
		if ( empty( $f['q'] ) ) {
			continue;
		}
		$out .= '<details class="acc"' . ( ! empty( $f['open'] ) ? ' open' : '' ) . '><summary>' . esc_html( $f['q'] ) . '</summary><div class="acc-body">' . wp_kses_post( wpautop( gm_relative_links( $f['a'] ) ) ) . '</div></details>';
	}
	return $out . '</div>';
}

/**
 * Make href="/path" links in editor HTML point at this site, wherever it is installed.
 *
 * @param string $html HTML.
 * @return string
 */
function gm_relative_links( $html ) {
	$base = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	return preg_replace_callback(
		'#href="(/[^/"][^"]*|/)"#',
		function ( $m ) use ( $base ) {
			if ( $base && ( $m[1] === $base || 0 === strpos( $m[1], $base . '/' ) ) ) {
				return $m[0];
			}
			return 'href="' . esc_url( home_url( $m[1] ) ) . '"';
		},
		(string) $html
	);
}

// Site-relative links typed into pages and guides (/shop/) follow the site, even in a subfolder.
add_filter(
	'the_content',
	function ( $html ) {
		return wp_parse_url( home_url( '/' ), PHP_URL_PATH ) !== '/' ? gm_relative_links( $html ) : $html;
	},
	20
);

/**
 * Buttons pair.
 *
 * @param array $a Attributes with btn1_/btn2_ label and url.
 * @return string
 */
function gm_buttons( $a ) {
	$out = '';
	foreach ( array( 'btn1' => 'btn', 'btn2' => 'btn2' ) as $key => $class ) {
		if ( ! empty( $a[ $key . '_label' ] ) && ! empty( $a[ $key . '_url' ] ) ) {
			$out .= '<a class="' . $class . '" href="' . esc_url( gm_url( $a[ $key . '_url' ] ) ) . '">' . esc_html( $a[ $key . '_label' ] ) . '</a>';
		}
	}
	return $out ? '<div class="btn-row">' . $out . '</div>' : '';
}

/**
 * WhatsApp checklist sign-up form.
 *
 * @param array $args button, date (bool), dark (bool), source.
 * @return string
 */
function gm_whatsapp_form( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'button' => __( 'Send me the list', 'goldenmonths' ),
			'label'  => __( 'WhatsApp number', 'goldenmonths' ),
			'date'   => false,
			'name'   => false,
			'source' => 'checklist',
			'class'  => '',
		)
	);
	$id   = wp_unique_id( 'gm-wa-' );
	ob_start();
	?>
	<form class="wa-form <?php echo esc_attr( $args['class'] ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-gm-form>
		<input type="hidden" name="action" value="gm_lead">
		<input type="hidden" name="source" value="<?php echo esc_attr( $args['source'] ); ?>">
		<?php wp_nonce_field( 'gm_lead', 'gm_nonce' ); ?>
		<p class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<?php if ( $args['name'] ) : ?>
			<label class="field"><?php esc_html_e( 'Your name', 'goldenmonths' ); ?>
				<input class="input" type="text" name="name" autocomplete="given-name" required maxlength="80">
			</label>
		<?php endif; ?>
		<label class="field" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $args['label'] ); ?>
			<input class="input" id="<?php echo esc_attr( $id ); ?>" type="tel" name="phone" placeholder="+91" autocomplete="tel" inputmode="tel" required minlength="10">
		</label>
		<?php if ( $args['date'] ) : $req = 'required' === $args['date']; ?>
			<label class="field"><?php echo $req ? esc_html__( 'Delivery date (or due date)', 'goldenmonths' ) : esc_html__( 'Due date (optional)', 'goldenmonths' ); ?>
				<input class="input" type="date" name="due_date"<?php echo $req ? ' required' : ''; ?>>
			</label>
		<?php endif; ?>
		<button type="submit" class="btn"><?php echo esc_html( $args['button'] ); ?></button>
		<p class="form-msg" role="status" aria-live="polite"></p>
	</form>
	<?php
	return ob_get_clean();
}
