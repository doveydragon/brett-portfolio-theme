<?php

function brett_portfolio_enqueue_assets() {
  wp_enqueue_style(
    'brett-portfolio-style',
    get_stylesheet_uri(),
    array(),
    wp_get_theme()->get('Version')
  );
}
add_action('wp_enqueue_scripts', 'brett_portfolio_enqueue_assets');

function brett_register_projects_post_type() {

  $labels = array(
    'name'               => 'Projects',
    'singular_name'      => 'Project',
    'add_new'            => 'Add New',
    'add_new_item'       => 'Add New Project',
    'edit_item'          => 'Edit Project',
    'new_item'           => 'New Project',
    'view_item'          => 'View Project',
    'search_items'       => 'Search Projects',
    'not_found'          => 'No projects found',
    'not_found_in_trash' => 'No projects found in Trash',
    'menu_name'          => 'Projects'
  );

  $args = array(
    'labels'        => $labels,
    'public'        => true,
    'menu_position' => 5,
    'menu_icon'     => 'dashicons-portfolio',
    'supports'      => array('title', 'editor', 'excerpt'),
    'has_archive'   => true,
    'rewrite'       => array('slug' => 'projects'),
    'show_in_rest'  => true
  );

  register_post_type('project', $args);
}
add_action('init', 'brett_register_projects_post_type');

function brett_add_project_meta_boxes() {
  add_meta_box(
    'project_details',
    'Project Details',
    'brett_render_project_meta_box',
    'project',
    'normal',
    'high'
  );
}
add_action('add_meta_boxes', 'brett_add_project_meta_boxes');

function brett_render_project_meta_box($post) {
  wp_nonce_field('brett_save_project_details', 'brett_project_nonce');

  $problem = get_post_meta($post->ID, '_project_problem', true);
  $constraints = get_post_meta($post->ID, '_project_constraints', true);
  $approach = get_post_meta($post->ID, '_project_approach', true);
  $outcome = get_post_meta($post->ID, '_project_outcome', true);
  ?>

  <p>
    <label><strong>Problem</strong></label><br>
    <textarea name="project_problem" rows="4" style="width:100%;"><?php echo esc_textarea($problem); ?></textarea>
  </p>

  <p>
    <label><strong>Constraints</strong></label><br>
    <textarea name="project_constraints" rows="4" style="width:100%;"><?php echo esc_textarea($constraints); ?></textarea>
  </p>

  <p>
    <label><strong>Approach</strong></label><br>
    <textarea name="project_approach" rows="4" style="width:100%;"><?php echo esc_textarea($approach); ?></textarea>
  </p>

  <p>
    <label><strong>Outcome</strong></label><br>
    <textarea name="project_outcome" rows="4" style="width:100%;"><?php echo esc_textarea($outcome); ?></textarea>
  </p>

  <?php
}

function brett_save_project_meta($post_id) {

  if (!isset($_POST['brett_project_nonce'])) {
    return;
  }

  if (!wp_verify_nonce($_POST['brett_project_nonce'], 'brett_save_project_details')) {
    return;
  }

  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }

  if (!current_user_can('edit_post', $post_id)) {
    return;
  }

  if (isset($_POST['project_problem'])) {
    update_post_meta($post_id, '_project_problem', sanitize_textarea_field($_POST['project_problem']));
  }

  if (isset($_POST['project_constraints'])) {
    update_post_meta($post_id, '_project_constraints', sanitize_textarea_field($_POST['project_constraints']));
  }

  if (isset($_POST['project_approach'])) {
    update_post_meta($post_id, '_project_approach', sanitize_textarea_field($_POST['project_approach']));
  }

  if (isset($_POST['project_outcome'])) {
    update_post_meta($post_id, '_project_outcome', sanitize_textarea_field($_POST['project_outcome']));
  }
}
add_action('save_post_project', 'brett_save_project_meta');

function brett_register_menus() {
  register_nav_menus(array(
    'primary' => 'Primary Navigation'
  ));
}
add_action('after_setup_theme', 'brett_register_menus');

