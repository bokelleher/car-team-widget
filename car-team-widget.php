<?php
/**
 * Plugin Name: Church Team Widget for CAR
 * Description: Elementor widget for displaying team members and church staff. Works with Church Attendance Reports and Church Directory plugins.
 * Version: 1.0.0
 * Author: Bo Kelleher
 * Author URI: https://github.com/bokelleher
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: car-team-widget
 * Domain Path: /languages
 * Requires Plugins: elementor
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

// Main plugin class
final class CAR_Team_Widget_Extension {
    
    private static $_instance = null;
    
    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }
    
    public function __construct() {
        add_action('plugins_loaded', [$this, 'init']);
    }
    
    public function init() {
        // Check if Elementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_elementor']);
            return;
        }
        
        // Register Widget
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
    }
    
    public function admin_notice_missing_elementor() {
        echo '<div class="notice notice-warning is-dismissible"><p>Church Team Widget for CAR requires Elementor to be installed and activated.</p></div>';
    }
    
    public function register_widgets($widgets_manager) {
        // Only load if Elementor's Widget_Base class exists
        if (!class_exists('\Elementor\Widget_Base')) {
            return;
        }
        
        require_once(__DIR__ . '/team-widget.php');
        $widgets_manager->register(new \CAR_Team_Widget());
    }
}

CAR_Team_Widget_Extension::instance();