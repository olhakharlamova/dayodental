<?php

remove_filter('get_the_excerpt', 'wp_trim_excerpt');
add_filter('get_the_excerpt', 'improved_trim_excerpt');

function improved_trim_excerpt($text) {
        global $post;
        if ( '' == $text ) {
                $text = get_the_content('');
                $text = apply_filters('the_content', $text);
                $text = str_replace('\]\]\>', ']]&gt;', $text);
                $text = preg_replace('@<script[^>]*?>.*?</script>@si', '', $text);
                $text = strip_tags($text, '<p>');
                $excerpt_length = 90;
                $words = explode(' ', $text, $excerpt_length + 1);
                if (count($words)> $excerpt_length) {
                        array_pop($words);
                        array_push($words, '... <a class="link mt15 m-mb15 pull-right" href="'. get_permalink($post->ID) . '">Read more <i class="fa fa-chevron-right"></i></a>');

                        $text = implode(' ', $words);
                }
        }
        return $text;
}

function the_post_thumbnail_and_caption() {
  
  $url = wp_get_attachment_url(get_post_thumbnail_id(),'medium');
  if($url != ''){
    $caption = get_post( get_post_thumbnail_id() )->post_excerpt;
    echo 
    '<div class="fechuredimage mar_top3 mar_res_top2">
    <img alt="'.$caption.'" class="img-responsive" width="300" src="'.$url.'"><span class="caption mar_top2 mb10">'.$caption.'</span> </div>';
  }
}


/**
 * Dayo Dental only works in WordPress 3.6 or later.
 */
if ( version_compare( $GLOBALS['wp_version'], '3.6', '<' ) ) {
  require get_template_directory() . '/inc/back-compat.php';
}

if ( ! function_exists( 'dayo_dental_setup' ) ) :
/**
 * Twenty Fourteen setup.
 *
 * Set up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support post thumbnails.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_setup() {

  /*
   * Make Twenty Fourteen available for translation.
   *
   * Translations can be added to the /languages/ directory.
   * If you're building a theme based on Twenty Fourteen, use a find and
   * replace to change 'dayo_dental' to the name of your theme in all
   * template files.
   */
  load_theme_textdomain( 'dayo_dental', get_template_directory() . '/languages' );

  // This theme styles the visual editor to resemble the theme style.
  add_editor_style( array( 'css/editor-style.css', dayo_dental_font_url(), 'genericons/genericons.css' ) );

  // Add RSS feed links to <head> for posts and comments.
  add_theme_support( 'automatic-feed-links' );

  // Enable support for Post Thumbnails, and declare two sizes.
  add_theme_support( 'post-thumbnails' );
  set_post_thumbnail_size( 672, 372, true );
  add_image_size( 'dayo_dental-full-width', 1038, 576, true );

  // This theme uses wp_nav_menu() in two locations.
  register_nav_menus( array(
    'primary'   => __( 'Top primary menu', 'dayo_dental' ),
    'secondary' => __( 'Secondary menu in left sidebar', 'dayo_dental' ),
  ) );

  /*
   * Switch default core markup for search form, comment form, and comments
   * to output valid HTML5.
   */
  add_theme_support( 'html5', array(
    'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
  ) );

  /*
   * Enable support for Post Formats.
   * See http://codex.wordpress.org/Post_Formats
   */
  add_theme_support( 'post-formats', array(
    'aside', 'image', 'video', 'audio', 'quote', 'link', 'gallery',
  ) );

  // This theme allows users to set a custom background.
  add_theme_support( 'custom-background', apply_filters( 'dayo_dental_custom_background_args', array(
    'default-color' => 'f5f5f5',
  ) ) );

  // Add support for featured content.
  add_theme_support( 'featured-content', array(
    'featured_content_filter' => 'dayo_dental_get_featured_posts',
    'max_posts' => 6,
  ) );

  // This theme uses its own gallery styles.
  add_filter( 'use_default_gallery_style', '__return_false' );
}
endif; // twentyfourteen_setup
add_action( 'after_setup_theme', 'dayo_dental_setup' );

/**
 * Adjust content_width value for image attachment template.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_content_width() {
  if ( is_attachment() && wp_attachment_is_image() ) {
    $GLOBALS['content_width'] = 810;
  }
}
add_action( 'template_redirect', 'dayo_dental_content_width' );

/**
 * Getter function for Featured Content Plugin.
 *
 * @since Twenty Fourteen 1.0
 *
 * @return array An array of WP_Post objects.
 */
