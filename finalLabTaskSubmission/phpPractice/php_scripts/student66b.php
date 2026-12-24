<?php
class Student {
    private string $name;
    function __construct(string $name) { $this->name = $name; }
}
$s1 = new Student("Nadia");
echo $s1->name;
?>
