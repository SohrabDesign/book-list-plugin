<?php
/**
 * Plugin Name:       Book List Plugin
 * Description:       A technical test plugin to manage a list of books via a shortcode.
 * Version:           1.0
 * Author:            Sohrab Pourkhalili
 */

// Prevent direct file access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Creates the custom 'books' table in the database when the plugin is activated.
 */
function blp_create_book_table() {
    global $wpdb;
    // Use the WordPress database prefix
    $table_name = $wpdb->prefix . 'books';
    $charset_collate = $wpdb->get_charset_collate();

    // SQL statement to create the table
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        title varchar(255) NOT NULL,
        author varchar(255) NOT NULL,
        published_year smallint(4) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    // Include the upgrade.php file for dbDelta()
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
// Register the function to run on plugin activation
register_activation_hook(__FILE__, 'blp_create_book_table');

/**
 * Handles the [book_list] shortcode logic.
 */
function blp_render_book_list_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'books';
    $message = '';
    $errors = [];

    // --- Form Submission Handling ---
    if (isset($_POST['blp_add_book_nonce']) && wp_verify_nonce($_POST['blp_add_book_nonce'], 'blp_add_book_action')) {
        
        // 1. Validate data
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $year = trim($_POST['published_year']);

        if (empty($title)) {
            $errors[] = 'Title is required.';
        }
        if (empty($author)) {
            $errors[] = 'Author is required.';
        }
        if (empty($year) || !ctype_digit($year) || strlen($year) != 4) {
            $errors[] = 'A valid 4-digit published year is required.';
        }

        // 2. If no errors, sanitize and insert data
        if (empty($errors)) {
            $wpdb->insert(
                $table_name,
                [
                    'title'          => sanitize_text_field($title),
                    'author'         => sanitize_text_field($author),
                    'published_year' => intval($year),
                ]
            );
            $message = 'Success! Your book has been added.';
        }
    }

    // Start output buffering to capture HTML
    ob_start();
    ?>

    <div class="book-list-plugin-wrapper">
        
        <?php if (!empty($message)) : ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 4px;">
                <?php echo esc_html($message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)) : ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb; border-radius: 4px;">
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo esc_html($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <h2>Add a New Book</h2>
        <form method="post" action="">
            <?php wp_nonce_field('blp_add_book_action', 'blp_add_book_nonce'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><label for="title">Title</label></th>
                    <td><input type="text" id="title" name="title" value="" required style="width:100%; max-width: 300px;" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row"><label for="author">Author</label></th>
                    <td><input type="text" id="author" name="author" value="" required style="width:100%; max-width: 300px;" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row"><label for="published_year">Published Year</label></th>
                    <td><input type="number" id="published_year" name="published_year" value="" required min="1000" max="<?php echo date('Y'); ?>" placeholder="YYYY" style="width:100px;" /></td>
                </tr>
            </table>
            <p class="submit">
                <input type="submit" name="submit_book" class="button-primary" value="Add Book">
            </p>
        </form>

        <hr style="margin: 20px 0;">

        <h2>Book List</h2>
        <?php
        $books = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
        if ($books) {
            echo '<table class="wp-list-table widefat striped">';
            echo '<thead><tr><th>Title</th><th>Author</th><th>Published Year</th></tr></thead>';
            echo '<tbody>';
            foreach ($books as $book) {
                echo '<tr>';
                echo '<td>' . esc_html($book->title) . '</td>';
                echo '<td>' . esc_html($book->author) . '</td>';
                echo '<td>' . esc_html($book->published_year) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p>No books found. Add one using the form above!</p>';
        }
        ?>
    </div>

    <?php
    // Return the buffered content
    return ob_get_clean();
}
// Register the shortcode
add_shortcode('book_list', 'blp_render_book_list_shortcode');