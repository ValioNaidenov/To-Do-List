<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


class Todo_List_Frontend {
private $table;


    public function __construct() {
     $this->table = Todo_List_Activator::table_name();
    add_shortcode( 'todo_list', [ $this, 'shortcode' ] );
    add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
    }


    public function enqueue() {
    wp_register_style( 'todo-list-style', TODO_LIST_URL . 'assets/style.css', [], TODO_LIST_VERSION );
    }


    public function shortcode( $atts ) {
     wp_enqueue_style( 'todo-list-style' );
    $tasks = $this->get_tasks();
    ob_start();
    ?>
    <div class="todo-list">
    <?php if ( ! empty( $tasks ) ) : ?>
    <ul class="todo-items">
    <?php foreach ( $tasks as $t ) : ?>
    <li class="todo-item">
    <h3 class="todo-title"><?php echo esc_html( $t['title'] ); ?></h3>
    <?php if ( ! empty( $t['description'] ) ) : ?>
    <div class="todo-desc"><?php echo wp_kses_post( wpautop( $t['description'] ) ); ?></div>
    <?php endif; ?>
    <small class="todo-meta"><?php echo esc_html( sprintf( __( 'Updated on %s', 'todo-list' ), date_i18n( get_option('date_format') . ' ' . get_option('time_format'), strtotime( $t['updated_at'] ) ) ) ); ?></small>
    </li>
    <?php endforeach; ?>
    </ul>
    <?php else : ?>
    <p class="todo-empty"><?php esc_html_e( 'No tasks yet.', 'todo-list' ); ?></p>
    <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
    }


    private function get_tasks() {
    global $wpdb;
    $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
    return $wpdb->get_results( $sql, ARRAY_A );
        }
    }