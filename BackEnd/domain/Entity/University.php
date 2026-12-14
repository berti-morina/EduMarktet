<?php

class University
{
    private $name;
    private $city;
    private $country;
    private $address;
    private $university_id;

    public function __construct(
        $name,
        $city,
        $country,
        $address,
        $university_id = null
    ) {
        $this->name = $name;
        $this->city = $city;
        $this->country = $country;
        $this->address = $address;
        $this->university_id = $university_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getCity()
    {
        return $this->city;
    }

    public function getCountry()
    {
        return $this->country;
    }

    public function getAddress()
    {
        return $this->address;
    }

    public function getUniversityId()
    {
        return $this->university_id;
    }
}
