<?php

/**
 * @file
 * Post update functions for the config_update useless machine.
 */

/**
 * Uninstall me.
 */
function config_update_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['config_update']);
}
