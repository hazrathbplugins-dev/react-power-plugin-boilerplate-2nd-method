<?php
/**
 * Plugin Name: My React Plugin
 * Description: A WordPress plugin with a modern React dashboard.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPLv2 or later
 * Text Domain: Hazrath Ali
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Function to add the admin menu page
function my_react_plugin_add_admin_menu() {
    add_menu_page(
        'My React Dashboard', // Page title
        'React Dashboard',    // Menu title
        'manage_options',     // Capability
        'my-react-plugin',    // Menu slug
        'my_react_plugin_render_admin_page', // Callback function to render the page
        'dashicons-align-wide' // Icon
    );
}
add_action('admin_menu', 'my_react_plugin_add_admin_menu');

// Callback function to render the HTML container for our React app
function my_react_plugin_render_admin_page() {
    ?>
    <div id="my-react-plugin-dashboard"></div>
    <?php
}

// Enqueue our React application scripts and styles
function my_react_plugin_enqueue_assets() {
    // Check if we are on our plugin's admin page before enqueuing
    $screen = get_current_screen();
    if ($screen->id !== 'toplevel_page_my-react-plugin') {
        return;
    }

    // Get the asset file created by wp-scripts
    $asset_file_path = plugin_dir_path(__FILE__) . 'build/index.asset.php';
    if (!file_exists($asset_file_path)) {
        return;
    }
    $asset_file = include $asset_file_path;

    // Enqueue the main JavaScript file
    wp_enqueue_script(
        'my-react-plugin-script',
        plugins_url('build/index.js', __FILE__),
        $asset_file['dependencies'],
        $asset_file['version'],
        true // Load in the footer
    );

    // Enqueue the CSS file
    wp_enqueue_style(
        'my-react-plugin-style',
        plugins_url('build/index.css', __FILE__),
        array(),
        $asset_file['version']
    );
}
add_action('admin_enqueue_scripts', 'my_react_plugin_enqueue_assets');