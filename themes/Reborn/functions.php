<?php
  function reborn_nagasaki_theme_setup() {
    add_theme_support('title_tag');
    add_theme_support('post-thumbnails');
    register_nav_menus( array (
        'main-menu' => 'メインメニュー',
        'footer-menu' => 'フッターメニュー',
    ));
  }

  add_action('after_setup_theme', 'reborn_nagasaki_theme_setup');

  function reborn_nagasaki_enqueue_scripts() {
    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'reborn-nagasaki-theme-common',
        get_template_directory_uri().'/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );

    wp_enqueue_style(
        'googlefonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Zen+Maru+Gothic:wght@400;500;700&family=Zen+Old+Mincho:wght@400;500;600;700&display=swap',
        array(),
        '1.0.0'
    );

    wp_enqueue_style(
        'reset-css',
        'https://cdn.jsdelivr.net/npm/destyle.css@1.0.15/destyle.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_style(
        'reborn-nagasaki-theme-styles',
        get_template_directory_uri().'/assets/css/style.css',
        array(),
        '1.0.0'
    );
  }

  add_action('wp_enqueue_scripts', 'reborn_nagasaki_enqueue_scripts');

  function add_custom_nav_link_class( $atts, $item, $args, $depth ) {
    $class = 'underline-fade-up';

    if ( isset( $atts['class'] ) ) {
        $atts['class'] .= ' ' . $class;
    } else {
        $atts['class'] = $class;
    }

    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'add_custom_nav_link_class', 10, 4 );

function add_page_slug_body_class( $classes ) {
    if ( is_page() ) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }
    return $classes;
}
add_filter( 'body_class', 'add_page_slug_body_class' );

function custom_archives_link($link_html) {
    $link_html = preg_replace( '/<\/a>\s*(&nbsp;)\((\d+)\)/', '<span class="post-count"> ($2)</span></a>', $link_html );
    return $link_html;
}

add_filter( 'get_archives_link', 'custom_archives_link' );