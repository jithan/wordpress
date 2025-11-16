<?php
/**
 * JithanPortfolio functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package JithanPortfolio
 */

if ( ! function_exists( 'jithanportfolio_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function jithanportfolio_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on JithanPortfolio, use a find and replace
		 * to change 'jithanportfolio' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'jithanportfolio', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary', 'jithanportfolio' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'jithanportfolio_setup' );

/**
 * Register Custom Post Type Portfolio.
 */
function jithanportfolio_cpt() {

	$labels = array(
		'name'                  => _x( 'Portfolios', 'Post Type General Name', 'jithanportfolio' ),
		'singular_name'         => _x( 'Portfolio', 'Post Type Singular Name', 'jithanportfolio' ),
		'menu_name'             => __( 'Portfolio', 'jithanportfolio' ),
		'name_admin_bar'        => __( 'Portfolio', 'jithanportfolio' ),
		'archives'              => __( 'Portfolio Archives', 'jithanportfolio' ),
		'attributes'            => __( 'Portfolio Attributes', 'jithanportfolio' ),
		'parent_item_colon'     => __( 'Parent Item:', 'jithanportfolio' ),
		'all_items'             => __( 'All Items', 'jithanportfolio' ),
		'add_new_item'          => __( 'Add New Item', 'jithanportfolio' ),
		'add_new'               => __( 'Add New', 'jithanportfolio' ),
		'new_item'              => __( 'New Item', 'jithanportfolio' ),
		'edit_item'             => __( 'Edit Item', 'jithanportfolio' ),
		'update_item'           => __( 'Update Item', 'jithanportfolio' ),
		'view_item'             => __( 'View Item', 'jithanportfolio' ),
		'view_items'            => __( 'View Items', 'jithanportfolio' ),
		'search_items'          => __( 'Search Item', 'jithanportfolio' ),
		'not_found'             => __( 'Not found', 'jithanportfolio' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'jithanportfolio' ),
		'featured_image'        => __( 'Featured Image', 'jithanportfolio' ),
		'set_featured_image'    => __( 'Set featured image', 'jithanportfolio' ),
		'remove_featured_image' => __( 'Remove featured image', 'jithanportfolio' ),
		'use_featured_image'    => __( 'Use as featured image', 'jithanportfolio' ),
		'insert_into_item'      => __( 'Insert into item', 'jithanportfolio' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'jithanportfolio' ),
		'items_list'            => __( 'Items list', 'jithanportfolio' ),
		'items_list_navigation' => __( 'Items list navigation', 'jithanportfolio' ),
		'filter_items_list'     => __( 'Filter items list', 'jithanportfolio' ),
	);
	$args = array(
		'label'                 => __( 'Portfolio', 'jithanportfolio' ),
		'description'           => __( 'Portfolio Custom Post Type', 'jithanportfolio' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-portfolio',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
	);
	register_post_type( 'portfolio', $args );

}
add_action( 'init', 'jithanportfolio_cpt', 0 );

/**
 * Register Custom Taxonomy Skills.
 */
function jithanportfolio_taxonomy() {

	$labels = array(
		'name'                       => _x( 'Skills', 'Taxonomy General Name', 'jithanportfolio' ),
		'singular_name'              => _x( 'Skill', 'Taxonomy Singular Name', 'jithanportfolio' ),
		'menu_name'                  => __( 'Skills', 'jithanportfolio' ),
		'all_items'                  => __( 'All Skills', 'jithanportfolio' ),
		'parent_item'                => __( 'Parent Skill', 'jithanportfolio' ),
		'parent_item_colon'          => __( 'Parent Skill:', 'jithanportfolio' ),
		'new_item_name'              => __( 'New Skill Name', 'jithanportfolio' ),
		'add_new_item'               => __( 'Add New Skill', 'jithanportfolio' ),
		'edit_item'                  => __( 'Edit Skill', 'jithanportfolio' ),
		'update_item'                => __( 'Update Skill', 'jithanportfolio' ),
		'view_item'                  => __( 'View Skill', 'jithanportfolio' ),
		'separate_items_with_commas' => __( 'Separate skills with commas', 'jithanportfolio' ),
		'add_or_remove_items'        => __( 'Add or remove skills', 'jithanportfolio' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'jithanportfolio' ),
		'popular_items'              => __( 'Popular Skills', 'jithanportfolio' ),
		'search_items'               => __( 'Search Skills', 'jithanportfolio' ),
		'not_found'                  => __( 'Not Found', 'jithanportfolio' ),
		'no_terms'                   => __( 'No skills', 'jithanportfolio' ),
		'items_list'                 => __( 'Skills list', 'jithanportfolio' ),
		'items_list_navigation'      => __( 'Skills list navigation', 'jithanportfolio' ),
	);
	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => true,
	);
	register_taxonomy( 'skills', array( 'portfolio' ), $args );

}
add_action( 'init', 'jithanportfolio_taxonomy', 0 );

if ( ! function_exists( 'jithanportfolio_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function jithanportfolio_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'jithanportfolio' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'jithanportfolio_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function jithanportfolio_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'jithanportfolio' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'jithanportfolio_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function jithanportfolio_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'jithanportfolio' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'jithanportfolio' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'jithanportfolio' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'jithanportfolio' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'jithanportfolio' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'jithanportfolio' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				get_the_title()
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'jithanportfolio_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function jithanportfolio_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail(
					'post-thumbnail',
					array(
						'alt' => the_title_attribute(
							array(
								'echo' => false,
							)
						),
					)
				);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;