function dayo_dental_get_featured_posts() {
  /**
   * Filter the featured posts to return in Twenty Fourteen.
   *
   * @since Twenty Fourteen 1.0
   *
   * @param array|bool $posts Array of featured posts, otherwise false.
   */
  return apply_filters( 'dayo_dental_get_featured_posts', array() );
}

/**
 * A helper conditional function that returns a boolean value.
 *
 * @since Twenty Fourteen 1.0
 *
 * @return bool Whether there are featured posts.
 */
function dayo_dental_has_featured_posts() {
  return ! is_paged() && (bool) dayo_dental_get_featured_posts();
}

/**
 * Register three Twenty Fourteen widget areas.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_widgets_init() {
  require get_template_directory() . '/inc/widgets.php';
  register_widget( 'Twenty_Fourteen_Ephemera_Widget' );

  register_sidebar( array(
    'name'          => __( 'Primary Sidebar', 'dayo_dental' ),
    'id'            => 'sidebar-1',
    'description'   => __( 'Main sidebar that appears on the left.', 'dayo_dental' ),
    'before_widget' => '<aside id="%1$s" class="widget %2$s">',
    'after_widget'  => '</aside>',
    'before_title'  => '<h1 class="widget-title">',
    'after_title'   => '</h1>',
  ) );
  register_sidebar( array(
    'name'          => __( 'Content Sidebar', 'dayo_dental' ),
    'id'            => 'sidebar-2',
    'description'   => __( 'Additional sidebar that appears on the right.', 'dayo_dental' ),
    'before_widget' => '<aside id="%1$s" class="widget %2$s">',
    'after_widget'  => '</aside>',
    'before_title'  => '<h1 class="widget-title">',
    'after_title'   => '</h1>',
  ) );
  register_sidebar( array(
    'name'          => __( 'Footer Widget Area', 'dayo_dental' ),
    'id'            => 'sidebar-3',
    'description'   => __( 'Appears in the footer section of the site.', 'dayo_dental' ),
    'before_widget' => '<aside id="%1$s" class="widget %2$s">',
    'after_widget'  => '</aside>',
    'before_title'  => '<h1 class="widget-title">',
    'after_title'   => '</h1>',
  ) );

  register_sidebar( array(
    'name'          => __( 'Table of Content', 'dayo_dental' ),
    'id'            => 'sidebar-toc',
    'description'   => __( 'Appears in the single post left panel.', 'dayo_dental' ),
    'before_widget' => '<aside id="%1$s" class="widget %2$s well">',
    'after_widget'  => '</aside>',
    'before_title'  => '<div class="widget-title div-h4">',
    'after_title'   => '</div><div class="blog_line"></div>',
  ) );
}
add_action( 'widgets_init', 'dayo_dental_widgets_init' );

/**
 * Register Lato Google font for Twenty Fourteen.
 *
 * @since Twenty Fourteen 1.0
 *
 * @return string
 */
function dayo_dental_font_url() {
  $font_url = '';
  /*
   * Translators: If there are characters in your language that are not supported
   * by Lato, translate this to 'off'. Do not translate into your own language.
   */
  if ( 'off' !== _x( 'on', 'Lato font: on or off', 'dayo_dental' ) ) {
    $query_args = array(
      'family' => urlencode( 'Lato:300,400,700,900,300italic,400italic,700italic' ),
      'subset' => urlencode( 'latin,latin-ext' ),
    );
    $font_url = add_query_arg( $query_args, '//fonts.googleapis.com/css' );
  }

  return $font_url;
}

