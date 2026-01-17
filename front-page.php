<?php get_header(); ?>

<main>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-bg"></div>

    <div class="container">
      <h1>Data, automation, and systems that hold up under pressure.</h1>

      <p class="hero-sub">
        I design and build reliable data pipelines and decision systems at the
        intersection of marketing, engineering, and analytics.
      </p>
    </div>
  </section>

  <!-- Main content -->
  <div class="container">

    <section>
      <h2>Selected Projects</h2>

      <?php
      $projects = new WP_Query(array(
        'post_type'      => 'project',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC'
      ));
      ?>

      <?php if ($projects->have_posts()) : ?>
        <div class="projects-grid">
          <?php while ($projects->have_posts()) : $projects->the_post(); ?>
            <article class="card">
              <h3>
                <a href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
              </h3>

              <?php if (has_excerpt()) : ?>
                <div class="excerpt"><?php the_excerpt(); ?></div>
              <?php endif; ?>
            </article>
          <?php endwhile; ?>
        </div>
        <?php wp_reset_postdata(); ?>
      <?php else : ?>
        <p>No projects yet.</p>
      <?php endif; ?>

      <p>
        <a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
          View all projects
        </a>
      </p>
    </section>

  </div>

</main>

<?php get_footer(); ?>

<?php get_footer(); ?>
