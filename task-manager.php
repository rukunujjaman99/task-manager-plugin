<?php
/**
 * Plugin Name: Task Manager
 * Plugin URI: 
 * Description: A simple WordPress plugin to add and view tasks from the admin dashboard.
 * Version: 1.0.0
 * Author: Rukunujjaman
 * Author URI:
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Add admin menu
 */
function tm_add_admin_menu() {
    add_menu_page(
        'Task Manager',
        'Task Manager',
        'manage_options',
        'task-manager',
        'tm_task_manager_page',
        'dashicons-list-view',
        20
    );
}
add_action( 'admin_menu', 'tm_add_admin_menu' );

/**
 * Get tasks from options
 */
function tm_get_tasks() {
    return get_option( 'tm_tasks', array() );
}

/**
 * Save task
 */
function tm_save_task( $title, $status ) {
    $tasks   = tm_get_tasks();
    $tasks[] = array(
        'title'  => sanitize_text_field( $title ),
        'status' => sanitize_text_field( $status ),
    );

    update_option( 'tm_tasks', $tasks );
}

/**
 * Admin page content
 */
function tm_task_manager_page() {

    // Handle form submission
    if ( isset( $_POST['tm_submit_task'] ) && check_admin_referer( 'tm_add_task_nonce' ) ) {

        if ( ! empty( $_POST['task_title'] ) ) {
            tm_save_task( $_POST['task_title'], $_POST['task_status'] );
            echo '<div class="updated notice"><p>Task added successfully!</p></div>';
        }
    }

    $tasks = tm_get_tasks();
    ?>

    <div class="wrap">
        <h1>Task Manager</h1>

        <h2>Add New Task</h2>
        <form method="post">
            <?php wp_nonce_field( 'tm_add_task_nonce' ); ?>

            <table class="form-table">
                <tr>
                    <th><label for="task_title">Task Title</label></th>
                    <td>
                        <input type="text" name="task_title" id="task_title" class="regular-text" required>
                    </td>
                </tr>

                <tr>
                    <th><label for="task_status">Task Status</label></th>
                    <td>
                        <select name="task_status" id="task_status">
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Add Task', 'primary', 'tm_submit_task' ); ?>
        </form>

        <hr>

        <h2>Task List</h2>

        <table class="widefat fixed striped">
            <thead>
                <tr>
                    <th>Task Title</th>
                    <th>Task Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $tasks ) ) : ?>
                    <?php foreach ( $tasks as $task ) : ?>
                        <tr>
                            <td><?php echo esc_html( $task['title'] ); ?></td>
                            <td><?php echo esc_html( $task['status'] ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="2">No tasks found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php
}