/**
 * Enqueue scripts and styles for the front end.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_scripts() {
  // Add Lato font, used in the main stylesheet.
  wp_enqueue_style( 'dayo_dental-lato', dayo_dental_font_url(), array(), null );

  // Add Genericons font, used in the main stylesheet.
  wp_enqueue_style( 'genericons', get_template_directory_uri() . '/genericons/genericons.css', array(), '3.0.3' );

  // Load our main stylesheet.
  wp_enqueue_style( 'dayo_dental-style', get_stylesheet_uri() );

  // Load the Internet Explorer specific stylesheet.
  wp_enqueue_style( 'dayo_dental-ie', get_template_directory_uri() . '/css/ie.css', array( 'dayo_dental-style' ), '20131205' );
  wp_style_add_data( 'dayo_dental-ie', 'conditional', 'lt IE 9' );

  if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
    wp_enqueue_script( 'comment-reply' );
  }

  if ( is_singular() && wp_attachment_is_image() ) {
    wp_enqueue_script( 'dayo_dental-keyboard-image-navigation', get_template_directory_uri() . '/js/keyboard-image-navigation.js', array( 'jquery' ), '20130402' );
  }

  if ( is_active_sidebar( 'sidebar-3' ) ) {
    wp_enqueue_script( 'jquery-masonry' );
  }

  if ( is_front_page() && 'slider' == get_theme_mod( 'featured_content_layout' ) ) {
    wp_enqueue_script( 'dayo_dental-slider', get_template_directory_uri() . '/js/slider.js', array( 'jquery' ), '20131205', true );
    wp_localize_script( 'dayo_dental-slider', 'featuredSliderDefaults', array(
      'prevText' => __( 'Previous', 'dayo_dental' ),
      'nextText' => __( 'Next', 'dayo_dental' )
    ) );
  }

  wp_enqueue_script( 'dayo_dental-script', get_template_directory_uri() . '/js/functions.js', array( 'jquery' ), '20140616', true );

  wp_register_style ('bootstrap', get_template_directory_uri () . '/css/bootstrap.min.css' );
	wp_enqueue_style ('bootstrap');

 	wp_deregister_script('jQuery');
	wp_register_script('jQuerymin', get_template_directory_uri ().'/js/jquery.min.js');
	wp_enqueue_script('jQuerymin');

	wp_register_script('bootstrap', get_template_directory_uri ().'/js/bootstrap.min.js');
	wp_enqueue_script('bootstrap');

	wp_register_script('angular', get_template_directory_uri ().'/js/angular.min.js');
	wp_enqueue_script('angular');
	
	wp_register_script('velidate', get_template_directory_uri ().'/js/jquery.validate.js');
	wp_enqueue_script('velidate');
	
	wp_register_script('resource', get_template_directory_uri ().'/js/custom/resource.js');
	wp_enqueue_script('resource');

	wp_register_script('multiselect', get_template_directory_uri ().'/js/bootstrap-multiselect.js');
	wp_enqueue_script('multiselect');
	
	wp_localize_script('resource', 'urlList', array (
		'site'	=>	@WP_SITEURL,
		'theme'	=>	get_template_directory_uri(),
		'ajax'	=>	@WP_SITEURL.'/wp-admin/admin-ajax.php',
	) ); 
}
//add_action( 'wp_enqueue_scripts', 'dayo_dental_scripts' );

// this function added to optimize page using page speed
function dayo_dental_script_css() {
  wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/css/bootstrap.css', array(), '3.0.3' );
  wp_enqueue_style( 'main', get_template_directory_uri() . '/css/main.css', array(), '3.0.3' );
  wp_enqueue_style( 'datetimepicker', get_template_directory_uri() . '/css/datetimepicker.css', array(), '3.0.3' );
  wp_enqueue_style( 'portfolio', get_template_directory_uri() . '/css/portfolio.css', array(), '3.0.3' );
  wp_enqueue_style( 'fonts', get_template_directory_uri() . '/css/fonts.css', array(), '3.0.3' );
  wp_enqueue_style( 'styles', get_template_directory_uri() . '/css/styles.css', array(), '3.0.3' );
  wp_enqueue_style( 'owlcarousel', get_template_directory_uri() . '/css/owl-carousel/owl.carousel.css', array(), '3.0.3' );
  wp_enqueue_style( 'owltheme', get_template_directory_uri() . '/css/owl-carousel/owl.theme.css', array(), '3.0.3' );
  wp_enqueue_style( 'datestyle', get_template_directory_uri() . '/css/date-style.css', array(), '3.0.3' );
  wp_enqueue_style( 'gallery', get_template_directory_uri() . '/css/gallery.css', array(), '3.0.3' );
  wp_enqueue_style( 'fontawasome', get_template_directory_uri() . '/css/font-awesome.min.css', array(), '3.0.3' );

  if (is_page_template('page-templates/blog.php')) {
    wp_enqueue_style('blog-style', get_template_directory_uri() . '/css/blog.css', array(),  '3.0.3');
  }

  if (is_single()) {
    wp_enqueue_style('single-blog-style', get_template_directory_uri() . '/css/blog-single.css', array(),  '3.0.3');
  }

  if (!is_admin()) {
    wp_deregister_script('jquery');
    wp_register_script('jquery', false);
  }
	wp_register_script('jQuerymin', get_template_directory_uri ().'/js/jquery.min.js');
	wp_enqueue_script('jQuerymin');

  wp_register_script('bootstrap', get_template_directory_uri ().'/js/bootstrap.min.js');
	wp_enqueue_script('bootstrap');

  if (is_page_template('page-templates/blog.php')) {
    wp_enqueue_script( 'dayo-ajax-request', get_template_directory_uri() . '/js/blog.js', array( 'jquery' ), '3.0.3' );
  }

  if (is_single()) {
    wp_enqueue_script( 'single-blog-script', get_template_directory_uri() . '/js/blog-single.js', array( 'jquery' ), '3.0.3' );
  }

  wp_enqueue_style( 'reponsive', get_template_directory_uri() . '/css/agresponsive.css', array(), '3.0.3' );
}

add_action( 'wp_enqueue_scripts', 'dayo_dental_script_css' );

/**
 * Enqueue Google fonts style to admin screen for custom header display.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_admin_fonts() {
  wp_enqueue_style( 'dayo_dental-lato', dayo_dental_font_url(), array(), null );
}
add_action( 'admin_print_scripts-appearance_page_custom-header', 'dayo_dental_admin_fonts' );

if ( ! function_exists( 'dayo_dental_the_attached_image' ) ) :
/**
 * Print the attached image with a link to the next attached image.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_the_attached_image() {
  $post                = get_post();
  /**
   * Filter the default Twenty Fourteen attachment size.
   *
   * @since Twenty Fourteen 1.0
   *
   * @param array $dimensions {
   *     An array of height and width dimensions.
   *
   *     @type int $height Height of the image in pixels. Default 810.
   *     @type int $width  Width of the image in pixels. Default 810.
   * }
   */
  $attachment_size     = apply_filters( 'dayo_dental_attachment_size', array( 810, 810 ) );
  $next_attachment_url = wp_get_attachment_url();

  /*
   * Grab the IDs of all the image attachments in a gallery so we can get the URL
   * of the next adjacent image in a gallery, or the first image (if we're
   * looking at the last image in a gallery), or, in a gallery of one, just the
   * link to that image file.
   */
  $attachment_ids = get_posts( array(
    'post_parent'    => $post->post_parent,
    'fields'         => 'ids',
    'numberposts'    => -1,
    'post_status'    => 'inherit',
    'post_type'      => 'attachment',
    'post_mime_type' => 'image',
    'order'          => 'ASC',
    'orderby'        => 'menu_order ID',
  ) );

  // If there is more than 1 attachment in a gallery...
  if ( count( $attachment_ids ) > 1 ) {
    foreach ( $attachment_ids as $attachment_id ) {
      if ( $attachment_id == $post->ID ) {
        $next_id = current( $attachment_ids );
        break;
      }
    }

    // get the URL of the next image attachment...
    if ( $next_id ) {
      $next_attachment_url = get_attachment_link( $next_id );
    }

    // or get the URL of the first image attachment.
    else {
      $next_attachment_url = get_attachment_link( array_shift( $attachment_ids ) );
    }
  }

  printf( '<a href="%1$s" rel="attachment">%2$s</a>',
    esc_url( $next_attachment_url ),
    wp_get_attachment_image( $post->ID, $attachment_size )
  );
}
endif;

