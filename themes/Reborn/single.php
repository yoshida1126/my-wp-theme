<?php get_header(); ?>
<div class="l-container">
  <main class="main">
    <?php if(have_posts()): ?>
      <?php
        while(have_posts()) :
          the_post();
      ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <header class="content-header">
            <div class="content-meta">
              <?php the_category(','); ?>
              <?php
                $post_year = get_the_date('Y');
                $post_month = get_the_date('m');
              ?>
              <a href="<?php echo get_month_link($post_year, $post_month); ?>" class="content-meta-date">
                <time datetime="<?php echo get_the_date(); ?>">
                  <?php echo get_the_date(); ?>
                </time>
              </a>
            </div>
            <h1 class="content-title">
              <?php the_title(); ?>
            </h1>
          </header>
          <div class="content-body">
            <?php if(has_post_thumbnail()): ?>
              <div class="content-eyecatch">
                <?php the_post_thumbnail('page_eyecatch'); ?>
              </div>
            <?php endif; ?>
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    <?php endif; ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>