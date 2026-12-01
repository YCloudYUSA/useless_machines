<?php

/**
 * @file
 * Post update functions for the toolbar useless machine.
 */

/**
 * Uninstall me.
 */
function toolbar_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['toolbar']);
}
