<?php
class father {
    // private $home;
    // private $tv;
    // private $bike;
    // private $wifi;
    // private $bank_account;

    public function __construct()
    {
        // $this->home = $home;
        // $this->tv = $tv;
        // $this->bike = $bike;
        // $this->wifi = $wifi;
        echo "constructor called \n";
    }


    public function home_stay($home)
    {
        echo "Im living in my father's $home home ";
    }

    public function watching_tv($tv)
    {
        echo "Im watching in my father's $tv tv";
    }

    public function riding_bike($bike)
    {
        echo "Im riding in my father's $bike bike";
    }

    private function bank_locker()
    {
        echo "You have access to bank locker";
    }

    public function wifi_password($password)
    {
        echo "You have access to wifi password and password is $password";
    }

}

// public methods can be accessed outside the class through objects
// $fathers_obj = new father();
// echo $fathers_obj->home_stay() . "\n";
// echo $fathers_obj->watching_tv() . "\n";
// echo $fathers_obj->riding_bike() . "\n";

// private properties cannot be accessed outside the class
// try
// {
//     $result = $fathers_obj->bank_locker();
// }
// catch(Exception $e)
// {
//     echo "Error: You have no access to bank locker because ".$e->getMessage();
// }


// protected methods cannot be accessed outside the classes
// try 
// {
//     $result = $fathers_obj->wifi_password();
// }
// catch(Exception $e)
// {
//     echo "Error Occured due to ".$e->message();   
// }
