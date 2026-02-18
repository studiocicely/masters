<?php

/**
 * masters functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package masters
 */

if (! defined('_S_VERSION')) {
    // Replace the version number of the theme on each release.
    define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function masters_setup()
{
    /*
        * Make theme available for translation.
        * Translations can be filed in the /languages/ directory.
        * If you're building a theme based on masters, use a find and replace
        * to change 'masters' to the name of your theme in all the template files.
        */
    load_theme_textdomain('masters', get_template_directory() . '/languages');

    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
        * Let WordPress manage the document title.
        * By adding theme support, we declare that this theme does not use a
        * hard-coded <title> tag in the document head, and expect WordPress to
        * provide it for us.
        */
    add_theme_support('title-tag');

    /*
        * Enable support for Post Thumbnails on posts and pages.
        *
        * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
        */
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'menu-1' => esc_html__('Primary', 'masters'),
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

    // Set up the WordPress core custom background feature.
    add_theme_support(
        'custom-background',
        apply_filters(
            'masters_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action('after_setup_theme', 'masters_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function masters_content_width()
{
    $GLOBALS['content_width'] = apply_filters('masters_content_width', 640);
}
add_action('after_setup_theme', 'masters_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function masters_widgets_init()
{
    register_sidebar(
        array(
            'name'          => esc_html__('Sidebar', 'masters'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Add widgets here.', 'masters'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action('widgets_init', 'masters_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function masters_scripts()
{
    //wp_enqueue_style('masters-style', get_stylesheet_uri(), array(), _S_VERSION);
    wp_enqueue_style('masters-style', get_template_directory_uri() . '/build/sass/style.css');
    wp_style_add_data('masters-style', 'rtl', 'replace');

    wp_enqueue_script('masters-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'masters_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
    require get_template_directory() . '/inc/jetpack.php';
}


/**
 * Font preload'
 */

function masters_preload_fonts()
{
    $fonts = [
        'etbook-roman.woff2',
        'standard-book.woff2',
        'standard-bold.woff2'
    ];

    foreach ($fonts as $font) {
        echo '<link rel="preload" href="' . get_template_directory_uri() . '/fonts/' . $font . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
    }
}
add_action('wp_head', 'masters_preload_fonts', 1);






/**
 * ////////////////////////
 * ////////////////////////
 * Remove the default prefixes like “Category:”, “Tag:”, “Author:”, etc.,
 * from archive titles.
 * ///////////////////////////
 */


add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        return single_cat_title('', false);
    } elseif (is_tag()) {
        return single_tag_title('', false);
    } elseif (is_author()) {
        return '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_tax()) {
        return single_term_title('', false);
    } elseif (is_post_type_archive()) {
        return post_type_archive_title('', false);
    }
    return $title;
});



/**
 * Modify image scaling.
 */
add_filter('big_image_size_threshold', function () {
    return 3000; // Allow images up to 3000px before auto-scaling
});




/**
 * Register multiple custom post types
 */
function register_custom_post_types()
{
    $post_types = [
        'biography' => [
            'plural'    => 'Biography',
            'singular'  => 'Biography',
            'menu_icon' => 'dashicons-book',
        ],
        'service' => [
            'plural'    => 'Services',
            'singular'  => 'Service',
            'menu_icon' => 'dashicons-format-image',
        ],
        'custom' => [
            'plural'    => 'Customs',
            'singular'  => 'Custom',
            'menu_icon' => 'dashicons-format-image',
        ],
        'fit' => [
            'plural'    => 'Fits',
            'singular'  => 'Fit',
            'menu_icon' => 'dashicons-book',
        ],
    ];

    foreach ($post_types as $slug => $type) {
        register_post_type($slug, [
            'labels' => [
                'name'               => $type['plural'],
                'singular_name'      => $type['singular'],
                'add_new'            => 'Add New',
                'add_new_item'       => 'Add New ' . $type['singular'],
                'edit_item'          => 'Edit ' . $type['singular'],
                'new_item'           => 'New ' . $type['singular'],
                'view_item'          => 'View ' . $type['singular'],
                'view_items'         => 'View ' . $type['plural'],
                'search_items'       => 'Search ' . $type['plural'],
                'not_found'          => 'No ' . strtolower($type['plural']) . ' found',
                'not_found_in_trash' => 'No ' . strtolower($type['plural']) . ' found in Trash',
                'all_items'          => 'All ' . $type['plural'],
                'archives'           => $type['singular'] . ' Archives',
            ],
            'public'             => true,
            'publicly_queryable' => true,
            'has_archive'        => true,
            'rewrite'            => ['slug' => $slug],
            'show_in_rest'       => false,
            'supports'           => ['title', 'editor', 'thumbnail', 'author'],
            'taxonomies'         => ['category', 'post_tag'],
            'menu_icon'          => $type['menu_icon'],
            'show_in_menu'       => true,
            'menu_position'      => 20,
            'hierarchical'       => false,
        ]);
    }
}
add_action('init', 'register_custom_post_types');

/**
 * Include custom post types in blog index, archives, and category queries.
 */
function include_cpts_in_main_query($query)
{
    if (!is_admin() && $query->is_main_query() && (is_home() || is_archive() || is_category())) {
        $query->set('post_type', ['post', 'biography', 'service', 'custom', 'fit']);
    }
}
add_action('pre_get_posts', 'include_cpts_in_main_query');





/**
 * Add BEM-style modifier class based on post type or page template.
 *
 * Example:
 * - 'entry--landing' for a page using 'page-landing.php'
 * - 'entry--post' for a blog post
 * - 'page--fit' for a custom post type 'fit'
 */
function get_post_type_bem_class()
{
    if (is_page()) {
        $template = get_page_template_slug();
        if ($template) {
            // Get template slug (e.g., 'landing' from 'page-landing.php')
            $template_slug = basename($template, '.php');
            $template_slug = str_replace('page-', '', $template_slug);
            return 'page--' . sanitize_html_class($template_slug);
        } else {
            // Page without a custom template
            return 'entry--page';
        }
    }

    // Handle posts and custom post types
    $post_type = get_post_type();
    return $post_type ? 'entry--' . sanitize_html_class($post_type) : '';
}



/**
 *
 * Body class magic
 *
 */

add_filter('body_class', function ($classes) {
    $classes[] = wp_is_mobile() ? 'is-mobile' : 'is-desktop';
    return $classes;
});















function masters_post_thumbnail($caption_class = '', $modifier = '', $size = 'post-thumbnail', $post_id = null)
{
    $post_id = $post_id ?: get_the_ID();

    if (post_password_required($post_id) || is_attachment($post_id) || ! has_post_thumbnail($post_id)) {
        return;
    }

    $thumbnail_id  = get_post_thumbnail_id($post_id);
    $caption       = wp_get_attachment_caption($thumbnail_id);
    $caption_class = esc_attr($caption_class);

    if (! $modifier) {
        $template = get_page_template_slug($post_id);
        if ($template) {
            $template_slug = basename($template, '.php');
            $template_slug = str_replace('page-', '', $template_slug);
            $modifier = 'post-thumbnail--' . sanitize_html_class($template_slug);
        } else {
            $post_type = get_post_type($post_id);
            if ($post_type) {
                $modifier = 'post-thumbnail--' . sanitize_html_class($post_type);
            }
        }
    }

    $figure_class  = 'post-thumbnail' . ($modifier ? ' ' . esc_attr($modifier) : '');
    $thumbnail_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) ?: get_the_title($post_id);
    $title_attr    = the_title_attribute(['echo' => false]);
    $permalink     = get_permalink($post_id);

    echo "<figure class=\"{$figure_class}\">";

    // Check if we're on a singular view of this post
    if (! is_singular(get_post_type($post_id))) {
        echo '<a href="' . esc_url($permalink) . '" class="post-thumbnail__link" aria-label="' . esc_attr($title_attr) . '">';
    }

    echo get_the_post_thumbnail($post_id, $size, [
        'class' => 'image image--thumbnail',
        'alt'   => esc_attr($thumbnail_alt),
    ]);

    if (! is_singular(get_post_type($post_id))) {
        echo '</a>';
    }

    if ($caption) {
        echo "<figcaption class=\"wp-caption-text {$caption_class}\">" . esc_html($caption) . "</figcaption>";
    }

    echo '</figure>';
}
