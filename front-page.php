<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package masters
 */

get_header();
?>

<main id="page" class="page-main <?php echo get_post_type_bem_class(); ?>">


<?php if (is_front_page()) : ?>
  <section class="homepage-intro">
    <h2>Welcome to Lifecycle UK</h2>
    <p>Discover custom-built bikes, expertly selected brands, and personal service.</p>
  </section>
<?php endif; ?>

		<section class="recent-post">
  <h2 class="recent-post__title"> recent posts</h2>

  <?php
  $recent_query = new WP_Query([
    'posts_per_page' => 1
  ]);

if ($recent_query->have_posts()) :
    while ($recent_query->have_posts()) : $recent_query->the_post(); ?>
    
      <article class="recent-post__item">
        <?php masters_post_thumbnail('visually-hidden-focusable', 'post-thumbnail--recent', 'medium_large'); ?>
        <div class="content content--recent">
            <span>
          <h2 class="title title--recent">
            <a class="link link--recent" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h2>
            </span>
          <span class="label label--recent"><?php the_excerpt(); ?></span>
        </div>
      </article>

    <?php endwhile;
    wp_reset_postdata();
else :
    echo '<p>No recent posts available.</p>';
endif;
?>
</section>


<?php
$artwork_ids = [2191, 122, 125];

$artwork_query = new WP_Query([
    'post_type'      => 'biography',
    'post__in'       => $artwork_ids,
    'orderby'        => 'post__in',
    'posts_per_page' => -1,
    'post_status'    => 'publish', // Ensure only published posts are shown
]);

if ($artwork_query->have_posts()) :
    echo '<section class="artwork-grid">';
    while ($artwork_query->have_posts()) : $artwork_query->the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('artwork-item'); ?>>

                <?php the_post_thumbnail('medium'); ?>
                <h2><?php the_title(); ?></h2>

            <div class="artwork-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile;
    echo '</section>';
    wp_reset_postdata();
else :
    echo '<p>No artwork found.</p>';
endif;
?>



	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();
