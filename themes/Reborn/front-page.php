<?php get_header(); ?>
<main class="main">
  <section class="main-visual">
    <div>
      <p class="fade-in">住まいを、もう一度。</p>
      <p class="fade-in">Reimagining your home</p>
    </div>
  </section>
      
  <section class="feature">
    <h1>Rebornの特徴</h1>
    <div class="feature-contents">
      <h2>理想の住まいづくりを、もっと身近に。</h2>
      <h3>お客様一人ひとりの想いに寄り添い、リフォームの計画から施工会社との出会い、工事後のサポートまで一貫してお手伝いします。</h3>
      <ul>
        <li class="js-fade">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/living.png" alt="リビングの画像">
          <h3><span class="accent">01.</span> 暮らしの悩みに寄り添う提案力</h3>
          <p>工事を売るのではなく、暮らしの悩みを解決することを大切にしています。お客様自身も気づいていない希望までくみ取り、理想の住まいづくりをサポートします。</p>
        </li>
        <li class="js-fade">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/tool.png" alt="木工作業台の工具の画像">
          <h3><span class="accent">02.</span> 専門職人との連携による柔軟な対応</h3>
          <p>大工・内装・水道・電気・塗装など、それぞれの専門業者と連携。お客様の相談窓口を一本化し、工事内容に合った施工体制を整えます。</p>
        </li>
        <li class="js-fade">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/house-model.png" alt="家模型の画像">
          <h3><span class="accent">03.</span> 工事後も続く住まいのパートナー</h3>
          <p>施工後の困りごとや将来のリフォームまで、いつでも気軽にご相談いただけます。工事を一度きりの取引とせず、長くお付き合いできる関係を大切にしています。</p>
        </li>
      </ul>
    </div> 
  </section>

  <section class="flow">
    <h1>ご利用の流れ</h1>
    <h3>Rebornでは、このような流れでリフォームの相談を進めていきます。</h3>
    <ul>
      <li class="js-fade">
        <h3><span class="accent">1</span>ご相談</h3>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/consultation.png" alt="お問い合わせをしている画像">
        <p>LINE・お電話・メールなどで、まずはお気軽にご相談ください。</p>
      </li>
      <div class="arrow arrow-right"></div>
      <li class="js-fade">
        <h3><span class="accent">2</span>現地調査</h3>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/investigation.png" alt="現地調査の画像">
        <p>実際にお住まいを拝見し、現状を確認させていただきます。</p>
      </li>
      <div class="arrow arrow-right"></div>
      <li class="js-fade">
        <h3><span class="accent">3</span>ご提案・お見積り</h3>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/estimate.png" alt="お見積中の画像">
        <p>ご希望やご予算に合わせて、最適なプランをご提案。お見積もりも無料です。</p>
      </li>
      <div class="arrow arrow-right"></div>
      <li class="js-fade">
        <h3><span class="accent">4</span>ご契約</h3>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/contract.png" alt="契約中の画像">
        <p>内容にご納得いただけたうえで、正式にご契約となります。</p>
      </li>
      <div class="arrow arrow-right"></div>
      <li class="js-fade">
        <h3><span class="accent">5</span>工事・完成</h3>
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/completed.png" alt="工事完成イメージ">
        <p>経験豊富な職人が丁寧に工事を行い、理想の住まいを実現します。</p>
      </li>
    </ul>
    <div class="target-area">
      <h3>対応エリア</h3>
      <div class="area-detail js-fade">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/nagasaki.png" alt="長崎の地図">
        <p><span class="accent">長崎市・時津町・長与町・西海市・諫早市・大村市</span>を中心に対応しております。その他の地域もお気軽にご相談ください。</p>
      </div>
    </div>
  </section>

  <section class="news">
    <h1>お知らせ</h1>
    <?php
      $reborn_args = array(
        'post_type'      => 'post',
        'posts_per_page' => 4,
        'tax_query'      => array(
          array(
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => array( 'news' ),
          ),
        ),
      );
      $reborn_news_query = new WP_Query($reborn_args);
      if($reborn_news_query->have_posts()):
    ?>
      <dl class="news-list">
        <?php
          while($reborn_news_query->have_posts()):
            $reborn_news_query->the_post();
        ?>
        <?php get_template_part('template-parts/loop', 'post'); ?>
        <?php
          endwhile;
          wp_reset_postdata();
        ?>
      </dl>
    <?php endif; ?>
    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home.png" alt="家の絵の画像">
  </section>
</main>
<?php get_footer(); ?>