<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


class Todo_List_Activator {
public static function activate() {
global $wpdb;
$table = self::table_name();
$charset_collate = $wpdb->get_charset_collate();


require_once ABSPATH . 'wp-admin/includes/upgrade.php';


// Use dbDelta for creation/updates
$sql = "CREATE TABLE {$table} (
id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
title VARCHAR(255) NOT NULL,
description TEXT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
PRIMARY KEY (id),
KEY created_at (created_at)
) {$charset_collate};";


dbDelta( $sql );
}


public static function table_name() {
global $wpdb;
return $wpdb->prefix . 'todo_tasks';
}
}