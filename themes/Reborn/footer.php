    <footer id="footer">
      <nav class="footer-nav">
        <?php
          wp_nav_menu(
            array(
              'theme_location' => 'footer-menu',
            )
          );
        ?>
      </nav>
      <p>©︎ Reborn Nagasaki Co. All Rights Reserved.</p>
    </footer>
    <?php wp_footer(); ?>
  </body>
</html>