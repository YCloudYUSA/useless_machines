<?php

/**
 * @file
 * Post update functions for the blazy_layout useless machine.
 */

/**
 * Uninstall me.
 */
function blazy_layout_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['blazy_layout']);
}