if ( ! function_exists( 'day_dental_list_authors' ) ) :
/**
 * Print a list of all site contributors who published at least one post.
 *
 * @since Twenty Fourteen 1.0
 */
function dayo_dental_list_authors() {
  $contributor_ids = get_users( array(
    'fields'  => 'ID',
    'orderby' => 'post_count',
    'order'   => 'DESC',
    'who'     => 'authors',
  ) );

  foreach ( $contributor_ids as $contributor_id ) :
    $post_count = count_user_posts( $contributor_id );

    // Move on if user has not published a post (yet).
    if ( ! $post_count ) {
      continue;
    }
  ?>

  <div class="contributor">
    <div class="contributor-info">
      <div class="contributor-avatar"><?php echo get_avatar( $contributor_id, 132 ); ?></div>
      <div class="contributor-summary">
        <h2 class="contributor-name"><?php echo get_the_author_meta( 'display_name', $contributor_id ); ?></h2>
        <p class="contributor-bio">
          <?php echo get_the_author_meta( 'description', $contributor_id ); ?>
        </p>
        <a class="button contributor-posts-link" href="<?php echo esc_url( get_author_posts_url( $contributor_id ) ); ?>">
          <?php printf( _n( '%d Article', '%d Articles', $post_count, 'dayo_dental' ), $post_count ); ?>
        </a>
      </div><!-- .contributor-summary -->
    </div><!-- .contributor-info -->
  </div><!-- .contributor -->

  <?php
  endforeach;
}
endif;

