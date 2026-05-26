<?php
// explains the concept of composition with an example
// A composition is a oop concept where a class uses another class object for reusable functionality
class Engine{

    public function start()
    {
        echo "Engine has started \n";
    }

}

class Car {

    private $engine;
    public function __construct()
    {
        $this->engine = new Engine();
    }

    public function drive()
    {
        $this->engine->start();
        echo "Car has Started \n";
    }

}

$car = new Car();
$car->drive();