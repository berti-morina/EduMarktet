<?php

class User
{
    private $user_id;
    private $name;
    private $surname;
    private $email;
    private $password;
    private $telephone_number;
    private $role;

    public function __construct(
        $name,
        $surname,
        $email,
        $password,
        $telephone_number,
        $role = "student",
        $user_id = null
    ) {
        $this->user_id = $user_id;
        $this->name = $name;
        $this->surname = $surname;
        $this->email = $email;
        $this->password = $password;
        $this->telephone_number = $telephone_number;
        $this->role = $role;
    }

    public function getId()
    {
        return $this->user_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getSurname()
    {
        return $this->surname;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getTelephoneNumber()
    {
        return $this->telephone_number;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setSurname($surname)
    {
        $this->surname = $surname;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setTelephoneNumber($telephone_number)
    {
        $this->telephone_number = $telephone_number;
    }

    public function setRole($role)
    {
        $this->role = $role;
    }
}