/**
 * Extend the default WordPress body classes.
 *
 * Adds body classes to denote:
 * 1. Single or multiple authors.
 * 2. Presence of header image except in Multisite signup and activate pages.
 * 3. Index views.
 * 4. Full-width content layout.
 * 5. Presence of footer widgets.
 * 6. Single views.
 * 7. Featured content layout.
 *
 * @since Twenty Fourteen 1.0
 *
 * @param array $classes A list of existing body class values.
 * @return array The filtered body class list.
 */
function dayo_dental_body_classes( $classes ) {
  if ( is_multi_author() ) {
    $classes[] = 'group-blog';
  }

  if ( get_header_image() ) {
    $classes[] = 'header-image';
  } elseif ( ! in_array( $GLOBALS['pagenow'], array( 'wp-activate.php', 'wp-signup.php' ) ) ) {
    $classes[] = 'masthead-fixed';
  }

  if ( is_archive() || is_search() || is_home() ) {
    $classes[] = 'list-view';
  }

  if ( ( ! is_active_sidebar( 'sidebar-2' ) )
    || is_page_template( 'page-templates/full-width.php' )
    || is_page_template( 'page-templates/contributors.php' )
    || is_attachment() ) {
    $classes[] = 'full-width';
  }

  if ( is_active_sidebar( 'sidebar-3' ) ) {
    $classes[] = 'footer-widgets';
  }

  if ( is_singular() && ! is_front_page() ) {
    $classes[] = 'singular';
  }

  if ( is_front_page() && 'slider' == get_theme_mod( 'featured_content_layout' ) ) {
    $classes[] = 'slider';
  } elseif ( is_front_page() ) {
    $classes[] = 'grid';
  }

  return $classes;
}
add_filter( 'body_class', 'dayo_dental_body_classes' );

/**
 * Extend the default WordPress post classes.
 *
 * Adds a post class to denote:
 * Non-password protected page with a post thumbnail.
 *
 * @since Twenty Fourteen 1.0
 *
 * @param array $classes A list of existing post class values.
 * @return array The filtered post class list.
 */
function dayo_dental_post_classes( $classes ) {
  if ( ! post_password_required() && ! is_attachment() && has_post_thumbnail() ) {
    $classes[] = 'has-post-thumbnail';
  }

  return $classes;
}
add_filter( 'post_class', 'dayo_dental_post_classes' );

/**
 * Create a nicely formatted and more specific title element text for output
 * in head of document, based on current view.
 *
 * @since Twenty Fourteen 1.0
 *
 * @global int $paged WordPress archive pagination page count.
 * @global int $page  WordPress paginated post page count.
 *
 * @param string $title Default title text for current view.
 * @param string $sep Optional separator.
 * @return string The filtered title.
 */
function dayo_dental_wp_title( $title, $sep ) {
  global $paged, $page;

  if ( is_feed() ) {
    return $title;
  }

  // Add the site name.
  $title .= get_bloginfo( 'name', 'display' );

  // Add the site description for the home/front page.
  $site_description = get_bloginfo( 'description', 'display' );
  if ( $site_description && ( is_home() || is_front_page() ) ) {
    $title = "$title $sep $site_description";
  }

  // Add a page number if necessary.
  if ( ( $paged >= 2 || $page >= 2 ) && ! is_404() ) {
    $title = "$title $sep " . sprintf( __( 'Page %s', 'dayo_dental' ), max( $paged, $page ) );
  }

  return $title;
}
add_filter( 'wp_title', 'dayo_dental_wp_title', 10, 2 );

// Implement Custom Header features.
require get_template_directory() . '/inc/custom-header.php';

// Custom template tags for this theme.
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-wdgt.php';

// Add Customizer functionality.
require get_template_directory() . '/inc/customizer.php';

