<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#08090a">
  <meta name="description" content="Otra Latitud diseña y articula proyectos colaborativos de cultura, comunicación y tecnología.">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<?php if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('header')) : ?>
<header class="header">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Otra Latitud, inicio">
    <span>OTRA</span>
    <span>LATITUD</span>
  </a>

  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu">
    <span class="sr-only">Abrir menú</span>
    <span aria-hidden="true"></span>
    <span aria-hidden="true"></span>
  </button>

  <nav id="menu" class="menu" aria-label="Navegación principal">
    <a href="<?php echo esc_url(home_url('/#proyectos')); ?>">Proyectos</a>
    <a href="<?php echo esc_url(home_url('/#red')); ?>">Red</a>
    <a href="<?php echo esc_url(home_url('/#vito')); ?>">Vito</a>
    <a href="<?php echo esc_url(home_url('/#archivo')); ?>">Archivo</a>
    <a href="<?php echo esc_url(home_url('/#contacto')); ?>">Contacto</a>
  </nav>
</header>
<?php endif; ?>