<?php get_header(); ?>

<div class="content">

<main class="page page-blog">
  <section class="page-header">
    <h1>Insights & Updates</h1>
    <p>Articles on strategy, development, and support for growing businesses.</p>
  </section>

  <section class="blog-list">
    <?php
    if ( have_posts() ) :
      while ( have_posts() ) : the_post(); ?>
        <article <?php post_class('blog-item'); ?>>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p class="meta">Published on <?php echo get_the_date(); ?></p>
          <div class="excerpt">
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile;
    else :
      echo '<p>No posts found.</p>';
    endif;
    ?>
  </section>
</main>

</div>

<?php get_footer(); ?>