/*
 * Add Featured Content functionality.
 *
 * To overwrite in a plugin, define your own Featured_Content class on or
 * before the 'setup_theme' hook.
 */
if ( ! class_exists( 'Featured_Content' ) && 'plugins.php' !== $GLOBALS['pagenow'] ) {
  require get_template_directory() . '/inc/featured-content.php';
}


function getYouTubeIdFromURL($url)
{
  $url_string = parse_url($url, PHP_URL_QUERY);
  parse_str($url_string, $args);
  return isset($args['v']) ? $args['v'] : false;
}

add_action( 'after_setup_theme', 'all_location_menu' );
function all_location_menu() {
  register_nav_menu( 'location-sidebar', __( 'Location Menu', 'theme-slug' ) );
}

add_action( 'after_setup_theme', 'all_marketing_menu' );
function all_marketing_menu() {
  register_nav_menu( 'marketing-sidebar', __( 'Marketing Menu', 'theme-slug' ) );
}

add_action( 'after_setup_theme', 'what_is_dayo_menu' );
function what_is_dayo_menu() {
  register_nav_menu( 'what-is-dayo-sidebar', __( 'What is Dayo Menu', 'theme-slug' ) );
}

/*add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);
function special_nav_class($classes, $item){
     if( in_array('current-menu-item', $classes) ){
             $classes[] = 'active ';
     }
     return $classes;
}*?

/**
* blog pagination
* @param 
* @return 
*/
function pagination_bar() {
    global $wp_query;
 
    $total_pages = $wp_query->max_num_pages;
 
    if ($total_pages > 1){
        $current_page = max(1, get_query_var('paged'));
 
        echo paginate_links(array(
            'base' => get_pagenum_link(1) . '%_%',
            'format' => '/page/%#%',
            'current' => $current_page,
            'total' => $total_pages,
        ));
    }
}


add_filter('next_post_link', 'next_link_attributes');
add_filter('previous_post_link', 'prev_link_attributes');
 
function next_link_attributes($output) {
    $code = 'class="btn btn-primary   btn-mobile-widt m-mb15 pull-right mar_res_top1 chikina"';
    $output = str_replace('<a href=', '<a '.$code.' href=', $output);
    $output = str_replace('Next Post', 'Next Post <i class="fa fa-chevron-right"></i>', $output);
    return $output;
}

function prev_link_attributes($output) {
    $code = 'class="btn btn-primary   btn-mobile-widt m-mb15 pull-left mar_res_top1 chikina"';
    $output = str_replace('<a href=', '<a '.$code.' href=', $output);
    $output = str_replace('Previous Post', '<i class="fa fa-chevron-left"></i> Previous Post', $output);
    return $output;
}

add_action('admin_enqueue_scripts','wptuts53021_load_admin_script');
function wptuts53021_load_admin_script( $hook ){
    wp_enqueue_script( 
        'wptuts53021_script', //unique handle
        get_template_directory_uri().'/admin-scripts.js', //location
        array('jquery')  //dependencies
     );
}
/*   used for disable hooks */
function _remove_script_version($src) {
	$parts = explode ( '?ver', $src );
	return $parts [0];
}
add_filter ( 'script_loader_src', '_remove_script_version', 15, 1 );
add_filter ( 'style_loader_src', '_remove_script_version', 15, 1 );

//hide depreciated errors
add_filter('deprecated_constructor_trigger_error', '__return_false');



/**
*function to add featured doctor just under the content
*/
// function about_dayo( $content ) {
//     global $post;
//     $html = '';
//     $html .= $content;
//     if($post->post_type == 'post'){
//     $html .='<div class="author-title">About the Author</div>';
//     $html .= '<div class="staff">
//         <a href="'.site_url().'"><img src="'.STATIC_URL.'assets/front/images/DayoWhiteSmileOnBlueGradientfront.jpg" alt="" /></a>
//         <strong>About Dayo Dental Staff</strong><br />
//         <p>Dayo Dental Staff is a team that helps you make an informed decision about your dental care.  Dayo Dental also delivers you to trusted dentists in Mexico where you get safe, affordable, and superior dentistry. <a href="'.site_url('/what-is-dayo/').'">Learn More.</a></p>
//     </div>';
//     }
//     return $html;

// }
// add_filter( 'the_content', 'about_dayo', 1);



