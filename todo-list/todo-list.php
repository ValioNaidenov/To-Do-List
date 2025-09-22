<?php
/**
 * Plugin Name: To-Do List
 * Description: To-Do list with admin CRUD, shortcode, and Gutenberg block.
 * Version: 1.0.0
 * Author: Valentin Naidenov
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }


define( 'TODO_LIST_VERSION', '1.0.0' );
define( 'TODO_LIST_DIR', plugin_dir_path( __FILE__ ) );
define( 'TODO_LIST_URL', plugin_dir_url( __FILE__ ) );


require_once TODO_LIST_DIR . 'includes/todo-activator.php';
require_once TODO_LIST_DIR . 'includes/todo-admin.php';
require_once TODO_LIST_DIR . 'includes/todo-frontend.php';
require_once TODO_LIST_DIR . 'includes/todo-block.php';

// Activation: create DB table
register_activation_hook( __FILE__, [ 'Todo_List_Activator', 'activate' ] );

// Bootstrap
add_action( 'plugins_loaded', function() {
    if ( is_admin() ) {
        new Todo_List_Admin();
    }
    new Todo_List_Frontend();
    new Todo_List_Block();
} );
