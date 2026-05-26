<?php
require_once("Admin.php");

class SuperAdmin extends Admin{

    public function __construct()
    {
        echo "Super admin control \n";
    }

    public function create_admin()
    {
        echo "Admin is created";
    }

}

$super_admin = new SuperAdmin();
$super_admin->create_user("Bhuvanesh","bhuvi@example.com");
$super_admin->create_admin();
$super_admin->create_user_task("Bhuvanesh","bhuvi@example.com","Create user form");