/**
*shortcode to add featured doctor just under the content
*/
function get_selected_dentists( $post ){
  global $post;
  $doctors_email = get_post_meta($post->ID, 'doctor_list', TRUE);
  $html = '';
  if(!empty($doctors_email)){
  $html .= '<div class="mobile-section" data-rel="#Featured">Featured Doctors</div>
  <section id="Featured" class="sec_bot">
     <div class="section mar_top2 mar_res_top">
        <div title="" class="review-main cre_full">Featured Algodones Dentists - Dayo Dental Network</div>
        <p>Dayo Dental Network is an exclusive group that includes the top 5% dentists in Mexico.</p>';
           foreach ($doctors_email as $doctor_email) { $all_details = user_details(array('email' => $doctor_email)); 

  $html.='<div class="about_dr">
      <div class="list_wrap">
           <div class="side_wrap">
              <div class="photo">';
                 $pic = $all_details[0]['profile_img'];
                 if (empty($pic)) {
          $html.='<img src="'.STATIC_URL.'assets/front/images/Dayo-SmallSeal.jpg" alt="'.$all_details[0]['fullname'].'" title="'.$all_details[0]['fullname'].'">';
                 } else { 
          $html.='<img src="'.STATIC_URL.'upload/doctor/docprofile/'.$pic.'" alt="'.$all_details[0]['fullname'].'" title="'.$all_details[0]['fullname'].'">';
                 } 
          $html.='</div>
           </div>
           <div class="description">
              <div class="left_part">
                 <div class="h3 doc_name">
                    <b>'.$all_details[0]['fullname'].'</b>
                 </div>
                 <p class="ninoa">
                    <span>Location:</span><br />
                    <a href="http://staging.dayodental.com/destinations/los-algodones/" >'.$all_details[0]['contact_doctor'].'</a>
                 </p>
                 <p  class="ninoa">
                    <span>Years of Experience:</span><br />'.$all_details[0]['year_of_passing'].'
                 </p>
                 <p class="ninoa mar_top2"><span>Career Highlights:</span></p>';
                 $career_highlights = json_decode($all_details[0]['career_highlights']); 
                 if (!empty($career_highlights)) { 
          $html.='<ul class="areas">';
                    foreach ($career_highlights as $career_highlight) {
          $html.=  '<li>'.$career_highlight.'</li>';
                    }
          $html.='</ul>';
                  } 
          $html.='</div>
              <div class="feat_fix">
                 <p class="ninoa"><span>Position:</span><br />'.$all_details[0]['doctor_position'].'</p>
                 <p class="ninoa"><span>Dental Work Guarantee: </span><br />'.$all_details[0]['year_of_guarantee'].'years</p>';
                 $all_experties = json_decode($all_details[0]['doctor_experties']); 
          $html.='<p class="ninoa mar_top2"><span>Areas of Expertise:</span></p>';
                 if (!empty($all_experties)) { 
          $html.='<ul class="areas">';
                    foreach ($all_experties as $all_expert) { 
          $html.=  '<li><?php echo $all_expert; ?></li>';
                     } 
          $html.='</ul>';
                  } 
          $html.='</div>
           </div>
           <div class="seal"><img src="'.STATIC_URL.'assets/images/Dayo-SmallSeal.png" alt="dayodentalseal" /></div>
        </div>
      </div>';
        } 
$html.='</div>
</section>';
  }
  return $html;
}
add_shortcode( 'get_dentists', 'get_selected_dentists' );

//remove version number
function wpbeginner_remove_version() {
return '';
}
add_filter('the_generator', 'wpbeginner_remove_version');


// Removes shortcodes from post excerpts
function remove_shortcode_from_index($content) {

  $url = explode('/',$_SERVER['REQUEST_URI']);

  if($_SERVER['HTTP_HOST']=='beta3.dayodental.com'){
   $page  = @$url[1];
   $child = @$url[2];
  }else{
   $page  = @$url[3];
   $child = @$url[4];
  }
  
  if (in_array($page, array('blog','category','tag'))){
    $content = strip_shortcodes( $content );
  }
  return $content;
}
add_filter('the_content', 'remove_shortcode_from_index');

//update_option('siteurl','http://demo.dayodental.com/');


//remove_filter( 'the_content', 'wpautop');
//remove_filter( 'the_excerpt', 'wpautop');
//echo 'STATIC_URL'.STATIC_URL.'<br />';
//echo 'STATIC_URL'.LINK_URL.'<br />';
define("STATIC_URL", get_site_url().'/');
define("LINK_URL", get_site_url());

