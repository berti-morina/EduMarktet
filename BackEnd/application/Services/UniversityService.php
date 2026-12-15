<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";

class UniversityService
{
    private $universityModel;

    public function __construct()
    {
        $this->universityModel = new UniversityModel();
    }

    public function getAll()
    {
        return $this->universityModel->findAll();
    }

    public function create($name, $city, $country, $address)
    {
        if (empty($name) || empty($city) || empty($country) || empty($address)) {
            throw new Exception("Të gjitha fushat janë të detyrueshme");
        }

        $university = new University($name, $city, $country, $address);

        return $this->universityModel->create($university);
    }

    public function update($id, $name, $city, $country, $address)
    {
        if (empty($name) || empty($city) || empty($country) || empty($address)) {
            throw new Exception("Të gjitha fushat janë të detyrueshme");
        }

        $university = new University($name, $city, $country, $address);

        return $this->universityModel->update($id, $university);
    }

    public function delete($id)
    {
        if (!$this->universityModel->delete($id)) {
            throw new Exception("Universiteti nuk u gjet");
        }

        return true;
    }

    public function getUserUniversities($userId)
    {
        return $this->universityModel->findByUser($userId);
    }

    public function setUserUniversities($userId, $universityIds)
    {
        if (!is_array($universityIds)) {
            $universityIds = [];
        }

        $universityIds = array_unique($universityIds);

        if (count($universityIds) > 2) {
            throw new Exception("Mund të zgjidhni më së shumti 2 universitete");
        }

        $this->universityModel->setForUser($userId, $universityIds);

        return $this->universityModel->findByUser($userId);
    }
}
