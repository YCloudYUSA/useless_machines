<?php

/**
 * @file
 * Post update functions for the jquery_ui_tabs useless machine.
 */

/**
 * Uninstall me.
 */
function jquery_ui_tabs_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['jquery_ui_tabs']);
}