function get_post_featured_image( $post_id = null, $size = 'full', $html = false ) {
    // Use global post if no ID passed
    $post_id = $post_id ?? get_the_ID();

    if ( ! $post_id ) {
        return null;
    }

    // Get attachment ID
    $thumbnail_id = get_post_thumbnail_id( $post_id );

    if ( ! $thumbnail_id ) {
        return null;
    }

    // If HTML requested
    if ( $html ) {
        // Get post object for title attribute
        $post_image = get_post( $thumbnail_id );

        return get_the_post_thumbnail( 
            $post_id, 
            $size, 
            array( 'title' => $post_image->post_title ?? '' )
        );
    }

    // Otherwise return only image URL
    $image_url = wp_get_attachment_image_src( $thumbnail_id, $size );

    return $image_url[0] ?? null;
}

add_action( 'wp_enqueue_scripts', 'dayoajax_data');
function dayoajax_data() {
    global  $cat;
    $page_info = get_post();

    if (is_page_template('page-templates/blog.php')) {
        $category = 'article';
        if (get_query_var('category')) {
            $category = get_query_var('category');
        }
        wp_localize_script('dayo-ajax-request', 'dayoajax',
            array(
                'url' => admin_url('admin-ajax.php'),
                'category' => $category
            )
        );
    }
}

add_action( 'wp_ajax_category_posts', 'category_posts_callback' );
add_action( 'wp_ajax_nopriv_category_posts', 'category_posts_callback' );

function category_posts_callback() {
  $category = !empty($_POST['category']) ? htmlspecialchars($_POST['category']) : '';
  $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;


  $args = array(
      'numberposts' => 6,
      'orderby'     => 'date',
      'order'       => 'DESC',
      'post_type'   => 'post',
  );
  if (empty($category)) {
      $category = 'all';
  }
  if ($category != 'all') {
      $args['category_name'] = $category;
  }
  if ($offset) {
      $args['offset'] = $offset;
  }

  $my_posts = get_posts( $args );

  $results = array();
  foreach ($my_posts as $my_post) {
      $categories = get_categories( [
          'taxonomy'     => 'category',
          'type'         => 'post',
          'object_ids'   => $my_post->ID,
          'parent' => 56
      ] );
      $cats = array();
      foreach ($categories as $category_item) {
          $cats[] = $category_item->name;
      }
      $results['posts'][] = array(
          'image'         => get_post_featured_image( $my_post, 'full'),
          'title'         => $my_post->post_title,
          'excerpt'       => $my_post->post_excerpt,
          'link'          => get_permalink( $my_post->ID ),
          'categories'    => $cats,
      );
  }
  $count = count($my_posts) + ($offset ? $offset : 0);
  if (isset($args['category_name'])) {
      $category_info = get_category_by_slug($args['category_name']);
      if ($category_info->count > $count) {
          $results['next'] = true;
      }
  } else {
      $counts = wp_count_posts();
      if ($counts->publish > $count) {
          $results['next'] = true;
      }
  }
  wp_reset_query();

  echo json_encode($results);

  wp_die();
}

/**
 * Related posts
 * 
 * @global object $post
 * @param array $args
 * @return
 */
function wcr_related_posts($args = array()) {
  global $post;

  // default args
  $args = wp_parse_args($args, array(
      'post_id' => !empty($post) ? $post->ID : '',
      'taxonomy' => 'category',
      'limit' => 3,
      'post_type' => !empty($post) ? $post->post_type : 'post',
      'orderby' => 'date',
      'order' => 'DESC'
  ));

  // check taxonomy
  if (!taxonomy_exists($args['taxonomy'])) {
      return;
  }

  // post taxonomies
  $taxonomies = wp_get_post_terms($args['post_id'], $args['taxonomy'], array('fields' => 'ids'));

  if (empty($taxonomies)) {
      return;
  }


  // query
  $related_posts = get_posts(array(
      'post__not_in' => (array) $args['post_id'],
      'post_type' => $args['post_type'],
      'tax_query' => array(
          array(
              'taxonomy' => $args['taxonomy'],
              'field' => 'term_id',
              'terms' => $taxonomies
          ),
      ),
      'posts_per_page' => $args['limit'],
      'orderby' => $args['orderby'],
      'order' => $args['order']
  ));

  include( locate_template('related-posts-template.php', false, false) ); 
  wp_reset_postdata();
}