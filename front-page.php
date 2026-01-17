<?php get_header(); ?>

<main class="container">

  <section>
    <h1>Brett Dovey</h1>
    <p>
      I build data driven growth and automation systems that sit between
      marketing, engineering, and analytics.
    </p>
  </section>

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

</main>

<?php get_footer(); ?>
