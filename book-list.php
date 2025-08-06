<ul>
    <?php
    $books = get_books();
    foreach ($books as $book) {
        echo '<li>' . esc_html($book['title']) . ' by ' . esc_html($book['author']) . '</li>';
    } //Close
    ?>
</ul>
