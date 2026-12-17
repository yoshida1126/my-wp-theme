<aside>
  <?php if(is_archive()): ?>
    <div class="archive-aside">
      <h2 class="archive-title">月別アーカイブ</h2>
      <ul>
        <?php
          wp_get_archives([
            'type'            => 'monthly',
            'limit'           => 10,
            'show_post_count' => true,
          ]);
        ?>
      </ul>
    </div>
  <?php else: ?>
    <?php
      $categories = get_the_category();
      if ( ! empty( $categories ) ) :
	      $cat_name = $categories[0]->name;
    ?>
      <h2><?php echo esc_html( $cat_name ); ?>の新着記事</h2>
    <?php endif; ?>
    <ul>
      <?php
        $categories = get_the_category();
        $cat_ids = ! empty( $categories ) ? wp_list_pluck( $categories, 'term_id' ) : array();

        $reborn_args = array(
	        'post_type'      => 'post',
	        'posts_per_page' => 4,
	        'category__in'   => $cat_ids,
	        'post__not_in'   => array( get_the_ID() ),
        );
        $reborn_news_query = new WP_Query($reborn_args);
        if($reborn_news_query->have_posts()):
      ?>
        <?php
          while($reborn_news_query->have_posts()):
            $reborn_news_query->the_post();
        ?>
          <li>
            <a href="<?php the_permalink(); ?>">
              <div class="meta">
                <p><?php echo get_the_date(); ?></p>
              </div>
              <p><?php the_title(); ?></p>
            </a>
          </li>
        <?php 
          endwhile;
          wp_reset_postdata();
        ?>
      <?php endif; ?>
    </ul>
    <div class="archive-aside">
      <h2 class="archive-title">月別アーカイブ</h2>
      <ul>
        <?php
          wp_get_archives([
            'type'            => 'monthly',
            'limit'           => 10,
            'show_post_count' => true,
          ]);
        ?>
      </ul>
    </div>
  <?php endif; ?>
</aside>