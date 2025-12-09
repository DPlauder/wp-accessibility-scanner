<?php
/**
 * Plugin Name: WP Accessibility Scanner
 * Description: Prüft deine Website automatisch auf Barrierefreiheitsprobleme (WCAG 2.2).
 * Version: 0.1.0
 * Author: Dein Name
 */

if (!defined('ABSPATH')) exit;

define('WPA_PATH', plugin_dir_path(__FILE__));

require_once WPA_PATH . 'includes/class-admin-menu.php';
require_once WPA_PATH . 'includes/class-scanner-rest.php';
require_once WPA_PATH . 'includes/class-scanner-results.php';

add_action('init', function(){
    // später für DB-Setup
});

function wpa_enqueue_admin_scripts($hook) {
    if ($hook !== 'toplevel_page_wpa-scanner') return;

    wp_enqueue_script(
        'wpa-admin-app',
        plugin_dir_url(__FILE__) . 'assets/js/admin-app.js',
        ['wp-element', 'wp-api-fetch'],
        true
    );

    wp_localize_script('wpa-admin-app', 'wpaData', [
        'restUrl' => rest_url('wpa-scanner/v1/scan')
    ]);
}
add_action('admin_enqueue_scripts', 'wpa_enqueue_admin_scripts');
