<?php

require __DIR__ . "/../model/User.php";



class UserController
{

    public function output()
    {
        $user = new User("Damien");
        require __DIR__ . "/../view/UserView.php";
    }
}
