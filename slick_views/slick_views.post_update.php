<?php

/**
 * @file
 * Post update functions for the slick_views useless machine.
 */

/**
 * Uninstall me.
 */
function slick_views_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['slick_views']);
}
