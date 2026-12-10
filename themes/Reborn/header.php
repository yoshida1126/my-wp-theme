<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="viewport" content="width=device-width, user-scalable=no">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header id="header">
      <h1 class="header-logo">
        <a href="<?php echo esc_url(home_url()); ?>">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Reborn Nagasakiロゴデザイン.png" alt="<?php bloginfo('name'); ?>">
        </a>
      </h1>
      <nav class="nav-pc">
        <?php
          wp_nav_menu(
            array(
              'theme_location' => 'main-menu',
            )
          );
        ?>
      </nav>
      <div class="sns-links">
        <ul>
          <li><a href="https://lin.ee/pSCtpiB"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/LINEアイコン.png" alt="LINEアイコン"></a></li>
          <li><a href="https://www.instagram.com/reborn_nagasaki"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Instagramアイコン.png" alt="Instagramアイコン"></a></li>
        </ul>
      </div>

      <nav class="nav-sp">
        <?php
          wp_nav_menu(
            array(
              'theme_location' => 'main-menu',
            )
          );
        ?>
        <div class="sp-sns-links">
          <ul>
            <li><a href="https://lin.ee/pSCtpiB"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/LINEアイコン.png" alt="LINEアイコン"></a></li>
            <li><a href="https://www.instagram.com/reborn_nagasaki"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Instagramアイコン.png" alt="Instagramアイコン"></a></li>
          </ul>
        </div>
      </nav>
      <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </header>
    <?php if(!is_front_page()): ?>
      <?php if(function_exists('bcn_display')): ?>
        <nav class="breadCrumb" typeof="BreadcrumbList" vocab="http://schema.org/" aria-label="現在のページ">
          <?php bcn_display(); ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>