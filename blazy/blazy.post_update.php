<?php

/**
 * @file
 * Post update functions for the blazy useless machine.
 */

/**
 * Uninstall me.
 */
function blazy_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['blazy']);
}
