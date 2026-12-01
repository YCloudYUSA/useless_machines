<?php

/**
 * @file
 * Post update functions for the vem_migrate_oembed useless machine.
 */

/**
 * Uninstall me.
 */
function vem_migrate_oembed_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['vem_migrate_oembed']);
}
