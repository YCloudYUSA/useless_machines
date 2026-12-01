<?php

/**
 * @file
 * Post update functions for the video_embed_wysiwyg useless machine.
 */

/**
 * Uninstall me.
 */
function video_embed_wysiwyg_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['video_embed_wysiwyg']);
}
