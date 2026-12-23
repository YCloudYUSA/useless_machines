<?php

/**
 * @file
 * Post update functions for the history useless machine.
 */

/**
 * Uninstall me.
 */
function history_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['history']);
}
