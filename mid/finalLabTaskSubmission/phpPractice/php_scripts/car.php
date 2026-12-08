<?php
class Car {
    public $model;

    function __construct() {
        $this->model = "VW";
    }
}

$car = new Car();
echo $car->model;
?>
