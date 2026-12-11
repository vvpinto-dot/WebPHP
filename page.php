<?php get_header(); ?>
<main id="contenido" class="page-content">
  <?php while (have_posts()) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="section-heading">
        <p class="section-index">Otra Latitud</p>
        <h1><?php the_title(); ?></h1>
      </header>
      <div class="page-body">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>