<?php
// A trait is a reusable methods that can be used across any classes
// define using trait keyword
// declare inside class with use keyword
// if two traits of same methods use insteadof keyword


trait A {
    public function test()
    {
        echo "This is a trait A \n";
    }
}

trait B 
{
        public function test()
        {
            echo "This is a trait B .\n";
        }        
}

class Test {

    use A, B {
        A::test insteadof B;
    }

    public function __construct()
    {
        echo "Constructor Test is called \n";        
    }

}

$test = new Test();
$test->test();




