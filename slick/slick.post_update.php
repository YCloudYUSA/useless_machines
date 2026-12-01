<?php

/**
 * @file
 * Post update functions for the slick useless machine.
 */

/**
 * Uninstall me.
 */
function slick_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['slick']);
}
