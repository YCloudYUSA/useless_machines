<?php

/**
 * @file
 * Post update functions for the bartik useless machine.
 */

/**
 * Uninstall the bartik theme.
 *
 * The name differs from the 2.x bartik_post_update_uninstall(): that function
 * used the module installer, which cannot uninstall a theme, and Drupal
 * records its name as run, so it would never run again on those sites.
 */
function bartik_post_update_uninstall_theme() {
  \Drupal::service('theme_installer')->uninstall(['bartik']);
}
