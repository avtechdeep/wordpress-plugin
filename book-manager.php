<?php
/*
Plugin Name: Book Manager Deep
Description: A simple WordPress CRUD plugin for managing books.
Version: 1.0
Author: DNV
*/

global $wpdb;
$table_name = $wpdb->prefix . 'books';

$sql = "CREATE TABLE $table_name (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    author VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
);";

require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
dbDelta($sql);

function insert_book($title, $author) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'books';

    $wpdb->insert(
        $table_name,
        array(
            'title' => $title,
            'author' => $author,
        )
    );
}

function get_books() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'books';

    return $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);
}

function update_book($id, $title, $author) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'books';

    $wpdb->update(
        $table_name,
        array(
            'title' => $title,
            'author' => $author,
        ),
        array('id' => $id)
    );
}

function delete_book($id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'books';

    $wpdb->delete(
        $table_name,
        array('id' => $id)
    );
}

function book_form_shortcode() {
    ob_start();
    include(plugin_dir_path(__FILE__) . 'templates/book-form.php');
    return ob_get_clean();
}

function book_list_shortcode() {
    ob_start();
    include(plugin_dir_path(__FILE__) . 'templates/book-list.php');
    return ob_get_clean();
}

add_shortcode('book_form', 'book_form_shortcode');
add_shortcode('book_list', 'book_list_shortcode');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title']) && isset($_POST['author'])) {
    insert_book(sanitize_text_field($_POST['title']), sanitize_text_field($_POST['author']));
}

?>
