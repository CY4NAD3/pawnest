<?php
class Book {
    public $title;
    public $author;

    function __construct() {
        $this->title = "PHP Basics";
    }
}

$book = new Book();
echo $book->title;
?>
