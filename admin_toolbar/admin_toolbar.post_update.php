<?php

/**
 * @file
 * Post update functions for the admin_toolbar useless machine.
 */

/**
 * Uninstall me.
 */
function admin_toolbar_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['admin_toolbar']);
}
