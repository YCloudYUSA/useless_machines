<?php

/**
 * @file
 * Post update functions for the video_embed_media useless machine.
 */

/**
 * Uninstall me.
 */
function video_embed_media_post_update_uninstall() {
  \Drupal::service('module_installer')->uninstall(['video_embed_media']);
}
