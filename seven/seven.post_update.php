<?php

/**
 * @file
 * Post update functions for the seven useless machine.
 */

/**
 * Uninstall the seven theme.
 *
 * The theme installer refuses to uninstall the default or the admin theme, and
 * seven is usually the admin theme. Both are switched to claro first, the
 * admin theme the distribution sets on install.
 */
function seven_post_update_uninstall_theme() {
  $theme_installer = \Drupal::service('theme_installer');
  $theme_installer->install(['claro']);
  $config = \Drupal::configFactory()->getEditable('system.theme');
  foreach (['admin', 'default'] as $key) {
    if ($config->get($key) === 'seven') {
      $config->set($key, 'claro');
    }
  }
  $config->save();
  $theme_installer->uninstall(['seven']);
}
