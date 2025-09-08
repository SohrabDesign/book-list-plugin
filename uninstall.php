<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * This file removes the custom database table created by the plugin.
 */

// If uninstall not called from WordPress, exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'books';

// Drop the custom database table
$wpdb->query("DROP TABLE IF EXISTS {$table_name}");