<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


class Todo_List_Block {
public function __construct() {
add_action( 'init', [ $this, 'register_block' ] );
}


public function register_block() {
// Register a simple dynamic block that renders the shortcode output
if ( function_exists( 'register_block_type' ) ) {
register_block_type( 'todo/list', [
'api_version' => 2,
'render_callback' => function( $atts, $content, $block ) {
// Reuse the shortcode renderer
return do_shortcode( '[todo_list]' );
},
'attributes' => [],
'style' => 'todo-list-style',
] );
}
}
}