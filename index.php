<?php get_header(); ?>

<main class="container">
  <h1>Brett Portfolio</h1>
  <p>If you can see this, the custom theme is active.</p>

  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article class="card">
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="meta"><?php echo esc_html(get_the_date()); ?></div>
        <div class="excerpt"><?php the_excerpt(); ?></div>
      </article>
    <?php endwhile; ?>

    <nav class="pagination">
      <div><?php previous_posts_link('Newer'); ?></div>
      <div><?php next_posts_link('Older'); ?></div>
    </nav>
  <?php else : ?>
    <p>No posts found.</p>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
