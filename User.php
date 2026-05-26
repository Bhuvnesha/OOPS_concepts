<?php

class User
{
    private $password;
    protected $name;
    protected $email;
    protected $task_name;

    public function __construct($name, $email, $task_name)
    {
        $this->name = $name;
        $this->email = $email;
        $this->task_name = $task_name;
        echo "User control \n";
    }

    public function change_password()
    {
        echo "Changed password by ".$this->name;
    }

    public function update_task()
    {
        echo "Updated the given task ".$this->task;
    }


}

$admin = new User("Bhuvanesh","bhuvi@example.com","Test");
try{
//  $admin->create_user("Bhuvanesh","bhuvi@example.com");

//  $admin->create_admin();
//  $admin->create_user_task("Bhuvanesh","bhuvi@example.com","Create user form");
}
catch(\Throwable $e){
    echo "Error :".$e->getMessage();
}
