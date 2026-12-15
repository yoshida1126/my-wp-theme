<?php get_header(); ?>
<div class="l-container">
  <main class="main">
    <h1>
      <?php if(is_month()): ?>
        <?php echo get_the_date('Y年n月'); ?>
      <?php else: ?>
        <?php single_term_title(); ?>
      <?php endif; ?>
    </h1>
    <ul>
      <?php if(have_posts()): ?>
        <?php
          while(have_posts()) :
          the_post();
        ?>
          <li>
            <a href="<?php the_permalink(); ?>">
              <div class="meta">
                <time datetime="<?php echo get_the_date(); ?>">
                  <?php echo get_the_date(); ?>
                </time>
                <span>
                  <?php
                    $categories = get_the_category();
                    if ( ! empty( $categories ) ) {
                      echo esc_html( $categories[0]->name );
                    }
                  ?>
                </span>
              </div>
              <h2><?php the_title(); ?></h2>
            </a>
          </li>
        <?php endwhile; ?>
      <?php endif; ?>
    </ul>
    <?php
      the_posts_pagination(
        array(
          'mid_size'  => 2,
          'prev_text' => '« 前へ',
          'next_text' => '次へ »',
        )
      );
    ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>