# Book List Plugin

A simple WordPress plugin created for a technical evaluation. It allows users to manage a list of books directly on a page or post.

---

## Features

* Creates a custom database table (`wp_books`) on plugin activation.
* Provides a shortcode `[book_list]` to display the books and an "add new book" form.
* Validates and sanitizes all user input for security.
* Uses the WordPress `$wpdb` global for all database interactions.
* Deletes the custom database table on plugin uninstallation to keep the database clean.

---

## Installation

1.  Download the plugin as a `.zip` file from the GitHub repository.
2.  Log in to your WordPress admin dashboard.
3.  Navigate to **Plugins > Add New**.
4.  Click the **Upload Plugin** button at the top of the page.
5.  Choose the downloaded `.zip` file and click **Install Now**.
6.  Once installed, click **Activate Plugin**.

---

## Usage

1.  After activating the plugin, create a new Page or Post (or edit an existing one).
2.  In the content editor, add the following shortcode where you want the book list to appear:
    ```
    [book_list]
    ```
3.  Publish or update the page/post.
4.  View the page on the front end to see the book list and the form to add new books.

---
**Author:** Sohrab Pourkhalili
**Email:** pourkhalili@gmail.com