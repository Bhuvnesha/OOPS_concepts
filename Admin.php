<?php 
require_once('User.php');

class Admin extends User{


    public function __construct()
    {
        echo "Admin control \n";
    }

    public function create_user_task($name, $email,$task_name)
    {
        $user = new User($name, $email, $task_name);

        echo "Created a new task ".$task_name." for the user ".$name."\n";
    }

    public function create_user($name, $email)
    {
        echo "A new user is created ".$name." with email ".$email." \n";
    }
}

$admin = new Admin();
$admin->create_user("Bhuvanesh","bhuvi@example.com");
try{
 $admin->create_admin();
}
catch(\Throwable $e){
    echo "Error :".$e->getMessage();
}
$admin->create_user_task("Bhuvanesh","bhuvi@example.com","Create user form");