<?php

/**
 * @file
 * Post update functions for the blazy_ui useless machine.
 */

/**
 * Uninstall me.
 */
function blazy_ui_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['blazy_ui']);
}
