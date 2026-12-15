<?php
get_header();
?>

  <div id="primary" class="content-area">
    <main id="main" class="site-main">

      <?php
      $is_singular_view = is_singular();
      if (!$is_singular_view && have_posts()) :
        $archive_title = get_the_archive_title();
        if ($archive_title) :
        ?>
        <h1><?php echo esc_html(wp_strip_all_tags($archive_title)); ?></h1>
        <?php
        endif;
      endif;

      while (have_posts()) : the_post();
      ?>

        <section>
          <?php
          if ($is_singular_view) {
            the_title('<h1>', '</h1>');
          } else {
            printf(
              '<h2><a href="%s">',
              esc_url(get_permalink())
            );
            the_title();
            echo '</a></h2>';
          }
          ?>

          <?php
          the_content();
          ?>
        </section>

      <?php
      endwhile; // End of the loop.
      ?>

    </main><!-- #main -->
  </div><!-- #primary -->

<?php
get_footer();
