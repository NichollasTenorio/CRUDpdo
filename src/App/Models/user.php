<?php

namespace App\Models;

class User
{

    private int $ID_user; 
    private string $userName;
    private string $userPhone;
    private string $userEmail;

    public function __construct($userName = null, $userPhone = null, $userEmail = null) 
    {
        if ($userName) $this->userName = $userName;
        if ($userPhone) $this->userPhone = $userPhone;
        if ($userEmail) $this->userEmail = $userEmail;
    }
    
    public function getID():int
    {
        return $this->ID_user;
    }

    public function setUserName($userName):void
    {
        $this->userName = $userName;
    }

    public function getUserName():string
    {
        return $this->userName;
    }
    
    public function setUserPhone($userPhone):void
    {
        $this->userPhone = $userPhone;
    }

    public function getUserPhone():string
    {
        return $this->userPhone;
    }
    public function setUserEmail($userEmail):void
    {
        $this->userEmail = $userEmail;
    }

    public function getUserEmail():string
    {
        return $this->userEmail;
    }

}
?>