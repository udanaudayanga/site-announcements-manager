<?php
/**
 * Plugin Name: Site Announcements Manager
 * Plugin URI: https://udana.lk/site-announcements-manager
 * Description: Create and manage site-wide announcements and display them on the frontend.
 * Version: 1.0.0
 * Author: Udana Udayanga
 * Author URI: https://udana.lk/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: site-announcements-manager
 * Domain Path: /languages
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

require_once plugin_dir_path( __FILE__ ) . 'includes/post-types/class-sam-announcement-post-type.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/meta/class-sam-announcement-dates.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/meta/class-sam-announcement-metabox.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/helpers/class-sam-announcement-visibility.php';