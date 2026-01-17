<?php get_header(); ?>

<main class="container">
  <?php while (have_posts()) : the_post(); ?>

    <article>

      <header>
        <h1><?php the_title(); ?></h1>
      </header>

      <?php
      $problem = get_post_meta(get_the_ID(), '_project_problem', true);
      $constraints = get_post_meta(get_the_ID(), '_project_constraints', true);
      $approach = get_post_meta(get_the_ID(), '_project_approach', true);
      $outcome = get_post_meta(get_the_ID(), '_project_outcome', true);
      ?>

      <?php if ($problem) : ?>
        <section>
          <h2>Problem</h2>
          <p><?php echo esc_html($problem); ?></p>
        </section>
      <?php endif; ?>

      <?php if ($constraints) : ?>
        <section>
          <h2>Constraints</h2>
          <p><?php echo esc_html($constraints); ?></p>
        </section>
      <?php endif; ?>

      <?php if ($approach) : ?>
        <section>
          <h2>Approach</h2>
          <p><?php echo esc_html($approach); ?></p>
        </section>
      <?php endif; ?>

      <?php if ($outcome) : ?>
        <section>
          <h2>Outcome</h2>
          <p><?php echo esc_html($outcome); ?></p>
        </section>
      <?php endif; ?>

    </article>

  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
