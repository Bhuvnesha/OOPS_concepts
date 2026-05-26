<?php
require_once("father.php");

class son extends father
{
    private $home;
    // private $tv;
    // private $bike;
    // private $wifi;
    // private $bank_account;
    private $company;

    public function __construct($company = "Modefin",$home="1BHK")
    {
        parent::__construct();
        $this->home = $home;
        // $this->tv = $tv;
        // $this->bike = $bike;
        // echo "constructor called \n";
        $this->company = $company;
    }

    public function son_stay()
    {
        parent::home_stay($this->home);
    }

    // public function company()
    // {
    //     echo "Im working in $this->company";
    // }

}

$son = new Son("modefin", "20BHK");
echo $son->son_stay() . "\n";
// echo $son->riding_bike() . "\n";
// echo $son->wifi_password() ."\n";
// echo $son->company() ."\n";