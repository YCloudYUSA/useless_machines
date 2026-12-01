<?php

/**
 * @file
 * Post update functions for the openy_tour useless machine.
 */

/**
 * Uninstall me.
 */
function openy_tour_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['openy_tour']);
}
