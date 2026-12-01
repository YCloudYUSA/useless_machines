<?php

/**
 * @file
 * Post update functions for the slick_ui useless machine.
 */

/**
 * Uninstall me.
 */
function slick_ui_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['slick_ui']);
}
