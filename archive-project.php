<?php get_header(); ?>

<main class="container">
  <header>
    <h1>Projects</h1>
    <p>Selected systems and technical work.</p>
  </header>

  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article class="card">
        <h2>
          <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
          </a>
        </h2>
        <?php if (has_excerpt()) : ?>
          <div class="excerpt"><?php the_excerpt(); ?></div>
        <?php endif; ?>
      </article>
    <?php endwhile; ?>
  <?php else : ?>
    <p>No projects found.</p>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
