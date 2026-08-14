<?php
/**
 * メインテンプレート（フォールバック用）
 * front-page.php が優先されるため、通常のトップページ表示では使われない
 */

get_header();
?>

  <div class="site-content" style="padding: 60px 20px; max-width: 960px; margin: 0 auto;">
    <?php if ( have_posts() ) : ?>
      <?php
      while ( have_posts() ) :
        the_post();
        ?>
        <article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <div><?php the_excerpt(); ?></div>
        </article>
      <?php endwhile; ?>

      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p><?php esc_html_e( '記事が見つかりませんでした。', 'lumiere-salon' ); ?></p>
    <?php endif; ?>
  </div>

<?php
get_footer();
