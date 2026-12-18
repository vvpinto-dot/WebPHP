<?php if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) : ?>
<footer>
  <a class="brand footer-brand" href="<?php echo esc_url(home_url('/')); ?>">
    <span>OTRA</span>
    <span>LATITUD</span>
  </a>
  <p>Bilbao · España</p>
  <p>© <span id="year"></span> Vito Pinto H.</p>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>