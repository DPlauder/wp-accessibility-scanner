<?php
class WPA_Scanner_Rest {

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes() {
        register_rest_route('wpa-scanner/v1', '/scan', [
            'methods' => 'POST',
            'callback' => [$this, 'run_scan'],
            'permission_callback' => function() {
                return current_user_can('manage_options');
            }
        ]);
    }

    public function run_scan($request) {

        $site_url = home_url();
        
        // HTML der Seite abrufen
        $html = wp_remote_retrieve_body( wp_remote_get($site_url) );

        // Ergebnisse-Placeholder
        $results = [
            'missing_alt'      => [],
            'low_contrast'     => [],
            'invalid_aria'     => [],
            'heading_issues'   => [],
            'keyboard_traps'   => []
        ];

        // → Übergabe an JS-Scanner oder interne PHP-Analyse
        // Basiskonzept: JS macht DOM-Scan auf Frontend-Seite.
        
        return $results;
    }
}

new WPA_Scanner_Rest();
