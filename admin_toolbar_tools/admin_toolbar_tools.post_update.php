<?php

/**
 * @file
 * Post update functions for the admin_toolbar_tools useless machine.
 */

/**
 * Uninstall me.
 */
function admin_toolbar_tools_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['admin_toolbar_tools']);
}
