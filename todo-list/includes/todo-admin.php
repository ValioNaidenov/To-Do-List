<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Todo_List_Admin {
    private $table;
    private $nonce_action = 'todo_list_action';
    private $nonce_name   = 'todo_list_nonce';

    public function __construct() {
        $this->table = Todo_List_Activator::table_name();
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
    }

    public function register_menu() {
        add_menu_page(
            __( 'To-Do List', 'todo-list' ),
            __( 'To-Do List', 'todo-list' ),
            'manage_options',
            'todo-list',
            [ $this, 'render_page' ],
            'dashicons-list-view',
            26
        );
    }

    public function enqueue( $hook ) {
        if ( $hook !== 'toplevel_page_todo-list' ) return;
        wp_enqueue_style( 'todo-list-admin', TODO_LIST_URL . 'assets/admin.css', [], TODO_LIST_VERSION );
    }

        public function render_page() {
            if ( ! current_user_can( 'manage_options' ) ) {
                wp_die( __( 'You do not have permission to access this page.', 'todo-list' ) );
            }

            $action    = isset($_POST['todo_action']) ? sanitize_key($_POST['todo_action']) : '';
            $edit_id   = isset($_GET['edit']) ? absint($_GET['edit']) : 0;
            $delete_id = isset($_GET['delete']) ? absint($_GET['delete']) : 0;

        
            if ( ! empty( $action ) ) {
                $this->handle_post_action( $action );
            }

         
            if ( $delete_id && isset($_GET[$this->nonce_name]) && wp_verify_nonce( $_GET[$this->nonce_name], $this->nonce_action ) ) {
                $this->delete_task( $delete_id );
                echo '<div class="notice notice-success"><p>' . esc_html__( 'Task deleted.', 'todo-list' ) . '</p></div>';
            }

         
        $tasks = $this->get_tasks();

        echo '<div class="wrap todo-list-admin">';
        echo '<h1>' . esc_html__( 'To-Do List', 'todo-list' ) . '</h1>';

        
        $task = [ 'id' => 0, 'title' => '', 'description' => '' ];
        if ( $edit_id ) {
            $t = $this->get_task( $edit_id );
            if ( $t ) { $task = $t; }
        }

        $this->render_form( $task );
        $this->render_table( $tasks );
        echo '</div>';
    }

    private function handle_post_action( $action ) {
        if ( ! isset($_POST[$this->nonce_name]) || ! wp_verify_nonce( $_POST[$this->nonce_name], $this->nonce_action ) ) {
            echo '<div class="notice notice-error"><p>' . esc_html__( 'Invalid request.', 'todo-list' ) . '</p></div>';
            return;
        }

        $title = isset($_POST['title']) ? sanitize_text_field( wp_unslash($_POST['title']) ) : '';
        $desc  = isset($_POST['description']) ? wp_kses_post( wp_unslash($_POST['description']) ) : '';

        if ( $action === 'create' ) {
            $this->create_task( $title, $desc );
            echo '<div class="notice notice-success"><p>' . esc_html__( 'Task added.', 'todo-list' ) . '</p></div>';
        } elseif ( $action === 'update' ) {
            $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
            $this->update_task( $id, $title, $desc );
            echo '<div class="notice notice-success"><p>' . esc_html__( 'Task updated.', 'todo-list' ) . '</p></div>';
        }
    }

     private function render_form( $task ) {
        $is_edit = ! empty( $task['id'] );
        ?>
         <div class="card">
            <h2><?php echo $is_edit ? esc_html__('Edit Task', 'todo-list') : esc_html__('Add New Task', 'todo-list'); ?></h2>
            <form method="post">
                <?php wp_nonce_field( $this->nonce_action, $this->nonce_name ); ?>
                <input type="hidden" name="todo_action" value="<?php echo $is_edit ? 'update' : 'create'; ?>">
                <?php if ( $is_edit ) : ?>
                      <input type="hidden" name="id" value="<?php echo esc_attr( $task['id'] ); ?>">
                <?php endif; ?>

                <table class="form-table">
                    <tr>
                        <th><label for="title"><?php esc_html_e('Title', 'todo-list'); ?></label></th>
                        <td><input name="title" id="title" type="text" class="regular-text" required value="<?php echo esc_attr( $task['title'] ); ?>"></td>
                    </tr>
                        <tr>
                        <th><label for="description"><?php esc_html_e('Description', 'todo-list'); ?></label></th>
                        <td>
                            <textarea name="description" id="description" class="large-text" rows="4"><?php echo esc_textarea( $task['description'] ); ?></textarea>
                        </td>
                        </tr>
                </table>

                    <?php submit_button( $is_edit ? __( 'Update Task', 'todo-list' ) : __( 'Add Task', 'todo-list' ) ); ?>
            </form>
        </div>
        <?php
    }

        private function render_table( $tasks ) {
        ?>
        <h2><?php esc_html_e('Tasks', 'todo-list'); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('ID', 'todo-list'); ?></th>
                    <th><?php esc_html_e('Title', 'todo-list'); ?></th>
                    <th><?php esc_html_e('Description', 'todo-list'); ?></th>
                    <th><?php esc_html_e('Created', 'todo-list'); ?></th>
                    <th><?php esc_html_e('Updated', 'todo-list'); ?></th>
                    <th><?php esc_html_e('Actions', 'todo-list'); ?></th>
                </tr>
            </thead>
            <tbody>
                    <?php if ( ! empty( $tasks ) ) : foreach ( $tasks as $t ) : ?>
                    <tr>
                        <td><?php echo (int) $t['id']; ?></td>
                        <td><strong><?php echo esc_html( $t['title'] ); ?></strong></td>
                        <td><?php echo wp_kses_post( wpautop( $t['description'] ) ); ?></td>
                        <td><?php echo esc_html( $t['created_at'] ); ?></td>
                        <td><?php echo esc_html( $t['updated_at'] ); ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=todo-list&edit=' . (int) $t['id'] ) ); ?>"><?php esc_html_e('Edit', 'todo-list'); ?></a>
                            <?php $del_url = wp_nonce_url( admin_url( 'admin.php?page=todo-list&delete=' . (int) $t['id'] ), $this->nonce_action, $this->nonce_name ); ?>
                            <a class="button button-small button-link-delete" href="<?php echo esc_url( $del_url ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this task?', 'todo-list' ) ); ?>');"><?php esc_html_e('Delete', 'todo-list'); ?></a>
                        </td>
                    </tr>
                    <?php endforeach; else : ?>
                    <tr><td colspan="6"><?php esc_html_e('No tasks yet.', 'todo-list'); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php
    }

    // CRUD  
    private function create_task( $title, $desc ) {
        global $wpdb;
        $wpdb->insert( $this->table, [
            'title'      => $title,
            'description'=> $desc,
            'created_at' => current_time( 'mysql' ),
            'updated_at' => current_time( 'mysql' ),
        ], [ '%s', '%s', '%s', '%s' ] );
    }

    private function update_task( $id, $title, $desc ) {
        global $wpdb;
        if ( ! $id ) return;
        $wpdb->update( $this->table, [
            'title'      => $title,
            'description'=> $desc,
            'updated_at' => current_time( 'mysql' ),
        ], [ 'id' => $id ], [ '%s', '%s', '%s' ], [ '%d' ] );
    }

    private function delete_task( $id ) {
        global $wpdb;
        $wpdb->delete( $this->table, [ 'id' => $id ], [ '%d' ] );
    }

    private function get_task( $id ) {
        global $wpdb;
        $sql = $wpdb->prepare( "SELECT * FROM {$this->table} WHERE id = %d", $id );
        return $wpdb->get_row( $sql, ARRAY_A );
    }

    private function get_tasks() {
        global $wpdb;
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $wpdb->get_results( $sql, ARRAY_A );
    }
}
