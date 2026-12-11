<?php
class Book {
    public $title;

    function set_title($title) {
        $this->title = $title;
    }
    function get_title() {
        return $this->title;
    }
}

$b1 = new Book();
$b2 = new Book();
$b1->set_title("PHP Basics");
$b2->set_title("Web Technologies");

echo $b1->get_title() . "<br>";
echo $b2->get_title();
?>
